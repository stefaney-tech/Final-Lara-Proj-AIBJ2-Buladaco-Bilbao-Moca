<x-app-layout>
    @php
        $tableHeading = 'px-2.5 py-2 text-left text-[9px] font-semibold uppercase tracking-wider text-[#5A6352]';
        $movementTypes = [
            ['stock_in', 'Stock In'],
            ['stock_out', 'Stock Out'],
            ['adjustment', 'Adjustment'],
        ];
        $stockTabParams = array_filter([
            'product_search' => request('product_search'),
            'movement_product_id' => request('movement_product_id'),
            'movement_type' => request('movement_type'),
        ], fn ($value) => $value !== null && $value !== '');
        $stockSearchResetParams = array_filter([
            'stock_status' => request('stock_status'),
            'movement_product_id' => request('movement_product_id'),
            'movement_type' => request('movement_type'),
        ], fn ($value) => $value !== null && $value !== '');
        $movementTypesForFilter = [
            ['stock_in', 'Stock In'],
            ['stock_out', 'Stock Out'],
            ['adjustment', 'Adjustment'],
        ];
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:py-7">
        <div class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="rounded-[1.5rem] bg-[#F4F7F0]/[0.90] p-4 text-[#1B1613] backdrop-blur-2xl sm:p-5">
                <header class="mb-4">
                    <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">Lately Café Management / Inventory</p>
                    <h1 class="mt-1 font-serif text-2xl font-bold leading-tight sm:text-3xl">Inventory Management</h1>
                    <p class="mt-0.5 text-[10px] text-[#5A6352] sm:text-xs">Monitor product stocks and track inventory movements.</p>
                </header>

                @if (session('success'))
                    <div class="mb-4 rounded-xl bg-[#88B063]/20 px-4 py-2.5 text-xs font-medium text-[#2A3A1D]">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-[#D95D39]/15 px-4 py-2.5 text-xs text-[#9A3412]">
                        <p class="font-semibold">Please check the following:</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4 grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3">
                    <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                        <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Products</p>
                        <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($products->count()) }}</p>
                        <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Products registered in system</p>
                    </article>
                    <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                        <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Total Units in Stock</p>
                        <p class="mt-0.5 text-xl font-bold leading-none text-[#1B1613] sm:text-2xl">{{ number_format($products->sum('stock_quantity')) }}</p>
                        <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Combined stock quantity</p>
                    </article>
                    <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                        <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Low Stock</p>
                        <p class="mt-0.5 text-xl font-bold leading-none text-[#6B4E00] sm:text-2xl">
                            {{ number_format($products->filter(fn ($product) => $product->stock_quantity > 0 && $product->stock_quantity <= $product->reorder_level)->count()) }}
                        </p>
                        <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">Reached reorder level</p>
                    </article>
                    <article class="rounded-xl border border-white/70 bg-[#F4F7F0]/[0.84] px-3 py-2.5 shadow-sm sm:px-4">
                        <p class="text-[9px] text-[#5A6352] sm:text-[10px]">Out of Stock</p>
                        <p class="mt-0.5 text-xl font-bold leading-none text-[#B55235] sm:text-2xl">
                            {{ number_format($products->where('stock_quantity', 0)->count()) }}
                        </p>
                        <p class="mt-1 text-[8px] text-[#5A6352] sm:text-[9px]">No available units</p>
                    </article>
                </div>

                <div class="grid gap-3 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.8fr)]">
                    <section class="rounded-xl border border-white/15 bg-[#1B1613] p-4 text-white shadow-lg sm:p-5">
                        <div class="mb-4">
                            <h2 class="font-serif text-base font-semibold">Record Stock Movement</h2>
                            <p class="mt-1 text-[10px] leading-relaxed text-white/75">Add stock, remove stock, or correct the actual stock count.</p>
                        </div>

                        <form action="{{ route('inventory.store') }}" method="POST" class="space-y-3">
                            @csrf

                            <div>
                                <label for="movement-product" class="mb-1.5 block text-[10px] font-semibold text-white">Select Product</label>
                                <select id="movement-product" name="product_id" required
                                    class="[color-scheme:dark] w-full rounded-2xl border {{ $errors->has('product_id') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-3 py-2 text-[10px] text-white focus:border-[#98C370] focus:ring-2 focus:ring-[#98C370]/20">
                                    <option value="" class="bg-white text-[#1B1613]">Choose a product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" class="bg-white text-[#1B1613]" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->product_name }} ({{ $product->stock_quantity }} in stock)
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <p class="mt-1 text-[10px] font-medium text-[#FFB59E]">{{ $message }}</p>
                                @enderror
                            </div>

                            <fieldset>
                                <legend class="mb-1.5 block text-[10px] font-semibold text-white">Movement Type</legend>
                                <div class="grid grid-cols-3 gap-1 rounded-full border {{ $errors->has('movement_type') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.08] p-1">
                                    @foreach ($movementTypes as [$value, $label])
                                        <label class="cursor-pointer text-center">
                                            <input class="peer sr-only" type="radio" name="movement_type" value="{{ $value }}"
                                                {{ old('movement_type') === $value ? 'checked' : '' }} required>
                                            <span class="block rounded-full px-1 py-1.5 text-[9px] text-white/75 transition peer-checked:bg-[#98C370] peer-checked:font-semibold peer-checked:text-[#1B1613]">
                                                {{ $label }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('movement_type')
                                    <p class="mt-1 text-[10px] font-medium text-[#FFB59E]">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <div>
                                <label for="movement-quantity" class="mb-1.5 block text-[10px] font-semibold text-white">Quantity / Actual Stock Count</label>
                                <div class="flex items-center rounded-2xl border {{ $errors->has('quantity') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10]">
                                    <button type="button" data-quantity-step="-1" aria-label="Decrease quantity"
                                        class="flex h-9 w-10 items-center justify-center text-base text-white/75 transition hover:text-white">−</button>
                                    <input id="movement-quantity" type="number" name="quantity" min="0" step="1"
                                        value="{{ old('quantity') }}" placeholder="Enter quantity" required
                                        class="h-9 min-w-0 flex-1 [color-scheme:dark] border-0 bg-transparent px-2 text-center text-xs text-white placeholder-white/60 focus:ring-0">
                                    <button type="button" data-quantity-step="1" aria-label="Increase quantity"
                                        class="flex h-9 w-10 items-center justify-center text-base text-white/75 transition hover:text-white">+</button>
                                </div>
                                <p class="mt-1 text-[9px] leading-relaxed text-white/75">For Stock In/Out, enter the units. For Adjustment, enter the actual physical stock count.</p>
                                @error('quantity')
                                    <p class="mt-1 text-[10px] font-medium text-[#FFB59E]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="movement-remarks" class="mb-1.5 block text-[10px] font-semibold text-white">Remarks (Optional)</label>
                                <textarea id="movement-remarks" name="remarks" maxlength="255" rows="4"
                                    placeholder="e.g., Supplier delivery, damaged goods, routine recount..."
                                    class="w-full [color-scheme:dark] resize-y rounded-2xl border {{ $errors->has('remarks') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-3 py-2 text-[10px] text-white placeholder-white/60 focus:border-[#98C370] focus:ring-2 focus:ring-[#98C370]/20">{{ old('remarks') }}</textarea>
                                @error('remarks')
                                    <p class="mt-1 text-[10px] font-medium text-[#FFB59E]">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="w-full rounded-full bg-[#98C370] px-4 py-2 text-[10px] font-semibold text-[#1B1613] transition hover:bg-[#A9CE7F]">
                                Record Movement
                            </button>
                        </form>
                    </section>

                    <section class="overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                        <div class="flex flex-col gap-3 border-b border-[#1B1613]/[0.06] px-3 py-3 sm:px-4">
                            <div>
                                <h2 class="font-serif text-base font-semibold">Product Stock Overview</h2>
                                <p class="mt-0.5 text-[9px] text-[#5A6352]">Current stock levels and replenishment status.</p>
                            </div>

                            <form action="{{ route('inventory.index') }}" method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                <input type="hidden" name="stock_status" value="{{ request('stock_status') }}">
                                <input type="hidden" name="movement_product_id" value="{{ request('movement_product_id') }}">
                                <input type="hidden" name="movement_type" value="{{ request('movement_type') }}">
                                <label for="product-search" class="sr-only">Search product name</label>
                                <div class="relative min-w-0 flex-1">
                                    <svg aria-hidden="true" class="absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#5A6352]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="11" cy="11" r="7" />
                                        <path stroke-linecap="round" d="m16 16 4 4" />
                                    </svg>
                                    <input id="product-search" type="search" name="product_search" value="{{ request('product_search') }}"
                                        placeholder="Search product name..."
                                        class="field-input w-full py-1.5 pl-8 pr-3 text-[10px]">
                                </div>
                                <button type="submit"
                                    class="rounded-full bg-[#1B1613] px-3.5 py-1.5 text-[10px] font-semibold text-white transition hover:bg-[#26201C]">
                                    Search
                                </button>
                                @if (request()->filled('product_search'))
                                    <a href="{{ route('inventory.index', $stockSearchResetParams) }}"
                                        class="rounded-full border border-[#1B1613]/15 bg-white/70 px-3.5 py-1.5 text-center text-[10px] font-medium text-[#1B1613] transition hover:bg-white">
                                        Reset
                                    </a>
                                @endif
                            </form>

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-[9px] text-[#5A6352]">Filter stock status</p>
                                <nav aria-label="Filter products by stock status" class="flex items-center gap-0.5 rounded-full border border-[#1B1613]/[0.07] bg-[#1B1613]/[0.035] p-0.5">
                                    @foreach ([['all', 'All'], ['low_stock', 'Low Stock'], ['out_of_stock', 'Out of Stock']] as [$status, $label])
                                        @php
                                            $params = $stockTabParams;
                                            if ($status !== 'all') {
                                                $params['stock_status'] = $status;
                                            }
                                        @endphp
                                        <a href="{{ route('inventory.index', $params) }}"
                                            @if (($status === 'all' && ! request()->filled('stock_status')) || request('stock_status') === $status) aria-current="page" @endif
                                            class="rounded-full px-2.5 py-1 text-[9px] transition {{ (($status === 'all' && ! request()->filled('stock_status')) || request('stock_status') === $status) ? 'bg-white text-[#1B1613] shadow-sm' : 'text-[#5A6352] hover:bg-white/60' }}">
                                            {{ $label }}
                                        </a>
                                    @endforeach
                                </nav>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[620px] table-fixed text-left">
                                <thead class="bg-white/35">
                                    <tr class="border-b border-[#1B1613]/[0.06]">
                                        <th class="{{ $tableHeading }} w-[30%]">Product</th>
                                        <th class="{{ $tableHeading }} w-[17%]">Category</th>
                                        <th class="{{ $tableHeading }} w-[12%] text-center">Current Stock</th>
                                        <th class="{{ $tableHeading }} w-[13%] text-center">Reorder Level</th>
                                        <th class="{{ $tableHeading }} w-[14%] text-center">Status</th>
                                        <th class="{{ $tableHeading }} w-[14%] text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($stockProducts as $product)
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
                                            <td class="truncate px-2.5 py-2.5 text-[10px] font-medium text-[#1B1613]">{{ $product->product_name }}</td>
                                            <td class="truncate px-2.5 py-2.5 text-[10px] text-[#1B1613]">{{ $product->category?->category_name ?? 'Uncategorized' }}</td>
                                            <td class="px-2.5 py-2.5 text-center text-[10px] tabular-nums text-[#1B1613]">{{ number_format($product->stock_quantity) }}</td>
                                            <td class="px-2.5 py-2.5 text-center text-[10px] tabular-nums text-[#1B1613]">{{ number_format($product->reorder_level) }}</td>
                                            <td class="px-2 py-2.5 text-center">
                                                <span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-[8px] font-medium {{ $stockClasses }}">{{ $stockLabel }}</span>
                                            </td>
                                            <td class="px-2.5 py-2.5 text-right">
                                                <a href="{{ route('products.show', $product) }}" class="whitespace-nowrap text-[9px] font-medium text-[#1B1613] underline decoration-[#1B1613]/25 underline-offset-2 transition hover:text-[#4A6636]">
                                                    View Details
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-8 text-center text-[10px] text-[#5A6352]">
                                                @if (request()->filled('product_search'))
                                                    No products match "{{ request('product_search') }}".
                                                @elseif (request('stock_status') === 'low_stock')
                                                    No low-stock products found.
                                                @elseif (request('stock_status') === 'out_of_stock')
                                                    No out-of-stock products found.
                                                @else
                                                    No products found.
                                                @endif
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-col gap-2 border-t border-[#1B1613]/[0.06] px-3 py-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-[9px] text-[#5A6352]">
                                Showing {{ $stockProducts->firstItem() ?? 0 }} to {{ $stockProducts->lastItem() ?? 0 }} of {{ number_format($stockProducts->total()) }} results
                            </p>
                            {{ $stockProducts->links('vendor.pagination.glass') }}
                        </div>
                    </section>
                </div>

                <section class="mt-3 overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                    <div class="border-b border-[#1B1613]/[0.06] px-3 py-3 sm:px-4">
                        <div class="mb-3">
                            <h2 class="font-serif text-base font-semibold">Recent Inventory Movements</h2>
                            <p class="mt-0.5 text-[9px] text-[#5A6352]">History of stock changes recorded in the system.</p>
                        </div>

                        <form action="{{ route('inventory.index') }}" method="GET" class="grid gap-2 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                            <input type="hidden" name="product_search" value="{{ request('product_search') }}">
                            <input type="hidden" name="stock_status" value="{{ request('stock_status') }}">
                            <div>
                                <label for="movement-product-filter" class="field-label mb-1 text-[9px]">Filter by Product</label>
                                <select id="movement-product-filter" name="movement_product_id"
                                    class="field-input w-full px-2.5 py-1.5 text-[10px]">
                                    <option value="" class="bg-white text-[#1B1613]">All Products</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" class="bg-white text-[#1B1613]" {{ request('movement_product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->product_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="movement-type-filter" class="field-label mb-1 text-[9px]">Filter by Movement Type</label>
                                <select id="movement-type-filter" name="movement_type"
                                    class="field-input w-full px-2.5 py-1.5 text-[10px]">
                                    <option value="" class="bg-white text-[#1B1613]">All Movement Types</option>
                                    @foreach ($movementTypesForFilter as [$value, $label])
                                        <option value="{{ $value }}" class="bg-white text-[#1B1613]" {{ request('movement_type') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="rounded-full bg-[#1B1613] px-3.5 py-1.5 text-[10px] font-semibold text-white transition hover:bg-[#26201C]">
                                    Apply Filters
                                </button>
                                @if (request()->filled('movement_product_id') || request()->filled('movement_type'))
                                    <a href="{{ route('inventory.index', array_filter([
                                        'product_search' => request('product_search'),
                                        'stock_status' => request('stock_status'),
                                    ], fn ($value) => $value !== null && $value !== '')) }}"
                                        class="rounded-full border border-[#1B1613]/15 bg-white/70 px-3.5 py-1.5 text-center text-[10px] font-medium text-[#1B1613] transition hover:bg-white">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[950px] table-fixed text-left">
                            <thead class="bg-white/35">
                                <tr class="border-b border-[#1B1613]/[0.06]">
                                    <th class="{{ $tableHeading }} w-[14%]">Date</th>
                                    <th class="{{ $tableHeading }} w-[20%]">Product</th>
                                    <th class="{{ $tableHeading }} w-[12%]">Movement</th>
                                    <th class="{{ $tableHeading }} w-[8%] text-center">Quantity</th>
                                    <th class="{{ $tableHeading }} w-[9%] text-center">Previous Stock</th>
                                    <th class="{{ $tableHeading }} w-[9%] text-center">New Stock</th>
                                    <th class="{{ $tableHeading }} w-[10%]">Recorded By</th>
                                    <th class="{{ $tableHeading }} w-[18%]">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($movements as $movement)
                                    @php
                                        $movementClasses = match ($movement->movement_type) {
                                            'stock_in' => 'bg-[#88B063]/20 text-[#2A3A1D]',
                                            'stock_out' => 'bg-[#D95D39]/15 text-[#9A3412]',
                                            default => 'bg-[#EAB308]/20 text-[#1B1613]',
                                        };
                                    @endphp
                                    <tr class="border-b border-[#1B1613]/[0.06] transition hover:bg-white/45">
                                        <td class="px-2.5 py-2.5 text-[9px] text-[#5A6352]">{{ \Carbon\Carbon::parse($movement->created_at)->format('M d, Y · h:i A') }}</td>
                                        <td class="truncate px-2.5 py-2.5 text-[10px] font-medium text-[#1B1613]">{{ $movement->product->product_name ?? 'Product unavailable' }}</td>
                                        <td class="px-2.5 py-2.5">
                                            <span class="inline-flex whitespace-nowrap rounded-full px-2 py-0.5 text-[8px] font-medium {{ $movementClasses }}">
                                                {{ ucwords(str_replace('_', ' ', $movement->movement_type)) }}
                                            </span>
                                        </td>
                                        <td class="px-2.5 py-2.5 text-center text-[10px] tabular-nums text-[#1B1613]">{{ number_format($movement->quantity) }}</td>
                                        <td class="px-2.5 py-2.5 text-center text-[10px] tabular-nums text-[#1B1613]">{{ number_format($movement->previous_stock) }}</td>
                                        <td class="px-2.5 py-2.5 text-center text-[10px] font-semibold tabular-nums text-[#1B1613]">{{ number_format($movement->new_stock) }}</td>
                                        <td class="truncate px-2.5 py-2.5 text-[9px] text-[#5A6352]">{{ $movement->user->name ?? 'Unknown' }}</td>
                                        <td class="truncate px-2.5 py-2.5 text-[9px] text-[#5A6352]" title="{{ $movement->remarks }}">{{ $movement->remarks ?: '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-[10px] text-[#5A6352]">No inventory movements recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[#1B1613]/[0.06] px-3 py-2 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[9px] text-[#5A6352]">
                            Showing {{ $movements->firstItem() ?? 0 }} to {{ $movements->lastItem() ?? 0 }} of {{ number_format($movements->total()) }} results
                        </p>
                        {{ $movements->links('vendor.pagination.glass') }}
                    </div>
                </section>
            </section>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-quantity-step]').forEach((button) => {
            button.addEventListener('click', () => {
                const quantity = document.getElementById('movement-quantity');
                const current = Number.parseInt(quantity.value || '0', 10);
                quantity.value = String(Math.max(0, current + Number(button.dataset.quantityStep)));
            });
        });
    </script>
</x-app-layout>
