<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    // Display products and inventory movement history.
    public function index(Request $request)
    {
        // Get all products for the stock movement form and summary cards.
        $products = Product::with('category')
            ->orderBy('product_name')
            ->get();

        // Search products in the Product Stock Overview.
        $stockProducts = Product::with('category')
            ->when($request->filled('product_search'), function ($query) use ($request) {
                $query->where('product_name', 'like', '%' . $request->product_search . '%');
            })
            ->when($request->input('stock_status') === 'low_stock', function ($query) {
                $query->where('stock_quantity', '>', 0)
                    ->whereColumn('stock_quantity', '<=', 'reorder_level');
            })
            ->when($request->input('stock_status') === 'out_of_stock', function ($query) {
                $query->where('stock_quantity', 0);
            })
            ->orderBy('product_name')
            ->paginate(6, ['*'], 'stock_page')
            ->withQueryString();

        // Filter inventory movement history by product and movement type.
        $movements = InventoryMovement::with(['product', 'user'])
            ->when($request->filled('movement_product_id'), function ($query) use ($request) {
                $query->where('product_id', $request->movement_product_id);
            })
            ->when($request->filled('movement_type'), function ($query) use ($request) {
                $query->where('movement_type', $request->movement_type);
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('inventory.index', compact(
            'products',
            'stockProducts',
            'movements'
        ));
    }

    // Record a stock movement.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'movement_type' => [
                'required',
                Rule::in(['stock_in', 'stock_out', 'adjustment']),
            ],
            'quantity' => ['required', 'integer', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        if (
            $validated['movement_type'] !== 'adjustment' &&
            $validated['quantity'] < 1
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'quantity' => 'Stock in and stock out quantities must be at least 1.',
            ]);
        }

        DB::transaction(function () use ($validated, $request) {

            // Lock the selected product while updating its stock.
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $previousStock = $product->stock_quantity;
            $quantity = $validated['quantity'];

            // Calculate the new stock based on movement type.
            if ($validated['movement_type'] === 'stock_in') {
                $newStock = $previousStock + $quantity;
            } elseif ($validated['movement_type'] === 'stock_out') {
                if ($quantity > $previousStock) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quantity' => 'Stock out quantity cannot exceed the available stock.',
                    ]);
                }

                $newStock = $previousStock - $quantity;
            } else {
                // Adjustment sets the actual stock count.
                $newStock = $quantity;

                $quantity = abs($newStock - $previousStock);

                if ($quantity === 0) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quantity' => 'The adjusted stock must be different from the current stock.',
                    ]);
                }
            }

            // Update the product's current stock.
            $product->update([
                'stock_quantity' => $newStock,
            ]);

            // Record the inventory movement.
            InventoryMovement::create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'movement_type' => $validated['movement_type'],
                'quantity' => $quantity,
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
                'remarks' => $validated['remarks'] ?? null,
            ]);
        });

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Inventory movement recorded successfully!');
    }
}
