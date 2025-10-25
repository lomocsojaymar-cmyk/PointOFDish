<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateCompletedOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('completed_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_method');
            $table->decimal('received_amount', 10, 2);
            $table->decimal('change_amount', 10, 2);
            $table->timestamps();
        });

        // Create trigger to update order status
        DB::unprepared('
            CREATE TRIGGER after_completed_order_insert
            AFTER INSERT ON completed_orders
            FOR EACH ROW
            BEGIN
                UPDATE orders
                SET status = "completed"
                WHERE product_id = NEW.product_id
                AND quantity = NEW.quantity
                AND status = "pending"
                ORDER BY created_at DESC
                LIMIT 1;
            END
        ');
    }

    public function down()
    {
        // Drop trigger first
        DB::unprepared('DROP TRIGGER IF EXISTS after_completed_order_insert');
        
        Schema::dropIfExists('completed_orders');
    }
}