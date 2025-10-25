<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'image',
        'category',
        'price',
        'quantity'
    ];

    /**
     * Get the orders for the product.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    /**
     * Get the low stock settings for the product.
     */
    public function lowStock()
    {
        return $this->hasOne(LowStock::class);
    }
    
    /**
     * Check if the product is low on stock based on threshold.
     */
    public function isLowStock()
    {
        return $this->lowStock && $this->quantity < $this->lowStock->threshold_quantity;
    }
}