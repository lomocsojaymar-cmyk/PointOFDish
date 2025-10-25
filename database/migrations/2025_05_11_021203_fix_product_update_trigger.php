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
        // Drop the existing update trigger
        DB::unprepared('DROP TRIGGER IF EXISTS product_after_update');
        
        // Create a new updated version of the trigger
        DB::unprepared('
            CREATE TRIGGER product_after_update
            AFTER UPDATE ON products
            FOR EACH ROW
            BEGIN
                -- Check if this is a soft delete operation (deleted_at was set from NULL to a value)
                IF OLD.deleted_at IS NULL AND NEW.deleted_at IS NOT NULL THEN
                    -- Log it as a DELETE action
                    INSERT INTO product_logs (product_id, action, product_name, product_category, product_price, product_quantity, changed_by, created_at, updated_at)
                    VALUES (OLD.id, "DELETE", NEW.name, NEW.category, NEW.price, NEW.quantity, NULL, NOW(), NOW());
                ELSE
                    -- Regular update, log as UPDATE
                    INSERT INTO product_logs (product_id, action, product_name, product_category, product_price, product_quantity, changed_by, created_at, updated_at)
                    VALUES (OLD.id, "UPDATE", NEW.name, NEW.category, NEW.price, NEW.quantity, NULL, NOW(), NOW());
                END IF;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to recreate the original since it's handled by the main trigger migration
        DB::unprepared('DROP TRIGGER IF EXISTS product_after_update');
    }
};
