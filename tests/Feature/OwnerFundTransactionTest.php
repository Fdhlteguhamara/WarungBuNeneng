<?php

namespace Tests\Feature;

use App\Models\OwnerFundTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerFundTransactionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Dana',
            'email' => 'admin-funds@test.com',
            'password' => 'secret',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->cashier = User::create([
            'name' => 'Kasir Dana',
            'email' => 'cashier-funds@test.com',
            'password' => 'secret',
            'role' => 'cashier',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_open_owner_fund_pages(): void
    {
        $this->actingAs($this->admin)
            ->get(route('owner_fund_transactions.index'))
            ->assertOk()
            ->assertSee('Transaksi Dana Pemilik');

        $this->actingAs($this->admin)
            ->get(route('owner_fund_transactions.create'))
            ->assertOk()
            ->assertSee('Catat Transaksi Dana Pemilik');
    }

    public function test_cashier_cannot_access_owner_fund_transactions(): void
    {
        $this->actingAs($this->cashier)
            ->get(route('owner_fund_transactions.index'))
            ->assertForbidden();

        $this->actingAs($this->cashier)
            ->get(route('owner_fund_transactions.create'))
            ->assertForbidden();
    }

    public function test_admin_can_record_capital_and_withdrawal(): void
    {
        $this->actingAs($this->admin)->post(route('owner_fund_transactions.store'), [
            'type' => 'capital_in',
            'amount' => 500000,
            'occurred_at' => '2026-11-20',
            'note' => 'Modal awal tambahan',
        ]);

        $this->actingAs($this->admin)->post(route('owner_fund_transactions.store'), [
            'type' => 'withdrawal',
            'amount' => 125000,
            'occurred_at' => '2026-11-29',
            'note' => 'Keperluan pribadi pemilik',
        ]);

        $this->assertDatabaseHas('owner_fund_transactions', [
            'type' => 'capital_in',
            'amount' => 500000,
            'created_by' => $this->admin->id,
        ]);

        $this->assertDatabaseHas('owner_fund_transactions', [
            'type' => 'withdrawal',
            'amount' => 125000,
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('owner_fund_transactions.index'));

        $response->assertOk();
        $response->assertSee('Rp 500.000');
        $response->assertSee('Rp 125.000');
        $response->assertSee('Rp 375.000');
    }

    public function test_owner_fund_store_validates_required_fields_and_type(): void
    {
        $this->actingAs($this->admin)
            ->post(route('owner_fund_transactions.store'), [
                'type' => 'invalid',
                'amount' => 0,
                'occurred_at' => '',
                'note' => str_repeat('A', 256),
            ])
            ->assertSessionHasErrors([
                'type',
                'amount',
                'occurred_at',
                'note',
            ]);
    }

    public function test_owner_fund_index_can_filter_by_type_and_date_range(): void
    {
        OwnerFundTransaction::create([
            'type' => 'capital_in',
            'amount' => 300000,
            'occurred_at' => '2026-11-20',
            'note' => 'Setoran November',
            'created_by' => $this->admin->id,
        ]);

        OwnerFundTransaction::create([
            'type' => 'withdrawal',
            'amount' => 50000,
            'occurred_at' => '2026-11-25',
            'note' => 'Ambilan Pemilik',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('owner_fund_transactions.index', [
                'type' => 'capital_in',
                'date_from' => '2026-11-15',
                'date_to' => '2026-11-22',
            ]));

        $response->assertOk();
        $response->assertSee('Setoran November');
        $response->assertDontSee('Ambilan Pemilik');
        $response->assertSee('Rp 300.000');
    }
}
