<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Unit;
use App\Models\Purchase;
use App\Services\PurchaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_purchase_draft(): void
    {
        $purchase = app(PurchaseService::class)->createDraft(
            'PB-TEST-001',
            '2026-10-21',
            'Pembelian stok warung'
        );

        $this->assertInstanceOf(Purchase::class, $purchase);
        $this->assertSame('PB-TEST-001', $purchase->purchase_number);
        $this->assertSame('draft', $purchase->status);
        $this->assertEquals(0, $purchase->total_amount);
        $this->assertDatabaseHas('purchases', [
            'id' => $purchase->id,
            'purchase_number' => 'PB-TEST-001',
            'status' => 'draft',
        ]);
    }

    public function test_it_rejects_an_empty_purchase_number(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        app(PurchaseService::class)->createDraft(
            '   ',
            '2026-10-21'
        );
    }
    
    public function test_it_adds_an_item_and_updates_purchase_total(): void
    {
        $unit = Unit::create([
            'code' => 'bungkus',
            'name' => 'Bungkus',
        ]);

        $product = Product::create([
            'sku' => 'MIE-ADD-TEST',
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
            'conversion_to_base' => 40,
            'purchase_price' => 100000,
            'sale_price' => 120000,
            'is_purchase_unit' => true,
            'is_sale_unit' => false,
        ]);

        $purchase = app(PurchaseService::class)->createDraft(
            'PB-ADD-001',
            '2026-10-21'
        );

        $item = app(PurchaseService::class)->addItem(
            $purchase->id,
            $productUnit->id,
            '2'
        );

        $purchase->refresh();

        $this->assertEquals(80, $item->quantity_base);
        $this->assertEquals(200000, $item->subtotal);
        $this->assertEquals(200000, $purchase->total_amount);

        // Menambahkan detail pembelian belum boleh mengubah stok.
        $this->assertEquals(0, $product->fresh()->stock_qty_base);
    }

    public function test_it_rejects_zero_item_quantity(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $product = Product::create([
            'sku' => 'PCS-ADD-TEST',
            'name' => 'Barang Test',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 0,
            'min_stock_base' => 0,
            'average_cost_base' => 0,
            'is_active' => true,
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'conversion_to_base' => 1,
            'purchase_price' => 5000,
            'sale_price' => 6000,
            'is_purchase_unit' => true,
            'is_sale_unit' => true,
        ]);

        $purchase = app(PurchaseService::class)->createDraft(
            'PB-ADD-002',
            '2026-10-21'
        );

        $this->expectException(\InvalidArgumentException::class);

        app(PurchaseService::class)->addItem(
            $purchase->id,
            $productUnit->id,
            '0'
        );
    }


    public function test_it_rejects_negative_item_cost(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $product = Product::create([
            'sku' => 'COST-TEST',
            'name' => 'Barang Harga Test',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 0,
            'min_stock_base' => 0,
            'average_cost_base' => 0,
            'is_active' => true,
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'conversion_to_base' => 1,
            'purchase_price' => 5000,
            'sale_price' => 6000,
            'is_purchase_unit' => true,
            'is_sale_unit' => true,
        ]);

        $purchase = app(PurchaseService::class)->createDraft(
            'PB-COST-001',
            '2026-10-21'
        );

        $this->expectException(\InvalidArgumentException::class);

        app(PurchaseService::class)->addItem(
            $purchase->id,
            $productUnit->id,
            '1',
            '-500'
        );
    }

    public function test_it_receives_purchase_and_updates_stock(): void
    {
        $unit = Unit::create([
            'code' => 'dus',
            'name' => 'Dus',
        ]);

        $product = Product::create([
            'sku' => 'RECEIVE-TEST',
            'name' => 'Mi Instan Penerimaan Test',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 80,
            'min_stock_base' => 10,
            'average_cost_base' => 2500,
            'is_active' => true,
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'conversion_to_base' => 40,
            'purchase_price' => 112000,
            'sale_price' => 120000,
            'is_purchase_unit' => true,
            'is_sale_unit' => false,
        ]);

        $service = app(PurchaseService::class);

        $purchase = $service->createDraft(
            'PB-RECEIVE-001',
            '2026-10-21'
        );

        $service->addItem(
            $purchase->id,
            $productUnit->id,
            '1'
        );

        $received = $service->receivePurchase($purchase->id);

        $product->refresh();

        $this->assertSame('received', $received->status);
        $this->assertEquals(120, $product->stock_qty_base);
        $this->assertEquals(2600, $product->average_cost_base);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'purchase',
            'reference_type' => 'purchase',
            'reference_id' => $purchase->id,
        ]);
    }

    public function test_it_rejects_receiving_the_same_purchase_twice(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $product = Product::create([
            'sku' => 'DUPLICATE-RECEIVE-TEST',
            'name' => 'Barang Uji Penerimaan Ulang',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 0,
            'min_stock_base' => 0,
            'average_cost_base' => 0,
            'is_active' => true,
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'conversion_to_base' => 1,
            'purchase_price' => 5000,
            'sale_price' => 6000,
            'is_purchase_unit' => true,
            'is_sale_unit' => true,
        ]);

        $service = app(PurchaseService::class);

        $purchase = $service->createDraft(
            'PB-RECEIVE-002',
            '2026-10-21'
        );

        $service->addItem(
            $purchase->id,
            $productUnit->id,
            '2'
        );

        $service->receivePurchase($purchase->id);

        $this->expectException(\InvalidArgumentException::class);

        $service->receivePurchase($purchase->id);
    }
    
    public function test_it_rejects_adding_item_to_received_purchase(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $product = Product::create([
            'sku' => 'RECEIVED-ITEM-TEST',
            'name' => 'Barang Uji Pembelian Diterima',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 0,
            'min_stock_base' => 0,
            'average_cost_base' => 0,
            'is_active' => true,
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'conversion_to_base' => 1,
            'purchase_price' => 5000,
            'sale_price' => 6000,
            'is_purchase_unit' => true,
            'is_sale_unit' => true,
        ]);

        $service = app(PurchaseService::class);

        $purchase = $service->createDraft(
            'PB-RECEIVED-ITEM-001',
            '2026-10-21'
        );

        $service->addItem(
            $purchase->id,
            $productUnit->id,
            '2'
        );

        $service->receivePurchase($purchase->id);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Detail hanya bisa ditambahkan ke pembelian draft.'
        );

        $service->addItem(
            $purchase->id,
            $productUnit->id,
            '1'
        );
    }
}
