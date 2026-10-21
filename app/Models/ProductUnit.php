<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductUnit extends Model
{
    protected $fillable = [
        'product_id',
        'unit_id',
        'conversion_to_base',
        'purchase_price',
        'sale_price',
        'is_purchase_unit',
        'is_sale_unit',
    ];

    public function casts(): array
    {
        return [
            'conversion_to_base' => 'decimal:3',
            'purchase_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'is_purchase_unit' => 'boolean',
            'is_sale_unit' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
