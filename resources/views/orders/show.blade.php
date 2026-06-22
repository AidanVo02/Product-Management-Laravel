@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Order Detail" />

    <div class="space-y-6">
        @if (session('success'))
            <x-ui.alert variant="success" :message="session('success')" />
        @endif

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
            <div class="space-y-6">
                <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $order->order_number }}</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ordered at {{ $order->ordered_at->format('Y-m-d H:i') }}</p>
                        </div>
                        <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-medium capitalize text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-xl border border-gray-100 dark:border-gray-800">
                        <table class="w-full min-w-[720px]">
                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50 dark:border-gray-800 dark:bg-gray-900/40">
                                    <th class="px-5 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Product</th>
                                    <th class="px-5 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Qty</th>
                                    <th class="px-5 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Unit Price</th>
                                    <th class="px-5 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr class="border-b border-gray-100 dark:border-gray-800">
                                        <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">{{ $item->product_name }}</td>
                                        <td class="px-5 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $item->quantity }}</td>
                                        <td class="px-5 py-4 text-sm text-gray-500 dark:text-gray-400">${{ number_format((float) $item->unit_price, 2) }}</td>
                                        <td class="px-5 py-4 text-sm text-gray-500 dark:text-gray-400">${{ number_format((float) $item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="px-5 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">Total</td>
                                    <td class="px-5 py-4 text-sm font-semibold text-gray-700 dark:text-gray-300">${{ number_format((float) $order->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Update Status</h3>
                    <form action="{{ route('orders.status.update', $order) }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                        @method('PUT')
                        <select
                            name="status"
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">Save Status</button>
                    </form>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Payment</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Payment status</dt>
                            <dd class="mt-1 font-medium text-gray-800 dark:text-white/90">{{ ucfirst($order->payment_status ?? 'pending') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Method</dt>
                            <dd class="mt-1 font-medium text-gray-800 dark:text-white/90">{{ str_replace('_', ' ', $order->payment_method ?? 'N/A') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Transaction ID</dt>
                            <dd class="mt-1 font-medium text-gray-800 dark:text-white/90">{{ $order->transaction_id ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Paid at</dt>
                            <dd class="mt-1 font-medium text-gray-800 dark:text-white/90">{{ $order->paid_at?->format('Y-m-d H:i') ?? 'Not paid yet' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Customer Information</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Name</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90">{{ $order->customer_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Email</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90">{{ $order->customer_email }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Phone</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90">{{ $order->customer_phone ?: 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Shipping Address</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90 whitespace-pre-line">{{ $order->shipping_address }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection