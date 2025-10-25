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
        // Create product_logs table to store trigger logs
        if (!Schema::hasTable('product_logs')) {
            Schema::create('product_logs', function (Blueprint $table) {
            $table->id();
                $table->unsignedBigInteger('product_id');
                $table->string('action'); // UPDATE or DELETE
                $table->string('product_name');
                $table->string('product_category')->nullable();
                $table->decimal('product_price', 10, 2)->nullable();
                $table->integer('product_quantity')->nullable();
                $table->string('changed_by')->nullable();
            $table->timestamps();
        });
        }

        // Drop existing triggers to avoid conflicts with other migrations
        DB::unprepared('DROP TRIGGER IF EXISTS product_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS product_before_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS product_after_delete');

        // Create UPDATE trigger
        DB::unprepared('
            CREATE TRIGGER product_after_update
            AFTER UPDATE ON products
            FOR EACH ROW
            BEGIN
                INSERT INTO product_logs (product_id, action, product_name, product_category, product_price, product_quantity, changed_by, created_at, updated_at)
                VALUES (OLD.id, "UPDATE", NEW.name, NEW.category, NEW.price, NEW.quantity, NULL, NOW(), NOW());
            END
        ');

        // Create DELETE trigger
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
        // Drop triggers
        DB::unprepared('DROP TRIGGER IF EXISTS product_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS product_before_delete');
        
        // Drop the log table
        Schema::dropIfExists('product_logs');
    }
};
