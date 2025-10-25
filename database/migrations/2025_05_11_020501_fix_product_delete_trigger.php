<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop existing delete triggers if they exist
        DB::unprepared('DROP TRIGGER IF EXISTS product_after_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS product_before_delete');
        
        // Create new BEFORE DELETE trigger
        DB::unprepared('
            CREATE TRIGGER product_before_delete
            BEFORE DELETE ON products
            FOR EACH ROW
            BEGIN
                INSERT INTO product_logs (product_id, action, product_name, product_category, product_price, product_quantity, changed_by, created_at, updated_at)
                VALUES (OLD.id, "DELETE", OLD.name, OLD.category, OLD.price, OLD.quantity, NULL, NOW(), NOW());
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to do anything, because this will be handled by the original migration's down method
    }
};
