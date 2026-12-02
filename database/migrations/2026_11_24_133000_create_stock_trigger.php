<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Implements database trigger to automatically reduce product stock upon order creation (order_items insert).
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            // SQLite trigger syntax
            DB::unprepared("
                CREATE TRIGGER IF NOT EXISTS trg_reduce_product_stock_after_order
                AFTER INSERT ON order_items
                FOR EACH ROW
                WHEN NEW.product_id IS NOT NULL
                BEGIN
                    UPDATE products
                    SET stock = stock - NEW.quantity
                    WHERE id = NEW.product_id;
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER IF NOT EXISTS trg_restore_product_stock_on_cancel
                AFTER DELETE ON order_items
                FOR EACH ROW
                WHEN OLD.product_id IS NOT NULL
                BEGIN
                    UPDATE products
                    SET stock = stock + OLD.quantity
                    WHERE id = OLD.product_id;
                END;
            ");
        } else {
            // MySQL / MariaDB trigger syntax
            DB::unprepared("DROP TRIGGER IF EXISTS trg_reduce_product_stock_after_order;");
            DB::unprepared("
                CREATE TRIGGER trg_reduce_product_stock_after_order
                AFTER INSERT ON order_items
                FOR EACH ROW
                BEGIN
                    IF NEW.product_id IS NOT NULL THEN
                        UPDATE products
                        SET stock = stock - NEW.quantity
                        WHERE id = NEW.product_id;
                    END IF;
                END;
            ");

            DB::unprepared("DROP TRIGGER IF EXISTS trg_restore_product_stock_on_cancel;");
            DB::unprepared("
                CREATE TRIGGER trg_restore_product_stock_on_cancel
                AFTER DELETE ON order_items
                FOR EACH ROW
                BEGIN
                    IF OLD.product_id IS NOT NULL THEN
                        UPDATE products
                        SET stock = stock + OLD.quantity
                        WHERE id = OLD.product_id;
                    END IF;
                END;
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS trg_reduce_product_stock_after_order;");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_restore_product_stock_on_cancel;");
    }
};
