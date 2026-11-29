<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Pengeluaran',
            'email' => 'admin-expense@test.com',
            'password' => 'secret',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->cashier = User::create([
            'name' => 'Kasir Pengeluaran',
            'email' => 'cashier-expense@test.com',
            'password' => 'secret',
            'role' => 'cashier',
            'is_active' => true,
        ]);
    }

    private function createCategory(string $name = 'Listrik'): ExpenseCategory
    {
        return ExpenseCategory::create([
            'name' => $name,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_open_expense_pages(): void
    {
        $this->createCategory();

        $this->actingAs($this->admin)
            ->get(route('expenses.index'))
            ->assertOk()
            ->assertSee('Pengeluaran Operasional');

        $this->actingAs($this->admin)
            ->get(route('expenses.create'))
            ->assertOk()
            ->assertSee('Tambah Pengeluaran Operasional');
    }

    public function test_cashier_cannot_access_expenses(): void
    {
        $this->actingAs($this->cashier)
            ->get(route('expenses.index'))
            ->assertForbidden();

        $this->actingAs($this->cashier)
            ->get(route('expenses.create'))
            ->assertForbidden();
    }

    public function test_admin_can_store_expense(): void
    {
        $category = $this->createCategory();

        $response = $this->actingAs($this->admin)->post(route('expenses.store'), [
            'expense_category_id' => $category->id,
            'description' => 'Bayar listrik toko',
            'amount' => 275000,
            'expense_date' => '2026-11-29',
            'payment_method' => 'bank',
        ]);

        $response->assertRedirect(route('expenses.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('expenses', [
            'expense_category_id' => $category->id,
            'created_by' => $this->admin->id,
            'description' => 'Bayar listrik toko',
            'amount' => 275000,
            'payment_method' => 'bank',
        ]);

        $expense = Expense::firstOrFail();
        $this->assertSame('2026-11-29', $expense->expense_date->format('Y-m-d'));
    }

    public function test_expense_store_validates_required_and_positive_fields(): void
    {
        $this->actingAs($this->admin)
            ->post(route('expenses.store'), [
                'expense_category_id' => 999,
                'description' => '',
                'amount' => 0,
                'expense_date' => '',
                'payment_method' => 'invalid',
            ])
            ->assertSessionHasErrors([
                'expense_category_id',
                'description',
                'amount',
                'expense_date',
                'payment_method',
            ]);
    }

    public function test_expense_index_can_filter_by_category_and_date_range(): void
    {
        $listrik = $this->createCategory('Listrik');
        $air = $this->createCategory('Air');

        $this->actingAs($this->admin)->post(route('expenses.store'), [
            'expense_category_id' => $listrik->id,
            'description' => 'Tagihan November',
            'amount' => 300000,
            'expense_date' => '2026-11-20',
            'payment_method' => 'cash',
        ]);

        $this->actingAs($this->admin)->post(route('expenses.store'), [
            'expense_category_id' => $air->id,
            'description' => 'Tagihan Air',
            'amount' => 75000,
            'expense_date' => '2026-11-10',
            'payment_method' => 'cash',
        ]);

        $response = $this->actingAs($this->admin)->get(route('expenses.index', [
            'category_id' => $listrik->id,
            'date_from' => '2026-11-15',
            'date_to' => '2026-11-25',
        ]));

        $response->assertOk();
        $response->assertSee('Tagihan November');
        $response->assertDontSee('Tagihan Air');
        $response->assertSee('Rp 300.000');
    }
}
