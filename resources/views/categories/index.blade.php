<x-app-layout>
    @php
        $tableHeading = 'px-3 py-2.5 text-left text-[9px] font-semibold uppercase tracking-wider text-[#5A6352]';
        $actionButton = 'rounded-lg border border-[#1B1613]/15 bg-white/70 px-2.5 py-1 text-[10px] font-medium text-[#1B1613] transition hover:bg-[#1B1613] hover:text-white';
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:py-7">
        <div class="rounded-[2rem] border border-white/35 bg-white/[0.14] p-2 shadow-[0_24px_60px_-15px_rgba(14,18,11,0.45)] backdrop-blur-md">
            <section class="rounded-[1.5rem] bg-[#F4F7F0]/[0.90] text-[#1B1613] backdrop-blur-2xl">
                <header class="flex flex-col gap-3 border-b border-[#1B1613]/[0.07] px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5 sm:py-5">
                    <div>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-[#5A6352]">Lately Café / Management</p>
                        <h1 class="mt-1 font-serif text-2xl font-bold leading-tight sm:text-3xl">Categories</h1>
                        <p class="mt-0.5 text-[10px] text-[#5A6352] sm:text-xs">Organize your café products by category.</p>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <span class="rounded-full border border-[#1B1613]/10 bg-white/60 px-3 py-1.5 text-[10px] font-semibold text-[#1B1613] sm:text-xs">
                            Total Categories: {{ number_format($totalCategories) }}
                        </span>
                        <button type="button" onclick="openAddModal()"
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C] sm:text-xs">
                            <span aria-hidden="true" class="text-sm leading-none">+</span>
                            Add Category
                        </button>
                    </div>
                </header>

                <div class="px-4 pb-4 pt-3 sm:px-5">
                    @if (session('success'))
                        <div class="mb-3 rounded-xl bg-[#88B063]/20 px-4 py-2.5 text-xs font-medium text-[#2A3A1D]">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-3 rounded-xl bg-[#D95D39]/15 px-4 py-2.5 text-xs font-medium text-[#9A3412]">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-3 rounded-xl bg-[#D95D39]/15 px-4 py-2.5 text-xs text-[#9A3412]">
                            <p class="font-semibold">Please correct the following errors:</p>
                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="GET" action="{{ route('categories.index') }}"
                        class="flex flex-col gap-2 rounded-xl border border-white/70 bg-white/55 p-2 sm:flex-row sm:items-center">
                        <label for="category-search" class="sr-only">Search category name</label>
                        <div class="relative min-w-0 flex-1">
                            <svg aria-hidden="true" class="absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#5A6352]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="m16 16 4 4" />
                            </svg>
                            <input id="category-search" type="search" name="search" value="{{ request('search') }}"
                                placeholder="Search category name..."
                                class="field-input w-full py-2 pl-9 pr-3 text-xs">
                        </div>
                        <div class="flex gap-2 sm:shrink-0">
                            <button type="submit"
                                class="flex-1 rounded-full bg-[#1B1613] px-4 py-2 text-[10px] font-semibold text-white transition hover:bg-[#26201C] sm:flex-none sm:text-xs">
                                Search
                            </button>
                            <a href="{{ route('categories.index') }}"
                                class="flex-1 rounded-full border border-[#1B1613]/15 bg-white/70 px-4 py-2 text-center text-[10px] font-medium text-[#1B1613] transition hover:bg-white sm:flex-none sm:text-xs">
                                Reset
                            </a>
                        </div>
                    </form>

                    <div class="mt-2 overflow-hidden rounded-xl border border-white/65 bg-[#F4F7F0]/[0.72]">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[700px] table-fixed text-left">
                                <thead class="bg-[#1B1613]/[0.035]">
                                    <tr class="border-y border-[#1B1613]/[0.07]">
                                        <th class="{{ $tableHeading }} w-[21%]">Category Name</th>
                                        <th class="{{ $tableHeading }} w-[39%]">Description</th>
                                        <th class="{{ $tableHeading }} w-[24%]">Date Created</th>
                                        <th class="{{ $tableHeading }} w-[16%] text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($categories as $category)
                                        <tr class="border-b border-[#1B1613]/[0.06] transition hover:bg-white/45">
                                            <td class="truncate px-3 py-3 text-[11px] font-semibold text-[#1B1613]">
                                                {{ $category->category_name }}
                                            </td>
                                            <td class="truncate px-3 py-3 text-[11px] text-[#1B1613]">
                                                {{ $category->description ?: 'No description' }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-[11px] text-[#1B1613]">
                                                {{ $category->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-3 py-3">
                                                <div class="flex justify-end gap-1.5">
                                                    <button type="button" data-category-id="{{ $category->id }}"
                                                        data-category-name="{{ $category->category_name }}"
                                                        data-category-description="{{ $category->description }}"
                                                        data-update-url="{{ route('categories.update', $category) }}"
                                                        onclick="openEditModal(this)" class="{{ $actionButton }}">
                                                        Edit
                                                    </button>

                                                    @if (auth()->user()->role === 'admin')
                                                        <button type="button" data-delete-url="{{ route('categories.destroy', $category) }}"
                                                            data-category-name="{{ $category->category_name }}"
                                                            onclick="openDeleteModal(this)"
                                                            class="rounded-lg border border-[#D95D39]/25 bg-[#D95D39]/15 px-2.5 py-1 text-[10px] font-medium text-[#9A3412] transition hover:bg-[#D95D39]/25">
                                                            Delete
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-8 text-center text-xs text-[#5A6352]">
                                                @if (request()->filled('search'))
                                                    No categories match "{{ request('search') }}".
                                                @else
                                                    No categories have been registered yet.
                                                @endif
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-col gap-2 border-t border-[#1B1613]/[0.06] px-3 py-2.5 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-[9px] text-[#5A6352]">
                                Showing {{ $categories->firstItem() ?? 0 }} to {{ $categories->lastItem() ?? 0 }} of {{ number_format($categories->total()) }} results
                            </p>
                            {{ $categories->links('vendor.pagination.glass') }}
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>


    <!-- ADD CATEGORY MODAL -->
    <dialog id="addCategoryModal" class="glass-modal m-auto w-[calc(100%-2rem)] max-w-lg">

        <div>

            <div class="mb-6 flex items-center justify-between">

                <div>
                    <h2 class="font-serif text-xl font-bold text-[#1B1613]">
                        Add Category
                    </h2>

                    <p class="mt-1 text-sm text-[#5A6352]">
                        Create a new product category.
                    </p>
                </div>

                <button type="button" onclick="closeModal('addCategoryModal')"
                    aria-label="Close Add Category dialog"
                    class="rounded-full p-2 text-[#1B1613] transition hover:bg-[#1B1613]/10">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>

            <form id="addCategoryForm" method="POST" action="{{ route('categories.store') }}">

                @csrf

                <div class="mb-4">

                    <label for="add_category_name" class="field-label mb-2">
                        Category Name
                    </label>

                    <input type="text" name="category_name" id="add_category_name"
                        value="{{ old('edit_category_id') ? '' : old('category_name') }}" maxlength="50"
                        placeholder="Example: Coffee"
                        class="field-input w-full @error('category_name') border-[#D95D39] @enderror">

                    @if (!old('edit_category_id'))
                    @error('category_name')
                    <p class="field-error mt-1">{{ $message }}</p>
                    @enderror
                    @endif

                </div>

                <div class="mb-6">

                    <label for="add_category_description" class="field-label mb-2">
                        Description
                    </label>

                    <textarea name="description" id="add_category_description" maxlength="255" rows="3"
                        placeholder="Enter a short description..."
                        class="field-input w-full @error('description') border-[#D95D39] @enderror">{{ old('edit_category_id') ? '' : old('description') }}</textarea>

                    @if (!old('edit_category_id'))
                    @error('description')
                    <p class="field-error mt-1">{{ $message }}</p>
                    @enderror
                    @endif

                </div>

                <div class="flex justify-end gap-3">

                    <button type="button" onclick="closeModal('addCategoryModal')"
                        class="btn-secondary">
                        Cancel
                    </button>

                    <button type="submit"
                        class="btn-primary">
                        Save Category
                    </button>

                </div>

            </form>

        </div>

    </dialog>


    <!-- EDIT CATEGORY MODAL -->
    <dialog id="editCategoryModal" class="glass-modal m-auto w-[calc(100%-2rem)] max-w-lg">

        <div>

            <div class="mb-6 flex items-center justify-between">

                <div>
                    <h2 class="font-serif text-xl font-bold text-[#1B1613]">
                        Edit Category
                    </h2>

                    <p class="mt-1 text-sm text-[#5A6352]">
                        Update the category information.
                    </p>
                </div>

                <button type="button" onclick="closeModal('editCategoryModal')"
                    aria-label="Close Edit Category dialog"
                    class="rounded-full p-2 text-[#1B1613] transition hover:bg-[#1B1613]/10">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>

            <form id="editCategoryForm" method="POST" action="{{ old('edit_update_url') }}">

                @csrf
                @method('PUT')

                <input type="hidden" name="edit_category_id" id="edit_category_id"
                    value="{{ old('edit_category_id') }}">

                <input type="hidden" name="edit_update_url" id="edit_update_url" value="{{ old('edit_update_url') }}">

                <div class="mb-4">

                    <label for="edit_category_name" class="field-label mb-2">
                        Category Name
                    </label>

                    <input type="text" name="category_name" id="edit_category_name"
                        value="{{ old('edit_category_id') ? old('category_name') : '' }}" maxlength="50"
                        class="field-input w-full @error('category_name') border-[#D95D39] @enderror">

                    @if (old('edit_category_id'))
                    @error('category_name')
                    <p class="field-error mt-1">{{ $message }}</p>
                    @enderror
                    @endif

                </div>

                <div class="mb-6">

                    <label for="edit_category_description" class="field-label mb-2">
                        Description
                    </label>

                    <textarea name="description" id="edit_category_description" maxlength="255" rows="3"
                        class="field-input w-full @error('description') border-[#D95D39] @enderror">{{ old('edit_category_id') ? old('description') : '' }}</textarea>

                    @if (old('edit_category_id'))
                    @error('description')
                    <p class="field-error mt-1">{{ $message }}</p>
                    @enderror
                    @endif

                </div>

                <div class="flex justify-end gap-3">

                    <button type="button" onclick="closeModal('editCategoryModal')"
                        class="btn-secondary">
                        Cancel
                    </button>

                    <button type="submit"
                        class="btn-primary">
                        Update Category
                    </button>

                </div>

            </form>

        </div>

    </dialog>

    <dialog id="deleteCategoryModal" class="glass-modal m-auto w-[calc(100%-2rem)] max-w-lg">
        <div>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-serif text-xl font-bold text-[#1B1613]">Delete Category?</h2>
                    <p class="mt-1 text-sm text-[#5A6352]">
                        Delete <span id="deleteCategoryName" class="font-semibold text-[#1B1613]"></span>? This action cannot be undone.
                    </p>
                </div>
                <button type="button" onclick="closeModal('deleteCategoryModal')"
                    aria-label="Close Delete Category dialog"
                    class="rounded-full p-2 text-[#1B1613] transition hover:bg-[#1B1613]/10">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="deleteCategoryForm" method="POST" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('deleteCategoryModal')" class="btn-secondary">
                    Cancel
                </button>
                <button type="submit" class="btn-danger">
                    Delete Category
                </button>
            </form>
        </div>
    </dialog>


    <!-- Validation state flag for JavaScript -->
    <div id="validationState" data-has-errors="{{ $errors->any() ? '1' : '0' }}"
        data-edit-id="{{ old('edit_category_id') }}">
    </div>


    <!-- JavaScript -->
    <script>
    function closeModal(modalId) {
        document.getElementById(modalId).close();
    }

    function openAddModal() {
        document.getElementById('addCategoryForm').reset();

        document.getElementById('add_category_name').value = '';
        document.getElementById('add_category_description').value = '';

        document.getElementById('addCategoryModal').showModal();
    }

    function openEditModal(button) {
        const modal = document.getElementById('editCategoryModal');
        const form = document.getElementById('editCategoryForm');

        form.action = button.dataset.updateUrl;

        document.getElementById('edit_update_url').value = button.dataset.updateUrl;
        document.getElementById('edit_category_id').value = button.dataset.categoryId;
        document.getElementById('edit_category_name').value = button.dataset.categoryName;
        document.getElementById('edit_category_description').value =
            button.dataset.categoryDescription || '';

        modal.showModal();
    }

    function openDeleteModal(button) {
        document.getElementById('deleteCategoryForm').action = button.dataset.deleteUrl;
        document.getElementById('deleteCategoryName').textContent = button.dataset.categoryName;
        document.getElementById('deleteCategoryModal').showModal();
    }

    document.addEventListener('DOMContentLoaded', function() {

        const state = document.getElementById('validationState');

        if (state && state.dataset.hasErrors === '1') {

            if (state.dataset.editId) {
                document.getElementById('editCategoryModal').showModal();
            } else {
                document.getElementById('addCategoryModal').showModal();
            }

        }

    });
    </script>

</x-app-layout>