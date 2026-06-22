@php
    $modal = $modal ?? false;
    $isEdit = $product->exists;
    $imageUrl = $product->exists ? $product->imageUrl() : null;
@endphp

<form
    action="{{ $isEdit ? route('products.update', $product) : route('products.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-6"
    novalidate
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($modal)
        <input type="hidden" name="modal_type" value="product">
    @endif

    @if ($errors->any())
        <x-package-alert type="danger" :message="$errors->all()" />
    @endif

    <div class="space-y-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900/80">
            <div class="mb-5">
                <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Basic information</h4>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Fill in the core product details before publishing it to the catalog.</p>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <div>
                    <x-forms.input label="Product Name" name="name" :value="$product->name" required />
                </div>
                <div>
                    <x-forms.input label="SKU" name="sku" :value="$product->sku" required />
                </div>
                <div>
                    <label for="category_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Category</label>
                    <select
                        id="category_id"
                        name="category_id"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        required
                    >
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="is_active" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Status</label>
                    <select
                        id="is_active"
                        name="is_active"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        required
                    >
                        <option value="1" @selected((string) old('is_active', (int) $product->is_active) === '1')>Active</option>
                        <option value="0" @selected((string) old('is_active', (int) $product->is_active) === '0')>Inactive</option>
                    </select>
                </div>
                <div>
                    <x-forms.input label="Price" name="price" type="number" step="0.01" min="0" :value="$product->price" required />
                </div>
                <div>
                    <x-forms.input label="Stock" name="stock" type="number" min="0" :value="$product->stock" required />
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900/80">
                <div class="mb-5">
                    <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Description</h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Add a short description so customers know what makes this product useful.</p>
                </div>

                <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="8"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-3 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900/80">
                <div class="mb-5">
                    <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Image</h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Upload a product image for the storefront and admin previews.</p>
                </div>

                <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Product Image</label>
                <input
                    id="image"
                    type="file"
                    name="image"
                    accept="image/*"
                    class="block w-full text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-500 file:px-4 file:py-2.5 file:font-medium file:text-white hover:file:bg-brand-600 dark:text-gray-300"
                >
                @if ($imageUrl)
                    <div class="mt-4 rounded-xl border border-dashed border-gray-200 p-3 dark:border-gray-700">
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="h-40 w-full rounded-xl object-cover">
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-2 dark:border-gray-800">
        <button type="submit" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">
            {{ $isEdit ? 'Update Product' : 'Create Product' }}
        </button>
        @if ($modal)
            <button
                type="button"
                @click="showProductModal = false"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]"
            >
                Cancel
            </button>
        @else
            <a
                href="{{ route('products.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]"
            >
                Cancel
            </a>
        @endif
    </div>
</form>

