<x-app-layout>
    <div class="bg-transparent px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">

            <div class="mb-8">
                <a href="{{ route('products.index') }}" class="text-sm font-medium text-white/90 hover:text-white">
                    ← Back to Products
                </a>

                <p class="mt-5 text-sm font-medium uppercase tracking-[0.2em] text-white/90">
                    Lately Café / Management
                </p>

                <h1 class="mt-2 font-serif text-4xl text-white">
                    Product Details
                </h1>

                <p class="mt-2 text-sm text-white/90">
                    View the information and current stock status of this product.
                </p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E2E8DC] bg-[#F4F7F0]/[0.90]">

                <!-- Product Header -->
                <div class="border-b border-[#E2E8DC] p-6 sm:p-8">
                    <div class="flex flex-col gap-6 md:flex-row md:items-center">

                        @if ($product->image)
                        <div class="flex h-64 w-full shrink-0 items-center justify-center rounded-2xl bg-white p-3 sm:h-80 sm:w-80">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}"
                                class="h-full max-h-[28rem] w-full max-w-[28rem] object-contain">
                        </div>
                        @else
                        <div
                            class="flex h-64 w-full shrink-0 items-center justify-center rounded-2xl bg-[#E9EEE3] text-5xl text-[#5A6352] sm:h-80 sm:w-80">
                            ☕
                        </div>
                        @endif

                        <div class="flex-1">
                            <p class="text-xs font-medium uppercase tracking-wider text-[#5A6352]">
                                Product #{{ $product->id }}
                            </p>

                            <h2 class="mt-2 font-serif text-3xl text-[#1B1613]">
                                {{ $product->product_name }}
                            </h2>

                            <p class="mt-2 text-sm text-[#5A6352]">
                                {{ $product->category->category_name }}
                            </p>

                            <p class="mt-4 text-2xl font-semibold text-[#4A6636]">
                                ₱{{ number_format($product->price, 2) }}
                            </p>
                        </div>

                        <a href="{{ route('products.edit', $product) }}"
                            class="btn-primary">
                            Edit Product
                        </a>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 sm:p-8">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Product Name
                        </p>
                        <p class="mt-2 font-medium text-[#1B1613]">
                            {{ $product->product_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Category
                        </p>
                        <p class="mt-2 font-medium text-[#1B1613]">
                            {{ $product->category->category_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Selling Price
                        </p>
                        <p class="mt-2 font-medium text-[#1B1613]">
                            ₱{{ number_format($product->price, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Current Stock
                        </p>
                        <p class="mt-2 font-medium text-[#1B1613]">
                            {{ $product->stock_quantity }} units
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Reorder Level
                        </p>
                        <p class="mt-2 font-medium text-[#1B1613]">
                            {{ $product->reorder_level }} units
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Stock Status
                        </p>
                        <div class="mt-2">
                            @if ($product->stock_quantity == 0)
                            <span class="rounded-full bg-[#D95D39]/15 px-3 py-1 text-xs font-medium text-[#9A3412]">
                                Out of Stock
                            </span>
                            @elseif ($product->stock_quantity <= $product->reorder_level)
                                <span class="rounded-full bg-[#EAB308]/25 px-3 py-1 text-xs font-medium text-[#6B4E00]">
                                    Low Stock
                                </span>
                                @else
                                <span class="rounded-full bg-[#88B063]/20 px-3 py-1 text-xs font-medium text-[#2A3A1D]">
                                    In Stock
                                </span>
                                @endif
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Description
                        </p>
                        <p class="mt-2 whitespace-pre-line text-sm text-[#1B1613]">
                            {{ $product->description ?: 'No description provided.' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Date Created
                        </p>
                        <p class="mt-2 text-sm text-[#1B1613]">
                            {{ $product->created_at->format('M d, Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#5A6352]">
                            Last Updated
                        </p>
                        <p class="mt-2 text-sm text-[#1B1613]">
                            {{ $product->updated_at->format('M d, Y') }}
                        </p>
                    </div>

                </div>

                <!-- Stock Reminder -->
                <div class="border-t border-[#E2E8DC] bg-[#E9EEDD] px-6 py-5 sm:px-8">
                    <p class="text-sm font-semibold text-[#1B1613]">
                        Inventory Reminder
                    </p>
                    <p class="mt-1 text-sm text-[#5A6352]">
                        To change this product's stock quantity, use the Inventory module. Product details do not
                        directly modify stock.
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
