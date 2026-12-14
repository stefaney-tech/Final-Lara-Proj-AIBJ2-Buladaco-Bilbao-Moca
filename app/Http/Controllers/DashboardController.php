<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        // Get the current date and the date range for the chart.
        $today = today();

        $startDate = today()->subDays(6)->startOfDay();
        $endDate = now()->endOfDay();

        // Count all products and categories.
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        // Get the total number of stock units.
        $totalStockUnits = Product::sum('stock_quantity');

        // Count products that have reached their reorder level.
        // Products with zero stock are counted separately.
        $lowStockProducts = Product::where('stock_quantity', '>', 0)
            ->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->count();

        // Count products that are completely out of stock.
        $outOfStockProducts = Product::where('stock_quantity', 0)
            ->count();

        // Get total revenue from completed transactions only.
        $totalRevenue = Sale::where('status', 'completed')
            ->sum('total_amount');

        // Count completed transactions.
        $totalTransactions = Sale::where('status', 'completed')
            ->count();

        // Get today's completed sales revenue.
        $todayRevenue = Sale::where('status', 'completed')
            ->whereDate('created_at', $today)
            ->sum('total_amount');

        // Count today's completed transactions.
        $todayTransactions = Sale::where('status', 'completed')
            ->whereDate('created_at', $today)
            ->count();

        // Retrieve sales from the last seven days for the chart.
        $salesForChart = Sale::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get(['total_amount', 'created_at']);

        // Group sales by transaction date.
        $dailySales = $salesForChart->groupBy(function ($sale) {
            return $sale->created_at->toDateString();
        });

        // Prepare the chart labels, revenue, transaction counts, and full dates.
        $chartLabels = [];
        $chartData = [];
        $chartCounts = [];   // NEW: transactions per day (used by the chart tooltip)
        $chartDates = [];    // NEW: full date text (used by the chart tooltip)

        for ($i = 6; $i >= 0; $i--) {

            $date = today()->subDays($i);

            $dateKey = $date->toDateString();

            $dayGroup = $dailySales->get($dateKey, collect());

            $chartLabels[] = $date->format('M d');
            $chartDates[] = $date->format('M d, Y');
            $chartData[] = (float) $dayGroup->sum('total_amount');
            $chartCounts[] = $dayGroup->count();
        }

        // Get the five products with the lowest stock levels.
        $lowStockItems = Product::with('category')
            ->where('stock_quantity', '>', 0)
            ->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->orderBy('stock_quantity')
            ->take(5)
            ->get();

        // Get the five most recent sales transactions.
        $recentSales = Sale::with(['user', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        // Send all dashboard information to the Blade view.
        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStockUnits',
            'lowStockProducts',
            'outOfStockProducts',
            'totalRevenue',
            'totalTransactions',
            'todayRevenue',
            'todayTransactions',
            'chartLabels',
            'chartData',
            'chartCounts',
            'chartDates',
            'lowStockItems',
            'recentSales'
        ));
    }
}
