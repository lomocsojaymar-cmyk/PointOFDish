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
        // Check if the products table exists and has a category column
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'category')) {
            // Update existing products to use one of the new categories
            DB::table('products')
                ->whereNotIn('category', ['breakfast', 'lunch', 'dinner', 'appetizer'])
                ->update(['category' => 'appetizer']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this migration
    }
};