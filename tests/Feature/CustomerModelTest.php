<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_have_multiple_sales(): void
    {
        $customer = Customer::create([
            'name' => 'Pelanggan Tes',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        $sale1 = Sale::create([
            'sale_number' => 'PJ-TEST-001',
            'sale_date' => '2026-10-22',
            'status' => 'completed',
            'total_amount' => 30000,
            'paid_amount' => 10000,
        ]);

        $sale2 = Sale::create([
            'sale_number' => 'PJ-TEST-002',
            'sale_date' => '2026-10-22',
            'status' => 'completed',
            'total_amount' => 20000,
            'paid_amount' => 0,
        ]);

        $customer->sales()->save($sale1);
        $customer->sales()->save($sale2);

        $this->assertCount(2, $customer->sales);
        $this->assertEquals($customer->id, $sale1->fresh()->customer_id);
        $this->assertEquals($customer->id, $sale2->fresh()->customer_id);
    }

    public function test_sale_can_have_multiple_customer_payments(): void
    {
        $sale = Sale::create([
            'sale_number' => 'PJ-TEST-003',
            'sale_date' => '2026-10-22',
            'status' => 'completed',
            'total_amount' => 50000,
            'paid_amount' => 0,
        ]);

        $sale->customerPayments()->create([
            'payment_date' => '2026-10-22',
            'amount' => 10000,
            'notes' => 'Cicilan pertama',
        ]);

        $sale->customerPayments()->create([
            'payment_date' => '2026-10-23',
            'amount' => 15000,
            'notes' => 'Cicilan kedua',
        ]);

        $this->assertCount(2, $sale->customerPayments);
        $this->assertEquals(
            25000,
            (float) $sale->customerPayments()->sum('amount')
        );
    }
}