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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone_number', 20);
            $table->integer('age')->nullable();
            $table->timestamps();
            
            // Add indexes for search operations
            $table->index('name');
            $table->index('phone_number');
        });

        // Check if orders table exists before adding foreign key
        if (Schema::hasTable('orders')) {
            // Add customer_id to orders table if it doesn't exist
            if (!Schema::hasColumn('orders', 'customer_id')) {
                Schema::table('orders', function (Blueprint $table) {
                    $table->foreignId('customer_id')->nullable()->after('status');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Check if orders table exists before removing foreign key
        if (Schema::hasTable('orders')) {
            // First remove the foreign key from orders
            if (Schema::hasColumn('orders', 'customer_id')) {
                Schema::table('orders', function (Blueprint $table) {
                    // Drop foreign key constraint if it exists
                    if (Schema::hasTable('customers')) {
                        $table->dropForeign(['customer_id']);
                    }
                    $table->dropColumn('customer_id');
                });
            }
        }
        
        Schema::dropIfExists('customers');
    }
};