<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SalesController extends Controller
{

    // Display the sales history page.
    public function index(Request $request)
    {
        $sales = Sale::with(['user', 'payment'])
            ->withCount('saleItems')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(
                    'transaction_number',
                    'like',
                    '%' . $request->search . '%'
                );
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->date_to);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    // Display the details of one sale.
    public function show(Sale $sale)
    {
        $sale->load([
            'user',
            'saleItems.product',
            'payment',
        ]);

        return view('sales.show', compact('sale'));
    }


    // Void a completed sale and restore its product stocks.
    public function void(Request $request, Sale $sale)
    {
        // Process the void operation inside a database transaction.
        $wasVoided = DB::transaction(function () use ($sale, $request) {

            // Lock the sale record to prevent simultaneous void requests.
            $lockedSale = Sale::whereKey($sale->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only completed transactions can be voided.
            if ($lockedSale->status !== 'completed') {
                return false;
            }

            // Get the products included in this sale.
            $saleItems = $lockedSale->saleItems()
                ->orderBy('product_id')
                ->get();

            // Get unique product IDs in a consistent order.
            $productIds = $saleItems
                ->pluck('product_id')
                ->unique()
                ->sort()
                ->values();

            // Lock the affected products before restoring stock.
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Restore each product's sold quantity.
            foreach ($saleItems as $item) {

                $product = $products->get($item->product_id);

                $previousStock = $product->stock_quantity;
                $newStock = $previousStock + $item->quantity;

                // Update the product's current stock.
                $product->update([
                    'stock_quantity' => $newStock,
                ]);

                // Record the restored stock movement.
                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'movement_type' => 'stock_in',
                    'quantity' => $item->quantity,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                    'remarks' => 'Stock restored from voided sale ' .
                        $lockedSale->transaction_number,
                ]);
            }

            // Change the sale status to voided.
            $lockedSale->status = 'voided';
            $lockedSale->save();

            return true;
        });

        // Handle attempts to void an already voided transaction.
        if (!$wasVoided) {
            return redirect()
                ->route('sales.show', $sale)
                ->with(
                    'error',
                    'This transaction has already been voided or is not eligible for voiding.'
                );
        }

        // Return to the transaction details page.
        return redirect()
            ->route('sales.show', $sale)
            ->with(
                'success',
                'Transaction ' . $sale->transaction_number .
                    ' has been voided successfully. Product stocks have been restored.'
            );
    }



// Display the POS page and available products.
    public function pos()
    {
        $products = Product::with('category')
            ->orderBy('product_name')
            ->get();

        return view('sales.pos', compact('products'));
    }

    // Process a sale and automatically deduct product stocks.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],

            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'payment_method' => [
                'required',
                Rule::in([
                    'Cash',
                    'GCash',
                    'Debit Card',
                    'Credit Card',
                ]),
            ],

            'amount_received' => [
                Rule::requiredIf(
                    $request->input('payment_method') === 'Cash'
                ),
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        // Save everything together in one database transaction.
        $sale = DB::transaction(function () use ($validated, $request) {

            // Get selected product IDs in a consistent order.
            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->sort()
                ->values();

            // Lock selected products to prevent overselling.
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Check if all products are available.
            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'One or more selected products are unavailable.',
                ]);
            }

            $totalAmount = 0;

            // Calculate the total using database product prices.
            foreach ($validated['items'] as $item) {

                $product = $products->get($item['product_id']);

                if ($item['quantity'] > $product->stock_quantity) {
                    throw ValidationException::withMessages([
                        'items' => $product->product_name .
                            ' does not have enough available stock.',
                    ]);
                }

                $totalAmount +=
                    $product->price * $item['quantity'];
            }

            $totalAmount = round($totalAmount, 2);

            // Validate cash received.
            if (
                $validated['payment_method'] === 'Cash' &&
                $validated['amount_received'] < $totalAmount
            ) {
                throw ValidationException::withMessages([
                    'amount_received' =>
                        'Cash received must be at least the total amount.',
                ]);
            }

            // Generate a transaction number.
            $transactionNumber = 'LC-' .
                now()->format('YmdHis') . '-' .
                strtoupper(Str::random(4));

            // Create the sale record.
            $sale = Sale::create([
                'user_id' => $request->user()->id,
                'transaction_number' => $transactionNumber,
                'total_amount' => $totalAmount,
                'status' => 'completed',
            ]);

            // Save sale items and deduct product stocks.
            foreach ($validated['items'] as $item) {

                $product = $products->get($item['product_id']);

                $quantity = $item['quantity'];

                $previousStock = $product->stock_quantity;
                $newStock = $previousStock - $quantity;

                $subtotal = round(
                    $product->price * $quantity,
                    2
                );

                // Save the purchased product.
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                // Update the product stock.
                $product->update([
                    'stock_quantity' => $newStock,
                ]);

                // Record the stock deduction.
                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'movement_type' => 'stock_out',
                    'quantity' => $quantity,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                    'remarks' => 'Stock deducted from sale ' .
                        $transactionNumber,
                ]);
            }

            // Calculate received cash and change.
            $amountReceived =
                $validated['payment_method'] === 'Cash'
                    ? $validated['amount_received']
                    : null;

            $changeAmount =
                $validated['payment_method'] === 'Cash'
                    ? round($amountReceived - $totalAmount, 2)
                    : null;

            // Save the payment.
            Payment::create([
                'sale_id' => $sale->id,
                'payment_method' => $validated['payment_method'],
                'amount_paid' => $totalAmount,
                'amount_received' => $amountReceived,
                'change_amount' => $changeAmount,
                'payment_status' => 'paid',
            ]);

            return $sale;
        });

        return redirect()
            ->route('pos.index')
            ->with(
                'success',
                'Sale ' . $sale->transaction_number .
                    ' completed successfully!'
            );
    }
}
