<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
	$query = StockMovement::query()
	    ->with('product');
	
	if ($request->filled('product_id')) {
	    $query->where('product_id', $request->input('product_id'));
	}
	
	if ($request->filled('type')) {
	    $query->where('type', $request->input('type'));
	}

	if ($request->filled('date_from')) {
	    $query->whereDate('created_at', '>=', $request->input('date_from'));
	}

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
	}

        $stockMovements = $query
            ->latest('created_at')
            ->latest('id')
            ->paginate(10)
	    ->withQueryString();

	$products = Product::query()
	    ->orderBy('name')
	    ->get(['id', 'name']);

        return view('stock-movements.index', compact('stockMovements', 'products'));
    }
}
