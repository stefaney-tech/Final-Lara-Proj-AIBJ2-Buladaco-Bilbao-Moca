<x-app-layout>
    @php
        $tableHeading = 'px-3 py-2.5 text-left text-[9px] font-semibold uppercase tracking-wider text-[#5A6352]';
        $actionLink = 'rounded-full border border-[#1B1613]/15 bg-white/70 px-3 py-1 text-[10px] font-medium text-[#1B1613] transition hover:bg-[#1B1613] hover:text-white';
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:py-7">
        <div class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="rounded-[1.5rem] bg-[#F4F7F0]/[0.90] p-4 text-[#1B1613] backdrop-blur-2xl sm:p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">Lately Café / Management</p>
                        <h1 class="mt-1 font-serif text-2xl font-bold leading-tight">Products</h1>
                        <p class="mt-0.5 text-[10px] text-[#5A6352]">Manage your café's products and their details.</p>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <span class="rounded-full border border-[#1B1613]/10 bg-white/60 px-3 py-1.5 text-[10px] font-semibold text-[#1B1613] sm:text-xs">
                            Total Products: {{ number_format($totalProducts) }}
                        </span>
                        <a href="{{ route('products.create') }}"
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C] sm:text-xs">
                            <span aria-hidden="true" class="text-sm leading-none">+</span>
                            Add Product
                        </a>
                    </div>
                </div>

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

                <form method="GET" action="{{ route('products.index') }}"
                    class="mt-3 flex flex-col gap-2 rounded-xl border border-white/70 bg-white/55 p-2 sm:flex-row sm:items-center">
                    <label for="product-search" class="sr-only">Search product name</label>
                    <div class="relative min-w-0 flex-1">
                        <svg aria-hidden="true" class="absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#5A6352]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>
                        <input id="product-search" type="search" name="search" value="{{ request('search') }}"
                            placeholder="Search product name..."
                            class="field-input w-full py-2 pl-9 pr-3 text-xs">
                    </div>
                    <div class="flex gap-2 sm:shrink-0">
                        <button type="submit"
                            class="flex-1 rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C] sm:flex-none sm:text-xs">
                            Search
                        </button>
                        <a href="{{ route('products.index') }}"
                            class="flex-1 rounded-full border border-[#1B1613]/15 bg-white/70 px-4 py-2 text-center text-[10px] font-medium text-[#1B1613] transition hover:bg-white sm:flex-none sm:text-xs">
                            Reset
                        </a>
                    </div>
                </form>

                <section class="mt-3 overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                    <div class="px-3 py-2.5">
                        <h2 class="text-sm font-semibold">Product List</h2>
                        <p class="mt-0.5 text-[9px] text-[#5A6352]">View and manage your registered products.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] table-fixed text-left">
                            <thead class="bg-[#1B1613]/[0.035]">
                                <tr class="border-y border-[#1B1613]/[0.07]">
                                    <th class="{{ $tableHeading }} w-[39%]">Product</th>
                                    <th class="{{ $tableHeading }} w-[15%]">Category</th>
                                    <th class="{{ $tableHeading }} w-[11%]">Price</th>
                                    <th class="{{ $tableHeading }} w-[9%]">Stock</th>
                                    <th class="{{ $tableHeading }} w-[13%]">Status</th>
                                    <th class="{{ $tableHeading }} w-[13%] text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    @php
                                        if ((int) $product->stock_quantity === 0) {
                                            $stockLabel = 'Out of Stock';
                                            $stockClasses = 'bg-[#D95D39]/15 text-[#9A3412]';
                                        } elseif ($product->stock_quantity <= $product->reorder_level) {
                                            $stockLabel = 'Low Stock';
                                            $stockClasses = 'bg-[#EAB308]/20 text-[#1B1613]';
                                        } else {
                                            $stockLabel = 'In Stock';
                                            $stockClasses = 'bg-[#88B063]/20 text-[#2A3A1D]';
                                        }
                                    @endphp
                                    <tr class="border-b border-[#1B1613]/[0.06] transition hover:bg-white/45">
                                        <td class="px-3 py-2">
                                            <div class="flex min-w-0 items-center gap-2">
                                                @if ($product->image)
                                                    <img src="{{ asset('storage/' . $product->image) }}"
                                                        alt="" loading="lazy"
                                                        class="h-7 w-7 shrink-0 rounded-full object-cover">
                                                @else
                                                    <span aria-hidden="true" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#E2E8DC] text-sm">
                                                        @switch($product->category?->category_name)
                                                            @case('Coffee') ☕ @break
                                                            @case('Pastries') 🥐 @break
                                                            @case('Sandwiches') 🥪 @break
                                                            @case('Tea') 🍵 @break
                                                            @default 🥤
                                                        @endswitch
                                                    </span>
                                                @endif
                                                <span class="min-w-0">
                                                    <span class="block truncate text-[11px] font-medium text-[#1B1613]">
                                                        {{ $product->product_name }}
                                                    </span>
                                                    <span class="block text-[8px] leading-tight text-[#5A6352]">Product #{{ $product->id }}</span>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="truncate px-3 py-2 text-[11px] text-[#1B1613]">
                                            {{ $product->category?->category_name ?? 'Uncategorized' }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-2 text-[11px] font-medium tabular-nums text-[#1B1613]">
                                            &#8369;{{ number_format($product->price, 2) }}
                                        </td>
                                        <td class="px-3 py-2 text-[11px] tabular-nums text-[#1B1613]">
                                            {{ number_format($product->stock_quantity) }}
                                        </td>
                                        <td class="px-3 py-2">
                                            <span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-[9px] font-medium {{ $stockClasses }}">
                                                {{ $stockLabel }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2">
                                            <div class="flex justify-end gap-1">
                                                <a href="{{ route('products.show', $product) }}" class="{{ $actionLink }}">View</a>
                                                <a href="{{ route('products.edit', $product) }}" class="{{ $actionLink }}">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-xs text-[#5A6352]">
                                            @if (request()->filled('search'))
                                                No products match "{{ request('search') }}".
                                            @else
                                                No products have been registered yet.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#1B1613]/[0.06] px-3 py-2.5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[9px] text-[#5A6352]">
                            Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ number_format($products->total()) }} results
                        </p>
                        {{ $products->links('vendor.pagination.glass') }}
                    </div>
                </section>
            </section>
        </div>

    </div>
</x-app-layout>
