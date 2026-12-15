<x-app-layout>
    @php
        $categories = $products->pluck('category.category_name')->filter()->unique()->sort()->values();
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 py-5 sm:px-6 lg:py-6">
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

        <div class="grid items-start gap-3 lg:grid-cols-[minmax(0,2.1fr)_minmax(320px,0.95fr)]">
            <section class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
                <div class="rounded-[1.5rem] bg-[#F4F7F0]/[0.90] p-3 text-[#1B1613] backdrop-blur-2xl sm:p-4">
                    <header class="mb-3">
                        <p class="font-serif text-2xl font-bold leading-tight sm:text-3xl">LATELY CAFÉ Menu</p>
                        <p class="mt-1 text-[10px] italic text-[#5A6352] sm:text-xs">
                            Hi, {{ auth()->user()->first_name }}. Ready for the extraordinary?
                        </p>
                    </header>

                    <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center">
                        <label for="productSearch" class="sr-only">Search products</label>
                        <div class="relative min-w-0 flex-1">
                            <svg aria-hidden="true" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#5A6352]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="m16 16 4 4" />
                            </svg>
                            <input type="search" id="productSearch" placeholder="Search products..."
                                class="field-input w-full py-2 pl-9 pr-3 text-[10px]">
                        </div>
                        <span class="shrink-0 text-[9px] text-[#5A6352]">{{ $products->count() }} products</span>
                    </div>

                    <nav aria-label="Product categories" class="mb-3 flex gap-1.5 overflow-x-auto pb-1">
                        <button type="button" data-category-filter="*"
                            class="category-filter shrink-0 rounded-full bg-[#1B1613] px-3 py-1.5 text-[9px] font-medium text-white transition">
                            All Products
                        </button>
                        @foreach ($categories as $categoryName)
                            <button type="button" data-category-filter="{{ $categoryName }}"
                                class="category-filter shrink-0 rounded-full border border-[#1B1613]/10 bg-white/60 px-3 py-1.5 text-[9px] font-medium text-[#1B1613] transition hover:bg-white">
                                {{ $categoryName }}
                            </button>
                        @endforeach
                    </nav>

                    <h2 id="productGridHeading" class="mb-2 text-sm font-semibold">All Products</h2>
                    <div id="productGrid" class="grid grid-cols-2 gap-2.5 lg:grid-cols-4">
                        @forelse ($products as $product)
                            <article class="product-card flex min-w-0 flex-col rounded-xl border border-white/80 bg-white/75 p-2 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                                data-search="{{ strtolower($product->product_name . ' ' . ($product->category?->category_name ?? '') . ' ' . ($product->description ?? '')) }}"
                                data-category="{{ $product->category?->category_name ?? '' }}">
                                <div class="mb-2 aspect-[4/3] w-full overflow-hidden rounded-xl bg-white p-1.5">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}"
                                            loading="lazy" class="h-full w-full object-contain">
                                    @else
                                        <span aria-hidden="true" class="flex h-full w-full items-center justify-center rounded-lg bg-[#E9EEE3] text-3xl text-[#4A6636]">
                                            @switch($product->category?->category_name)
                                                @case('Coffee') ☕ @break
                                                @case('Pastries') 🥐 @break
                                                @case('Sandwiches') 🥪 @break
                                                @case('Tea') 🍵 @break
                                                @default 🥤
                                            @endswitch
                                        </span>
                                    @endif
                                </div>

                                <p class="truncate text-[8px] uppercase tracking-wide text-[#5A6352]">
                                    {{ $product->category?->category_name ?? 'Uncategorized' }}
                                </p>
                                <h3 class="mt-0.5 min-h-8 text-[10px] font-semibold leading-4 text-[#1B1613] sm:text-[11px]">
                                    {{ $product->product_name }}
                                </h3>
                                <p class="mb-2 line-clamp-2 min-h-6 text-[8px] leading-3 text-[#5A6352]">
                                    {{ $product->description ?: 'Freshly prepared at Lately Café.' }}
                                </p>

                                <div class="mt-auto flex items-center justify-between gap-1">
                                    <div class="min-w-0">
                                        <p class="whitespace-nowrap text-[10px] font-bold text-[#1B1613]">₱{{ number_format($product->price, 2) }}</p>
                                        <p class="text-[8px] text-[#5A6352]">{{ $product->stock_quantity }} in stock</p>
                                    </div>

                                    @if ($product->stock_quantity > 0)
                                        <button type="button" aria-label="Add {{ $product->product_name }} to order"
                                            class="add-to-cart inline-flex h-7 shrink-0 items-center gap-1 rounded-full bg-[#1B1613] px-2.5 text-[9px] font-medium text-white transition hover:bg-[#4A6636]"
                                            data-product-id="{{ $product->id }}" data-product-name="{{ $product->product_name }}"
                                            data-product-price="{{ $product->price }}" data-product-stock="{{ $product->stock_quantity }}"
                                            data-product-image="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                                            data-product-category="{{ $product->category?->category_name ?? '' }}">
                                            <span aria-hidden="true" class="text-sm leading-none">+</span>
                                            Add
                                        </button>
                                    @else
                                        <span class="rounded-full bg-[#D95D39]/15 px-2 py-1 text-[8px] font-medium text-[#9A3412]">Out of Stock</span>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div class="col-span-full rounded-xl border border-white/70 bg-white/60 p-8 text-center text-[10px] text-[#5A6352]">
                                No products available.
                            </div>
                        @endforelse
                    </div>

                    <p id="noProductsFound" class="mt-4 hidden text-center text-[10px] text-[#5A6352]">
                        No matching products found.
                    </p>
                </div>
            </section>

            <section class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md lg:sticky lg:top-28">
                <form id="checkoutForm" action="{{ route('pos.store') }}" method="POST"
                    class="overflow-hidden rounded-[1.5rem] bg-[#F4F7F0]/[0.94] text-[#1B1613]">
                    @csrf
                    <input type="hidden" name="payment_method" id="paymentMethod" value="Cash">

                    <div class="bg-white/75 px-4 pb-4 text-center sm:px-5">
                        <div aria-hidden="true" class="-mx-4 mb-2 h-2 sm:-mx-5"
                            style="background: radial-gradient(circle at 8px 0, #9BB87D 7px, transparent 7.5px) 0 0 / 16px 9px repeat-x;"></div>
                        <h2 class="font-mono text-lg font-bold tracking-wide">LATELY CAFÉ</h2>
                        <p class="text-[9px] tracking-[0.18em] text-[#5A6352]">coffee and toast</p>
                        <p class="mt-2 text-[9px] text-[#5A6352]">{{ now()->format('l, M d, Y · h:i A') }}</p>

                        <div class="mt-3 space-y-1.5 border-y border-dashed border-[#1B1613]/15 py-2 text-left text-[9px]">
                            <div class="flex justify-between gap-3">
                                <span class="text-[#5A6352]">[Payment]</span>
                                <span id="receiptPayment" class="font-medium text-[#1B1613]">Cash</span>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#5A6352]">[Cashier]</span>
                                <span class="truncate font-medium text-[#1B1613]">{{ auth()->user()->name }}</span>
                            </div>
                        </div>

                        <div class="mt-3 text-left">
                            <p class="mb-1.5 text-[8px] font-medium uppercase tracking-[0.16em] text-[#5A6352]">Order</p>
                            <div id="cartItems">
                                <div id="emptyCart" class="rounded-xl bg-[#E9EEDD]/70 px-3 py-5 text-center">
                                    <svg aria-hidden="true" class="mx-auto h-8 w-8 text-[#4A6636]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 1.9-1.4L22 8H6" />
                                        <circle cx="10" cy="20" r="1" />
                                        <circle cx="18" cy="20" r="1" />
                                    </svg>
                                    <p class="mt-2 text-center text-[10px] font-medium text-[#1B1613]">
                                        <span class="block">Your order is empty.</span>
                                        <span class="block">Add products to get started.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 -mt-3 rounded-t-[1.25rem] bg-[#1B1613] p-4 text-white sm:p-5">
                        <div class="flex items-start justify-between gap-3 border-b border-white/10 pb-2.5">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="text-sm font-semibold">Invoice</h2>
                                    <span class="rounded-full bg-[#EAB308]/20 px-2 py-0.5 text-[8px] font-medium text-[#F3CE68]">Pending</span>
                                </div>
                                <p class="mt-1 text-[8px] text-white/75">{{ Str::slug(auth()->user()->name, '') }} · Pending sale · <span>{{ now()->format('h:i A') }}</span> · <span id="invoiceItemCount">0 items</span></p>
                            </div>
                            <button id="clearCartButton" type="button" aria-label="Clear order"
                                class="hidden flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-sm text-white/75 transition hover:bg-white/10 hover:text-white">
                                &times;
                            </button>
                        </div>

                        <div id="invoicePreviews" class="hidden items-center gap-1.5 border-b border-white/10 py-2.5"></div>

                        <div class="flex items-center justify-between gap-2 border-b border-white/10 py-2.5">
                            <div class="min-w-0">
                                <p class="text-[8px] text-white/75">Total</p>
                                <p id="total" class="whitespace-nowrap text-lg font-bold text-white">₱0.00</p>
                            </div>

                            <div class="min-w-0">
                                <p class="mb-1 text-right text-[8px] text-white/75">Payment Method</p>
                                <div role="group" aria-label="Payment Method" class="flex items-center gap-1">
                                    <button type="button" data-payment-method="Cash" aria-label="Pay with Cash" aria-pressed="true"
                                        class="payment-method-option flex h-9 w-9 flex-col items-center justify-center rounded-md border border-[#98C370] bg-[#98C370]/15 text-[#B6D698] transition">
                                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <rect x="3" y="6" width="18" height="12" rx="2" />
                                            <circle cx="12" cy="12" r="2.5" />
                                            <path stroke-linecap="round" d="M6 9h.01M18 15h.01" />
                                        </svg>
                                        <span class="text-[6px]">Cash</span>
                                    </button>
                                    <button type="button" data-payment-method="GCash" aria-label="Pay with GCash" aria-pressed="false"
                                        class="payment-method-option flex h-9 w-9 flex-col items-center justify-center rounded-md border border-white/10 bg-white/[0.04] text-white/75 transition hover:bg-white/10">
                                        <span aria-hidden="true" class="text-[10px] font-bold">G</span>
                                        <span class="text-[6px]">GCash</span>
                                    </button>
                                    <button type="button" data-payment-method="Debit Card" aria-label="Pay with Debit Card" aria-pressed="false"
                                        class="payment-method-option flex h-9 w-9 flex-col items-center justify-center rounded-md border border-white/10 bg-white/[0.04] text-white/75 transition hover:bg-white/10">
                                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <rect x="3" y="5" width="18" height="14" rx="2" />
                                            <path stroke-linecap="round" d="M3 10h18M7 15h3" />
                                        </svg>
                                        <span class="text-[6px]">Debit</span>
                                    </button>
                                    <button type="button" data-payment-method="Credit Card" aria-label="Pay with Credit Card" aria-pressed="false"
                                        class="payment-method-option flex h-9 w-9 flex-col items-center justify-center rounded-md border border-white/10 bg-white/[0.04] text-white/75 transition hover:bg-white/10">
                                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <rect x="3" y="5" width="18" height="14" rx="2" />
                                            <path stroke-linecap="round" d="M3 10h18M7 15h2" />
                                        </svg>
                                        <span class="text-[6px]">Credit</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="sr-only" aria-live="polite">
                            <span id="itemCount">0</span>
                            <span id="subtotal">₱0.00</span>
                        </div>

                        <div id="cashSection" class="mt-2 grid grid-cols-[1fr_auto] items-end gap-2">
                            <div>
                                <label for="amountReceived" class="mb-1 block text-[8px] font-medium text-white">Cash Received (₱)</label>
                                <input type="number" name="amount_received" id="amountReceived" min="0" step="0.01"
                                    placeholder="Amount received"
                                    class="w-full [color-scheme:dark] rounded-md border {{ $errors->has('amount_received') ? 'border-[#D95D39]' : 'border-white/50' }} bg-white/[0.10] px-2 py-1.5 text-[9px] text-white placeholder-white/60 focus:border-[#98C370] focus:ring-1 focus:ring-[#98C370]/30"
                                    required>
                                @error('amount_received')
                                    <p class="mt-1 text-[9px] font-medium text-[#FFB59E]">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="pb-1 text-right">
                                <p class="text-[8px] text-white/75">Change</p>
                                <p id="changeAmount" class="text-[9px] font-semibold text-[#98C370]">₱0.00</p>
                            </div>
                        </div>

                        <button type="submit" id="checkoutButton" disabled
                            class="mt-3 w-full rounded-lg bg-[#98C370] px-3 py-2 text-[9px] font-semibold text-[#1B1613] transition hover:bg-[#A9CE7F] disabled:cursor-not-allowed disabled:bg-white/20 disabled:text-white/75">
                            Complete Order &amp; Charge <span id="checkoutTotal">₱0.00</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <script>
        const cart = {};
        const peso = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP'
        });

        const cartItems = document.getElementById('cartItems');
        const emptyCart = document.getElementById('emptyCart');
        const itemCount = document.getElementById('itemCount');
        const invoiceItemCount = document.getElementById('invoiceItemCount');
        const subtotalDisplay = document.getElementById('subtotal');
        const totalDisplay = document.getElementById('total');
        const checkoutTotal = document.getElementById('checkoutTotal');
        const invoicePreviews = document.getElementById('invoicePreviews');
        const clearCartButton = document.getElementById('clearCartButton');
        const amountReceived = document.getElementById('amountReceived');
        const changeAmount = document.getElementById('changeAmount');
        const paymentMethod = document.getElementById('paymentMethod');
        const receiptPayment = document.getElementById('receiptPayment');
        const cashSection = document.getElementById('cashSection');
        const checkoutButton = document.getElementById('checkoutButton');
        const paymentOptions = Array.from(document.querySelectorAll('.payment-method-option'));

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, function(character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        function getTotal() {
            return Object.values(cart).reduce(function(sum, item) {
                return sum + (item.price * item.quantity);
            }, 0);
        }

        function getProductIcon(category) {
            switch (category) {
                case 'Coffee':
                    return '☕';
                case 'Pastries':
                    return '🥐';
                case 'Sandwiches':
                    return '🥪';
                case 'Tea':
                    return '🍵';
                default:
                    return '🥤';
            }
        }

        function renderCart() {
            const items = Object.values(cart);
            cartItems.innerHTML = '';

            if (items.length === 0) {
                cartItems.appendChild(emptyCart);
                emptyCart.classList.remove('hidden');
            } else {
                items.forEach(function(item) {
                    const row = document.createElement('div');
                    row.className = 'border-b border-dashed border-[#1B1613]/15 py-1.5 last:border-0';
                    row.innerHTML = `
                        <div class="grid grid-cols-[minmax(0,1fr)_auto_auto] items-center gap-2 font-mono text-[9px] text-[#1B1613]">
                            <span class="truncate">${escapeHtml(item.name)}</span>
                            <span class="tabular-nums">${item.quantity}</span>
                            <span class="whitespace-nowrap text-right font-medium">${peso.format(item.price * item.quantity)}</span>
                        </div>
                        <div class="mt-1 flex items-center justify-end gap-1.5">
                            <button type="button" aria-label="Decrease ${escapeHtml(item.name)} quantity" class="decrease-quantity flex h-5 w-5 items-center justify-center rounded-full border border-[#1B1613]/15 bg-white text-[10px]" data-id="${item.id}">−</button>
                            <span class="min-w-3 text-center text-[8px] text-[#5A6352]">${item.quantity}</span>
                            <button type="button" aria-label="Increase ${escapeHtml(item.name)} quantity" class="increase-quantity flex h-5 w-5 items-center justify-center rounded-full border border-[#1B1613]/15 bg-white text-[10px]" data-id="${item.id}">+</button>
                            <button type="button" class="remove-item ml-1 text-[8px] text-[#9A3412] underline underline-offset-2" data-id="${item.id}">Remove</button>
                        </div>
                        <input type="hidden" name="items[${item.id}][product_id]" value="${item.id}">
                        <input type="hidden" name="items[${item.id}][quantity]" value="${item.quantity}">
                    `;
                    cartItems.appendChild(row);
                });
            }

            invoicePreviews.innerHTML = items.slice(0, 3).map(function(item) {
                const thumbnail = item.image
                    ? `<img src="${escapeHtml(item.image)}" alt="" class="h-full w-full rounded-lg bg-white p-0.5 object-contain">`
                    : `<span class="text-base">${getProductIcon(item.category)}</span>`;

                return `<span title="${escapeHtml(item.name)}" class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-md border border-white/10 bg-white/10">${thumbnail}</span>`;
            }).join('');

            if (items.length > 3) {
                invoicePreviews.insertAdjacentHTML('beforeend', `<span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-[9px] text-white/75">+${items.length - 3}</span>`);
            }

            invoicePreviews.classList.toggle('hidden', items.length === 0);
            invoicePreviews.classList.toggle('flex', items.length > 0);
            clearCartButton.classList.toggle('hidden', items.length === 0);
            clearCartButton.classList.toggle('flex', items.length > 0);

            const total = getTotal();
            const totalItems = items.reduce(function(sum, item) {
                return sum + item.quantity;
            }, 0);

            itemCount.textContent = totalItems;
            invoiceItemCount.textContent = totalItems + (totalItems === 1 ? ' item' : ' items');
            subtotalDisplay.textContent = peso.format(total);
            totalDisplay.textContent = peso.format(total);
            checkoutTotal.textContent = peso.format(total);
            checkoutButton.disabled = items.length === 0;
            updateChange();
        }

        function updateChange() {
            const total = getTotal();
            const received = parseFloat(amountReceived.value) || 0;

            if (paymentMethod.value === 'Cash') {
                changeAmount.textContent = peso.format(Math.max(received - total, 0));
                checkoutButton.disabled = Object.keys(cart).length === 0 || received < total;
            } else {
                changeAmount.textContent = peso.format(0);
                checkoutButton.disabled = Object.keys(cart).length === 0;
            }
        }

        document.querySelectorAll('.add-to-cart').forEach(function(button) {
            button.addEventListener('click', function() {
                const id = this.dataset.productId;
                const name = this.dataset.productName;
                const price = parseFloat(this.dataset.productPrice);
                const stock = parseInt(this.dataset.productStock, 10);

                if (!cart[id]) {
                    cart[id] = {
                        id: id,
                        name: name,
                        price: price,
                        stock: stock,
                        image: this.dataset.productImage,
                        category: this.dataset.productCategory,
                        quantity: 1
                    };
                } else if (cart[id].quantity < stock) {
                    cart[id].quantity++;
                } else {
                    alert('You cannot add more than the available stock.');
                    return;
                }

                renderCart();
            });
        });

        cartItems.addEventListener('click', function(event) {
            const button = event.target.closest('button[data-id]');
            const id = button?.dataset.id;

            if (!id || !cart[id]) {
                return;
            }

            if (button.classList.contains('increase-quantity')) {
                if (cart[id].quantity < cart[id].stock) {
                    cart[id].quantity++;
                } else {
                    alert('You cannot add more than the available stock.');
                    return;
                }
            }

            if (button.classList.contains('decrease-quantity')) {
                cart[id].quantity--;
                if (cart[id].quantity <= 0) {
                    delete cart[id];
                }
            }

            if (button.classList.contains('remove-item')) {
                delete cart[id];
            }

            renderCart();
        });

        function selectPaymentMethod(method) {
            paymentMethod.value = method;
            receiptPayment.textContent = method;
            const isCash = method === 'Cash';
            cashSection.classList.toggle('hidden', !isCash);
            amountReceived.disabled = !isCash;
            amountReceived.required = isCash;

            if (!isCash) {
                amountReceived.value = '';
            }

            paymentOptions.forEach(function(button) {
                const selected = button.dataset.paymentMethod === method;
                button.setAttribute('aria-pressed', String(selected));
                button.classList.toggle('border-[#98C370]', selected);
                button.classList.toggle('bg-[#98C370]/15', selected);
                button.classList.toggle('text-[#B6D698]', selected);
                button.classList.toggle('border-white/10', !selected);
                button.classList.toggle('bg-white/[0.04]', !selected);
                button.classList.toggle('text-white/75', !selected);
            });

            updateChange();
        }

        paymentOptions.forEach(function(button) {
            button.addEventListener('click', function() {
                selectPaymentMethod(this.dataset.paymentMethod);
            });
        });

        clearCartButton.addEventListener('click', function() {
            Object.keys(cart).forEach(function(id) {
                delete cart[id];
            });
            amountReceived.value = '';
            renderCart();
        });

        amountReceived.addEventListener('input', updateChange);

        const productSearch = document.getElementById('productSearch');
        const productCards = Array.from(document.querySelectorAll('.product-card'));
        const categoryButtons = Array.from(document.querySelectorAll('.category-filter'));
        const noProductsFound = document.getElementById('noProductsFound');
        const productGridHeading = document.getElementById('productGridHeading');
        let activeCategory = '*';

        function filterProducts() {
            const search = productSearch.value.trim().toLowerCase();
            let visibleCount = 0;

            productCards.forEach(function(card) {
                const matchesSearch = card.dataset.search.includes(search);
                const matchesCategory = activeCategory === '*' || card.dataset.category === activeCategory;
                const visible = matchesSearch && matchesCategory;
                card.classList.toggle('hidden', !visible);

                if (visible) {
                    visibleCount++;
                }
            });

            noProductsFound.classList.toggle('hidden', visibleCount !== 0 || productCards.length === 0);
            productGridHeading.textContent = activeCategory === '*'
                ? 'All Products'
                : activeCategory;
        }

        categoryButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                activeCategory = this.dataset.categoryFilter;

                categoryButtons.forEach(function(categoryButton) {
                    const active = categoryButton === button;
                    categoryButton.classList.toggle('bg-[#1B1613]', active);
                    categoryButton.classList.toggle('text-white', active);
                    categoryButton.classList.toggle('border', !active);
                    categoryButton.classList.toggle('border-[#1B1613]/10', !active);
                    categoryButton.classList.toggle('bg-white/60', !active);
                    categoryButton.classList.toggle('text-[#1B1613]', !active);
                });

                filterProducts();
            });
        });

        productSearch.addEventListener('input', filterProducts);

        document.getElementById('checkoutForm').addEventListener('submit', function(event) {
            if (Object.keys(cart).length === 0) {
                event.preventDefault();
                alert('Please add at least one product to your order.');
                return;
            }

            if (paymentMethod.value === 'Cash' && (parseFloat(amountReceived.value) || 0) < getTotal()) {
                event.preventDefault();
                alert('Cash received must be at least the total amount.');
            }
        });

        selectPaymentMethod(paymentMethod.value);
        renderCart();
    </script>
</x-app-layout>
