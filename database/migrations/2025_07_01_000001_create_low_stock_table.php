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
        Schema::create('low_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('threshold_quantity')->default(10);
            $table->boolean('notification_sent')->default(false);
            $table->timestamp('last_notification_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Add unique constraint to prevent duplicate entries for a product
            $table->unique('product_id');
        });
        
        // Insert existing products into the low_stock table
        DB::statement('
            INSERT INTO low_stock (product_id, threshold_quantity, created_at, updated_at)
            SELECT id, 10, NOW(), NOW() FROM products
            ON DUPLICATE KEY UPDATE updated_at = NOW()
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('low_stock');
    }
}; 