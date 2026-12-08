<?php

namespace Tests\Feature;

use App\Livewire\Admin\Books;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookFairEdition;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AdminBooksCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
        Permission::firstOrCreate(['name' => 'manage-books']);
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $role->givePermissionTo('manage-books');

        $this->admin = User::factory()->create(['email_verified_at' => now()]);
        $this->admin->assignRole('Super Admin');
    }

    public function test_admin_can_create_multiple_books_even_with_empty_nullable_fields(): void
    {
        $author = Author::create(['name' => 'Rabindranath Tagore', 'slug' => 'rabindranath-tagore', 'status' => 'active']);
        $category = Category::create(['name' => 'Fiction', 'slug' => 'fiction']);
        $edition = BookFairEdition::create(['title' => 'Ekushey 2026', 'slug' => 'ekushey-2026', 'status' => 'active']);

        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('create')
            ->assertSet('isOpen', true)
            ->set('title', 'বাংলা প্রথম বই')
            ->set('isbn', '')
            ->set('author_id', $author->id)
            ->set('selectedCategories', [(string) $category->id])
            ->set('selectedFairEditions', [(string) $edition->id])
            ->set('price', 350)
            ->set('sale_price', '')
            ->set('stock', 12)
            ->set('language', '')
            ->set('pages', '')
            ->set('publish_date', '')
            ->set('weight', '')
            ->set('status', 'published')
            ->call('store')
            ->assertHasNoErrors()
            ->assertSet('isOpen', false);

        $firstBook = Book::where('title', 'বাংলা প্রথম বই')->first();
        $this->assertNotNull($firstBook);
        $this->assertNull($firstBook->isbn);
        $this->assertNull($firstBook->sale_price);
        $this->assertEquals('Bengali', $firstBook->language);
        $this->assertCount(1, $firstBook->categories);
        $this->assertCount(1, $firstBook->bookFairEditions);

        // Creating a second book with empty ISBN must not fail unique constraint
        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('create')
            ->set('title', 'বাংলা দ্বিতীয় বই')
            ->set('isbn', '')
            ->set('price', 400)
            ->set('stock', 5)
            ->set('status', 'draft')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('books', 2);
    }

    public function test_admin_can_edit_book_and_clear_nullable_fields(): void
    {
        $author = Author::create(['name' => 'Test Author', 'slug' => 'test-author', 'status' => 'active']);
        $cat1 = Category::create(['name' => 'Poetry', 'slug' => 'poetry']);
        $cat2 = Category::create(['name' => 'Essays', 'slug' => 'essays']);

        $book = Book::create([
            'title' => 'Original Title',
            'slug' => 'original-title',
            'isbn' => '978-0-123456-78-9',
            'author_id' => $author->id,
            'price' => 500,
            'sale_price' => 420,
            'stock' => 20,
            'language' => 'English',
            'pages' => 210,
            'publish_date' => '2026-01-15',
            'weight' => 0.45,
            'status' => 'published',
        ]);
        $book->categories()->sync([$cat1->id]);

        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('edit', $book->id)
            ->assertSet('isOpen', true)
            ->assertSet('title', 'Original Title')
            ->set('title', 'Updated Book Title')
            ->set('isbn', '')
            ->set('sale_price', '')
            ->set('pages', '')
            ->set('publish_date', '')
            ->set('weight', '')
            ->set('author_id', '')
            ->set('selectedCategories', [(string) $cat2->id])
            ->set('featured', true)
            ->call('store')
            ->assertHasNoErrors()
            ->assertSet('isOpen', false);

        $book->refresh();
        $this->assertEquals('Updated Book Title', $book->title);
        $this->assertNull($book->isbn);
        $this->assertNull($book->sale_price);
        $this->assertNull($book->pages);
        $this->assertNull($book->publish_date);
        $this->assertNull($book->author_id);
        $this->assertTrue($book->featured);
        $this->assertEquals([$cat2->id], $book->categories()->pluck('categories.id')->toArray());
    }

    public function test_book_validation_errors_are_enforced_and_cleared_on_reopen(): void
    {
        $book = Book::create([
            'title' => 'Valid Book',
            'slug' => 'valid-book',
            'price' => 300,
            'stock' => 10,
            'status' => 'published',
        ]);

        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('create')
            ->set('title', '')
            ->set('price', 100)
            ->set('sale_price', 150)
            ->call('store')
            ->assertHasErrors(['title', 'sale_price'])
            ->call('edit', $book->id)
            ->assertHasNoErrors();
    }

    public function test_admin_can_delete_book_even_with_relations_and_orders(): void
    {
        $category = Category::create(['name' => 'Novel', 'slug' => 'novel']);
        $book = Book::create([
            'title' => 'Deletable Book',
            'slug' => 'deletable-book',
            'price' => 250,
            'stock' => 4,
            'status' => 'published',
        ]);
        $book->categories()->sync([$category->id]);

        Comment::create([
            'user_id' => $this->admin->id,
            'commentable_type' => Book::class,
            'commentable_id' => $book->id,
            'body' => 'Nice book',
            'status' => 'approved',
        ]);

        Like::create([
            'user_id' => $this->admin->id,
            'likeable_type' => Book::class,
            'likeable_id' => $book->id,
        ]);

        $order = Order::create([
            'user_id' => $this->admin->id,
            'invoice_no' => 'INV-BOOK-DEL',
            'subtotal' => 250,
            'shipping' => 0,
            'discount' => 0,
            'total' => 250,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'delivery_status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'book_id' => $book->id,
            'item_type' => 'book',
            'price' => 250,
            'qty' => 1,
            'subtotal' => 250,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('delete', $book->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
        $this->assertDatabaseCount('comments', 0);
        $this->assertDatabaseCount('likes', 0);
    }
}
