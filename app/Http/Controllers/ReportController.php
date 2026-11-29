<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\OwnerFundTransaction;
use App\Models\Product;
use App\Models\Sale;
use App\Models\CustomerPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:today,month,custom'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $period = $validated['period'] ?? 'month';

        if ($period === 'today') {
            $dateFrom = now()->toDateString();
            $dateTo = now()->toDateString();
        } elseif ($period === 'month') {
            $dateFrom = now()->startOfMonth()->toDateString();
            $dateTo = now()->toDateString();
        } else {
            $dateFrom = $validated['date_from'] ?? now()->startOfMonth()->toDateString();
            $dateTo = $validated['date_to'] ?? now()->toDateString();
        }

        $from = Carbon::parse($dateFrom)->startOfDay();
        $to = Carbon::parse($dateTo)->endOfDay();

        $completedSalesList = Sale::query()
            ->where('status', 'completed')
            ->get()
            ->filter(fn ($sale) => $sale->sale_date->betweenIncluded($from, $to));
        $salesRevenue = (float) $completedSalesList->sum(fn ($sale) => (float) $sale->total_amount);
        $directCashReceived = (float) $completedSalesList->sum(fn ($sale) => (float) $sale->paid_amount);
        $saleCount = $completedSalesList->count();

        $periodCashReceived = (float) CustomerPayment::query()
            ->get()
            ->filter(fn ($payment) => $payment->payment_date->betweenIncluded($from, $to))
            ->sum(fn ($payment) => (float) $payment->amount);

        $cashReceived = $periodCashReceived > 0
            ? $periodCashReceived
            : $directCashReceived;

        $saleMovements = DB::table('stock_movements as movement')
            ->join('sales as sale', function ($join) {
                $join->on('sale.id', '=', 'movement.reference_id')
                    ->where('movement.reference_type', 'sale')
                    ->where('movement.type', 'sale');
            })
            ->where('sale.status', 'completed')
            ->get([
                'sale.sale_date',
                'movement.quantity_base',
                'movement.unit_cost',
            ]);

        $cogs = (float) $saleMovements->sum(
            fn ($movement) => Carbon::parse($movement->sale_date)->betweenIncluded($from, $to)
                ? abs((float) $movement->quantity_base) * (float) $movement->unit_cost
                : 0
        );

        $operatingExpenses = (float) Expense::query()
            ->get()
            ->filter(fn ($expense) => $expense->expense_date->betweenIncluded($from, $to))
            ->sum(fn ($expense) => (float) $expense->amount);

        $grossProfit = $salesRevenue - $cogs;
        $operatingProfit = $grossProfit - $operatingExpenses;

        $receivable = (float) Sale::query()
            ->where('status', 'completed')
            ->get(['total_amount', 'paid_amount'])
            ->sum(fn ($sale) => (float) $sale->total_amount - (float) $sale->paid_amount);

        $lowStockProducts = Product::query()
            ->with('baseUnit')
            ->where('is_active', true)
            ->whereColumn('stock_qty_base', '<=', 'min_stock_base')
            ->orderByRaw('(stock_qty_base - min_stock_base) asc')
            ->limit(10)
            ->get();

        $outstandingSales = Sale::query()
            ->with('customer')
            ->where('status', 'completed')
            ->whereColumn('paid_amount', '<', 'total_amount')
            ->orderBy('sale_date')
            ->limit(10)
            ->get();

        $ownerCapitalIn = (float) OwnerFundTransaction::query()
            ->where('type', 'capital_in')
            ->get()
            ->filter(fn ($transaction) => $transaction->occurred_at->betweenIncluded($from, $to))
            ->sum(fn ($transaction) => (float) $transaction->amount);

        $ownerWithdrawals = (float) OwnerFundTransaction::query()
            ->where('type', 'withdrawal')
            ->get()
            ->filter(fn ($transaction) => $transaction->occurred_at->betweenIncluded($from, $to))
            ->sum(fn ($transaction) => (float) $transaction->amount);

        return view('reports.index', compact(
            'period',
            'dateFrom',
            'dateTo',
            'salesRevenue',
            'cashReceived',
            'saleCount',
            'cogs',
            'grossProfit',
            'operatingExpenses',
            'operatingProfit',
            'receivable',
            'lowStockProducts',
            'outstandingSales',
            'ownerCapitalIn',
            'ownerWithdrawals'
        ));
    }
}
