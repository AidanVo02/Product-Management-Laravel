@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Products & Categories" />

    <div class="space-y-6">
        @if (session('success'))
            <x-ui.alert variant="success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-ui.alert variant="error" :message="session('error')" />
        @endif

        <div class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] md:flex-row md:items-end md:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Catalog workspace</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage categories on the page and open product creation on a dedicated screen.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="#category-manager"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]"
                >
                    Manage Categories
                </a>
                <a
                    href="{{ route('products.create') }}"
                    class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white"
                >
                    Add Product
                </a>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
            <div class="space-y-6" id="category-manager">
                <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ $categoryToEdit ? 'Edit Category' : 'Add Category' }}</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create or update product categories directly on this page.</p>
                    </div>

                    <form
                        action="{{ $categoryToEdit ? route('categories.update', $categoryToEdit) : route('categories.store') }}"
                        method="POST"
                        class="space-y-4"
                    >
                        @csrf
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

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">
                                {{ $categoryToEdit ? 'Save Category' : 'Create Category' }}
                            </button>
                            @if ($categoryToEdit)
                                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]">
                                    Cancel Edit
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Category List</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Review, edit, or remove existing categories.</p>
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
                                    <a href="{{ route('products.index', ['category' => $category->id]) }}#category-manager" class="text-sm font-medium text-brand-600 hover:text-brand-700">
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

                    <a href="{{ route('products.create') }}" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">
                        Add Product
                    </a>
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
                                            <div class="flex flex-wrap items-center gap-3">
                                                <a href="{{ route('products.edit', $product) }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">Edit</a>
                                                <form action="{{ route('cart.items.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="text-sm font-medium text-amber-600 hover:text-amber-700">Add to cart</button>
                                                </form>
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
    </div>
@endsection
