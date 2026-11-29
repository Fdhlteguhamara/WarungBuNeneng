<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\OwnerFundTransaction;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Laporan',
            'email' => 'admin-report@test.com',
            'password' => 'secret',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->cashier = User::create([
            'name' => 'Kasir Laporan',
            'email' => 'cashier-report@test.com',
            'password' => 'secret',
            'role' => 'cashier',
            'is_active' => true,
        ]);
    }

    private function createProduct(
        string $name,
        float $stock,
        float $minimum,
        float $averageCost
    ): Product {
        $category = Category::firstOrCreate(
            ['name' => 'Sembako'],
            ['is_active' => true]
        );

        $unit = Unit::firstOrCreate(
            ['code' => 'pcs'],
            ['name' => 'Buah']
        );

        return Product::create([
            'sku' => 'RPT-' . uniqid(),
            'name' => $name,
            'category_id' => $category->id,
            'base_unit_id' => $unit->id,
            'stock_qty_base' => $stock,
            'min_stock_base' => $minimum,
            'average_cost_base' => $averageCost,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_open_report_page(): void
    {
        $this->actingAs($this->admin)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Laporan Usaha')
            ->assertSee('Omzet Penjualan');
    }

    public function test_cashier_cannot_open_admin_report(): void
    {
        $this->actingAs($this->cashier)
            ->get(route('reports.index'))
            ->assertForbidden();
    }

    public function test_report_calculates_revenue_cash_cogs_profit_expense_and_receivable(): void
    {
        $product = $this->createProduct('Mi Instan', 10, 5, 2500);

        $sale = Sale::create([
            'sale_number' => 'PJ-RPT-001',
            'sale_date' => '2026-11-29',
            'status' => 'completed',
            'total_amount' => 9000,
            'paid_amount' => 4000,
            'notes' => null,
        ]);

        $sale->customerPayments()->create([
            'payment_date' => '2026-11-29',
            'amount' => 4000,
            'notes' => 'Pembayaran awal',
        ]);

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'sale',
            'quantity_base' => -3,
            'unit_cost' => 2500,
            'reference_type' => 'sale',
            'reference_id' => $sale->id,
            'notes' => 'Penjualan PJ-RPT-001',
        ]);

        $expenseCategory = ExpenseCategory::create([
            'name' => 'Listrik',
            'is_active' => true,
        ]);

        Expense::create([
            'expense_category_id' => $expenseCategory->id,
            'created_by' => $this->admin->id,
            'description' => 'Tagihan listrik',
            'amount' => 1000,
            'expense_date' => '2026-11-29',
            'payment_method' => 'cash',
        ]);

        OwnerFundTransaction::create([
            'type' => 'capital_in',
            'amount' => 500000,
            'occurred_at' => '2026-11-29',
            'note' => 'Modal',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('reports.index', [
                'period' => 'custom',
                'date_from' => '2026-11-29',
                'date_to' => '2026-11-29',
            ]));

        $response->assertOk();
        $response->assertSee('Rp 9.000');
        $response->assertSee('Rp 4.000');
        $response->assertSee('Rp 7.500');
        $response->assertSee('Rp 1.500');
        $response->assertSee('Rp 500');
        $response->assertSee('Rp 5.000');
    }

    public function test_report_shows_low_stock_and_outstanding_receivable(): void
    {
        $this->createProduct('Beras Rendah', 2, 5, 12000);

        Sale::create([
            'sale_number' => 'PJ-RPT-002',
            'sale_date' => now()->toDateString(),
            'status' => 'completed',
            'total_amount' => 15000,
            'paid_amount' => 5000,
            'notes' => null,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('reports.index', ['period' => 'today']));

        $response->assertOk();
        $response->assertSee('Beras Rendah');
        $response->assertSee('PJ-RPT-002');
        $response->assertSee('Rp 10.000');
    }

    public function test_report_supports_custom_date_range(): void
    {
        $product = $this->createProduct('Sabun', 20, 5, 3000);

        $sale = Sale::create([
            'sale_number' => 'PJ-RPT-003',
            'sale_date' => '2026-11-20',
            'status' => 'completed',
            'total_amount' => 6000,
            'paid_amount' => 6000,
            'notes' => null,
        ]);

        $sale->customerPayments()->create([
            'payment_date' => '2026-11-20',
            'amount' => 6000,
        ]);

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'sale',
            'quantity_base' => -2,
            'unit_cost' => 3000,
            'reference_type' => 'sale',
            'reference_id' => $sale->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('reports.index', [
                'period' => 'custom',
                'date_from' => '2026-11-15',
                'date_to' => '2026-11-25',
            ]));

        $response->assertOk();
        $response->assertSee('Rp 6.000');
        $response->assertSee('Rp 6.000');
    }
}
