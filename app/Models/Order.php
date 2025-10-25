<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'price',
        'total_amount',
        'customer_id',
        'status',
        'payment_method'  // Added payment_method field
    ];

    /**
     * Create a new order and update product quantity
     * 
     * @param array $data 
     * @return Order 
     */
    public static function createOrder($data) 
    { 
        $product = Product::findOrFail($data['product_id']); 
        
        // Check if enough quantity is available 
        if ($product->quantity < $data['quantity']) { 
            throw new \Exception('Not enough product quantity available'); 
        } 
        
        // Calculate total amount 
        $totalAmount = $product->price * $data['quantity'];
        
        // Create the order
        $order = self::create([
            'product_id' => $data['product_id'],
            'quantity' => $data['quantity'],
            'price' => $product->price,
            'total_amount' => $totalAmount,
            'customer_id' => $data['customer_id'] ?? null,
            'status' => 'pending',
            'payment_method' => $data['payment_method'] ?? null
        ]);
        
        // Update product quantity
        $product->quantity -= $data['quantity'];
        $product->save();
        
        return $order;
    }
    
    /**
     * Get the product that belongs to the order
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    /**
     * Get the customer that belongs to the order
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}