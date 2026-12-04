<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'created_by',
        'sku',
        'product_name',
        'previous_stock',
        'new_stock',
        'change',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'previous_stock' => 'integer',
            'new_stock' => 'integer',
            'change' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
