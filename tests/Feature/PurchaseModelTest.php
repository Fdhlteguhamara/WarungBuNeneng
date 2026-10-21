<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_purchase_can_have_multiple_items(): void
    {
        $unit = Unit::create([
            'code' => 'bungkus',
            'name' => 'Bungkus',
        ]);

        $product = Product::create([
            'sku' => 'MIE-PURCHASE-TEST',
            'name' => 'Mi Instan Test',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 0,
            'min_stock_base' => 10,
            'average_cost_base' => 0,
            'is_active' => true,
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'conversion_to_base' => 1,
            'purchase_price' => 2500,
            'sale_price' => 3000,
            'is_purchase_unit' => true,
            'is_sale_unit' => true,
        ]);

        $purchase = Purchase::create([
            'purchase_number' => 'PB-TEST-001',
            'purchase_date' => '2026-10-21',
            'status' => 'draft',
            'total_amount' => 5000,
            'notes' => 'Pengujian relasi pembelian',
        ]);

        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id' => $product->id,
            'product_unit_id' => $productUnit->id,
            'conversion_to_base' => 1,
            'quantity' => 1,
            'unit_cost' => 2500,
            'quantity_base' => 1,
            'subtotal' => 2500,
        ]);

        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id' => $product->id,
            'product_unit_id' => $productUnit->id,
            'conversion_to_base' => 1,
            'quantity' => 1,
            'unit_cost' => 2500,
            'quantity_base' => 1,
            'subtotal' => 2500,
        ]);

        $this->assertCount(2, $purchase->items);

        $this->assertEquals(
            'PB-TEST-001',
            $purchase->items->first()->purchase->purchase_number
        );

        $this->assertEquals(
            'Mi Instan Test',
            $purchase->items->first()->product->name
        );
    }
}
