<x-app-layout>
    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:py-7">
        <div class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="rounded-[1.5rem] bg-[#F4F7F0]/[0.90] p-4 text-[#1B1613] backdrop-blur-2xl sm:p-5">
                <header class="mb-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">Lately Café / Management</p>
                    <h1 class="mt-1 font-serif text-2xl font-bold leading-tight sm:text-3xl">Transaction Details</h1>
                    <p class="mt-0.5 text-sm text-[#5A6352]">Review the complete details of this transaction.</p>
                </header>

                {{-- Page Actions --}}
                <div class="no-print mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                <a href="{{ route('sales.index') }}"
                    class="inline-flex items-center text-sm font-medium text-[#1B1613] transition hover:text-[#4A6636]">
                    &larr; Back to Sales History
                </a>

                <div class="flex flex-wrap items-center gap-2">

                    {{-- Void Transaction Button --}}
                    @if ($sale->status === 'completed')
                    <button type="button" x-on:click="$dispatch('open-modal', 'confirm-sale-void')"
                        class="btn-danger">
                        Void Transaction
                    </button>

                    <x-modal name="confirm-sale-void" maxWidth="md">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="font-serif text-xl font-bold text-[#1B1613]">Void this transaction?</h2>
                                <p class="mt-1 text-sm text-[#5A6352]">
                                    Sold quantities will be returned to inventory. This action cannot be undone.
                                </p>
                            </div>
                            <button type="button" x-on:click="$dispatch('close')" aria-label="Close void transaction dialog"
                                class="shrink-0 rounded-full p-2 text-[#1B1613] transition hover:bg-[#1B1613]/10">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form method="POST" action="{{ route('sales.void', $sale) }}" class="mt-6 flex justify-end gap-3">
                            @csrf
                            <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                            <button type="submit" class="btn-danger">Void Transaction</button>
                        </form>
                    </x-modal>
                    @endif

                    {{-- Print Receipt Button --}}
                    <button type="button" onclick="window.print()"
                        class="btn-primary">
                        Print Receipt
                    </button>

                    </div>

            </div>


            {{-- Success Message --}}
            @if (session('success'))
            <div role="status" class="mb-5 rounded-2xl bg-[#88B063]/20 px-4 py-3 text-sm font-semibold text-[#2A3A1D] no-print">
                {{ session('success') }}
            </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
            <div role="alert" class="mb-5 rounded-2xl bg-[#D95D39]/15 px-4 py-3 text-sm font-semibold text-[#9A3412] no-print">
                {{ session('error') }}
            </div>
            @endif

            {{-- Transaction Information --}}
            <div class="mb-4 overflow-hidden rounded-2xl border border-[#1B1613]/[0.07] bg-white/50 shadow-sm">

                <div
                    class="flex flex-col justify-between gap-4 border-b border-[#1B1613]/10 p-6 sm:flex-row sm:items-center">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Transaction Number
                        </p>

                        <h3 class="mt-1 text-xl font-bold text-[#1B1613]">
                            {{ $sale->transaction_number }}
                        </h3>

                        <p class="mt-2 text-sm text-[#5A6352]">
                            {{ $sale->created_at->format('F d, Y') }}
                            &bull;
                            {{ $sale->created_at->format('h:i A') }}
                        </p>
                    </div>

                    <div>
                        @if ($sale->status === 'completed')
                        <span
                            class="inline-flex rounded-full bg-[#88B063]/20 px-4 py-2 text-sm font-semibold text-[#2A3A1D]">
                            Completed
                        </span>
                        @else
                        <span class="inline-flex rounded-full bg-[#D95D39]/15 px-4 py-2 text-sm font-semibold text-[#9A3412]">
                            Voided
                        </span>
                        @endif
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Processed By
                        </p>

                        <p class="mt-2 font-semibold text-[#1B1613]">
                            {{ $sale->user->name ?? 'Unknown User' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Number of Items
                        </p>

                        <p class="mt-2 font-semibold text-[#1B1613]">
                            {{ $sale->saleItems->count() }} item(s)
                        </p>
                    </div>

                </div>

            </div>

            {{-- Purchased Products --}}
            <div class="mb-4 overflow-hidden rounded-2xl border border-[#1B1613]/[0.07] bg-white/50 shadow-sm">

                <div class="border-b border-[#1B1613]/10 px-6 py-5">
                    <h3 class="font-serif text-xl font-bold text-[#1B1613]">
                        Purchased Products
                    </h3>

                    <p class="mt-1 text-sm text-[#5A6352]">
                        Products included in this transaction.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#1B1613]/10">

                        <thead class="bg-[#E9EEE3]">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                                    Product
                                </th>

                                <th
                                    class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                                    Quantity
                                </th>

                                <th
                                    class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                                    Unit Price
                                </th>

                                <th
                                    class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                                    Subtotal
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#1B1613]/10">

                            @forelse ($sale->saleItems as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#1B1613]">
                                        {{ $item->product->product_name ?? 'Unavailable Product' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-center text-sm text-[#5A6352]">
                                    {{ $item->quantity }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-[#5A6352]">
                                    &#8369;{{ number_format($item->unit_price, 2) }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-[#1B1613]">
                                    &#8369;{{ number_format($item->subtotal, 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-[#5A6352]">
                                    No purchased items found.
                                </td>
                            </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

                {{-- Total Amount --}}
                <div class="flex justify-between border-t border-[#1B1613]/10 bg-white/70 px-6 py-5">
                    <span class="font-semibold text-[#1B1613]">
                        Total Amount
                    </span>

                    <span class="text-xl font-bold text-[#1B1613]">
                        &#8369;{{ number_format($sale->total_amount, 2) }}
                    </span>
                </div>

            </div>

            {{-- Payment Information --}}
            <div class="mb-4 rounded-2xl border border-[#1B1613]/[0.07] bg-white/50 p-6 shadow-sm">

                <h3 class="font-serif text-xl font-bold text-[#1B1613]">
                    Payment Information
                </h3>

                <p class="mt-1 text-sm text-[#5A6352]">
                    Payment details recorded for this transaction.
                </p>

                @if ($sale->payment)

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Payment Method
                        </p>

                        <p class="mt-2 font-semibold text-[#1B1613]">
                            {{ $sale->payment->payment_method }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Payment Status
                        </p>

                        <p class="mt-2 font-semibold text-[#1B1613]">
                            {{ ucfirst($sale->payment->payment_status) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Amount Paid
                        </p>

                        <p class="mt-2 font-semibold text-[#1B1613]">
                            &#8369;{{ number_format($sale->payment->amount_paid, 2) }}
                        </p>
                    </div>

                    @if ($sale->payment->payment_method === 'Cash')

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Amount Received
                        </p>

                        <p class="mt-2 font-semibold text-[#1B1613]">
                            &#8369;{{ number_format($sale->payment->amount_received ?? 0, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Change
                        </p>

                        <p class="mt-2 font-semibold text-[#1B1613]">
                            &#8369;{{ number_format($sale->payment->change_amount ?? 0, 2) }}
                        </p>
                    </div>

                    @endif

                </div>

                @else

                <div class="mt-5 rounded-2xl bg-[#D95D39]/15 px-4 py-3 text-sm font-medium text-[#9A3412]">
                    No payment record is associated with this transaction.
                </div>

                @endif

            </div>

            {{-- Receipt Footer --}}
            <div class="rounded-2xl border border-[#1B1613]/[0.07] bg-white/50 px-6 py-8 text-center shadow-sm">

                <h3 class="font-serif text-2xl font-bold text-[#1B1613]">
                    Lately.
                </h3>

                <p class="mt-1 text-xs font-semibold tracking-[0.2em] text-[#5A6352]">
                    CAFÉ
                </p>

                <p class="mt-2 text-sm text-[#5A6352]">
                    Thank you for choosing Lately Café.
                </p>

                <p class="mt-4 text-xs text-[#5A6352]">
                    Transaction: {{ $sale->transaction_number }}
                </p>

            </div>

            </section>
        </div>
    </div>

    {{-- Print Styling --}}
    <style>
    @media print {

        @page {
            margin: 15mm;
        }

        body {
            background: white !important;
        }

        body * {
            visibility: hidden;
        }

        .min-h-screen,
        .min-h-screen * {
            visibility: visible;
        }

        .min-h-screen {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            min-height: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        .no-print {
            display: none !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .rounded-2xl {
            border-radius: 0 !important;
        }

        table {
            width: 100%;
        }

        tr {
            page-break-inside: avoid;
        }
    }
    </style>

</x-app-layout>