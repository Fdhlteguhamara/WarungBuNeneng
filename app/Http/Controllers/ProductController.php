<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\PurchaseItem;
use App\Models\SaleItem;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with(['category', 'baseUnit', 'productUnits.unit']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stock_qty_base', '<=', 'min_stock_base');
        }

        $products = $query->orderBy('name')->paginate(15)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        $units = Unit::query()->orderBy('name')->get();

        return view('products.create', compact('categories', 'units'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['nullable', 'string', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'base_unit_id' => ['required', 'exists:units,id'],
            'min_stock_base' => ['nullable', 'numeric', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $product = DB::transaction(function () use ($validated) {
            $sku = !empty($validated['sku'])
                ? $validated['sku']
                : 'PRD-' . strtoupper(Str::random(6));

            while (Product::where('sku', $sku)->exists()) {
                $sku = 'PRD-' . strtoupper(Str::random(6));
            }

            $product = Product::create([
                'sku' => $sku,
                'name' => $validated['name'],
                'category_id' => $validated['category_id'] ?? null,
                'base_unit_id' => $validated['base_unit_id'],
                'min_stock_base' => $validated['min_stock_base'] ?? 0,
                'stock_qty_base' => 0,
                'average_cost_base' => 0,
                'is_active' => true,
            ]);

            ProductUnit::create([
                'product_id' => $product->id,
                'unit_id' => $product->base_unit_id,
                'conversion_to_base' => 1.000,
                'purchase_price' => $validated['purchase_price'] ?? 0,
                'sale_price' => $validated['sale_price'] ?? 0,
                'is_purchase_unit' => true,
                'is_sale_unit' => true,
            ]);

            return $product;
        });

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Produk {$product->name} ({$product->sku}) berhasil ditambahkan beserta satuan dasarnya.");
    }

    public function show(int $id): View
    {
        $product = Product::query()
            ->with([
                'category',
                'baseUnit',
                'productUnits.unit',
                'stockMovements' => fn($q) => $q->latest('id')->limit(10),
            ])
            ->findOrFail($id);

        $existingUnitIds = $product->productUnits->pluck('unit_id')->toArray();
        $availableUnits = Unit::query()
            ->whereNotIn('id', $existingUnitIds)
            ->orderBy('name')
            ->get();

        return view('products.show', compact('product', 'availableUnits'));
    }

    public function edit(int $id): View
    {
        $product = Product::query()->findOrFail($id);
        $categories = Category::query()->orderBy('name')->get();
        $units = Unit::query()->orderBy('name')->get();

        return view('products.edit', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Product::query()->findOrFail($id);

        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product->id)],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'min_stock_base' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Informasi produk {$product->name} berhasil diperbarui.");
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $product = Product::query()->findOrFail($id);
        $product->update([
            'is_active' => !$product->is_active,
        ]);

        $statusText = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status produk {$product->name} berhasil {$statusText}.");
    }

    public function storeUnit(Request $request, int $id): RedirectResponse
    {
        $product = Product::query()->findOrFail($id);

        $validated = $request->validate([
            'unit_id' => [
                'required',
                'exists:units,id',
                Rule::unique('product_units', 'unit_id')->where('product_id', $product->id),
            ],
            'conversion_to_base' => ['required', 'numeric', 'gt:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'is_purchase_unit' => ['nullable', 'boolean'],
            'is_sale_unit' => ['nullable', 'boolean'],
        ]);

        ProductUnit::create([
            'product_id' => $product->id,
            'unit_id' => $validated['unit_id'],
            'conversion_to_base' => $validated['conversion_to_base'],
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'sale_price' => $validated['sale_price'] ?? 0,
            'is_purchase_unit' => $request->boolean('is_purchase_unit'),
            'is_sale_unit' => $request->boolean('is_sale_unit'),
        ]);

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Satuan konversi baru berhasil ditambahkan.');
    }

    public function updateUnit(Request $request, int $productId, int $productUnitId): RedirectResponse
    {
        $product = Product::query()->findOrFail($productId);
        $productUnit = ProductUnit::query()
            ->where('product_id', $product->id)
            ->findOrFail($productUnitId);

        $isBaseUnit = $productUnit->unit_id === $product->base_unit_id;

        $validated = $request->validate([
            'conversion_to_base' => $isBaseUnit ? ['nullable'] : ['required', 'numeric', 'gt:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'is_purchase_unit' => ['nullable', 'boolean'],
            'is_sale_unit' => ['nullable', 'boolean'],
        ]);

        $productUnit->update([
            'conversion_to_base' => $isBaseUnit ? 1.000 : $validated['conversion_to_base'],
            'purchase_price' => $validated['purchase_price'],
            'sale_price' => $validated['sale_price'],
            'is_purchase_unit' => $request->boolean('is_purchase_unit'),
            'is_sale_unit' => $request->boolean('is_sale_unit'),
        ]);

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Konfigurasi satuan berhasil diperbarui.');
    }

    public function destroyUnit(int $productId, int $productUnitId): RedirectResponse
    {
        $product = Product::query()->findOrFail($productId);
        $productUnit = ProductUnit::query()
            ->where('product_id', $product->id)
            ->findOrFail($productUnitId);

        if ($productUnit->unit_id === $product->base_unit_id) {
            return back()->with('error', 'Satuan dasar produk tidak boleh dihapus.');
        }

        $usedInPurchases = PurchaseItem::where('product_unit_id', $productUnit->id)->exists();
        $usedInSales = SaleItem::where('product_unit_id', $productUnit->id)->exists();

        if ($usedInPurchases || $usedInSales) {
            return back()->with('error', 'Satuan ini sudah pernah digunakan dalam transaksi dan tidak dapat dihapus demi integritas data.');
        }

        $productUnit->delete();

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Satuan konversi berhasil dihapus.');
    }
}
