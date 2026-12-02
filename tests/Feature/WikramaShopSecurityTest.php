<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SecurityAuditLog;
use App\Models\User;
use App\Services\Security\FileUploadSecurityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WikramaShopSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Wikrama',
            'email' => 'admin@wikrama.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->customer = User::create([
            'name' => 'Radinka Test',
            'email' => 'radinka@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081234567890',
            'address' => 'Jl. Tajur No. 20, Bogor',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Merchandise',
            'slug' => 'merchandise',
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Lanyard Resmi Wikrama',
            'slug' => 'lanyard-resmi-wikrama',
            'description' => 'Lanyard kualitas premium',
            'price' => 25000,
            'stock' => 10,
            'is_active' => true,
        ]);
    }

    /**
     * Test public catalog accessibility & security headers.
     */
    public function test_catalog_loads_successfully_with_security_headers(): void
    {
        $response = $this->get(route('shop.index'));

        $response->assertStatus(200);
        $response->assertSee('Wikrama');
        $response->assertSee('Shop');
        $response->assertSee('Lanyard Resmi Wikrama');

        // Check Hardened Security Headers
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /**
     * Test adding to cart and checking out with stock reduction.
     */
    public function test_customer_can_add_to_cart_and_checkout_with_atomic_stock_decrement(): void
    {
        $this->actingAs($this->customer);

        // Add to cart
        $cartResponse = $this->post(route('cart.add', $this->product), [
            'quantity' => 2,
        ]);
        $cartResponse->assertRedirect();

        $this->assertDatabaseHas('carts', [
            'user_id' => $this->customer->id,
        ]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        // Process Checkout
        $checkoutResponse = $this->post(route('checkout.process'), [
            'recipient_name' => 'Radinka Test',
            'recipient_phone' => '081234567890',
            'pickup_method' => 'pickup_school',
            'payment_method' => 'qris',
        ]);

        $order = Order::where('user_id', $this->customer->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals(50000, (float) $order->total_amount);

        // Verify stock was decremented from 10 to 8
        $this->assertEquals(8, $this->product->fresh()->stock);

        // Verify cart is cleared
        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $this->customer->id,
        ]);

        $checkoutResponse->assertRedirect(route('checkout.success', $order));
    }

    public function test_uniform_sizes_are_required_separate_cart_lines_and_saved_to_order(): void
    {
        $uniform = $this->createUniformProduct();
        $this->actingAs($this->customer);

        $this->get(route('shop.show', $uniform))
            ->assertOk()
            ->assertDontSee('Pratinjau 3D')
            ->assertSee('Data LD (lingkar dada) dan panjang badan untuk produk ini belum tersedia.');

        $this->get(route('shop.show', $this->product))
            ->assertOk()
            ->assertDontSee('Pratinjau 3D');

        $this->post(route('cart.add', $uniform), ['quantity' => 2])
            ->assertSessionHasErrors(['size']);

        $this->post(route('cart.add', $uniform), [
            'quantity' => 1,
            'size' => 'XXL',
        ])->assertSessionHasErrors(['size']);

        $this->post(route('cart.add', $uniform), [
            'quantity' => 2,
            'size' => 'S',
        ])->assertRedirect();

        $this->post(route('cart.add', $uniform), [
            'quantity' => 3,
            'size' => 'M',
        ])->assertRedirect();

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $this->customer->id,
            'product_id' => $uniform->id,
            'size' => 'S',
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $this->customer->id,
            'product_id' => $uniform->id,
            'size' => 'M',
            'quantity' => 3,
        ]);
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Ukuran: S')
            ->assertSee('Ukuran: M');
        $this->get(route('checkout.show'))
            ->assertOk()
            ->assertSee('Ukuran: S')
            ->assertSee('Ukuran: M');

        $checkoutResponse = $this->post(route('checkout.process'), [
            'recipient_name' => 'Radinka Test',
            'recipient_phone' => '081234567890',
            'pickup_method' => 'pickup_school',
            'payment_method' => 'qris',
        ]);

        $order = Order::where('user_id', $this->customer->id)->firstOrFail();
        $checkoutResponse->assertRedirect(route('checkout.success', $order));
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $uniform->id,
            'size' => 'S',
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $uniform->id,
            'size' => 'M',
            'quantity' => 3,
        ]);
        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSee('Ukuran S')
            ->assertSee('Ukuran M');
        $this->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Ukuran S')
            ->assertSee('Ukuran M');
        $this->assertSame(5, $uniform->fresh()->stock);
    }

    public function test_uniform_sizes_share_the_existing_aggregate_stock_limit(): void
    {
        $uniform = $this->createUniformProduct(stock: 3);
        $this->actingAs($this->customer);

        $this->post(route('cart.add', $uniform), [
            'quantity' => 2,
            'size' => 'S',
        ])->assertRedirect();

        $this->post(route('cart.add', $uniform), [
            'quantity' => 2,
            'size' => 'M',
        ])->assertSessionHas('warning');

        $this->post(route('cart.add', $uniform), [
            'quantity' => 1,
            'size' => 'M',
        ])->assertRedirect();

        $mediumCartItem = CartItem::where('product_id', $uniform->id)
            ->where('size', 'M')
            ->firstOrFail();

        $this->patch(route('cart.update', $mediumCartItem), [
            'action' => 'inc',
        ])->assertSessionHas('warning');

        $this->assertDatabaseCount('cart_items', 2);
        $this->assertSame(3, CartItem::where('product_id', $uniform->id)->sum('quantity'));
    }

    public function test_products_without_size_options_reject_a_submitted_size(): void
    {
        $this->actingAs($this->customer);

        $this->post(route('cart.add', $this->product), [
            'quantity' => 1,
            'size' => 'S',
        ])->assertSessionHasErrors(['size']);
    }

    /**
     * Test IDOR prevention: Customer B cannot view or tamper with Customer A's order.
     */
    public function test_idor_protection_prevents_unauthorized_order_access(): void
    {
        $otherCustomer = User::create([
            'name' => 'Other User',
            'email' => 'other@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $this->customer->id,
            'total_amount' => 50000,
            'recipient_name' => 'Radinka',
            'recipient_phone' => '08123',
            'pickup_method' => 'pickup_school',
            'payment_method' => 'qris',
            'status' => 'confirmed',
        ]);

        // Other customer tries to view Radinka's order
        $this->actingAs($otherCustomer);
        $response = $this->get(route('checkout.success', $order));
        $response->assertStatus(403);
    }

    /**
     * Test role-based authorization: Customers cannot access admin inventory.
     */
    public function test_non_admin_cannot_access_inventory(): void
    {
        $this->actingAs($this->customer);
        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(403);

        $this->actingAs($this->admin);
        $adminResponse = $this->get(route('admin.dashboard'));
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Inventaris');
    }

    /**
     * Test WAF: SQL Injection attack in parameters is blocked with HTTP 403.
     */
    public function test_sql_injection_attempt_is_blocked_by_waf(): void
    {
        $response = $this->get('/katalog?search=' . urlencode("' OR 1=1 --"));

        $response->assertStatus(403);
        $this->assertDatabaseHas('security_audit_logs', [
            'event_type' => 'sqli_attempt',
        ]);
    }

    /**
     * Test WAF: Cross-Site Scripting (XSS) payload is blocked with HTTP 403.
     */
    public function test_xss_injection_attempt_is_blocked_by_waf(): void
    {
        $this->actingAs($this->customer);

        $response = $this->post(route('profile.update'), [
            'address' => '<script>alert("XSS-ATTACK")</script>',
            'phone' => '081234567890',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('security_audit_logs', [
            'event_type' => 'xss_attempt',
        ]);
    }

    /**
     * Test WAF: Malicious Scanner Bot (e.g. sqlmap, nikto) is blocked with HTTP 403.
     */
    public function test_malicious_scanner_bot_is_blocked_by_waf(): void
    {
        $response = $this->withHeaders([
            'User-Agent' => 'sqlmap/1.6#stable (https://sqlmap.org)',
        ])->get(route('shop.index'));

        $response->assertStatus(403);
        $this->assertDatabaseHas('security_audit_logs', [
            'event_type' => 'bot_scanner_blocked',
        ]);
    }

    /**
     * Test WAF: Path Traversal / LFI attack is blocked with HTTP 403.
     */
    public function test_path_traversal_attempt_is_blocked_by_waf(): void
    {
        $response = $this->get('/katalog?file=../../etc/passwd');

        $response->assertStatus(403);
        $this->assertDatabaseHas('security_audit_logs', [
            'event_type' => 'path_traversal_attempt',
        ]);
    }

    /**
     * Test Backdoor Scanner: Uploading disguised image containing PHP payload is blocked.
     */
    public function test_backdoor_payload_in_uploaded_image_is_blocked(): void
    {
        $this->actingAs($this->admin);

        // Disguised valid JPEG with embedded PHP backdoor payload
        // Standard JPEG header: FF D8 FF E0 00 10 4A 46 49 46 00 (JFIF)
        $fakeJpegContent = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x01\x00\x48\x00\x48\x00\x00" .
                           "<?php system(\$_GET['cmd']); ?>\xFF\xD9";

        $uploadedFile = UploadedFile::fake()->createWithContent(
            'shell.jpg',
            $fakeJpegContent
        );

        $service = new FileUploadSecurityService();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Muatan berbahaya');

        $service->scanAndStore($uploadedFile, 'products');
    }

    /**
     * Test registered customer cannot access any admin routes or actions.
     */
    public function test_registered_customer_cannot_access_any_admin_endpoint(): void
    {
        $registerResponse = $this->post('/daftar', [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@wikrama.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $registerResponse->assertRedirect(route('shop.index'));

        $newUser = User::where('email', 'siswabaru@wikrama.test')->firstOrFail();
        $this->assertSame('customer', $newUser->role);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $newUser->id,
            'total_amount' => 25000,
            'recipient_name' => 'Siswa Baru',
            'recipient_phone' => '08123456789',
            'pickup_method' => 'pickup_school',
            'payment_method' => 'qris',
            'status' => 'pending',
        ]);

        $newUser->update(['current_session_id' => null]);
        $this->actingAs($newUser);
        $this->get(route('admin.dashboard'))->assertStatus(403);
        $this->post(route('admin.products.store'), ['name' => 'Test'])->assertStatus(403);
        $this->patch(route('admin.orders.status', $order), ['status' => 'completed'])->assertStatus(403);
        $this->post(route('admin.products.stock', $this->product), ['quantity' => 5])->assertStatus(403);
    }

    /**
     * Test out-of-bounds, invalid inputs, and mass-assignment role injection are rejected.
     */
    public function test_out_of_bounds_and_invalid_inputs_are_rejected(): void
    {
        // 1. Registering with role=admin injection + short password
        $this->post('/daftar', [
            'name' => 'Hacker',
            'email' => 'shortpass@wikrama.test',
            'password' => '123',
            'password_confirmation' => '123',
            'role' => 'admin',
        ])->assertSessionHasErrors(['password']);

        $this->post('/daftar', [
            'name' => 'Normal User',
            'email' => 'roleinject@wikrama.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('shop.index'));

        $injectedUser = User::where('email', 'roleinject@wikrama.test')->firstOrFail();
        $this->assertSame('customer', $injectedUser->role);

        // 2. Checkout with invalid payment_method, pickup_method, and missing delivery address
        $injectedUser->update(['current_session_id' => null]);
        $this->actingAs($injectedUser);

        $this->post(route('checkout.process'), [
            'recipient_name' => 'Normal User',
            'recipient_phone' => '08123456789',
            'pickup_method' => 'drone',
            'payment_method' => 'gratis',
        ])->assertSessionHasErrors(['pickup_method', 'payment_method']);

        $this->post(route('checkout.process'), [
            'recipient_name' => 'Normal User',
            'recipient_phone' => '08123456789',
            'pickup_method' => 'delivery',
            'shipping_address' => '',
            'payment_method' => 'qris',
        ])->assertSessionHasErrors(['shipping_address']);

        // 3. Admin storeProduct with negative price/stock & disallowed .php file
        $this->actingAs($this->admin);

        $this->post(route('admin.products.store'), [
            'category_id' => $this->product->category_id,
            'name' => 'Produk Invalid',
            'price' => -5000,
            'stock' => -10,
            'image_file' => UploadedFile::fake()->create('exploit.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors(['price', 'stock', 'image_file']);
    }

    /**
     * Test login rate limiter blocks on the 6th attempt within 1 minute.
     */
    public function test_login_rate_limiter_blocks_excessive_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'brute@wikrama.test',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors(['email']);
        }

        // 6th attempt must be blocked by throttle:login
        $blocked = $this->post('/login', [
            'email' => 'brute@wikrama.test',
            'password' => 'wrong-password',
        ]);
        $blocked->assertSessionHas('error');

        $this->assertDatabaseHas('security_audit_logs', [
            'event_type' => 'brute_force_blocked',
        ]);
    }

    private function createUniformProduct(int $stock = 10): Product
    {
        return Product::create([
            'category_id' => $this->product->category_id,
            'name' => 'Batik Resmi SMK Wikrama Bogor (Lengan Panjang)',
            'slug' => 'batik-resmi-smk-wikrama-bogor-lengan-panjang',
            'description' => 'Seragam batik sekolah',
            'price' => 145000,
            'stock' => $stock,
            'is_active' => true,
        ]);
    }
}
