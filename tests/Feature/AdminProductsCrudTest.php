<?php

namespace Tests\Feature;

use App\Livewire\Admin\Authors;
use App\Livewire\Admin\BookFairEditions;
use App\Livewire\Admin\Books;
use App\Livewire\Admin\Brands;
use App\Livewire\Admin\Categories;
use App\Livewire\Admin\MediaManager;
use App\Livewire\Admin\Stationeries;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookFairEdition;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Media;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Stationery;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AdminProductsCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
        Permission::firstOrCreate(['name' => 'manage-books']);
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $role->givePermissionTo('manage-books');

        $this->admin = User::factory()->create(['email_verified_at' => now()]);
        $this->admin->assignRole('Super Admin');
    }

    public function test_book_upload_edit_replace_remove_and_delete_with_all_relations(): void
    {
        $cover1 = UploadedFile::fake()->image('cover1.jpg', 400, 600);
        $pdf1 = UploadedFile::fake()->create('sample1.pdf', 512, 'application/pdf');

        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('create')
            ->set('title', 'কবিতার বই')
            ->set('price', 450)
            ->set('stock', 10)
            ->set('status', 'published')
            ->set('new_cover_image', $cover1)
            ->set('new_preview_pdf', $pdf1)
            ->call('store')
            ->assertHasNoErrors()
            ->assertSet('isOpen', false);

        $book = Book::where('title', 'কবিতার বই')->firstOrFail();
        $originalSlug = $book->slug;

        $this->assertNotEmpty($originalSlug);
        $this->assertNotNull($book->cover_image);
        $this->assertNotNull($book->preview_pdf);
        Storage::disk('public')->assertExists($book->cover_image);
        Storage::disk('public')->assertExists($book->preview_pdf);
        $this->assertDatabaseCount('media', 2);

        // Frontend detail page renders without error
        $this->get(route('books.show', $book->slug))->assertStatus(200);

        // Edit price without changing title: slug should be preserved, image/pdf replaced
        $cover2 = UploadedFile::fake()->image('cover2.png', 400, 600);
        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('edit', $book->id)
            ->set('price', 500)
            ->set('new_cover_image', $cover2)
            ->call('store')
            ->assertHasNoErrors();

        $book->refresh();
        $this->assertEquals($originalSlug, $book->slug);
        $this->assertEquals(500, (float) $book->price);
        Storage::disk('public')->assertExists($book->cover_image);

        // Remove cover image and preview PDF on edit
        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('edit', $book->id)
            ->call('removeCoverImage')
            ->call('removePreviewPdf')
            ->call('store')
            ->assertHasNoErrors();

        $book->refresh();
        $this->assertNull($book->cover_image);
        $this->assertNull($book->preview_pdf);

        // Attach review and wishlist before deleting
        Review::create([
            'user_id' => $this->admin->id,
            'book_id' => $book->id,
            'rating' => 5,
            'review' => 'Great book!',
            'status' => 'approved',
        ]);
        Wishlist::create([
            'user_id' => $this->admin->id,
            'book_id' => $book->id,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('delete', $book->id)
            ->call('delete', $book->id) // deleting non-existent id is safe
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
        $this->assertDatabaseCount('reviews', 0);
        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_book_rejects_invalid_upload_file_types(): void
    {
        $badImage = UploadedFile::fake()->create('not-an-image.txt', 100, 'text/plain');
        $badPdf = UploadedFile::fake()->create('not-a-pdf.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        Livewire::actingAs($this->admin)
            ->test(Books::class)
            ->call('create')
            ->set('title', 'Invalid Upload Book')
            ->set('price', 200)
            ->set('stock', 5)
            ->set('new_cover_image', $badImage)
            ->set('new_preview_pdf', $badPdf)
            ->call('store')
            ->assertHasErrors(['new_cover_image', 'new_preview_pdf']);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_stationery_upload_edit_remove_and_delete_including_bengali_and_nullable_fields(): void
    {
        $brand = Brand::create(['name' => 'Matador', 'slug' => 'matador', 'status' => 'active']);
        $image1 = UploadedFile::fake()->image('pen1.jpg', 500, 500);

        // Create with Bengali title and empty nullable fields
        Livewire::actingAs($this->admin)
            ->test(Stationeries::class)
            ->call('create')
            ->assertSet('isOpen', true)
            ->set('title', 'কলম ও খাতা')
            ->set('brand_id', '')
            ->set('description', '')
            ->set('price', 120)
            ->set('sale_price', '')
            ->set('stock', 30)
            ->set('new_image', $image1)
            ->set('featured', true)
            ->set('status', 'published')
            ->call('store')
            ->assertHasNoErrors()
            ->assertSet('isOpen', false);

        // Duplicate Bengali title should also succeed with unique non-empty slug
        Livewire::actingAs($this->admin)
            ->test(Stationeries::class)
            ->call('create')
            ->set('title', 'কলম ও খাতা')
            ->set('brand_id', $brand->id)
            ->set('price', 150)
            ->set('sale_price', 130)
            ->set('stock', 15)
            ->set('status', 'published')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('stationeries', 2);

        $first = Stationery::orderBy('id')->firstOrFail();
        $this->assertNotEmpty($first->slug);
        $this->assertNull($first->brand_id);
        $this->assertNull($first->sale_price);
        $this->assertNull($first->description);
        $this->assertNotNull($first->image);
        Storage::disk('public')->assertExists($first->image);

        // Frontend stationery page renders cleanly with non-empty slug
        $this->get(route('stationeries.show', $first->slug))->assertStatus(200);

        // Validation error on invalid sale_price & clearance on edit
        Livewire::actingAs($this->admin)
            ->test(Stationeries::class)
            ->call('create')
            ->set('title', '')
            ->set('price', 100)
            ->set('sale_price', 150)
            ->call('store')
            ->assertHasErrors(['title', 'sale_price'])
            ->call('edit', $first->id)
            ->assertHasNoErrors()
            ->call('removeImage')
            ->set('brand_id', $brand->id)
            ->call('store')
            ->assertHasNoErrors();

        $first->refresh();
        $this->assertNull($first->image);
        $this->assertEquals($brand->id, $first->brand_id);

        // Create order referencing stationery then delete stationery
        $order = Order::create([
            'user_id' => $this->admin->id,
            'invoice_no' => 'INV-STAT-DEL',
            'subtotal' => 120,
            'shipping' => 0,
            'discount' => 0,
            'total' => 120,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'delivery_status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'book_id' => $first->id,
            'item_type' => 'stationery',
            'price' => 120,
            'qty' => 1,
            'subtotal' => 120,
        ]);

        Livewire::actingAs($this->admin)
            ->test(Stationeries::class)
            ->call('delete', $first->id)
            ->call('delete', $first->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('stationeries', ['id' => $first->id]);

        // Admin order detail still renders safely after stationery deletion
        $this->actingAs($this->admin)
            ->get(route('admin.orders.show', $order))
            ->assertStatus(200)
            ->assertSee('Deleted Item');
    }

    public function test_categories_brands_authors_and_fair_editions_upload_edit_delete_with_bengali_and_duplicate_names(): void
    {
        $catImg = UploadedFile::fake()->image('cat.jpg');
        Livewire::actingAs($this->admin)
            ->test(Categories::class)
            ->call('create')
            ->set('name', 'উপন্যাস')
            ->set('parent_id', '')
            ->set('image', $catImg)
            ->call('store')
            ->assertHasNoErrors()
            ->call('create')
            ->set('name', 'উপন্যাস')
            ->set('parent_id', '')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('categories', 2);
        $category = Category::firstOrFail();
        $this->assertNotEmpty($category->slug);
        Storage::disk('public')->assertExists($category->image);

        Livewire::actingAs($this->admin)
            ->test(Categories::class)
            ->call('edit', $category->id)
            ->set('name', 'উপন্যাস ও গল্প')
            ->set('existing_image', null)
            ->call('store')
            ->assertHasNoErrors()
            ->call('delete', $category->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);

        $brandLogo = UploadedFile::fake()->image('logo.png');
        Livewire::actingAs($this->admin)
            ->test(Brands::class)
            ->call('create')
            ->set('name', 'বাংলা ব্র্যান্ড')
            ->set('description', '')
            ->set('logo', $brandLogo)
            ->call('store')
            ->assertHasNoErrors()
            ->call('create')
            ->set('name', 'বাংলা ব্র্যান্ড')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('brands', 2);
        $brand = Brand::firstOrFail();
        Storage::disk('public')->assertExists($brand->logo);

        Livewire::actingAs($this->admin)
            ->test(Brands::class)
            ->call('delete', $brand->id)
            ->assertHasNoErrors();

        $authorPhoto = UploadedFile::fake()->image('author.jpg');
        Livewire::actingAs($this->admin)
            ->test(Authors::class)
            ->call('create')
            ->set('name', 'হুমায়ূন আহমেদ')
            ->set('bio', '')
            ->set('photo', $authorPhoto)
            ->call('store')
            ->assertHasNoErrors()
            ->call('create')
            ->set('name', 'হুমায়ূন আহমেদ')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('authors', 2);
        $author = Author::firstOrFail();
        Storage::disk('public')->assertExists($author->photo);

        Livewire::actingAs($this->admin)
            ->test(Authors::class)
            ->call('delete', $author->id)
            ->assertHasNoErrors();

        $fairImg = UploadedFile::fake()->image('fair.webp');
        Livewire::actingAs($this->admin)
            ->test(BookFairEditions::class)
            ->call('create')
            ->set('title', 'একুশে বইমেলা ২০২৬')
            ->set('tagline', '')
            ->set('start_date', '')
            ->set('end_date', '')
            ->set('venue', '')
            ->set('image', $fairImg)
            ->set('status', 'published')
            ->call('store')
            ->assertHasNoErrors()
            ->call('create')
            ->set('title', 'একুশে বইমেলা ২০২৬')
            ->call('store')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('book_fair_editions', 2);
        $edition = BookFairEdition::firstOrFail();
        Storage::disk('public')->assertExists($edition->image);

        Livewire::actingAs($this->admin)
            ->test(BookFairEditions::class)
            ->call('delete', $edition->id)
            ->assertHasNoErrors();
    }

    public function test_media_manager_upload_and_delete(): void
    {
        $file = UploadedFile::fake()->image('banner.jpg', 800, 400);

        Livewire::actingAs($this->admin)
            ->test(MediaManager::class)
            ->set('upload', [$file])
            ->call('upload')
            ->assertHasNoErrors();

        $media = Media::firstOrFail();
        Storage::disk('public')->assertExists($media->path);

        Livewire::actingAs($this->admin)
            ->test(MediaManager::class)
            ->call('delete', $media->id)
            ->call('delete', $media->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }
}
