<x-app-layout>
    @php
        $summaryCard = 'rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4';
        $panelCard = 'rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]';
        $th = 'px-2.5 py-2 text-left text-[9px] font-semibold uppercase tracking-wider text-[#5A6352]';
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:py-7">
        <div class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="space-y-4 rounded-[1.5rem] bg-[#F4F7F0]/[0.90] p-4 text-[#1B1613] backdrop-blur-2xl sm:p-5">
                <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">Lately Café Management / Dashboard</p>
                        <h1 class="mt-1 font-serif text-2xl font-bold leading-tight sm:text-3xl">Dashboard</h1>
                        <p class="mt-0.5 text-[10px] text-[#5A6352] sm:text-xs">
                            Welcome back, {{ auth()->user()->name }}! Here's what's happening in your café today.
                        </p>
                    </div>

                    <p class="text-[10px] font-medium text-[#5A6352]">
                        {{ now()->timezone('Asia/Manila')->format('l, F j, Y') }}
                    </p>
                </header>

        {{-- Row 1: primary KPI strip --}}
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3">
            <article class="{{ $summaryCard }}">
                <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Products</p>
                <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($totalProducts) }}</p>
                <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Products registered in system</p>
            </article>
            <article class="{{ $summaryCard }}">
                <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Categories</p>
                <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($totalCategories) }}</p>
                <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Available product categories</p>
            </article>
            <article class="{{ $summaryCard }}">
                <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Units in Stock</p>
                <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($totalStockUnits) }}</p>
                <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Combined stock quantity</p>
            </article>
            <article class="{{ $summaryCard }}">
                <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Revenue</p>
                <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">&#8369;{{ number_format($totalRevenue, 2) }}</p>
                <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Revenue from completed transactions</p>
            </article>
        </div>

        {{-- Row 2: secondary KPI strip --}}
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-3">
            <article class="{{ $summaryCard }}">
                <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Today's Revenue</p>
                <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">&#8369;{{ number_format($todayRevenue, 2) }}</p>
                <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Completed sales today</p>
            </article>
            <article class="{{ $summaryCard }}">
                <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Today's Transactions</p>
                <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($todayTransactions) }}</p>
                <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Completed transactions today</p>
            </article>
            <article class="{{ $summaryCard }}">
                <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Transactions</p>
                <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($totalTransactions) }}</p>
                <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">All completed transactions</p>
            </article>
        </div>

        {{-- Row 3: Sales Overview (8) + Inventory Alerts (4) --}}
        <div class="grid grid-cols-1 gap-3 lg:grid-cols-12">

            {{-- Sales Overview --}}
            <section class="{{ $panelCard }} p-4 lg:col-span-8">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                    <div>
                        <h2 class="font-serif text-base font-semibold">Sales Overview</h2>
                        <p class="mt-0.5 text-[9px] text-[#5A6352]">Revenue over the last seven days</p>
                    </div>
                    <span class="w-fit rounded-full border border-[#1B1613]/10 bg-white/70 px-3 py-1 text-[9px] font-medium text-[#5A6352]">
                        Last 7 Days
                    </span>
                </div>

                <div class="relative mt-3 h-44 w-full">
                    <canvas id="salesChart"
                        data-labels='@json($chartLabels)'
                        data-values='@json($chartData)'
                        data-counts='@json($chartCounts)'
                        data-dates='@json($chartDates)'></canvas>
                </div>
            </section>

            {{-- Inventory Alerts --}}
            <section class="{{ $panelCard }} flex flex-col p-4 lg:col-span-4">
                <div class="mb-4">
                    <h2 class="font-serif text-base font-semibold">Inventory Alerts</h2>
                    <p class="mt-0.5 text-[9px] text-[#5A6352]">Products that need attention</p>
                </div>

                <div class="mb-2 flex items-center justify-between rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm">
                    <div>
                        <p class="text-[9px] font-medium text-[#5A6352]">Low Stock</p>
                        <p class="mt-0.5 text-[8px] text-[#5A6352]">Reached reorder level</p>
                    </div>
                    <span class="text-xl font-bold text-[#6B4E00]">{{ number_format($lowStockProducts) }}</span>
                </div>

                <div class="mb-3 flex items-center justify-between rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm">
                    <div>
                        <p class="text-[9px] font-medium text-[#5A6352]">Out of Stock</p>
                        <p class="mt-0.5 text-[8px] text-[#5A6352]">No available units</p>
                    </div>
                    <span class="text-xl font-bold text-[#B55235]">{{ number_format($outOfStockProducts) }}</span>
                </div>

                <a href="{{ route('inventory.index') }}"
                    class="mt-auto inline-flex w-full items-center justify-center rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C]">
                    View Inventory
                </a>
            </section>
        </div>

        {{-- Row 4: Low Stock Products --}}
        <section class="{{ $panelCard }} overflow-hidden">
            <div class="flex flex-col gap-2 border-b border-[#1B1613]/[0.06] px-3 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-4">
                <div>
                    <h2 class="font-serif text-base font-semibold">Low Stock Products</h2>
                    <p class="mt-0.5 text-[9px] text-[#5A6352]">Products that have reached their reorder level</p>
                </div>
                <a href="{{ route('products.index') }}" class="text-[10px] font-semibold text-[#4A6636] hover:underline">View Products</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] table-fixed text-left">
                    <thead class="bg-white/35">
                        <tr class="border-b border-[#1B1613]/[0.08]">
                            <th class="{{ $th }}">Product</th>
                            <th class="{{ $th }}">Category</th>
                            <th class="{{ $th }}">Current Stock</th>
                            <th class="{{ $th }}">Reorder Level</th>
                            <th class="{{ $th }}">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockItems as $product)
                            <tr class="border-b border-[#1B1613]/[0.06] transition hover:bg-white/45">
                                <td class="truncate px-2.5 py-2.5 text-[10px] font-medium">{{ $product->product_name }}</td>
                                <td class="truncate px-2.5 py-2.5 text-[10px] text-[#1B1613]">{{ $product->category?->category_name ?? 'Uncategorized' }}</td>
                                <td class="px-2.5 py-2.5 text-center text-[10px] font-semibold tabular-nums text-[#6B4E00]">{{ $product->stock_quantity }}</td>
                                <td class="px-2.5 py-2.5 text-center text-[10px] tabular-nums">{{ $product->reorder_level }}</td>
                                <td class="px-2 py-2.5 text-center">
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-[#EAB308]/20 px-2 py-0.5 text-[8px] font-medium text-[#1B1613]">Low Stock</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-[10px] text-[#5A6352]">
                                    <p class="font-semibold text-[#1B1613]">No low-stock products.</p>
                                    <p class="mt-1">Your available products are above their reorder levels.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Row 5: Recent Sales --}}
        <section class="{{ $panelCard }} overflow-hidden">
            <div class="flex flex-col gap-2 border-b border-[#1B1613]/[0.06] px-3 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-4">
                <div>
                    <h2 class="font-serif text-base font-semibold">Recent Sales</h2>
                    <p class="mt-0.5 text-[9px] text-[#5A6352]">Your five most recent transactions</p>
                </div>
                <a href="{{ route('sales.index') }}" class="text-[10px] font-semibold text-[#4A6636] hover:underline">View All Sales</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] table-fixed text-left">
                    <thead class="bg-white/35">
                        <tr class="border-b border-[#1B1613]/[0.08]">
                            <th class="{{ $th }}">Transaction</th>
                            <th class="{{ $th }}">Date</th>
                            <th class="{{ $th }}">Processed By</th>
                            <th class="{{ $th }}">Payment</th>
                            <th class="{{ $th }}">Total</th>
                            <th class="{{ $th }}">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentSales as $sale)
                            <tr class="border-b border-[#1B1613]/[0.06] transition hover:bg-white/45">
                                <td class="truncate px-2.5 py-2.5 text-[9px]">
                                    <a href="{{ route('sales.show', $sale->id) }}" class="font-medium tabular-nums text-[#1B1613] underline decoration-[#1B1613]/25 underline-offset-2 transition hover:text-[#4A6636]">
                                        {{ $sale->transaction_number }}
                                    </a>
                                </td>
                                <td class="truncate px-2.5 py-2.5 text-[10px]">{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                                <td class="truncate px-2.5 py-2.5 text-[10px]">{{ $sale->user?->name ?? 'Unknown' }}</td>
                                <td class="truncate px-2.5 py-2.5 text-[10px]">{{ $sale->payment?->payment_method ?? '—' }}</td>
                                <td class="px-2.5 py-2.5 text-[10px] font-semibold tabular-nums">&#8369;{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="px-2 py-2.5 text-center">
                                    @if ($sale->status === 'completed')
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-[#88B063]/20 px-2 py-0.5 text-[8px] font-medium text-[#2A3A1D]">Completed</span>
                                    @else
                                        <span class="inline-flex whitespace-nowrap rounded-full bg-[#D95D39]/15 px-2 py-0.5 text-[8px] font-medium text-[#9A3412]">Voided</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-[10px] text-[#5A6352]">No sales transactions available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

            </section>
        </div>
    </div>
</x-app-layout>
