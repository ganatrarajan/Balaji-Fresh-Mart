<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'customer_name',
        'phone',
        'address',
        'latitude',
        'longitude',
        'slot',
        'items',
        'subtotal',
        'delivery_fee',
        'total_amount',
        'payment_method',
        'status',
        'is_edited',
        'edit_history',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'float',
        'delivery_fee' => 'float',
        'total_amount' => 'float',
        'is_edited' => 'boolean',
        'edit_history' => 'array',
        'cancelled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
