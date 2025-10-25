<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LowStock extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'low_stock';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'product_id',
        'threshold_quantity',
        'notification_sent',
        'last_notification_at',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'notification_sent' => 'boolean',
        'last_notification_at' => 'datetime',
    ];
    
    /**
     * Get the product associated with the low stock entry.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    /**
     * Scope to get all products that are below their minimum stock level
     */
    public function scopeBelowStockLevel($query)
    {
        return $query->whereHas('product', function($q) {
            $q->whereRaw('products.quantity < low_stock.threshold_quantity');
        });
    }
    
    /**
     * Get the stock level (alias for threshold_quantity)
     */
    public function getStockLevelAttribute()
    {
        return $this->threshold_quantity;
    }
    
    /**
     * Set the stock level (alias for threshold_quantity)
     */
    public function setStockLevelAttribute($value)
    {
        $this->attributes['threshold_quantity'] = $value;
    }
} 