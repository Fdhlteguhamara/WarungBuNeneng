<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::create([
            'name' => 'Admin Tes',
            'email' => 'admin-product@test.com',
            'password' => 'secret',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);
    }

    private function createCategory(string $name): Category
    {
        return Category::create([
            'name' => $name,
            'is_active' => true,
        ]);
    }

    private function createUnit(string $code, string $name): Unit
    {
        return Unit::create([
            'code' => $code,
            'name' => $name,
        ]);
    }

    public function test_product_index_page_can_be_rendered(): void
    {
        $category = $this->createCategory('Sembako');
        $unit = $this->createUnit('bks', 'Bungkus');

        $product = Product::create([
            'sku' => 'TEST-001',
            'name' => 'Kopi Kapal Api',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 10,
            'min_stock_base' => 5,
            'average_cost_base' => 1500,
            'is_active' => true,
        ]);

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSee('Kopi Kapal Api');
        $response->assertSee('TEST-001');
    }

    public function test_product_index_can_be_filtered_by_search_category_and_low_stock(): void
    {
        $cat1 = $this->createCategory('Minuman');
        $cat2 = $this->createCategory('Makanan');
        $unit = $this->createUnit('pcs', 'Pieces');

        Product::create([
            'sku' => 'MIN-01',
            'name' => 'Teh Botol Sosro',
            'category_id' => $cat1->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 2,
            'min_stock_base' => 5, // low stock!
            'average_cost_base' => 3000,
            'is_active' => true,
        ]);

        Product::create([
            'sku' => 'MAK-01',
            'name' => 'Biskuit Roma',
            'category_id' => $cat2->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 20,
            'min_stock_base' => 5, // normal stock
            'average_cost_base' => 6000,
            'is_active' => true,
        ]);

        // Filter search
        $responseSearch = $this->get(route('products.index', ['search' => 'Teh']));
        $responseSearch->assertSee('Teh Botol Sosro');
        $responseSearch->assertDontSee('Biskuit Roma');

        // Filter category
        $responseCat = $this->get(route('products.index', ['category_id' => $cat2->id]));
        $responseCat->assertSee('Biskuit Roma');
        $responseCat->assertDontSee('Teh Botol Sosro');

        // Filter low stock
        $responseLow = $this->get(route('products.index', ['low_stock' => '1']));
        $responseLow->assertSee('Teh Botol Sosro');
        $responseLow->assertDontSee('Biskuit Roma');
    }

    public function test_product_create_page_can_be_rendered(): void
    {
        $this->createCategory('Makanan');
        $this->createUnit('kg', 'Kilogram');

        $response = $this->get(route('products.create'));

        $response->assertOk();
        $response->assertSee('Tambah Produk Baru');
    }

    public function test_can_store_new_product_and_automatically_creates_base_product_unit(): void
    {
        $category = $this->createCategory('Sembako');
        $unit = $this->createUnit('bks', 'Bungkus');

        $payload = [
            'sku' => 'IND-001',
            'name' => 'Indomie Goreng',
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'min_stock_base' => 10,
            'purchase_price' => 2800,
            'sale_price' => 3500,
        ];

        $response = $this->post(route('products.store'), $payload);

        $product = Product::where('sku', 'IND-001')->first();
        $this->assertNotNull($product);
        $this->assertEquals('Indomie Goreng', $product->name);
        $this->assertEquals(10, (float)$product->min_stock_base);
        $this->assertTrue($product->is_active);

        // Verifikasi ProductUnit untuk base unit otomatis terbuat
        $baseProductUnit = ProductUnit::where('product_id', $product->id)
            ->where('unit_id', $unit->id)
            ->first();

        $this->assertNotNull($baseProductUnit);
        $this->assertEquals(1.000, (float)$baseProductUnit->conversion_to_base);
        $this->assertEquals(2800, (float)$baseProductUnit->purchase_price);
        $this->assertEquals(3500, (float)$baseProductUnit->sale_price);
        $this->assertTrue($baseProductUnit->is_purchase_unit);
        $this->assertTrue($baseProductUnit->is_sale_unit);

        $response->assertRedirect(route('products.show', $product));
    }

    public function test_auto_generates_sku_when_left_empty(): void
    {
        $unit = $this->createUnit('pcs', 'Pieces');

        $payload = [
            'sku' => '',
            'name' => 'Sabun Mandi',
            'base_unit_id' => $unit->id,
            'min_stock_base' => 5,
        ];

        $response = $this->post(route('products.store'), $payload);

        $product = Product::where('name', 'Sabun Mandi')->first();
        $this->assertNotNull($product);
        $this->assertStringStartsWith('PRD-', $product->sku);
        $response->assertRedirect(route('products.show', $product));
    }

    public function test_product_validation_errors(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => '',
            'base_unit_id' => 9999, // tidak ada
        ]);

        $response->assertSessionHasErrors(['name', 'base_unit_id']);
    }

    public function test_product_show_and_edit_pages_can_be_rendered(): void
    {
        $unit = $this->createUnit('btl', 'Botol');
        $product = Product::create([
            'sku' => 'BTL-01',
            'name' => 'Kecap Manis',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 15,
            'min_stock_base' => 5,
            'average_cost_base' => 8000,
            'is_active' => true,
        ]);

        $showResponse = $this->get(route('products.show', $product));
        $showResponse->assertOk();
        $showResponse->assertSee('Kecap Manis');

        $editResponse = $this->get(route('products.edit', $product));
        $editResponse->assertOk();
        $editResponse->assertSee('Edit Informasi Produk');
    }

    public function test_can_update_product_information(): void
    {
        $unit = $this->createUnit('btl', 'Botol');
        $product = Product::create([
            'sku' => 'BTL-01',
            'name' => 'Kecap Manis Lama',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 15,
            'min_stock_base' => 5,
            'average_cost_base' => 8000,
            'is_active' => true,
        ]);

        $response = $this->put(route('products.update', $product), [
            'sku' => 'BTL-01-REV',
            'name' => 'Kecap Manis Bango 550ml',
            'min_stock_base' => 8,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('products.show', $product));

        $product->refresh();
        $this->assertEquals('BTL-01-REV', $product->sku);
        $this->assertEquals('Kecap Manis Bango 550ml', $product->name);
        $this->assertEquals(8, (float)$product->min_stock_base);
    }

    public function test_can_toggle_product_status(): void
    {
        $unit = $this->createUnit('pcs', 'Pieces');
        $product = Product::create([
            'sku' => 'TOGGLE-01',
            'name' => 'Produk Toggle',
            'base_unit_id' => $unit->id,
            'stock_qty_base' => 0,
            'min_stock_base' => 0,
            'average_cost_base' => 0,
            'is_active' => true,
        ]);

        $this->patch(route('products.toggle_status', $product));
        $this->assertFalse($product->fresh()->is_active);

        $this->patch(route('products.toggle_status', $product));
        $this->assertTrue($product->fresh()->is_active);
    }

    public function test_can_add_and_update_additional_unit_conversion(): void
    {
        $baseUnit = $this->createUnit('bks', 'Bungkus');
        $dusUnit = $this->createUnit('dus', 'Kardus');

        $product = Product::create([
            'sku' => 'MIE-01',
            'name' => 'Mie Sedap Goreng',
            'base_unit_id' => $baseUnit->id,
            'stock_qty_base' => 0,
            'min_stock_base' => 0,
            'average_cost_base' => 0,
            'is_active' => true,
        ]);

        // Tambah unit dus (1 dus = 40 bungkus)
        $storeResponse = $this->post(route('products.units.store', $product), [
            'unit_id' => $dusUnit->id,
            'conversion_to_base' => 40,
            'purchase_price' => 110000,
            'sale_price' => 125000,
            'is_purchase_unit' => '1',
            'is_sale_unit' => '1',
        ]);

        $storeResponse->assertRedirect(route('products.show', $product));

        $productUnit = ProductUnit::where('product_id', $product->id)
            ->where('unit_id', $dusUnit->id)
            ->first();

        $this->assertNotNull($productUnit);
        $this->assertEquals(40, (float)$productUnit->conversion_to_base);
        $this->assertEquals(110000, (float)$productUnit->purchase_price);
        $this->assertEquals(125000, (float)$productUnit->sale_price);

        // Update harga dus
        $updateResponse = $this->put(route('products.units.update', [$product, $productUnit]), [
            'conversion_to_base' => 40,
            'purchase_price' => 112000,
            'sale_price' => 128000,
            'is_purchase_unit' => '1',
            'is_sale_unit' => '1',
        ]);

        $updateResponse->assertRedirect(route('products.show', $product));
        $productUnit->refresh();
        $this->assertEquals(112000, (float)$productUnit->purchase_price);
        $this->assertEquals(128000, (float)$productUnit->sale_price);

        // Hapus unit dus
        $deleteResponse = $this->delete(route('products.units.destroy', [$product, $productUnit]));
        $deleteResponse->assertRedirect(route('products.show', $product));
        $this->assertNull(ProductUnit::find($productUnit->id));
    }
}
