<?php

namespace App\Http\Controllers;

use App\Services\PurchaseService;
use App\Models\ProductUnit;
use App\Models\Purchase;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PurchaseController extends Controller
{
    public function index(): View
    {
        $purchases = Purchase::query()
            ->with('items')
            ->latest('purchase_date')
            ->latest('id')
            ->paginate(10);

        return view('purchases.index', compact('purchases'));
    }

    public function create(): View
    {
        return view('purchases.create');
    }

    public function store(
        Request $request,
        PurchaseService $purchaseService
    ): RedirectResponse {
        $validated = $request->validate([
            'purchase_number' => ['required', 'string', 'max:50', 'unique:purchases,purchase_number'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $purchaseService->createDraft(
            $validated['purchase_number'],
            $validated['purchase_date'],
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('purchases.index')
            ->with('success', 'Pembelian berhasil disimpan sebagai draft.');
    }

    
    public function show(int $purchase): View
    {
        $purchase = \App\Models\Purchase::query()
            ->with(['items.product', 'items.productUnit.unit'])
            ->findOrFail($purchase);

        return view('purchases.show', compact('purchase'));
    }
    
    public function createItem(int $purchase): View
    {
        $purchase = \App\Models\Purchase::query()->findOrFail($purchase);

        abort_unless($purchase->status === 'draft', 403, 'Pembelian ini tidak lagi dapat diubah.');

        $productUnits = ProductUnit::query()
            ->with(['product', 'unit'])
            ->where('is_purchase_unit', true)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('product_id')
            ->orderBy('unit_id')
            ->get();

        return view('purchases.items-create', compact('purchase', 'productUnits'));
    }
    
    public function storeItem(
        Request $request,
        int $purchase,
        PurchaseService $purchaseService
    ): RedirectResponse {
        $validated = $request->validate([
            'product_unit_id' => ['required', 'integer', 'exists:product_units,id'],
            'quantity' => ['required', 'numeric', 'gt:0', 'decimal:0,3'],
            'unit_cost' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
        ]);

        $purchaseService->addItem(
            $purchase,
            (int) $validated['product_unit_id'],
            (string) $validated['quantity'],
            isset($validated['unit_cost']) && $validated['unit_cost'] !== ''
                ? (string) $validated['unit_cost']
                : null
        );

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', 'Barang berhasil ditambahkan ke pembelian.');
    }
    
    public function receive(
        int $purchase,
        PurchaseService $purchaseService
    ): RedirectResponse {
        $purchaseService->receivePurchase($purchase);

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', 'Pembelian berhasil diterima dan stok telah diperbarui.');
    }
}
