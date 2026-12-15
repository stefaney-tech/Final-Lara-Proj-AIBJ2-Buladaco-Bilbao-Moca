<x-app-layout>
    @php
        $tableHeading = 'px-2.5 py-2 text-left text-[9px] font-semibold uppercase tracking-wider text-[#5A6352]';
    @endphp

    <div id="report-print-area" class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:py-7">
        <div class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="rounded-[1.5rem] bg-[#F4F7F0]/[0.90] p-4 text-[#1B1613] backdrop-blur-2xl sm:p-5">
                <header class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">Lately Café / Management</p>
                        <h1 class="mt-1 font-serif text-2xl font-bold leading-tight sm:text-3xl">Management Reports</h1>
                        <p class="mt-0.5 text-[10px] text-[#5A6352] sm:text-xs">
                            Reporting period:
                            {{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }}
                            – {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}
                        </p>
                    </div>

                    <button type="button" onclick="window.print()"
                        class="no-print inline-flex items-center justify-center gap-1.5 self-start rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C] sm:self-center sm:text-xs">
                        <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v12a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M8 13h8M8 16h8" />
                        </svg>
                        Print Reports
                    </button>
                </header>

                @if ($errors->any())
                    <div class="no-print mb-3 rounded-xl bg-[#D95D39]/15 px-4 py-2.5 text-xs text-[#9A3412]">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="GET" action="{{ route('reports.index') }}"
                    class="no-print mb-4 grid grid-cols-1 gap-2 rounded-xl border border-white/70 bg-white/45 p-3 sm:grid-cols-2 xl:grid-cols-[1fr_1fr_auto_auto] xl:items-end">
                    <div class="min-w-0">
                        <label for="date_from" class="field-label mb-1.5 text-[9px]">Date From</label>
                        <input type="date" name="date_from" id="date_from" value="{{ $dateFrom }}" required
                            class="field-input w-full py-2 text-[10px] {{ $errors->has('date_from') ? 'border-[#D95D39]' : '' }}">
                    </div>

                    <div class="min-w-0">
                        <label for="date_to" class="field-label mb-1.5 text-[9px]">Date To</label>
                        <input type="date" name="date_to" id="date_to" value="{{ $dateTo }}" required
                            class="field-input w-full py-2 text-[10px] {{ $errors->has('date_to') ? 'border-[#D95D39]' : '' }}">
                    </div>

                    <button type="submit"
                        class="rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C]">
                        Apply Filters
                    </button>
                    <a href="{{ route('reports.index') }}"
                        class="rounded-full border border-[#1B1613]/15 bg-white/70 px-4 py-2 text-center text-[10px] font-medium text-[#1B1613] transition hover:bg-white">
                        Clear
                    </a>
                </form>

                <section aria-labelledby="sales-overview-title">
                    <div class="mb-2.5">
                        <h2 id="sales-overview-title" class="font-serif text-base font-semibold">Sales Overview</h2>
                        <p class="mt-0.5 text-[9px] text-[#5A6352]">Completed sales in the selected period; voided transactions are excluded.</p>
                    </div>

                    <div class="mb-3 grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3">
                        <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                            <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Revenue</p>
                            <p class="mt-0.5 text-lg font-bold leading-tight text-[#1B1613] sm:text-xl">&#8369;{{ number_format($totalRevenue, 2) }}</p>
                            <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">From completed transactions</p>
                        </article>
                        <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                            <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Transactions</p>
                            <p class="mt-0.5 text-lg font-bold leading-tight text-[#1B1613] sm:text-xl">{{ number_format($totalTransactions) }}</p>
                            <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Completed sales</p>
                        </article>
                        <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                            <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Average Transaction</p>
                            <p class="mt-0.5 text-lg font-bold leading-tight text-[#1B1613] sm:text-xl">&#8369;{{ number_format($averageTransaction, 2) }}</p>
                            <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Average value per sale</p>
                        </article>
                        <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                            <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Products Sold</p>
                            <p class="mt-0.5 text-lg font-bold leading-tight text-[#1B1613] sm:text-xl">{{ number_format($totalProductsSold) }}</p>
                            <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Total units sold</p>
                        </article>
                    </div>

                    <div class="mb-3 grid gap-3 xl:grid-cols-2">
                        <section class="overflow-hidden rounded-xl border border-white/10 bg-[#1B1613] text-white shadow-lg">
                            <div class="border-b border-white/10 px-3 py-2.5 sm:px-4">
                                <h3 class="text-xs font-semibold">Payment Method Breakdown</h3>
                                <p class="mt-0.5 text-[9px] text-white/75">Completed sales grouped by payment method.</p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[360px] text-left">
                                    <thead>
                                        <tr class="border-b border-white/10">
                                            <th class="px-3 py-2 text-[9px] font-semibold uppercase tracking-wide text-white/90 sm:px-4">Payment Method</th>
                                            <th class="px-3 py-2 text-center text-[9px] font-semibold uppercase tracking-wide text-white/90">Transactions</th>
                                            <th class="px-3 py-2 text-right text-[9px] font-semibold uppercase tracking-wide text-white/90 sm:px-4">Total Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($paymentBreakdown as $method => $summary)
                                            <tr class="border-b border-white/[0.08] last:border-0">
                                                <td class="px-3 py-2 text-[10px] font-medium text-white sm:px-4">{{ $method }}</td>
                                                <td class="px-3 py-2 text-center text-[10px] text-white/90">{{ number_format($summary['transactions']) }} transactions</td>
                                                <td class="px-3 py-2 text-right text-[10px] font-semibold text-white sm:px-4">&#8369;{{ number_format($summary['amount'], 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-4 py-6 text-center text-[10px] text-white/90">No payment records found for this period.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <section class="overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                            <div class="border-b border-[#1B1613]/[0.06] px-3 py-2.5 sm:px-4">
                                <h3 class="text-xs font-semibold">Best-Selling Products</h3>
                                <p class="mt-0.5 text-[9px] text-[#5A6352]">Top five products based on total quantity sold.</p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[360px] text-left">
                                    <thead>
                                        <tr class="border-b border-[#1B1613]/[0.06]">
                                            <th class="px-3 py-2 text-[9px] font-medium uppercase tracking-wide text-[#5A6352] sm:px-4">Product</th>
                                            <th class="px-2 py-2 text-center text-[9px] font-medium uppercase tracking-wide text-[#5A6352]">Quantity</th>
                                            <th class="px-3 py-2 text-right text-[9px] font-medium uppercase tracking-wide text-[#5A6352] sm:px-4">Sales Revenue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($bestSellingProducts as $product)
                                            <tr class="border-b border-[#1B1613]/[0.06] last:border-0">
                                                <td class="max-w-0 px-3 py-1.5 sm:px-4">
                                                    <div class="flex min-w-0 items-center gap-2">
                                                        <span aria-hidden="true" class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E2E8DC] text-[9px] font-semibold text-[#4A6636]">
                                                            {{ mb_strtoupper(mb_substr($product['product_name'], 0, 1)) }}
                                                        </span>
                                                        <span class="truncate text-[10px] font-medium text-[#1B1613]">{{ $product['product_name'] }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-2 py-1.5 text-center text-[9px] text-[#5A6352]">{{ number_format($product['quantity_sold']) }} sold</td>
                                                <td class="whitespace-nowrap px-3 py-1.5 text-right text-[10px] font-semibold text-[#1B1613] sm:px-4">&#8369;{{ number_format($product['revenue'], 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-4 py-6 text-center text-[10px] text-[#5A6352]">No product sales found for this period.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>

                    <section class="mb-4 overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                        <div class="border-b border-[#1B1613]/[0.06] px-3 py-2.5 sm:px-4">
                            <h3 class="text-xs font-semibold">Recent Sales Transaction Records</h3>
                            <p class="mt-0.5 text-[9px] text-[#5A6352]">{{ number_format($sales->count()) }} completed transaction(s) found.</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[760px] table-fixed text-left">
                                <thead>
                                    <tr class="border-b border-[#1B1613]/[0.06] bg-white/35">
                                        <th class="{{ $tableHeading }} w-[26%]">Transaction</th>
                                        <th class="{{ $tableHeading }} w-[22%]">Date</th>
                                        <th class="{{ $tableHeading }} w-[16%]">Processed By</th>
                                        <th class="{{ $tableHeading }} w-[15%]">Payment</th>
                                        <th class="{{ $tableHeading }} w-[11%] text-right">Total</th>
                                        <th class="{{ $tableHeading }} w-[10%] text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sales as $sale)
                                        <tr class="border-b border-[#1B1613]/[0.06] last:border-0">
                                            <td class="truncate px-2.5 py-2 text-[10px] font-medium text-[#1B1613]" title="{{ $sale->transaction_number }}">{{ $sale->transaction_number }}</td>
                                            <td class="whitespace-nowrap px-2.5 py-2 text-[10px] text-[#1B1613]">{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                                            <td class="truncate px-2.5 py-2 text-[10px] text-[#1B1613]">{{ $sale->user->name ?? 'Unknown User' }}</td>
                                            <td class="truncate px-2.5 py-2 text-[10px] text-[#1B1613]">{{ $sale->payment->payment_method ?? 'No Payment' }}</td>
                                            <td class="whitespace-nowrap px-2.5 py-2 text-right text-[10px] font-semibold tabular-nums text-[#1B1613]">&#8369;{{ number_format($sale->total_amount, 2) }}</td>
                                            <td class="px-2 py-2 text-center">
                                                <span class="inline-flex rounded-full bg-[#88B063]/20 px-2 py-0.5 text-[8px] font-medium text-[#2A3A1D]">Completed</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-7 text-center text-[10px] text-[#5A6352]">No completed sales found for this period.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                </section>

                <section aria-labelledby="inventory-overview-title">
                    <div class="mb-2.5">
                        <h2 id="inventory-overview-title" class="font-serif text-base font-semibold">Inventory Overview</h2>
                        <p class="mt-0.5 text-[9px] text-[#5A6352]">Current stock levels and inventory condition.</p>
                    </div>

                    <div class="mb-3 grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3">
                        <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                            <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Products</p>
                            <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($totalProducts) }}</p>
                            <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Registered product records</p>
                        </article>
                        <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                            <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Stock Units</p>
                            <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($totalStockUnits) }}</p>
                            <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Current combined stock</p>
                        </article>
                        <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                            <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Low Stock Products</p>
                            <p class="mt-0.5 text-xl font-bold leading-none text-[#6B4E00] sm:text-2xl">{{ number_format($lowStockProducts->count()) }}</p>
                            <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Reorder level reached</p>
                        </article>
                        <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                            <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Out of Stock</p>
                            <p class="mt-0.5 text-xl font-bold leading-none text-[#B55235] sm:text-2xl">{{ number_format($outOfStockProducts->count()) }}</p>
                            <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Products with zero stock</p>
                        </article>
                    </div>

                    <div class="mb-3 grid gap-3 xl:grid-cols-2">
                        <section class="overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                            <div class="border-b border-[#1B1613]/[0.06] px-3 py-2.5 sm:px-4">
                                <h3 class="text-xs font-semibold">Low Stock Products</h3>
                                <p class="mt-0.5 text-[9px] text-[#5A6352]">Products at or below their reorder level.</p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[420px] text-left">
                                    <thead>
                                        <tr class="border-b border-[#1B1613]/[0.06] bg-white/35">
                                            <th class="{{ $tableHeading }}">Product</th>
                                            <th class="{{ $tableHeading }}">Category</th>
                                            <th class="{{ $tableHeading }} text-center">Stock</th>
                                            <th class="{{ $tableHeading }} text-center">Reorder</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($lowStockProducts as $product)
                                            <tr class="border-b border-[#1B1613]/[0.06] last:border-0">
                                                <td class="px-2.5 py-2 text-[10px] font-medium text-[#1B1613]">{{ $product->product_name }}</td>
                                                <td class="px-2.5 py-2 text-[10px] text-[#5A6352]">{{ $product->category->category_name ?? 'Uncategorized' }}</td>
                                                <td class="px-2.5 py-2 text-center text-[10px] font-semibold text-[#6B4E00]">{{ number_format($product->stock_quantity) }}</td>
                                                <td class="px-2.5 py-2 text-center text-[10px] text-[#5A6352]">{{ number_format($product->reorder_level) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-3 py-6 text-center text-[10px] text-[#5A6352]">No low-stock products found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <section class="overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                            <div class="border-b border-[#1B1613]/[0.06] px-3 py-2.5 sm:px-4">
                                <h3 class="text-xs font-semibold">Out-of-Stock Products</h3>
                                <p class="mt-0.5 text-[9px] text-[#5A6352]">Products that currently have no available stock.</p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[360px] text-left">
                                    <thead>
                                        <tr class="border-b border-[#1B1613]/[0.06] bg-white/35">
                                            <th class="{{ $tableHeading }}">Product</th>
                                            <th class="{{ $tableHeading }}">Category</th>
                                            <th class="{{ $tableHeading }} text-center">Current Stock</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($outOfStockProducts as $product)
                                            <tr class="border-b border-[#1B1613]/[0.06] last:border-0">
                                                <td class="px-2.5 py-2 text-[10px] font-medium text-[#1B1613]">{{ $product->product_name }}</td>
                                                <td class="px-2.5 py-2 text-[10px] text-[#5A6352]">{{ $product->category->category_name ?? 'Uncategorized' }}</td>
                                                <td class="px-2.5 py-2 text-center text-[10px] font-semibold text-[#B55235]">{{ number_format($product->stock_quantity) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-3 py-6 text-center text-[10px] text-[#5A6352]">No out-of-stock products found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>

                    <section class="overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                        <div class="border-b border-[#1B1613]/[0.06] px-3 py-2.5 sm:px-4">
                            <h3 class="text-xs font-semibold">Recent Inventory Movements</h3>
                            <p class="mt-0.5 text-[9px] text-[#5A6352]">Latest stock activities within the selected date range.</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[780px] table-fixed text-left">
                                <thead>
                                    <tr class="border-b border-[#1B1613]/[0.06] bg-white/35">
                                        <th class="{{ $tableHeading }} w-[18%]">Date</th>
                                        <th class="{{ $tableHeading }} w-[23%]">Product</th>
                                        <th class="{{ $tableHeading }} w-[14%]">Movement</th>
                                        <th class="{{ $tableHeading }} w-[10%] text-center">Quantity</th>
                                        <th class="{{ $tableHeading }} w-[12%] text-center">Previous Stock</th>
                                        <th class="{{ $tableHeading }} w-[11%] text-center">New Stock</th>
                                        <th class="{{ $tableHeading }} w-[12%]">Recorded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentMovements as $movement)
                                        @php
                                            $movementClasses = match ($movement->movement_type) {
                                                'stock_in' => 'bg-[#88B063]/20 text-[#2A3A1D]',
                                                'stock_out' => 'bg-[#D95D39]/15 text-[#9A3412]',
                                                default => 'bg-[#EAB308]/20 text-[#1B1613]',
                                            };
                                        @endphp
                                        <tr class="border-b border-[#1B1613]/[0.06] last:border-0">
                                            <td class="whitespace-nowrap px-2.5 py-2 text-[9px] text-[#5A6352]">
                                                {{ $movement->created_at ? \Carbon\Carbon::parse($movement->created_at)->format('M d, Y h:i A') : 'N/A' }}
                                            </td>
                                            <td class="truncate px-2.5 py-2 text-[10px] font-medium text-[#1B1613]">{{ $movement->product->product_name ?? 'Unavailable Product' }}</td>
                                            <td class="px-2.5 py-2">
                                                <span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-[8px] font-medium {{ $movementClasses }}">
                                                    {{ ucfirst(str_replace('_', ' ', $movement->movement_type)) }}
                                                </span>
                                            </td>
                                            <td class="px-2.5 py-2 text-center text-[10px] text-[#1B1613]">{{ number_format($movement->quantity) }}</td>
                                            <td class="px-2.5 py-2 text-center text-[10px] text-[#1B1613]">{{ number_format($movement->previous_stock) }}</td>
                                            <td class="px-2.5 py-2 text-center text-[10px] font-semibold text-[#1B1613]">{{ number_format($movement->new_stock) }}</td>
                                            <td class="truncate px-2.5 py-2 text-[9px] text-[#5A6352]">{{ $movement->user->name ?? 'Unknown User' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-6 text-center text-[10px] text-[#5A6352]">No inventory movements found for this period.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                </section>

            </section>
        </div>
    </div>

    <style>
        @media print {
            @page {
                margin: 12mm;
            }

            body {
                background: white !important;
            }

            body * {
                visibility: hidden;
            }

            #report-print-area,
            #report-print-area * {
                visibility: visible;
            }

            #report-print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
            }

            #report-print-area > div,
            #report-print-area section {
                box-shadow: none !important;
            }

            .no-print {
                display: none !important;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            tr {
                break-inside: avoid;
            }

            h2,
            h3 {
                break-after: avoid;
            }
        }
    </style>
</x-app-layout>
