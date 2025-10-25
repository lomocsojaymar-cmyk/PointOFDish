<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompletedOrder extends Model
{
    protected $fillable = [
        'product_id',
        'customer_id',
        'quantity',
        'price',
        'total_amount',
        'payment_method',
        'received_amount',
        'change_amount'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}