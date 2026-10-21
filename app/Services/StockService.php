<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockService
{
    public function receive(
        int $productUnitId,
        string $quantity,
        ?string $notes = null
    ): StockMovement {
        return DB::transaction(function () use (
            $productUnitId,
            $quantity,
            $notes
        ) {
            $productUnit = ProductUnit::query()
                ->whereKey($productUnitId)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $productUnit->is_purchase_unit) {
                throw new InvalidArgumentException(
                    'Satuan ini tidak boleh digunakan untuk pembelian.'
                );
            }

            if (! is_numeric($quantity) || (float) $quantity <= 0) {
                throw new InvalidArgumentException(
                    'Jumlah pembelian harus lebih besar dari nol.'
                );
            }

            $product = Product::query()
                ->whereKey($productUnit->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $quantityBase = (float) $quantity
                * (float) $productUnit->conversion_to_base;

            $unitCostBase = (float) $productUnit->purchase_price
                / (float) $productUnit->conversion_to_base;

            $product->stock_qty_base =
                (float) $product->stock_qty_base + $quantityBase;

            $product->average_cost_base = $unitCostBase;
            $product->save();

            return StockMovement::create([
                'product_id' => $product->id,
                'type' => 'purchase',
                'quantity_base' => $quantityBase,
                'unit_cost' => $unitCostBase,
                'reference_type' => 'manual_purchase',
                'reference_id' => null,
                'notes' => $notes,
            ]);
        });
    }
}
