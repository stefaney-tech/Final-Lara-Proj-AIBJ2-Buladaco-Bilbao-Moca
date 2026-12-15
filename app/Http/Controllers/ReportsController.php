<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // Validate the selected dates.
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        // Default date range is the current month.
        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->toDateString();

        // Make sure the starting date is not later than the ending date.
        if ($dateFrom > $dateTo) {
            return back()
                ->withErrors([
                    'date_to' => 'The Date To must be on or after Date From.'
                ])
                ->withInput();
        }

        // ==========================================
        // SALES REPORT
        // ==========================================

        // Retrieve completed sales within the selected date range.
        // Voided sales are excluded.
        $sales = Sale::with([
                'user',
                'payment',
                'saleItems.product',
            ])
            ->where('status', 'completed')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->latest()
            ->get();

        // Total revenue.
        $totalRevenue = $sales->sum('total_amount');

        // Total completed transactions.
        $totalTransactions = $sales->count();

        // Average transaction value.
        $averageTransaction = $totalTransactions > 0
            ? $totalRevenue / $totalTransactions
            : 0;

        // Total quantities of products sold.
        $totalProductsSold = $sales
            ->flatMap(function ($sale) {
                return $sale->saleItems;
            })
            ->sum('quantity');

        // Payment method breakdown.
        $paymentBreakdown = $sales
            ->filter(function ($sale) {
                return $sale->payment !== null;
            })
            ->groupBy(function ($sale) {
                return $sale->payment->payment_method;
            })
            ->map(function ($group) {
                return [
                    'transactions' => $group->count(),

                    'amount' => $group->sum(function ($sale) {
                        return $sale->payment->amount_paid;
                    }),
                ];
            });

        // Best-selling products based on quantity sold.
        $bestSellingProducts = $sales
            ->flatMap(function ($sale) {
                return $sale->saleItems;
            })
            ->groupBy('product_id')
            ->map(function ($items) {
                return [
                    'product_name' => $items->first()->product?->product_name
                        ?? 'Unavailable product',

                    'quantity_sold' => $items->sum('quantity'),

                    'revenue' => $items->sum('subtotal'),
                ];
            })
            ->sortByDesc('quantity_sold')
            ->take(5)
            ->values();

        // ==========================================
        // INVENTORY REPORT
        // ==========================================

        // Retrieve all products and their categories.
        $products = Product::with('category')
            ->orderBy('product_name')
            ->get();

        // Total number of products.
        $totalProducts = $products->count();

        // Total units currently in stock.
        $totalStockUnits = $products->sum('stock_quantity');

        // Products with stock above zero but at or below reorder level.
        $lowStockProducts = $products->filter(function ($product) {
            return $product->stock_quantity > 0
                && $product->stock_quantity <= $product->reorder_level;
        })->values();

        // Products with zero stock.
        $outOfStockProducts = $products->filter(function ($product) {
            return $product->stock_quantity == 0;
        })->values();

        // Recent inventory movements within the selected date range.
        $recentMovements = InventoryMovement::with([
                'product',
                'user',
            ])
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->latest('created_at')
            ->take(10)
            ->get();

        // Send all report data to the Blade page.
        return view('reports.index', compact(
            'dateFrom',
            'dateTo',
            'sales',
            'totalRevenue',
            'totalTransactions',
            'averageTransaction',
            'totalProductsSold',
            'paymentBreakdown',
            'bestSellingProducts',
            'products',
            'totalProducts',
            'totalStockUnits',
            'lowStockProducts',
            'outOfStockProducts',
            'recentMovements'
        ));
    }
}