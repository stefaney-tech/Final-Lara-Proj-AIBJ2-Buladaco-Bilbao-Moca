<x-app-layout>
    <div class="bg-transparent px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl">

            <!-- Page Heading -->
            <div class="mb-8">
                <a href="{{ route('products.show', $product) }}"
                    class="text-sm font-medium text-white/90 hover:text-white">
                    ← Back to Product Details
                </a>

                <p class="mt-5 text-sm font-medium uppercase tracking-[0.2em] text-white/90">
                    Lately Café / Management
                </p>

                <h1 class="mt-2 font-serif text-4xl text-white">
                    Edit Product
                </h1>

                <p class="mt-2 text-sm text-white/90">
                    Update the product's information and settings.
                </p>
            </div>

            <!-- Edit Form Card -->
            <div class="rounded-2xl border border-white/50 bg-[#F4F7F0]/86 p-6 text-[#1B1613] shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-2xl sm:p-8">

                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="space-y-6">

                        <!-- Product Name -->
                        <div>
                            <label for="product_name" class="field-label mb-2">
                                Product Name <span class="text-[#9A3412]">*</span>
                            </label>

                            <input type="text" id="product_name" name="product_name"
                                value="{{ old('product_name', $product->product_name) }}"
                                class="field-input w-full @error('product_name') border-[#D95D39] @enderror">

                            @error('product_name')
                            <p class="field-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="field-label mb-2">
                                Category <span class="text-[#9A3412]">*</span>
                            </label>

                            <select id="category_id" name="category_id"
                                class="field-input w-full @error('category_id') border-[#D95D39] @enderror">
                                <option value="" class="bg-white text-[#1B1613]">Select a category</option>

                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}" class="bg-white text-[#1B1613]"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                                @endforeach
                            </select>

                            @error('category_id')
                            <p class="field-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="field-label mb-2">
                                Description
                            </label>

                            <textarea id="description" name="description" rows="4"
                                class="field-input w-full @error('description') border-[#D95D39] @enderror">{{ old('description', $product->description) }}</textarea>

                            @error('description')
                            <p class="field-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price and Reorder Level -->
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                            <div>
                                <label for="price" class="field-label mb-2">
                                    Selling Price (₱) <span class="text-[#9A3412]">*</span>
                                </label>

                                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}"
                                    step="0.01" min="0.01"
                                    class="field-input w-full @error('price') border-[#D95D39] @enderror">

                                @error('price')
                                <p class="field-error mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="reorder_level" class="field-label mb-2">
                                    Reorder Level <span class="text-[#9A3412]">*</span>
                                </label>

                                <input type="number" id="reorder_level" name="reorder_level"
                                    value="{{ old('reorder_level', $product->reorder_level) }}" min="0"
                                    class="field-input w-full @error('reorder_level') border-[#D95D39] @enderror">

                                @error('reorder_level')
                                <p class="field-error mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- Current Stock (Read Only) -->
                        <div class="rounded-xl border border-[#E2E8DC] bg-[#E9EEDD] p-4">
                            <p class="text-sm font-semibold text-[#1B1613]">
                                Current Stock: {{ $product->stock_quantity }} units
                            </p>

                            <p class="field-help mt-1">
                                Stock quantity cannot be edited here. Use the Inventory module to record stock-in,
                                stock-out, or adjustments.
                            </p>
                        </div>

                        <!-- Product Image -->
                        <div>
                            <label for="image" class="field-label mb-2">
                                Replace Product Image
                            </label>

                            @if ($product->image)
                            <div class="mb-4">
                                <p class="field-help mb-2">
                                    Current Image
                                </p>

                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}"
                                    class="h-40 w-40 rounded-xl border border-[#1B1613]/25 bg-white p-2 object-contain">
                            </div>
                            @endif

                            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                                class="field-input w-full rounded-2xl p-3 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-[#E9EEE3] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#1B1613] hover:file:bg-[#E9EEE3]">

                            <p class="field-help mt-1 font-medium text-[#1B1613]">
                                Leave empty to keep the current image. Accepted formats: JPG, JPEG, PNG, WEBP. Maximum
                                size: 2MB.
                            </p>

                            @error('image')
                            <p class="field-error mt-1">{{ $message }}</p>
                            @enderror

                            <!-- New Image Preview -->
                            <div id="image-preview-container" class="mt-4 hidden">
                                <p class="field-help mb-2 font-medium">
                                    New Image Preview
                                </p>

                                <img id="image-preview" src="" alt="New product image preview"
                                    class="h-40 w-40 rounded-xl border border-[#1B1613]/25 bg-white p-2 object-contain">
                            </div>
                        </div>

                    </div>

                    <!-- Form Buttons -->
                    <div
                        class="mt-8 flex flex-col-reverse justify-end gap-3 border-t border-[#E2E8DC] pt-6 sm:flex-row">

                        <a href="{{ route('products.show', $product) }}"
                            class="btn-secondary">
                            Cancel
                        </a>

                        <button type="submit"
                            class="btn-primary">
                            Save Changes
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>

    <!-- JavaScript Image Preview -->
    <script>
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    const previewContainer = document.getElementById('image-preview-container');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];

        if (file) {
            imagePreview.src = URL.createObjectURL(file);
            previewContainer.classList.remove('hidden');
        } else {
            imagePreview.src = '';
            previewContainer.classList.add('hidden');
        }
    });
    </script>
</x-app-layout>