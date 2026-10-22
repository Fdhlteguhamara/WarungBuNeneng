<?php

namespace Tests\Feature;

use App\Models\ProductUnit;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_draft_sale(): void
    {
        $sale = app(SaleService::class)->createDraft(
            'PJ-20261022-001',
            '2026-10-22',
            'Penjualan percobaan pertama'
        );

        $this->assertInstanceOf(Sale::class, $sale);
        $this->assertSame('PJ-20261022-001', $sale->sale_number);
        $this->assertSame('draft', $sale->status);
        $this->assertEquals(0, $sale->total_amount);
        $this->assertEquals(0, $sale->paid_amount);
        $this->assertDatabaseHas('sales', [
            'sale_number' => 'PJ-20261022-001',
            'status' => 'draft',
        ]);
    }

    public function test_it_rejects_an_empty_sale_number(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Nomor penjualan wajib diisi.'
        );

        app(SaleService::class)->createDraft(
            '   ',
            '2026-10-22'
        );
    }
    
    public function test_it_adds_item_and_updates_sale_total(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
            'is_active' => true,
        ]);

        $product = Product::create([
            'sku' => 'MIE-001',
            'name' => 'Mi Instan',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 100,
            'min_stock_base' => 10,
            'average_cost_base' => 2500,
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

        $sale = app(SaleService::class)->createDraft(
            'PJ-20261022-002',
            '2026-10-22'
        );

        $updatedSale = app(SaleService::class)->addItem(
            $sale->id,
            $productUnit->id,
            '3'
        );

        $this->assertCount(1, $updatedSale->items);
        $this->assertEquals(3, $updatedSale->items[0]->quantity);
        $this->assertEquals(3000, $updatedSale->items[0]->unit_price);
        $this->assertEquals(9000, $updatedSale->total_amount);
        $this->assertEquals(3, $updatedSale->items[0]->quantity_base);
    }

    public function test_it_rejects_zero_sale_quantity(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
            'is_active' => true,
        ]);

        $product = Product::create([
            'sku' => 'MIE-002',
            'name' => 'Mi Instan Tes',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 100,
            'min_stock_base' => 10,
            'average_cost_base' => 2500,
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

        $sale = app(SaleService::class)->createDraft(
            'PJ-20261022-003',
            '2026-10-22'
        );

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Jumlah penjualan harus lebih dari nol.'
        );

        app(SaleService::class)->addItem(
            $sale->id,
            $productUnit->id,
            '0'
        );
    }
    
    public function test_it_completes_sale_and_reduces_stock(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
            'is_active' => true,
        ]);

        $product = Product::create([
            'sku' => 'MIE-003',
            'name' => 'Mi Instan Tes',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 10,
            'min_stock_base' => 2,
            'average_cost_base' => 2500,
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

        $service = app(SaleService::class);

        $sale = $service->createDraft(
            'PJ-20261022-004',
            '2026-10-22'
        );

        $service->addItem($sale->id, $productUnit->id, '3');

        $completedSale = $service->completeSale(
            $sale->id,
            '9000'
        );

        $this->assertSame('completed', $completedSale->status);
        $this->assertEquals(9000, $completedSale->paid_amount);

        $this->assertEquals(
            7,
            $product->fresh()->stock_qty_base
        );

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'sale',
            'quantity_base' => -3,
            'reference_type' => 'sale',
            'reference_id' => $sale->id,
        ]);
    }

    public function test_it_rolls_back_sale_when_stock_is_insufficient(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
            'is_active' => true,
        ]);

        $product = Product::create([
            'sku' => 'MIE-004',
            'name' => 'Mi Instan Stok Terbatas',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 2,
            'min_stock_base' => 1,
            'average_cost_base' => 2500,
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

        $service = app(SaleService::class);

        $sale = $service->createDraft(
            'PJ-20261022-005',
            '2026-10-22'
        );

        $service->addItem($sale->id, $productUnit->id, '3');

        try {
            $service->completeSale($sale->id, '9000');
            $this->fail('Penjualan dengan stok tidak cukup seharusnya ditolak.');
        } catch (\InvalidArgumentException $exception) {
            $this->assertSame(
                'Stok Mi Instan Stok Terbatas tidak mencukupi.',
                $exception->getMessage()
            );
        }

        $this->assertEquals(
            2,
            $product->fresh()->stock_qty_base
        );

        $this->assertSame('draft', $sale->fresh()->status);

        $this->assertDatabaseMissing('stock_movements', [
            'product_id' => $product->id,
            'type' => 'sale',
            'reference_type' => 'sale',
            'reference_id' => $sale->id,
        ]);
    }
    
    public function test_it_rejects_completing_a_sale_twice(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
            'is_active' => true,
        ]);

        $product = Product::create([
            'sku' => 'MIE-005',
            'name' => 'Mi Instan Tes',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 10,
            'min_stock_base' => 2,
            'average_cost_base' => 2500,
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

        $service = app(SaleService::class);

        $sale = $service->createDraft(
            'PJ-20261022-006',
            '2026-10-22'
        );

        $service->addItem($sale->id, $productUnit->id, '2');
        $service->completeSale($sale->id, '6000');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Penjualan hanya bisa diselesaikan dari status draft.'
        );

        $service->completeSale($sale->id, '6000');
    }

    public function test_it_rejects_a_unit_not_enabled_for_sales(): void
    {
        $unit = Unit::create([
            'code' => 'dus',
            'name' => 'Dus',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
            'is_active' => true,
        ]);

        $product = Product::create([
            'sku' => 'MIE-006',
            'name' => 'Mi Instan Tes',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 10,
            'min_stock_base' => 2,
            'average_cost_base' => 2500,
            'is_active' => true,
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $unit->id,
            'conversion_to_base' => 1,
            'purchase_price' => 2500,
            'sale_price' => 3000,
            'is_purchase_unit' => true,
            'is_sale_unit' => false,
        ]);

        $sale = app(SaleService::class)->createDraft(
            'PJ-20261022-007',
            '2026-10-22'
        );

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Satuan produk ini tidak diizinkan untuk penjualan.'
        );

        app(SaleService::class)->addItem(
            $sale->id,
            $productUnit->id,
            '1'
        );
    }
    
    public function test_it_records_initial_payment_when_completing_sale(): void
    {
        $unit = Unit::create([
            'code' => 'pcs',
            'name' => 'Buah',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
            'is_active' => true,
        ]);

        $product = Product::create([
            'sku' => 'MIE-008',
            'name' => 'Mi Instan Pembayaran',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 10,
            'min_stock_base' => 2,
            'average_cost_base' => 2500,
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

        $service = app(SaleService::class);

        $sale = $service->createDraft(
            'PJ-20261022-008',
            '2026-10-22'
        );

        $service->addItem($sale->id, $productUnit->id, '3');

        $completedSale = $service->completeSale(
            $sale->id,
            '4000'
        );

        $this->assertEquals(4000, $completedSale->paid_amount);

        $this->assertDatabaseHas('customer_payments', [
            'sale_id' => $sale->id,
            'payment_date' => '2026-10-22 00:00:00',
            'amount' => 4000,
        ]);

        $this->assertEquals(
            4000,
            (float) $completedSale->customerPayments()->sum('amount')
        );
    }
    
    public function test_it_records_installment_and_updates_paid_amount(): void
    {
        $sale = Sale::create([
            'sale_number' => 'PJ-CICIL-001',
            'sale_date' => '2026-10-22',
            'status' => 'completed',
            'total_amount' => 90000,
            'paid_amount' => 40000,
        ]);

        $updatedSale = app(SaleService::class)->recordPayment(
            $sale->id,
            '20000',
            '2026-10-23',
            'Cicilan pertama'
        );

        $this->assertEquals(60000, $updatedSale->paid_amount);

        $this->assertDatabaseHas('customer_payments', [
            'sale_id' => $sale->id,
            'amount' => 20000,
            'notes' => 'Cicilan pertama',
        ]);

        $this->assertEquals(
            20000,
            (float) $updatedSale->customerPayments()->sum('amount')
        );
    }

    public function test_it_rejects_payment_exceeding_remaining_debt(): void
    {
        $sale = Sale::create([
            'sale_number' => 'PJ-CICIL-002',
            'sale_date' => '2026-10-22',
            'status' => 'completed',
            'total_amount' => 90000,
            'paid_amount' => 70000,
        ]);

        try {
            app(SaleService::class)->recordPayment(
                $sale->id,
                '20001'
            );

            $this->fail(
                'Pembayaran yang melebihi sisa utang seharusnya ditolak.'
            );
        } catch (\InvalidArgumentException $exception) {
            $this->assertSame(
                'Pembayaran tidak boleh melebihi sisa utang.',
                $exception->getMessage()
            );
        }

        $this->assertEquals(70000, $sale->fresh()->paid_amount);

        $this->assertDatabaseMissing('customer_payments', [
            'sale_id' => $sale->id,
            'amount' => 20001,
        ]);
    }
}
