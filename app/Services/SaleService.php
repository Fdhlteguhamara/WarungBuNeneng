<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\ProductUnit;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SaleService
{
    public function createDraft(
        string $saleNumber,
        string $saleDate,
        ?string $notes = null
    ): Sale {
        if (trim($saleNumber) === '') {
            throw new InvalidArgumentException(
                'Nomor penjualan wajib diisi.'
            );
        }

        return DB::transaction(function () use (
            $saleNumber,
            $saleDate,
            $notes
        ) {
            return Sale::create([
                'sale_number' => $saleNumber,
                'sale_date' => $saleDate,
                'status' => 'draft',
                'total_amount' => 0,
                'paid_amount' => 0,
                'notes' => $notes,
            ]);
        });
    }

    public function addItem(
        int $saleId,
        int $productUnitId,
        string $quantity,
        ?string $unitPrice = null
    ): Sale {
        return DB::transaction(function () use (
            $saleId,
            $productUnitId,
            $quantity,
            $unitPrice
        ) {
            $sale = Sale::query()
                ->lockForUpdate()
                ->findOrFail($saleId);

            if ($sale->status !== 'draft') {
                throw new InvalidArgumentException(
                    'Detail hanya bisa ditambahkan ke penjualan draft.'
                );
            }

            if (! is_numeric($quantity) || (float) $quantity <= 0) {
                throw new InvalidArgumentException(
                    'Jumlah penjualan harus lebih dari nol.'
                );
            }

            $productUnit = ProductUnit::query()
                ->lockForUpdate()
                ->findOrFail($productUnitId);

            if (! $productUnit->is_sale_unit) {
                throw new InvalidArgumentException(
                    'Satuan produk ini tidak diizinkan untuk penjualan.'
                );
            }

            $conversion = (float) $productUnit->conversion_to_base;

            if ($conversion <= 0) {
                throw new InvalidArgumentException(
                    'Faktor konversi satuan harus lebih dari nol.'
                );
            }

            if ($unitPrice === null) {
                $price = (float) $productUnit->sale_price;
            } else {
                if (! is_numeric($unitPrice) || (float) $unitPrice < 0) {
                    throw new InvalidArgumentException(
                        'Harga jual tidak boleh negatif.'
                    );
                }

                $price = (float) $unitPrice;
            }

            $quantityValue = (float) $quantity;
            $quantityBase = round(
                $quantityValue * $conversion,
                3
            );
            $subtotal = round($quantityValue * $price, 2);

            if ($quantityBase <= 0) {
                throw new InvalidArgumentException(
                    'Jumlah dalam satuan dasar harus lebih dari nol.'
                );
            }

            $sale->items()->create([
                'product_id' => $productUnit->product_id,
                'product_unit_id' => $productUnit->id,
                'conversion_to_base' => $conversion,
                'quantity' => $quantityValue,
                'unit_price' => $price,
                'quantity_base' => $quantityBase,
                'subtotal' => $subtotal,
            ]);

            $sale->total_amount = round(
                (float) $sale->items()->sum('subtotal'),
                2
            );

            $sale->save();

            return $sale->fresh('items');
        });
    }
    
    public function completeSale(
        int $saleId,
        string $paidAmount
    ): Sale {
        return DB::transaction(function () use (
            $saleId,
            $paidAmount
        ) {
            $sale = Sale::query()
                ->lockForUpdate()
                ->findOrFail($saleId);

            if ($sale->status !== 'draft') {
                throw new InvalidArgumentException(
                    'Penjualan hanya bisa diselesaikan dari status draft.'
                );
            }

            if (! is_numeric($paidAmount) || (float) $paidAmount < 0) {
                throw new InvalidArgumentException(
                    'Jumlah pembayaran tidak boleh negatif.'
                );
            }

            $items = $sale->items()
                ->orderBy('id')
                ->get();

            if ($items->isEmpty()) {
                throw new InvalidArgumentException(
                    'Penjualan tidak bisa diselesaikan tanpa detail barang.'
                );
            }

            $total = (float) $sale->total_amount;
            $paid = round((float) $paidAmount, 2);

            if ($paid > $total) {
                throw new InvalidArgumentException(
                    'Pembayaran tidak boleh melebihi total penjualan.'
                );
            }

            foreach ($items as $item) {
                $product = Product::query()
                    ->lockForUpdate()
                    ->findOrFail($item->product_id);

                $quantityBase = (float) $item->quantity_base;
                $stock = (float) $product->stock_qty_base;

                if ($quantityBase <= 0) {
                    throw new InvalidArgumentException(
                        'Jumlah barang dalam satuan dasar harus lebih dari nol.'
                    );
                }

                if ($stock < $quantityBase) {
                    throw new InvalidArgumentException(
                        "Stok {$product->name} tidak mencukupi."
                    );
                }

                $product->stock_qty_base = round(
                    $stock - $quantityBase,
                    3
                );

                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'sale',
                    'quantity_base' => -$quantityBase,
                    'unit_cost' => $product->average_cost_base,
                    'reference_type' => 'sale',
                    'reference_id' => $sale->id,
                    'notes' => 'Penjualan ' . $sale->sale_number,
                ]);
            }

            $sale->paid_amount = $paid;
            $sale->status = 'completed';
            $sale->save();

            if ($paid > 0) {
                $sale->customerPayments()->create([
                    'payment_date' => $sale->sale_date->toDateString(),
                    'amount' => $paid,
                    'notes' => 'Pembayaran awal penjualan '
                        . $sale->sale_number,
                ]);
            }

            return $sale->fresh(['items', 'customerPayments']);
        });
    }
    
    public function recordPayment(
        int $saleId,
        string $amount,
        ?string $paymentDate = null,
        ?string $notes = null
    ): Sale {
        return DB::transaction(function () use (
            $saleId,
            $amount,
            $paymentDate,
            $notes
        ) {
            $sale = Sale::query()
                ->lockForUpdate()
                ->findOrFail($saleId);

            if ($sale->status !== 'completed') {
                throw new InvalidArgumentException(
                    'Pembayaran hanya bisa dicatat untuk penjualan yang sudah selesai.'
                );
            }

            if (! is_numeric($amount) || (float) $amount <= 0) {
                throw new InvalidArgumentException(
                    'Jumlah pembayaran harus lebih dari nol.'
                );
            }

            $paymentAmount = round((float) $amount, 2);
            $total = round((float) $sale->total_amount, 2);
            $alreadyPaid = round((float) $sale->paid_amount, 2);
            $remaining = round($total - $alreadyPaid, 2);

            if ($paymentAmount > $remaining) {
                throw new InvalidArgumentException(
                    'Pembayaran tidak boleh melebihi sisa utang.'
                );
            }

            $sale->customerPayments()->create([
                'payment_date' => $paymentDate
                    ?? now()->toDateString(),
                'amount' => $paymentAmount,
                'notes' => $notes,
            ]);

            $sale->paid_amount = round(
                $alreadyPaid + $paymentAmount,
                2
            );
            $sale->save();

            return $sale->fresh(['items', 'customerPayments']);
        });
    }
}
