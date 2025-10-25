<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add indexes to improve query performance on frequently searched or filtered columns
     */
    public function up(): void
    {
        // Add indexes to products table for search and sorting
        Schema::table('products', function (Blueprint $table) {
            // Index for price ranges
            $table->index('price');
            
            // Index for inventory management (low stock reports)
            $table->index('quantity');
            
            // Compound index for category and price (useful for category+price filtering)
            $table->index(['category', 'price']);
        });

        // Add indexes to orders table for reporting and analytics
        Schema::table('orders', function (Blueprint $table) {
            // For revenue reports by date
            $table->index(['created_at', 'total_amount']);
            
            // These indexes have been manually removed in phpMyAdmin, so we'll comment them out
            // For product popularity reports
            // $table->index(['product_id', 'quantity']);
            
            // For customer order history filtering
            // if (Schema::hasColumn('orders', 'customer_id')) {
            //     $table->index(['customer_id', 'created_at']);
            // }
            
            // For payment method filtering if it exists
            // if (Schema::hasColumn('orders', 'payment_method')) {
            //     $table->index('payment_method');
            // }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes from products table
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['price']);
            $table->dropIndex(['quantity']);
            $table->dropIndex(['category', 'price']);
        });

        // Remove indexes from orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['created_at', 'total_amount']);
            
            // These indexes have been manually removed, so we'll comment out their removal
            // $table->dropIndex(['product_id', 'quantity']);
            
            // if (Schema::hasColumn('orders', 'customer_id')) {
            //     $table->dropIndex(['customer_id', 'created_at']);
            // }
            
            // if (Schema::hasColumn('orders', 'payment_method')) {
            //     $table->dropIndex(['payment_method']);
            // }
        });
    }
};
