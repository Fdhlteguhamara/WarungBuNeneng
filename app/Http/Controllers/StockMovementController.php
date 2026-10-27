<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(): View
    {
        $stockMovements = StockMovement::query()
            ->with('product')
            ->latest('created_at')
            ->latest('id')
            ->paginate(10);

        return view('stock-movements.index', compact('stockMovements'));
    }
}
