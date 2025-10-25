<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if price column doesn't exist before adding it
        if (!Schema::hasColumn('orders', 'price')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('price', 10, 2)->after('quantity');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Check if price column exists before dropping it
        if (Schema::hasColumn('orders', 'price')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('price');
            });
        }
    }
};