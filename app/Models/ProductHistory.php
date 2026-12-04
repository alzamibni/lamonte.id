<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductHistory extends Model
{
    protected $fillable = [
        'product_id', 'edited_by', 'action', 'sku', 'product_name', 'changes',
    ];

    protected function casts(): array
    {
        return ['changes' => 'array'];
    }

    public function formatChangeValue(mixed $value): string
    {
        if (is_array($value)) {
            return count($value) . ' foto';
        }

        return $value === null || $value === '' ? '—' : (string) $value;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}
