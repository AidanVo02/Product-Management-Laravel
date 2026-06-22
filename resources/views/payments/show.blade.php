@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Payment" />

    <div class="space-y-6">
        @if (session('success'))
            <x-ui.alert variant="success" :message="session('success')" />
        @endif

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)]">
            <div class="space-y-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-gray-400">Payment session</p>
                            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">Complete your payment</h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">This is a sandbox-style online payment flow for demo purposes.</p>
                        </div>
                        <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">{{ ucfirst($order->payment_status) }}</span>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        @foreach ($order->items as $item)
                            <div class="rounded-xl border border-gray-100 p-4 dark:border-gray-800">
                                <p class="font-semibold text-gray-800 dark:text-white/90">{{ $item->product_name }}</p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Qty {{ $item->quantity }}</p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">${{ number_format((float) $item->subtotal, 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Order Summary</h3>
                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Order number</dt>
                            <dd class="font-semibold text-gray-800 dark:text-white/90">{{ $order->order_number }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Payment method</dt>
                            <dd class="font-semibold text-gray-800 dark:text-white/90">{{ str_replace('_', ' ', $order->payment_method) }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Transaction ID</dt>
                            <dd class="font-semibold text-gray-800 dark:text-white/90">{{ $order->transaction_id }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Total</dt>
                            <dd class="text-lg font-bold text-brand-600">${{ number_format((float) $order->total_amount, 2) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Customer</h3>
                    <div class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-300">
                        <p>{{ $order->customer_name }}</p>
                        <p>{{ $order->customer_email }}</p>
                        <p>{{ $order->customer_phone ?: 'No phone number' }}</p>
                        <p class="whitespace-pre-line">{{ $order->shipping_address }}</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-gradient-to-br from-orange-500 to-rose-500 p-6 text-white shadow-lg dark:border-gray-800">
                    <p class="text-sm uppercase tracking-[0.2em] text-white/80">Test payment</p>
                    <h3 class="mt-2 text-xl font-bold">Confirm payment now</h3>
                    <p class="mt-2 text-sm text-white/85">Clicking confirm will mark the order as paid, set `paid_at`, and move the order to processing.</p>

                    <form action="{{ route('payments.confirm', $order) }}" method="POST" class="mt-5">
                        @csrf
                        <input type="hidden" name="payment_reference" value="{{ $order->transaction_id }}">
                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-white px-4 py-3 text-sm font-semibold text-gray-900 hover:bg-gray-100">
                            Confirm Payment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection