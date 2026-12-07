<?php

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Livewire\Admin\Settings;
use App\Models\Address;
use App\Models\Author;
use App\Models\Book;
use App\Models\Brand;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Stationery;
use App\Models\User;
use App\Services\Cart\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PaymentSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function makePendingOrder(float $total = 500): Order
    {
        $user = User::factory()->create();

        return Order::create([
            'user_id' => $user->id,
            'invoice_no' => 'INV-SEC-'.fake()->unique()->numberBetween(1000, 99999),
            'subtotal' => $total,
            'shipping' => 0,
            'total' => $total,
            'payment_method' => 'bkash',
            'payment_status' => PaymentStatus::Pending->value,
        ]);
    }

    public function test_removed_gateway_routes_return_not_found(): void
    {
        $user = User::factory()->create();
        $order = $this->makePendingOrder();

        $this->actingAs($user)
            ->post('/payment/success', ['invoice_no' => $order->invoice_no])
            ->assertNotFound();

        $this->post('/payment/sslcommerz/success', ['tran_id' => $order->invoice_no])
            ->assertNotFound();

        $this->post('/payment/sslcommerz/ipn', ['tran_id' => $order->invoice_no])
            ->assertNotFound();

        $this->post('/payment/bkash/callback', ['paymentID' => 'pay_123', 'status' => 'success'])
            ->assertNotFound();

        $this->actingAs($order->user)
            ->get("/order/{$order->id}/payment")
            ->assertNotFound();
    }

    public function test_checkout_rejects_removed_sslcommerz_method(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 200,
            'stock' => 5,
            'status' => 'published',
        ]);

        (new CartService)->add($book->id, 1);

        Livewire::test('checkout')
            ->set('email', 'guest@example.com')
            ->set('name', 'Guest User')
            ->set('phone', '01700000000')
            ->set('district', 'Dhaka')
            ->set('area', 'Dhanmondi')
            ->set('address', '123 Test Street')
            ->set('payment_method', 'sslcommerz')
            ->call('placeOrder')
            ->assertHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_manual_bkash_requires_sender_number_and_trx_id(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 200,
            'stock' => 5,
            'status' => 'published',
        ]);

        (new CartService)->add($book->id, 1);

        Livewire::test('checkout')
            ->set('email', 'guest@example.com')
            ->set('name', 'Guest User')
            ->set('phone', '01700000000')
            ->set('district', 'Dhaka')
            ->set('area', 'Dhanmondi')
            ->set('address', '123 Test Street')
            ->set('payment_method', 'bkash')
            ->call('placeOrder')
            ->assertHasErrors(['bkash_sender_number', 'bkash_trx_id']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_can_place_manual_bkash_order(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 250,
            'stock' => 5,
            'status' => 'published',
        ]);

        (new CartService)->add($book->id, 2);

        $response = Livewire::test('checkout')
            ->set('email', 'bkash@example.com')
            ->set('name', 'Bkash Buyer')
            ->set('phone', '01711111111')
            ->set('district', 'Dhaka')
            ->set('area', 'Mirpur')
            ->set('address', 'House 10, Road 5')
            ->set('payment_method', 'bkash')
            ->set('bkash_sender_number', '01711111111')
            ->set('bkash_trx_id', 'c8n2k4m9p1')
            ->call('placeOrder');

        $response->assertHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'guest_email' => 'bkash@example.com',
            'payment_method' => 'bkash',
            'payment_id' => 'C8N2K4M9P1',
            'payment_status' => PaymentStatus::Pending->value,
        ]);
    }

    public function test_authenticated_user_checkout_works_with_saved_address_and_null_postal_code(): void
    {
        $user = User::factory()->create();
        $savedAddress = Address::create([
            'user_id' => $user->id,
            'name' => 'Saved User',
            'phone' => '01811111111',
            'district' => 'Dhaka',
            'area' => 'Banani',
            'address' => 'Road 11',
            'postal_code' => null,
        ]);

        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 300,
            'stock' => 5,
            'status' => 'published',
        ]);

        (new CartService)->add($book->id, 1);

        $this->actingAs($user)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee($savedAddress->name);
    }

    public function test_unpaid_order_restores_stock_when_payment_cancelled(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 200,
            'stock' => 5,
            'status' => 'published',
        ]);

        $order = Order::create([
            'user_id' => User::factory()->create()->id,
            'invoice_no' => 'INV-RESTORE-'.fake()->unique()->numberBetween(1000, 99999),
            'subtotal' => 200,
            'shipping' => 0,
            'total' => 200,
            'payment_method' => 'bkash',
            'payment_status' => PaymentStatus::Pending->value,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'book_id' => $book->id,
            'item_type' => 'book',
            'price' => 200,
            'qty' => 2,
            'subtotal' => 400,
        ]);

        $order->update(['payment_status' => PaymentStatus::Cancelled->value]);

        $this->assertSame(7, $book->fresh()->stock);
        $this->assertTrue((bool) $order->fresh()->stock_restored);
    }

    public function test_failed_payment_does_not_restore_stock_twice(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 200,
            'stock' => 5,
            'status' => 'published',
        ]);

        $order = Order::create([
            'user_id' => User::factory()->create()->id,
            'invoice_no' => 'INV-RESTORE2-'.fake()->unique()->numberBetween(1000, 99999),
            'subtotal' => 200,
            'shipping' => 0,
            'total' => 200,
            'payment_method' => 'bkash',
            'payment_status' => PaymentStatus::Pending->value,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'book_id' => $book->id,
            'item_type' => 'book',
            'price' => 200,
            'qty' => 2,
            'subtotal' => 400,
        ]);

        $order->update(['payment_status' => PaymentStatus::Failed->value]);
        $order->update(['payment_status' => PaymentStatus::Cancelled->value]);

        $this->assertSame(7, $book->fresh()->stock);
    }

    public function test_checkout_uses_db_price_and_caps_oversell(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 200,
            'stock' => 0,
            'status' => 'published',
        ]);

        $cart = new CartService;

        // Simulate a tampered/stale cart snapshot with a cheap price and high qty.
        $cartKey = $cart->key($book->id, 'book');
        session()->put('cart', [
            $cartKey => [
                'id' => $book->id,
                'type' => 'book',
                'title' => $book->title,
                'slug' => $book->slug,
                'image' => $book->cover_image ?? '',
                'price' => 10,
                'qty' => 99,
                'route' => 'books.show',
            ],
        ]);

        Livewire::test('checkout')
            ->set('email', 'guest@example.com')
            ->set('name', 'Guest User')
            ->set('phone', '01123456789')
            ->set('district', 'Dhaka')
            ->set('area', 'Gulshan')
            ->set('address', '123 Test Street')
            ->set('payment_method', 'cod')
            ->call('placeOrder')
            ->assertHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_uses_fresh_db_price_for_order_lines(): void
    {
        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 200,
            'sale_price' => 150,
            'stock' => 5,
            'status' => 'published',
        ]);

        $cart = new CartService;
        $cartKey = $cart->key($book->id, 'book');

        session()->put('cart', [
            $cartKey => [
                'id' => $book->id,
                'type' => 'book',
                'title' => $book->title,
                'slug' => $book->slug,
                'image' => '',
                'price' => 5,
                'qty' => 2,
                'route' => 'books.show',
            ],
        ]);

        Livewire::test('checkout')
            ->set('email', 'guest@example.com')
            ->set('name', 'Guest User')
            ->set('phone', '01123456789')
            ->set('district', 'Dhaka')
            ->set('area', 'Gulshan')
            ->set('address', '123 Test Street')
            ->set('payment_method', 'cod')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('order_items', [
            'book_id' => $book->id,
            'price' => 150,
            'qty' => 2,
            'subtotal' => 300,
        ]);

        // Stock reserved during checkout.
        $this->assertSame(3, $book->fresh()->stock);
    }

    public function test_stationery_item_can_be_ordered_and_displayed_without_matching_book_id(): void
    {
        $brand = Brand::factory()->create(['status' => 'active']);
        $stationery = Stationery::factory()->create([
            'id' => 9999,
            'brand_id' => $brand->id,
            'title' => 'Matador Gel Pen Pack',
            'price' => 120,
            'sale_price' => null,
            'stock' => 10,
            'status' => 'published',
        ]);

        (new CartService)->add($stationery->id, 2, 'stationery');

        Livewire::test('checkout')
            ->set('email', 'stationery@example.com')
            ->set('name', 'Stationery Buyer')
            ->set('phone', '01722222222')
            ->set('district', 'Dhaka')
            ->set('area', 'Uttara')
            ->set('address', 'Sector 7')
            ->set('payment_method', 'cod')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::where('guest_email', 'stationery@example.com')->firstOrFail();

        $this->assertSame(8, $stationery->fresh()->stock);
        $this->get($order->confirmationUrl())
            ->assertOk()
            ->assertSee('Matador Gel Pen Pack');
    }

    public function test_admin_can_configure_manual_bkash_number_from_backend_settings(): void
    {
        Role::firstOrCreate(['name' => 'Super Admin']);
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $this->actingAs($admin);

        Livewire::test(Settings::class)
            ->set('tab', 'payment')
            ->set('pm_bkash', true)
            ->set('bkash_number', '')
            ->call('save')
            ->assertHasErrors('bkash_number');

        Livewire::test(Settings::class)
            ->set('tab', 'payment')
            ->set('pm_cod', true)
            ->set('pm_bkash', true)
            ->set('bkash_number', '01712-345678')
            ->set('bkash_account_type', 'Merchant')
            ->set('bkash_instructions', 'Make Payment to our Merchant number.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('settings', [
            'key' => 'bkash_number',
            'value' => '01712345678',
        ]);

        $author = Author::factory()->create();
        $book = Book::factory()->create([
            'author_id' => $author->id,
            'price' => 350,
            'stock' => 5,
            'status' => 'published',
        ]);

        (new CartService)->add($book->id, 1);

        Livewire::test('checkout')
            ->set('payment_method', 'bkash')
            ->assertSee('01712345678')
            ->assertSee('Merchant')
            ->assertSee('Make Payment to our Merchant number.');
    }
}
