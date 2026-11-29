<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:expense_categories,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $expenses = Expense::query()
            ->with(['category', 'creator'])
            ->when($validated['category_id'] ?? null, fn ($query, $categoryId) =>
                $query->where('expense_category_id', $categoryId))
            ->when($validated['date_from'] ?? null, fn ($query, $date) =>
                $query->whereDate('expense_date', '>=', $date))
            ->when($validated['date_to'] ?? null, fn ($query, $date) =>
                $query->whereDate('expense_date', '<=', $date))
            ->latest('expense_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = ExpenseCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $summaryQuery = Expense::query()
            ->when($validated['category_id'] ?? null, fn ($query, $categoryId) =>
                $query->where('expense_category_id', $categoryId))
            ->when($validated['date_from'] ?? null, fn ($query, $date) =>
                $query->whereDate('expense_date', '>=', $date))
            ->when($validated['date_to'] ?? null, fn ($query, $date) =>
                $query->whereDate('expense_date', '<=', $date));

        $total = (float) (clone $summaryQuery)->sum('amount');

        return view('expenses.index', compact('expenses', 'categories', 'total'));
    }

    public function create(): View
    {
        $categories = ExpenseCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        abort_if($categories->isEmpty(), 500, 'Kategori pengeluaran belum tersedia.');

        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,bank,other'],
        ]);

        Expense::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil dicatat.');
    }
}
