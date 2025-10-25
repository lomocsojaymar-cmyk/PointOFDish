<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerView extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customers_view';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'phone_number',
        'age',
        'created_at',
        'updated_at',
        'orders_count',
        'total_spent',
        'last_order_date'
    ];

    /**
     * Get the customer associated with the view.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id', 'id');
    }
} 