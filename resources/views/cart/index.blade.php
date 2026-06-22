@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Cart & Checkout" />

    <div class="space-y-6">
        @if (session('success'))
            <x-ui.alert variant="success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-ui.alert variant="error" :message="session('error')" />
        @endif

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.4fr)_minmax(0,0.9fr)]">
            <div class="space-y-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Shopping Cart</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Add products from the catalog, then complete a mock online payment flow.</p>
                        </div>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Clear cart</button>
                        </form>
                    </div>

                    <div class="mt-6 space-y-4">
                        @forelse ($items as $item)
                            <div class="rounded-2xl border border-gray-100 p-4 dark:border-gray-800">
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                    <div class="flex items-center gap-4">
                                        @if ($item['product']->imageUrl())
                                            <img src="{{ $item['product']->imageUrl() }}" alt="{{ $item['product']->name }}" class="h-16 w-16 rounded-xl border border-gray-200 object-cover dark:border-gray-700">
                                        @endif
                                        <div>
                                            <p class="text-base font-semibold text-gray-800 dark:text-white/90">{{ $item['product']->name }}</p>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $item['product']->category?->name }}</p>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Stock available: {{ $item['product']->stock }}</p>
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-3 lg:w-[420px]">
                                        <div>
                                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Unit price</p>
                                            <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-white/90">${{ number_format((float) $item['product']->price, 2) }}</p>
                                        </div>
                                        <form action="{{ route('cart.items.update', $item['product']) }}" method="POST" class="flex items-end gap-3">
                                            @csrf
                                            @method('PUT')
                                            <div class="flex-1">
                                                <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-gray-400" for="qty-{{ $item['product']->id }}">Qty</label>
                                                <input id="qty-{{ $item['product']->id }}" name="quantity" type="number" min="0" max="{{ $item['product']->stock }}" value="{{ $item['quantity'] }}" class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                            </div>
                                            <button type="submit" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">Update</button>
                                        </form>
                                        <form action="{{ route('cart.items.destroy', $item['product']) }}" method="POST" class="flex items-end">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-gray-300 px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">Remove</button>
                                        </form>
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4 dark:border-gray-800">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Line subtotal</span>
                                    <span class="text-base font-semibold text-gray-800 dark:text-white/90">${{ number_format((float) $item['subtotal'], 2) }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-gray-300 px-6 py-12 text-center dark:border-gray-700">
                                <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90">Your cart is empty</h4>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Go to the product catalog and add an item to test checkout.</p>
                                <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-3 text-sm font-medium text-white hover:bg-brand-600">Go to Products</a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Summary</h3>
                    <div class="mt-5 space-y-4 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Items</span>
                            <span class="font-semibold text-gray-800 dark:text-white/90">{{ $itemCount }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Subtotal</span>
                            <span class="font-semibold text-gray-800 dark:text-white/90">${{ number_format((float) $subtotal, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Shipping</span>
                            <span class="font-semibold text-gray-800 dark:text-white/90">${{ number_format((float) $shipping, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-100 pt-4 dark:border-gray-800">
                            <span class="text-base font-semibold text-gray-800 dark:text-white/90">Total</span>
                            <span class="text-base font-bold text-brand-600">${{ number_format((float) $total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Checkout</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Use test customer data here. The next step will open the payment page.</p>

                    <form action="{{ route('cart.checkout') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        <x-forms.input label="Customer Name" name="customer_name" required />
                        <x-forms.input label="Customer Email" name="customer_email" type="email" required />
                        <x-forms.input label="Customer Phone" name="customer_phone" />
                        <div>
                            <label for="shipping_address" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Shipping Address</label>
                            <textarea id="shipping_address" name="shipping_address" rows="4" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"></textarea>
                            @error('shipping_address')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="payment_method" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Payment Method</label>
                            <select id="payment_method" name="payment_method" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required>
                                @foreach ($paymentMethods as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('payment_method')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="bg-brand-500 hover:bg-brand-600 w-full rounded-lg px-4 py-3 text-sm font-medium text-white disabled:cursor-not-allowed disabled:bg-gray-400" @disabled($items->isEmpty())>
                            Proceed to Payment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection