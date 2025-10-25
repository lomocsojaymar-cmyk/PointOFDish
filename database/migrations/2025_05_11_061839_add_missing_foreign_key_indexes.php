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
        Schema::table('orders', function (Blueprint $table) {
            // Add explicit foreign key index for product_id if it doesn't exist
            // We'll use a try-catch to handle the case where the index already exists
            try {
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            } catch (\Exception $e) {
                // Index probably already exists, log the error but continue
                error_log('Note: Could not add foreign key for product_id: ' . $e->getMessage());
            }
            
            // Add index for payment_method if the column exists
            if (Schema::hasColumn('orders', 'payment_method')) {
                try {
                    $table->index('payment_method');
                } catch (\Exception $e) {
                    // Index probably already exists, log the error but continue
                    error_log('Note: Could not add index for payment_method: ' . $e->getMessage());
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            try {
                // Try to drop the foreign key if we added it
                $table->dropForeign(['product_id']);
            } catch (\Exception $e) {
                // Foreign key probably doesn't exist, log the error but continue
                error_log('Note: Could not drop foreign key for product_id: ' . $e->getMessage());
            }
            
            if (Schema::hasColumn('orders', 'payment_method')) {
                try {
                    $table->dropIndex(['payment_method']);
                } catch (\Exception $e) {
                    // Index probably doesn't exist, log the error but continue
                    error_log('Note: Could not drop index for payment_method: ' . $e->getMessage());
                }
            }
        });
    }
};
