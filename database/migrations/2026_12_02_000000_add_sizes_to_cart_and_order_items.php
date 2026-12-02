<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('cart_items', 'size')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->string('size', 10)->default('')->after('product_id');
            });
        }

        if (! Schema::hasIndex('cart_items', 'cart_items_user_product_size_unique')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->unique(['user_id', 'product_id', 'size'], 'cart_items_user_product_size_unique');
            });
        }

        if (Schema::hasIndex('cart_items', 'cart_items_user_id_product_id_unique')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->dropUnique('cart_items_user_id_product_id_unique');
            });
        }

        if (! Schema::hasColumn('order_items', 'size')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->string('size', 10)->nullable()->after('product_name');
            });
        }
    }

    public function down(): void
    {
        $cartContainsSizes = Schema::hasColumn('cart_items', 'size')
            && DB::table('cart_items')->where('size', '!=', '')->exists();
        $ordersContainSizes = Schema::hasColumn('order_items', 'size')
            && DB::table('order_items')->whereNotNull('size')->exists();

        if ($cartContainsSizes || $ordersContainSizes) {
            throw new \RuntimeException('Ukuran sudah digunakan di keranjang atau pesanan. Hapus data ukuran tersebut sebelum rollback.');
        }

        if (Schema::hasColumn('order_items', 'size')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->dropColumn('size');
            });
        }

        if (Schema::hasIndex('cart_items', 'cart_items_user_product_size_unique')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->dropUnique('cart_items_user_product_size_unique');
            });
        }

        if (Schema::hasColumn('cart_items', 'size')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->dropColumn('size');
            });
        }

        if (! Schema::hasIndex('cart_items', 'cart_items_user_id_product_id_unique')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->unique(['user_id', 'product_id']);
            });
        }
    }
};
