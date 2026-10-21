<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\ProductUnit;
use App\Models\PurchaseItem;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PurchaseService
{
    public function createDraft(
        string $purchaseNumber,
        string $purchaseDate,
        ?string $notes = null
    ): Purchase {
        if (trim($purchaseNumber) === '') {
            throw new InvalidArgumentException(
                'Nomor pembelian wajib diisi.'
            );
        }

        return DB::transaction(function () use (
            $purchaseNumber,
            $purchaseDate,
            $notes
        ) {
            return Purchase::create([
                'purchase_number' => $purchaseNumber,
                'purchase_date' => $purchaseDate,
                'status' => 'draft',
                'total_amount' => 0,
                'notes' => $notes,
            ]);
        });
    }
    
    public function addItem(
        int $purchaseId,
        int $productUnitId,
        string $quantity,
        ?string $unitCost = null
    ): PurchaseItem {
        return DB::transaction(function () use (
            $purchaseId,
            $productUnitId,
            $quantity,
            $unitCost
        ) {
            $purchase = Purchase::query()
                ->whereKey($purchaseId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($purchase->status !== 'draft') {
                throw new InvalidArgumentException(
                    'Detail hanya bisa ditambahkan ke pembelian draft.'
                );
            }

            if (! is_numeric($quantity) || (float) $quantity <= 0) {
                throw new InvalidArgumentException(
                    'Jumlah pembelian harus lebih besar dari nol.'
                );
            }

            $productUnit = ProductUnit::query()
                ->whereKey($productUnitId)
                ->firstOrFail();

            if (! $productUnit->is_purchase_unit) {
                throw new InvalidArgumentException(
                    'Satuan ini tidak boleh digunakan untuk pembelian.'
                );
            }

            $conversion = (float) $productUnit->conversion_to_base;

            if ($conversion <= 0) {
                throw new InvalidArgumentException(
                    'Konversi satuan harus lebih besar dari nol.'
                );
            }

            $cost = $unitCost === null
                ? (float) $productUnit->purchase_price
                : (float) $unitCost;

            if (! is_numeric($unitCost ?? $productUnit->purchase_price)
                || $cost < 0) {
                throw new InvalidArgumentException(
                    'Harga beli tidak boleh negatif.'
                );
            }

            $quantityBase = (float) $quantity * $conversion;
            $subtotal = (float) $quantity * $cost;

            $item = $purchase->items()->create([
                'product_id' => $productUnit->product_id,
                'product_unit_id' => $productUnit->id,
                'conversion_to_base' => $conversion,
                'quantity' => $quantity,
                'unit_cost' => $cost,
                'quantity_base' => $quantityBase,
                'subtotal' => $subtotal,
            ]);

            $purchase->total_amount = $purchase->items()->sum('subtotal');
            $purchase->save();

            return $item;
        });
    }

    public function receivePurchase(int $purchaseId): Purchase
    {
        return DB::transaction(function () use ($purchaseId) {
            $purchase = Purchase::query()
                ->whereKey($purchaseId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($purchase->status !== 'draft') {
                throw new InvalidArgumentException(
                    'Pembelian hanya bisa diterima satu kali dari status draft.'
                );
            }

            $items = $purchase->items()
                ->orderBy('id')
                ->get();

            if ($items->isEmpty()) {
                throw new InvalidArgumentException(
                    'Pembelian belum memiliki detail barang.'
                );
            }

            foreach ($items as $item) {
                if (
                    (float) $item->quantity <= 0
                    || (float) $item->conversion_to_base <= 0
                    || (float) $item->unit_cost < 0
                ) {
                    throw new InvalidArgumentException(
                        'Detail pembelian memiliki jumlah, konversi, atau harga yang tidak valid.'
                    );
                }

                $productUnit = \App\Models\ProductUnit::query()
                    ->whereKey($item->product_unit_id)
                    ->firstOrFail();

                if (
                    (int) $productUnit->product_id !== (int) $item->product_id
                    || ! $productUnit->is_purchase_unit
                ) {
                    throw new InvalidArgumentException(
                        'Satuan pembelian tidak valid untuk produk ini.'
                    );
                }

                $product = Product::query()
                    ->whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantityBase = (float) $item->quantity_base;
                $unitCostBase = (float) $item->unit_cost
                    / (float) $item->conversion_to_base;

                if ($quantityBase <= 0) {
                    throw new InvalidArgumentException(
                        'Jumlah dalam satuan dasar harus lebih besar dari nol.'
                    );
                }

                $oldStock = (float) $product->stock_qty_base;
                $oldAverageCost = (float) $product->average_cost_base;
                $newStock = $oldStock + $quantityBase;

                $newAverageCost = $newStock > 0
                    ? (
                        ($oldStock * $oldAverageCost)
                        + ($quantityBase * $unitCostBase)
                    ) / $newStock
                    : $unitCostBase;

                $product->stock_qty_base = $newStock;
                $product->average_cost_base = $newAverageCost;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'purchase',
                    'quantity_base' => $quantityBase,
                    'unit_cost' => $unitCostBase,
                    'reference_type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'notes' => 'Penerimaan ' . $purchase->purchase_number,
                ]);
            }

            $purchase->status = 'received';
            $purchase->save();

            return $purchase;
        });
    }
}
