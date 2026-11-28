<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'category_name',
        'unit',
        'unit_options',
        'price',
        'original_price',
        'discount',
        'icon',
        'image',
        'in_stock',
        'is_fresh_today',
    ];

    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'discount' => 'integer',
        'in_stock' => 'boolean',
        'is_fresh_today' => 'boolean',
        'unit_options' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'slug');
    }
}
