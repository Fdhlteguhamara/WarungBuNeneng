<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = \App\Models\User::create([
            'name' => 'Admin Tes',
            'email' => 'admin@test.com',
            'password' => 'secret',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);
    }

    private function createProduct(string $sku, string $name): Product
    {
        $unit = Unit::create([
            'code' => 'pcs-' . strtolower($sku),
            'name' => 'Buah'. $sku,
        ]);

        $category = Category::create([
            'name' => 'Kategori ' . $sku,
        ]);

        return Product::create([
            'sku' => $sku,
            'name' => $name,
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 0,
            'min_stock_base' => 0,
            'average_cost_base' => 0,
            'is_active' => true,
        ]);
    }

    private function createMovement(
        Product $product,
        string $type,
        string $createdAt
    ): StockMovement {
        $movement = StockMovement::create([
            'product_id' => $product->id,
            'type' => $type,
            'quantity_base' => 10,
            'unit_cost' => 2500,
            'reference_type' => $type,
            'reference_id' => null,
            'notes' => 'Catatan ' . $product->name,
        ]);

        // Mengatur waktu secara eksplisit untuk pengujian filter tanggal.
        StockMovement::whereKey($movement->id)->update([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        return $movement;
    }

    public function test_stock_movement_page_is_displayed(): void
    {
        $product = $this->createProduct('STOCK-001', 'Produk Tes');
        $this->createMovement($product, 'purchase', '2026-10-27 10:00:00');

        $response = $this->get(route('stock_movements.index'));

        $response->assertOk();
        $response->assertSee('Riwayat Pergerakan Stok');
        $response->assertSee('Produk Tes');
        $response->assertSee('Pembelian');
    }

    public function test_stock_movement_can_be_filtered_by_product(): void
    {
        $productA = $this->createProduct('STOCK-002', 'Produk Alpha');
        $productB = $this->createProduct('STOCK-003', 'Produk Beta');

        $this->createMovement($productA, 'purchase', '2026-10-27 10:00:00');
        $this->createMovement($productB, 'purchase', '2026-10-27 11:00:00');

        $response = $this->get(route('stock_movements.index', [
            'product_id' => $productA->id,
        ]));

        $response->assertOk();
        $response->assertSee('Catatan Produk Alpha');
        $response->assertDontSee('Catatan Produk Beta');
    }

    public function test_stock_movement_can_be_filtered_by_type(): void
    {
	$purchaseProduct = $this->createProduct(
	    'STOCK-004', 
        'Produk Pembelian'
	);

        $saleProduct = $this->createProduct(
	   'STOCK-007',
	   'Produk Penjualan'
	);

        $this->createMovement(
	    $purchaseProduct,
	    'purchase',
	    '2026-10-27 10:00:00'
	);

        $this->createMovement(
	    $saleProduct,
	    'sale',
   	    '2026-10-27 11:00:00'
	);

        $response = $this->get(route('stock_movements.index', [
            'type' => 'purchase',
        ]));

        $response->assertOk();
        $response->assertSee('Catatan Produk Pembelian');
        $response->assertDontSee('Catatan Produk Penjualan');
    }

    public function test_stock_movement_can_be_filtered_by_date_range(): void
    {
        $oldProduct = $this->createProduct(
            'STOCK-005',
            'Produk Sebelum Tanggal'
        );

        $newProduct = $this->createProduct(
            'STOCK-008',
            'Produk Dalam Rentang'
        );

        $this->createMovement(
            $oldProduct, 
            'purchase', 
            '2026-10-26 10:00:00'
        );

        $this->createMovement(
            $newProduct,
            'sale', 
            '2026-10-28 10:00:00');

        $response = $this->get(route('stock_movements.index', [
            'date_from' => '2026-10-27',
        ]));

        $response->assertOk();
        $response->assertSee('Catatan Produk Dalam Rentang');
        $response->assertDontSee('Catatan Produk Sebelum Tanggal');
    }

    public function test_stock_movement_filters_are_preserved_in_pagination(): void
    {
        $product = $this->createProduct('STOCK-006', 'Produk Halaman');

        for ($i = 1; $i <= 11; $i++) {
            $this->createMovement(
                $product,
                'purchase',
                sprintf('2026-10-%02d 10:00:00', $i)
            );
        }

        $response = $this->get(route('stock_movements.index', [
            'product_id' => $product->id,
            'type' => 'purchase',
            'date_from' => '2026-10-01',
            'page' => 2,
        ]));

        $response->assertOk();
        $response->assertSee('product_id=' . $product->id, false);
        $response->assertSee('type=purchase', false);
        $response->assertSee('date_from=2026-10-01', false);
    }
}
