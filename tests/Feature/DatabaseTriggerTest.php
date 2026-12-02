<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseTriggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_trigger_decrements_stock_on_order_item_insert(): void
    {
        $category = Category::create([
            'name' => 'Kebutuhan Sekolah',
            'slug' => 'kebutuhan-sekolah',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Dasi Wikrama',
            'slug' => 'dasi-wikrama',
            'price' => 15000,
            'stock' => 50,
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@wikrama.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $user->id,
            'total_amount' => 45000,
            'pickup_method' => 'pickup_school',
            'recipient_name' => 'Siswa Test',
            'recipient_phone' => '08123456789',
            'status' => 'confirmed',
        ]);

        // Directly insert OrderItem into database (simulate order creation)
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 15000,
            'quantity' => 3,
            'subtotal' => 45000,
        ]);

        // Stock was 50, trigger MUST automatically reduce it by 3 -> 47
        $freshProduct = Product::find($product->id);
        $this->assertEquals(47, $freshProduct->stock, 'Product stock was not decremented by the database trigger.');

        // Delete order item, trigger MUST automatically restore stock -> 50
        OrderItem::where('order_id', $order->id)->delete();
        $restoredProduct = Product::find($product->id);
        $this->assertEquals(50, $restoredProduct->stock, 'Product stock was not restored by the cancel trigger.');
    }
}
