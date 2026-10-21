<?php

namespace App\Services;

use App\Models\Purchase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PurchaseService
{
    public function createDraft(
        string $purchaseNumber,
        string $purchaseDate,
        ?string $notes = null
    ): Purchase {
        if (trim($purchaseNumber) === '') {
            throw new InvalidArgumentException(
                'Nomor pembelian wajib diisi.'
            );
        }

        return DB::transaction(function () use (
            $purchaseNumber,
            $purchaseDate,
            $notes
        ) {
            return Purchase::create([
                'purchase_number' => $purchaseNumber,
                'purchase_date' => $purchaseDate,
                'status' => 'draft',
                'total_amount' => 0,
                'notes' => $notes,
            ]);
        });
    }
}
