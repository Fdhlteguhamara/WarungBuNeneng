<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    protected $fillable = [
        'purchase_id',
        'product_id',
        'product_unit_id',
        'conversion_to_base',
        'quantity',
        'unit_cost',
        'quantity_base',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'conversion_to_base' => 'decimal:3',
            'quantity' => 'decimal:3',
            'unit_cost' => 'decimal:2',
            'quantity_base' => 'decimal:3',
            'subtotal' => 'decimal:2',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productUnit(): BelongsTo
    {
        return $this->belongsTo(ProductUnit::class);
    }
}
