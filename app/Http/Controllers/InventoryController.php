<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->boolean('low_stock')) {
            $query->lowStock();
        }

        $products     = $query->orderBy('name')->paginate(20)->withQueryString();
        $totalValue   = Product::sum(\DB::raw('stock_quantity * price'));
        $lowStockCount = Product::lowStock()->count();

        return view('inventory.index', compact('products', 'totalValue', 'lowStockCount'));
    }

    public function create(): View
    {
        return view('inventory.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => 'required|string|max:100|unique:products,sku',
            'category'            => 'required|in:panel,inverter,battery,hardware,cable,other',
            'description'         => 'nullable|string|max:2000',
            'price'               => 'required|numeric|min:0',
            'stock_quantity'      => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'unit'                => 'required|string|max:50',
            'brand'               => 'nullable|string|max:100',
            'model_number'        => 'nullable|string|max:100',
            'power_watt'          => 'nullable|numeric|min:0',
            'capacity_kwh'        => 'nullable|numeric|min:0',
        ]);

        $product = Product::create($validated);

        // Record initial stock as an "in" movement
        if ($product->stock_quantity > 0) {
            StockMovement::create([
                'product_id'   => $product->id,
                'user_id'      => auth()->id(),
                'type'         => 'in',
                'quantity'     => $product->stock_quantity,
                'stock_before' => 0,
                'stock_after'  => $product->stock_quantity,
                'reason'       => 'Initial stock entry',
            ]);
        }

        return redirect()
            ->route('inventory.show', $product)
            ->with('success', "Product '{$product->name}' added to inventory.");
    }

    public function show(Product $inventory): View
    {
        $inventory->load(['stockMovements' => fn ($q) => $q->with('user', 'project')->latest()->take(20)]);

        return view('inventory.show', ['product' => $inventory]);
    }

    public function edit(Product $inventory): View
    {
        return view('inventory.edit', ['product' => $inventory]);
    }

    public function update(Request $request, Product $inventory): RedirectResponse
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => "required|string|max:100|unique:products,sku,{$inventory->id}",
            'category'            => 'required|in:panel,inverter,battery,hardware,cable,other',
            'description'         => 'nullable|string|max:2000',
            'price'               => 'required|numeric|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'unit'                => 'required|string|max:50',
            'brand'               => 'nullable|string|max:100',
            'model_number'        => 'nullable|string|max:100',
            'power_watt'          => 'nullable|numeric|min:0',
            'capacity_kwh'        => 'nullable|numeric|min:0',
        ]);

        $inventory->update($validated);

        return redirect()
            ->route('inventory.show', $inventory)
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $inventory): RedirectResponse
    {
        $inventory->delete();

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Product removed.');
    }

    /**
     * Handle a manual stock adjustment (restock or write-off).
     */
    public function adjustStock(Request $request, Product $inventory): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|not_in:0',
            'type'     => 'required|in:in,out,adjustment',
            'reason'   => 'required|string|max:500',
        ]);

        $qty = $validated['type'] === 'out'
            ? -abs($validated['quantity'])
            : abs($validated['quantity']);

        if ($inventory->stock_quantity + $qty < 0) {
            return back()->withErrors(['quantity' => 'Cannot remove more stock than available.']);
        }

        $inventory->adjustStock($qty, $validated['type'], $validated['reason'], null, auth()->id());

        return back()->with('success', 'Stock adjusted successfully.');
    }
}
