<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_receive_calculates_weighted_average_cost(): void
    {
        $unit = Unit::create([
            'code' => 'bungkus',
            'name' => 'Bungkus',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
        ]);

        $product = Product::create([
            'sku' => 'MIE-TEST',
            'name' => 'Mi Instan Test',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 80,
            'min_stock_base' => 10,
            'average_cost_base' => 2500,
            'is_active' => true,
        ]);

        $dus = Unit::create([
            'code' => 'dus',
            'name' => 'Dus',
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $dus->id,
            'conversion_to_base' => 40,
            'purchase_price' => 112000,
            'sale_price' => 120000,
            'is_purchase_unit' => true,
            'is_sale_unit' => false,
        ]);

        app(StockService::class)->receive(
            $productUnit->id,
            '1',
            'Pembelian untuk pengujian'
        );

        $product->refresh();

        $this->assertEquals(120.000, (float) $product->stock_qty_base);
        $this->assertEquals(2600.00, (float) $product->average_cost_base);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'purchase',
            'quantity_base' => 40,
            'unit_cost' => 2800,
        ]);
    }

    public function test_receive_rolls_back_when_transaction_fails(): void
    {
        $unit = Unit::create([
            'code' => 'bungkus',
            'name' => 'Bungkus',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
        ]);

        $product = Product::create([
            'sku' => 'MIE-ROLLBACK',
            'name' => 'Mi Instan Rollback',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 80,
            'min_stock_base' => 10,
            'average_cost_base' => 2500,
            'is_active' => true,
        ]);

        $dus = Unit::create([
            'code' => 'dus',
            'name' => 'Dus',
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $dus->id,
            'conversion_to_base' => 40,
            'purchase_price' => 112000,
            'sale_price' => 120000,
            'is_purchase_unit' => true,
            'is_sale_unit' => false,
        ]);

        try {
            \Illuminate\Support\Facades\DB::transaction(
                function () use ($productUnit) {
                    app(StockService::class)->receive(
                        $productUnit->id,
                        '1',
                        'Pengujian rollback'
                    );

                    throw new \RuntimeException(
                        'Rollback yang disengaja'
                    );
                }
            );
        } catch (\RuntimeException $e) {
            $this->assertSame(
                'Rollback yang disengaja',
                $e->getMessage()
            );
        }

        $product->refresh();

        $this->assertEquals(80.000, (float) $product->stock_qty_base);
        $this->assertEquals(2500.00, (float) $product->average_cost_base);

        $this->assertDatabaseMissing('stock_movements', [
            'product_id' => $product->id,
            'notes' => 'Pengujian rollback',
        ]);
    }

    public function test_receive_rejects_zero_quantity(): void
    {
        $unit = Unit::create([
            'code' => 'bungkus',
            'name' => 'Bungkus',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
        ]);

        $product = Product::create([
            'sku' => 'MIE-ZERO',
            'name' => 'Mi Instan Zero',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 80,
            'min_stock_base' => 10,
            'average_cost_base' => 2500,
            'is_active' => true,
        ]);

        $dus = Unit::create([
            'code' => 'dus',
            'name' => 'Dus',
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $dus->id,
            'conversion_to_base' => 40,
            'purchase_price' => 100000,
            'sale_price' => 120000,
            'is_purchase_unit' => true,
            'is_sale_unit' => false,
        ]);

        try {
            app(StockService::class)->receive(
                $productUnit->id,
                '0',
                'Pengujian jumlah nol'
            );

            $this->fail('Pembelian dengan jumlah nol seharusnya ditolak.');
        } catch (\InvalidArgumentException $e) {
            $this->assertSame(
                'Jumlah pembelian harus lebih besar dari nol.',
                $e->getMessage()
            );
        }

        $product->refresh();

        $this->assertEquals(80.000, (float) $product->stock_qty_base);

        $this->assertDatabaseMissing('stock_movements', [
            'product_id' => $product->id,
            'notes' => 'Pengujian jumlah nol',
        ]);
    }


    public function test_receive_rejects_negative_quantity(): void
    {
        $unit = Unit::create([
            'code' => 'bungkus',
            'name' => 'Bungkus',
        ]);

        $category = Category::create([
            'name' => 'Makanan',
        ]);

        $product = Product::create([
            'sku' => 'MIE-NEGATIVE',
            'name' => 'Mi Instan Negative',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 80,
            'min_stock_base' => 10,
            'average_cost_base' => 2500,
            'is_active' => true,
        ]);

        $dus = Unit::create([
            'code' => 'dus',
            'name' => 'Dus',
        ]);

        $productUnit = ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $dus->id,
            'conversion_to_base' => 40,
            'purchase_price' => 100000,
            'sale_price' => 120000,
            'is_purchase_unit' => true,
            'is_sale_unit' => false,
        ]);

        try {
            app(StockService::class)->receive(
                $productUnit->id,
                '-1',
                'Pengujian jumlah negatif'
            );

            $this->fail(
                'Pembelian dengan jumlah negatif seharusnya ditolak.'
            );
        } catch (\InvalidArgumentException $e) {
            $this->assertSame(
                'Jumlah pembelian harus lebih besar dari nol.',
                $e->getMessage()
            );
        }

        $product->refresh();

        $this->assertEquals(80.000, (float) $product->stock_qty_base);

        $this->assertDatabaseMissing('stock_movements', [
            'product_id' => $product->id,
            'notes' => 'Pengujian jumlah negatif',
        ]);
    }
}
