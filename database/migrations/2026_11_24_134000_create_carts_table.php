<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Implements `carts` table per docx specification and links `cart_items` to `cart_id`.
     */
    public function up(): void
    {
        // 1. Create carts table (cart_id INT PK, user_id INT FK)
        if (! Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table): void {
                $table->id('cart_id');
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();

                $table->unique('user_id');
            });
        }

        // 2. Add cart_id to cart_items if not present
        if (! Schema::hasColumn('cart_items', 'cart_id')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->foreignId('cart_id')->nullable()->after('id')->constrained('carts', 'cart_id')->cascadeOnDelete();
            });

            // Populate cart_id for existing records
            $existingUserIds = DB::table('cart_items')->distinct()->pluck('user_id');
            foreach ($existingUserIds as $userId) {
                $cartId = DB::table('carts')->insertGetId([
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('cart_items')->where('user_id', $userId)->update(['cart_id' => $cartId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('cart_items', 'cart_id')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->dropForeign(['cart_id']);
                $table->dropColumn('cart_id');
            });
        }

        Schema::dropIfExists('carts');
    }
};
