<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'category',
        'price',
        'price_3',
        'price_6',
        'price_12',
        'size',
        'stock',
        'description',
        'image',
        'status',
    ];

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ProductHistory::class);
    }

    public function createdHistory(): HasOne
    {
        return $this->hasOne(ProductHistory::class)
            ->where('action', 'Dibuat')
            ->with('editor');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }
}
