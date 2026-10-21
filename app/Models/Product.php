<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'category_id',
        'base_unit_id',
        'stock_qty_base',
        'min_stock_base',
        'average_cost_base',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stock_qty_base' => 'decimal:3',
            'min_stock_base' => 'decimal:3',
            'average_cost_base' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
