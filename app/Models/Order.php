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
    ];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'float',
        'delivery_fee' => 'float',
        'total_amount' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
