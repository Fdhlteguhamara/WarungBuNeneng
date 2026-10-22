<?php

namespace App\Http\Controllers;

use App\Services\SaleService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use App\Models\ProductUnit;
use App\Models\Sale;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(): View
    {
        $sales = Sale::query()
            ->withCount('items')
            ->orderByDesc('sale_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $productUnits = ProductUnit::query()
            ->with(['product', 'unit'])
            ->where('is_sale_unit', true)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('product_id')
            ->get();

        return view('sales.create', compact('productUnits'));
    }
    
    public function store(
        Request $request,
        SaleService $saleService
    ): RedirectResponse {
        $validated = $request->validate([
            'sale_number' => [
                'required',
                'string',
                'max:50',
                'unique:sales,sale_number',
            ],
            'sale_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'sale_number.required' => 'Nomor penjualan wajib diisi.',
            'sale_number.unique' => 'Nomor penjualan sudah digunakan.',
            'sale_date.required' => 'Tanggal penjualan wajib diisi.',
            'sale_date.date' => 'Tanggal penjualan tidak valid.',
        ]);

        try {
            $sale = $saleService->createDraft(
                $validated['sale_number'],
                $validated['sale_date'],
                $validated['notes'] ?? null
            );
        } catch (\InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'sale_number' => $exception->getMessage(),
            ]);
        }

        return redirect()
            ->route('sales.index')
            ->with(
                'success',
                "Draft penjualan {$sale->sale_number} berhasil dibuat."
            );
    }

    public function show(Sale $sale): View
    {
        $sale->load([
            'items.product',
            'items.productUnit.unit',
            'customerPayments' => function ($query) {
                $query->orderByDesc('payment_date')
                    ->orderByDesc('id');
            },
            'customer',
        ]);

        $productUnits = ProductUnit::query()
            ->with(['product', 'unit'])
            ->where('is_sale_unit', true)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('product_id')
            ->get();

        return view('sales.show', compact('sale', 'productUnits'));
    }
    
    public function storeItem(
        Request $request,
        Sale $sale,
        SaleService $saleService
    ): RedirectResponse {
        $validated = $request->validate([
            'product_unit_id' => ['required', 'integer', 'exists:product_units,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
        ], [
            'product_unit_id.required' => 'Produk dan satuan wajib dipilih.',
            'product_unit_id.exists' => 'Produk atau satuan tidak ditemukan.',
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.gt' => 'Jumlah harus lebih dari nol.',
            'unit_price.numeric' => 'Harga jual harus berupa angka.',
            'unit_price.min' => 'Harga jual tidak boleh negatif.',
        ]);

        try {
            $saleService->addItem(
                $sale->id,
                (int) $validated['product_unit_id'],
                (string) $validated['quantity'],
                isset($validated['unit_price']) && $validated['unit_price'] !== ''
                    ? (string) $validated['unit_price']
                    : null
            );
        } catch (\InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => $exception->getMessage()]);
        }

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Barang berhasil ditambahkan ke penjualan.');
    }
    
    public function complete(
        Request $request,
        Sale $sale,
        SaleService $saleService
    ): RedirectResponse {
        $validated = $request->validate([
            'paid_amount' => ['required', 'numeric', 'min:0'],
        ], [
            'paid_amount.required' => 'Jumlah pembayaran wajib diisi.',
            'paid_amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'paid_amount.min' => 'Jumlah pembayaran tidak boleh negatif.',
        ]);

        try {
            $saleService->completeSale(
                $sale->id,
                (string) $validated['paid_amount']
            );
        } catch (\InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors(['paid_amount' => $exception->getMessage()]);
        }

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Penjualan berhasil diselesaikan.');
    }
    
    public function recordPayment(
        Request $request,
        Sale $sale,
        SaleService $saleService
    ): RedirectResponse {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'amount.required' => 'Jumlah cicilan wajib diisi.',
            'amount.numeric' => 'Jumlah cicilan harus berupa angka.',
            'amount.gt' => 'Jumlah cicilan harus lebih dari nol.',
            'payment_date.date' => 'Tanggal pembayaran tidak valid.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        try {
            $saleService->recordPayment(
                $sale->id,
                (string) $validated['amount'],
                $validated['payment_date'] ?? null,
                $validated['notes'] ?? null
            );
        } catch (\InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'amount' => $exception->getMessage(),
                ]);
        }

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Cicilan pelanggan berhasil dicatat.');
    }
}
