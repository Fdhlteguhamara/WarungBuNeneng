<?php

namespace App\Http\Controllers;

use App\Models\OwnerFundTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerFundTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:capital_in,withdrawal'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $transactions = OwnerFundTransaction::query()
            ->with('creator')
            ->when($validated['type'] ?? null, fn ($query, $type) =>
                $query->where('type', $type))
            ->when($validated['date_from'] ?? null, fn ($query, $date) =>
                $query->whereDate('occurred_at', '>=', $date))
            ->when($validated['date_to'] ?? null, fn ($query, $date) =>
                $query->whereDate('occurred_at', '<=', $date))
            ->latest('occurred_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $summaryQuery = OwnerFundTransaction::query()
            ->when($validated['type'] ?? null, fn ($query, $type) =>
                $query->where('type', $type))
            ->when($validated['date_from'] ?? null, fn ($query, $date) =>
                $query->whereDate('occurred_at', '>=', $date))
            ->when($validated['date_to'] ?? null, fn ($query, $date) =>
                $query->whereDate('occurred_at', '<=', $date));

        $capitalIn = (float) (clone $summaryQuery)
            ->where('type', 'capital_in')
            ->sum('amount');

        $withdrawal = (float) (clone $summaryQuery)
            ->where('type', 'withdrawal')
            ->sum('amount');

        $net = $capitalIn - $withdrawal;

        return view('owner-fund-transactions.index', compact(
            'transactions',
            'capitalIn',
            'withdrawal',
            'net'
        ));
    }

    public function create(): View
    {
        return view('owner-fund-transactions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:capital_in,withdrawal'],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'occurred_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        OwnerFundTransaction::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        $message = $validated['type'] === 'capital_in'
            ? 'Setoran modal pemilik berhasil dicatat.'
            : 'Penarikan dana pemilik berhasil dicatat.';

        return redirect()
            ->route('owner_fund_transactions.index')
            ->with('success', $message);
    }
}
