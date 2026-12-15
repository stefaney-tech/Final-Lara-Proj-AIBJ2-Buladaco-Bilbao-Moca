<x-app-layout>
    @php
        $tableHeading = 'px-2.5 py-2.5 text-left text-[9px] font-semibold uppercase tracking-wider text-[#5A6352]';
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:py-7">
        <div class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="rounded-[1.5rem] bg-[#F4F7F0]/[0.90] p-4 text-[#1B1613] backdrop-blur-2xl sm:p-5">
                <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">Lately Café / Management</p>
                        <h1 class="mt-1 font-serif text-2xl font-bold leading-tight sm:text-3xl">Sales History</h1>
                        <p class="mt-0.5 text-[10px] text-[#5A6352] sm:text-xs">Review and track all recorded transactions.</p>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <span class="rounded-full border border-[#1B1613]/10 bg-[#88B063]/15 px-3 py-1.5 text-[10px] font-semibold text-[#2A3A1D] sm:text-xs">
                            {{ number_format($sales->total()) }} Transactions Found
                        </span>
                        <a href="{{ route('pos.index') }}"
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C] sm:text-xs">
                            <span aria-hidden="true" class="text-sm leading-none">+</span>
                            New Sale
                        </a>
                    </div>
                </header>

                @if (session('success'))
                    <div class="mt-4 rounded-xl bg-[#88B063]/20 px-4 py-2.5 text-xs font-medium text-[#2A3A1D]">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mt-4 rounded-xl bg-[#D95D39]/15 px-4 py-2.5 text-xs font-medium text-[#9A3412]">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="GET" action="{{ route('sales.index') }}"
                    class="mt-4 grid grid-cols-1 gap-2 rounded-xl border border-white/70 bg-white/55 p-3 sm:grid-cols-2 xl:grid-cols-[1.2fr_1.05fr_1fr_1fr_auto_auto] xl:items-end">
                    <div class="min-w-0">
                        <label for="search" class="field-label mb-1.5 text-[9px]">Transaction Number</label>
                        <input type="search" name="search" id="search" value="{{ request('search') }}"
                            placeholder="Search transaction..."
                            class="field-input w-full py-2 text-[10px]">
                    </div>

                    <div class="min-w-0">
                        <label for="status" class="field-label mb-1.5 text-[9px]">Sale Status</label>
                        <select name="status" id="status"
                            class="field-input w-full px-2.5 py-2 text-[10px]">
                            <option value="" class="bg-white text-[#1B1613]">All Statuses</option>
                            <option value="completed" class="bg-white text-[#1B1613]" @selected(request('status') === 'completed')>Completed</option>
                            <option value="voided" class="bg-white text-[#1B1613]" @selected(request('status') === 'voided')>Voided</option>
                        </select>
                    </div>

                    <div class="min-w-0">
                        <label for="date_from" class="field-label mb-1.5 text-[9px]">Date From</label>
                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                            class="field-input w-full py-2 text-[10px]">
                    </div>

                    <div class="min-w-0">
                        <label for="date_to" class="field-label mb-1.5 text-[9px]">Date To</label>
                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                            class="field-input w-full py-2 text-[10px]">
                    </div>

                    <button type="submit"
                        class="rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C]">
                        Apply Filters
                    </button>
                    <a href="{{ route('sales.index') }}"
                        class="rounded-full border border-[#1B1613]/15 bg-white/70 px-4 py-2 text-center text-[10px] font-medium text-[#1B1613] transition hover:bg-white">
                        Clear Filters
                    </a>
                </form>

                <section class="mt-3 overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px] table-fixed text-left">
                            <thead class="bg-white/35">
                                <tr class="border-b border-[#1B1613]/[0.06]">
                                    <th class="{{ $tableHeading }} w-[19%]">Transaction</th>
                                    <th class="{{ $tableHeading }} w-[18%]">Date</th>
                                    <th class="{{ $tableHeading }} w-[12%]">Processed By</th>
                                    <th class="{{ $tableHeading }} w-[8%] text-center">Items</th>
                                    <th class="{{ $tableHeading }} w-[14%]">Payment</th>
                                    <th class="{{ $tableHeading }} w-[10%] text-right">Total</th>
                                    <th class="{{ $tableHeading }} w-[10%] text-center">Status</th>
                                    <th class="{{ $tableHeading }} w-[9%] text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sales as $sale)
                                    <tr class="border-b border-[#1B1613]/[0.06] transition hover:bg-white/45">
                                        <td class="truncate px-2.5 py-2.5 text-[10px] font-medium text-[#1B1613]" title="{{ $sale->transaction_number }}">
                                            {{ $sale->transaction_number }}
                                        </td>
                                        <td class="whitespace-nowrap px-2.5 py-2.5 text-[10px] text-[#1B1613]">
                                            {{ $sale->created_at->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="truncate px-2.5 py-2.5 text-[10px] text-[#1B1613]">
                                            {{ $sale->user->name ?? 'Unknown User' }}
                                        </td>
                                        <td class="px-2.5 py-2.5 text-center text-[10px] tabular-nums text-[#1B1613]">
                                            {{ number_format($sale->sale_items_count) }}
                                        </td>
                                        <td class="truncate px-2.5 py-2.5 text-[10px] text-[#1B1613]">
                                            @if ($sale->payment)
                                                {{ $sale->payment->payment_method }} {{ ucfirst($sale->payment->payment_status) }}
                                            @else
                                                <span class="text-[#9A3412]">No Payment</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-2.5 py-2.5 text-right text-[10px] font-medium tabular-nums text-[#1B1613]">
                                            ₱{{ number_format($sale->total_amount, 2) }}
                                        </td>
                                        <td class="px-2 py-2.5 text-center">
                                            @if ($sale->status === 'completed')
                                                <span class="inline-flex whitespace-nowrap rounded-full bg-[#88B063]/20 px-2 py-0.5 text-[8px] font-medium text-[#2A3A1D]">
                                                    Completed
                                                </span>
                                            @else
                                                <span class="inline-flex whitespace-nowrap rounded-full bg-[#D95D39]/15 px-2 py-0.5 text-[8px] font-medium text-[#9A3412]">
                                                    Voided
                                                </span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-2.5 py-2.5 text-right">
                                            <a href="{{ route('sales.show', $sale) }}"
                                                class="text-[10px] font-medium text-[#1B1613] underline decoration-[#1B1613]/25 underline-offset-2 transition hover:text-[#4A6636]">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-5 py-10 text-center">
                                            <p class="text-xs font-medium text-[#1B1613]">No transactions found.</p>
                                            <p class="mt-1 text-[10px] text-[#5A6352]">Try changing your search or filters.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#1B1613]/[0.06] px-3 py-2.5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[9px] text-[#5A6352]">
                            Showing {{ $sales->firstItem() ?? 0 }} to {{ $sales->lastItem() ?? 0 }} of {{ number_format($sales->total()) }} results
                        </p>
                        {{ $sales->links('vendor.pagination.glass') }}
                    </div>
                </section>
            </section>
        </div>
    </div>
</x-app-layout>
