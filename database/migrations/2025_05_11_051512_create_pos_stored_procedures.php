<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\SoftDeletes;

return new class extends Migration
{
    /**
     * Run the migrations to create stored procedures for the POS system.
     */
    public function up(): void
    {
        // 1. Procedure to process a new order with inventory check
        DB::unprepared('
            DROP PROCEDURE IF EXISTS process_order;
            CREATE PROCEDURE process_order(
                IN p_product_id INT,
                IN p_quantity INT,
                IN p_customer_id INT,
                IN p_payment_method VARCHAR(50),
                OUT p_order_id INT,
                OUT p_status VARCHAR(50),
                OUT p_message VARCHAR(255)
            )
            BEGIN
                DECLARE v_price DECIMAL(10, 2);
                DECLARE v_available_quantity INT;
                DECLARE v_total_amount DECIMAL(10, 2);
                
                -- Start transaction
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    ROLLBACK;
                    SET p_status = "error";
                    SET p_message = "An error occurred during order processing";
                END;
                
                START TRANSACTION;
                
                -- Check if product exists and get price and available quantity
                SELECT price, quantity INTO v_price, v_available_quantity 
                FROM products 
                WHERE id = p_product_id AND deleted_at IS NULL;
                
                -- Check if product exists
                IF v_price IS NULL THEN
                    SET p_status = "error";
                    SET p_message = "Product not found or has been deleted";
                    ROLLBACK;
                -- Check if enough quantity is available
                ELSEIF v_available_quantity < p_quantity THEN
                    SET p_status = "error";
                    SET p_message = CONCAT("Not enough stock. Only ", v_available_quantity, " available");
                    ROLLBACK;
                ELSE
                    -- Calculate total amount
                    SET v_total_amount = v_price * p_quantity;
                    
                    -- Create order record
                    INSERT INTO orders (
                        product_id, quantity, price, total_amount, 
                        customer_id, status, payment_method, created_at, updated_at
                    ) VALUES (
                        p_product_id, p_quantity, v_price, v_total_amount, 
                        p_customer_id, "completed", p_payment_method, NOW(), NOW()
                    );
                    
                    SET p_order_id = LAST_INSERT_ID();
                    
                    -- Update product quantity
                    UPDATE products 
                    SET quantity = quantity - p_quantity, updated_at = NOW()
                    WHERE id = p_product_id;
                    
                    SET p_status = "success";
                    SET p_message = "Order processed successfully";
                    
                    COMMIT;
                END IF;
            END
        ');
        
        // 2. Procedure to get product availability with category
        DB::unprepared('
            DROP PROCEDURE IF EXISTS get_available_products;
            CREATE PROCEDURE get_available_products(
                IN p_category VARCHAR(50),
                IN p_min_quantity INT
            )
            BEGIN
                IF p_category = "all" OR p_category IS NULL THEN
                    SELECT 
                        id, name, category, price, quantity, image,
                        CASE 
                            WHEN quantity <= 5 THEN "low"
                            WHEN quantity <= 10 THEN "medium"
                            ELSE "high"
                        END as stock_status
                    FROM products
                    WHERE quantity >= p_min_quantity 
                      AND deleted_at IS NULL
                    ORDER BY category, name;
                ELSE
                    SELECT 
                        id, name, category, price, quantity, image,
                        CASE 
                            WHEN quantity <= 5 THEN "low"
                            WHEN quantity <= 10 THEN "medium"
                            ELSE "high"
                        END as stock_status
                    FROM products
                    WHERE category = p_category COLLATE utf8mb4_unicode_ci
                      AND quantity >= p_min_quantity
                      AND deleted_at IS NULL
                    ORDER BY name;
                END IF;
            END
        ');
        
        // 3. Procedure to get customer purchase history with total spent
        DB::unprepared('
            DROP PROCEDURE IF EXISTS get_customer_history;
            CREATE PROCEDURE get_customer_history(
                IN p_customer_id INT
            )
            BEGIN
                DECLARE v_customer_exists INT;
                
                -- Check if customer exists
                SELECT COUNT(*) INTO v_customer_exists FROM customers WHERE id = p_customer_id;
                
                IF v_customer_exists = 0 THEN
                    SELECT "Customer not found" as error;
                ELSE
                    -- Get customer order summary
                    SELECT 
                        c.id, c.name, c.phone_number,
                        COUNT(o.id) as total_orders,
                        COALESCE(SUM(o.total_amount), 0) as total_spent,
                        MAX(o.created_at) as last_order_date
                    FROM customers c
                    LEFT JOIN orders o ON c.id = o.customer_id
                    WHERE c.id = p_customer_id
                    GROUP BY c.id, c.name, c.phone_number;
                    
                    -- Get customer order details
                    SELECT 
                        o.id as order_id,
                        p.name as product_name,
                        o.quantity,
                        o.price,
                        o.total_amount,
                        o.payment_method,
                        o.created_at as order_date
                    FROM orders o
                    JOIN products p ON o.product_id = p.id
                    WHERE o.customer_id = p_customer_id
                    ORDER BY o.created_at DESC;
                    
                    -- Get most purchased products
                    SELECT 
                        p.name as product_name,
                        SUM(o.quantity) as total_quantity,
                        COUNT(o.id) as order_count,
                        SUM(o.total_amount) as total_spent
                    FROM orders o
                    JOIN products p ON o.product_id = p.id
                    WHERE o.customer_id = p_customer_id
                    GROUP BY p.name
                    ORDER BY total_quantity DESC
                    LIMIT 5;
                END IF;
            END
        ');
    }

    /**
     * Reverse the migrations to drop the stored procedures.
     */
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS process_order');
        DB::unprepared('DROP PROCEDURE IF EXISTS get_available_products');
        DB::unprepared('DROP PROCEDURE IF EXISTS get_customer_history');
    }
};
