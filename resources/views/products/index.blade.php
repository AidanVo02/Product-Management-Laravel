@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Products & Categories" />

    <div
        class="space-y-6"
        x-data="{
            showCategoryModal: {{ request('modal') === 'category' || old('modal_type') === 'category' ? 'true' : 'false' }},
            showProductModal: {{ request('modal') === 'product' || old('modal_type') === 'product' ? 'true' : 'false' }},
        }"
    >
        @if (session('success'))
            <x-ui.alert variant="success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-ui.alert variant="error" :message="session('error')" />
        @endif

        <div class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] md:flex-row md:items-end md:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Catalog workspace</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage categories in a modal and keep products visible on the main page.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('products.index', ['modal' => 'category']) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]"
                >
                    Manage Categories
                </a>
                <button
                    type="button"
                    @click="showProductModal = true"
                    class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white"
                >
                    Add Product
                </button>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
            <div class="space-y-6">
                <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Categories</h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Open the category manager in a modal.</p>
                            </div>
                            <a
                                href="{{ route('products.index', ['modal' => 'category']) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]"
                            >
                                New Category
                            </a>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($categories as $category)
                            <div class="px-6 py-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-medium text-gray-800 dark:text-white/90">{{ $category->name }}</p>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $category->description ?: 'No description.' }}</p>
                                    </div>
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $category->is_active ? 'bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-400' : 'bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400' }}">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                <div class="mt-3 flex items-center gap-3">
                                    <a href="{{ route('products.index', ['modal' => 'category', 'category' => $category->id]) }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">
                                        Edit
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                No categories available yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] md:flex-row md:items-end md:justify-between">
                    <form method="GET" action="{{ route('products.index') }}" class="grid flex-1 gap-4 md:grid-cols-[minmax(0,260px)_auto]">
                        <div>
                            <label for="filter_category" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Filter by category</label>
                            <select
                                id="filter_category"
                                name="category_id"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            >
                                <option value="">All categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="submit" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">
                                Apply
                            </button>
                            <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white/90">
                                Reset
                            </a>
                        </div>
                    </form>

                    <button type="button" @click="showProductModal = true" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">
                        Add Product
                    </button>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="max-w-full overflow-x-auto custom-scrollbar">
                        <table class="w-full min-w-[1100px]">
                            <thead>
                                <tr class="border-b border-gray-100 dark:border-gray-800">
                                    <th class="px-5 py-3 text-left sm:px-6">Product</th>
                                    <th class="px-5 py-3 text-left sm:px-6">Category</th>
                                    <th class="px-5 py-3 text-left sm:px-6">Price</th>
                                    <th class="px-5 py-3 text-left sm:px-6">Stock</th>
                                    <th class="px-5 py-3 text-left sm:px-6">Status</th>
                                    <th class="px-5 py-3 text-left sm:px-6">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr class="border-b border-gray-100 dark:border-gray-800">
                                        <td class="px-5 py-4 sm:px-6">
                                            <div class="flex items-center gap-3">
                                                @if ($product->imageUrl())
                                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-lg border border-gray-200 object-cover dark:border-gray-700">
                                                @endif
                                                <div>
                                                    <p class="font-medium text-gray-800 dark:text-white/90">{{ $product->name }}</p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $product->sku }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 sm:px-6 text-sm text-gray-500 dark:text-gray-400">{{ $product->category->name }}</td>
                                        <td class="px-5 py-4 sm:px-6 text-sm text-gray-500 dark:text-gray-400">${{ number_format((float) $product->price, 2) }}</td>
                                        <td class="px-5 py-4 sm:px-6 text-sm text-gray-500 dark:text-gray-400">{{ $product->stock }}</td>
                                        <td class="px-5 py-4 sm:px-6">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $product->is_active ? 'bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-400' : 'bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400' }}">
                                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 sm:px-6">
                                            <div class="flex items-center gap-3">
                                                <a href="{{ route('products.edit', $product) }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">Edit</a>
                                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                            No products found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($products->hasPages())
                    {{ $products->links() }}
                @endif
            </div>
        </div>

        <div
            x-cloak
            x-show="showCategoryModal"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4"
            aria-modal="true"
            role="dialog"
        >
            <div class="absolute inset-0" @click="showCategoryModal = false"></div>
            <div class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $categoryToEdit ? 'Update Category' : 'Add Category' }}</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage categories without leaving the product page.</p>
                    </div>
                    <button type="button" @click="showCategoryModal = false" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/5 dark:hover:text-gray-200">
                        <span class="sr-only">Close</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <form
                    action="{{ $categoryToEdit ? route('categories.update', $categoryToEdit) : route('categories.store') }}"
                    method="POST"
                    class="space-y-4 p-6"
                >
                    @csrf
                    <input type="hidden" name="modal_type" value="category">
                    @if ($categoryToEdit)
                        @method('PUT')
                    @endif

                    <x-forms.input label="Category Name" name="name" :value="$categoryToEdit?->name" required />

                    <div>
                        <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >{{ old('description', $categoryToEdit?->description) }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_status" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Status</label>
                        <select
                            id="category_status"
                            name="is_active"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            required
                        >
                            <option value="1" @selected((string) old('is_active', (int) ($categoryToEdit?->is_active ?? 1)) === '1')>Active</option>
                            <option value="0" @selected((string) old('is_active', (int) ($categoryToEdit?->is_active ?? 1)) === '0')>Inactive</option>
                        </select>
                        @error('is_active')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">
                            {{ $categoryToEdit ? 'Save Category' : 'Create Category' }}
                        </button>
                        <button type="button" @click="showCategoryModal = false" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            x-cloak
            x-show="showProductModal"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4"
            aria-modal="true"
            role="dialog"
        >
            <div class="absolute inset-0" @click="showProductModal = false"></div>
            <div class="relative z-10 w-full max-w-5xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Add Product</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create a product without leaving the catalog page.</p>
                    </div>
                    <button type="button" @click="showProductModal = false" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/5 dark:hover:text-gray-200">
                        <span class="sr-only">Close</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <div class="max-h-[85vh] overflow-y-auto p-6">
                    @php($product = new \App\Models\Product())
                    @include('products._form', ['product' => $product, 'categories' => $categories, 'modal' => true])
                </div>
            </div>
        </div>
    </div>
@endsection
