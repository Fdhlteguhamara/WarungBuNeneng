<?php

namespace Tests\Feature;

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
}
