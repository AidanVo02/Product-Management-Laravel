@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Orders" />

    <div class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <form method="GET" action="{{ route('orders.index') }}" class="grid gap-4 xl:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,240px)_auto]">
                <div>
                    <label for="customer_phone" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Customer phone</label>
                    <input id="customer_phone" type="text" name="customer_phone" value="{{ $filters['customer_phone'] ?? '' }}" placeholder="Search by phone number" class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                </div>
                <div>
                    <label for="from_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">From date</label>
                    <input id="from_date" type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                </div>
                <div>
                    <label for="to_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">To date</label>
                    <input id="to_date" type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                </div>
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Status</label>
                    <select id="status" name="status" class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-3">
                    <button type="submit" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">Filter</button>
                    <a href="{{ route('orders.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white/90">Reset</a>
                </div>
            </form>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <p class="text-sm text-gray-500 dark:text-gray-400">Orders found</p>
                <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white/90">{{ $orders->total() }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <p class="text-sm text-gray-500 dark:text-gray-400">Current filters</p>
                <p class="mt-2 text-sm font-medium text-gray-800 dark:text-white/90">
                    {{ ($filters['customer_phone'] ?? false) || ($filters['from_date'] ?? false) || ($filters['to_date'] ?? false) || ($filters['status'] ?? false) ? 'Active' : 'None' }}
                </p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <p class="text-sm text-gray-500 dark:text-gray-400">Latest order in page</p>
                <p class="mt-2 text-sm font-medium text-gray-800 dark:text-white/90">{{ $orders->first()?->ordered_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="max-w-full overflow-x-auto custom-scrollbar">
                <table class="w-full min-w-[1120px]">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <th class="px-5 py-3 text-left sm:px-6">Order</th>
                            <th class="px-5 py-3 text-left sm:px-6">Customer</th>
                            <th class="px-5 py-3 text-left sm:px-6">Ordered At</th>
                            <th class="px-5 py-3 text-left sm:px-6">Total</th>
                            <th class="px-5 py-3 text-left sm:px-6">Status</th>
                            <th class="px-5 py-3 text-left sm:px-6">Payment</th>
                            <th class="px-5 py-3 text-left sm:px-6">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="px-5 py-4 sm:px-6">
                                    <p class="font-medium text-gray-800 dark:text-white/90">{{ $order->order_number }}</p>
                                </td>
                                <td class="px-5 py-4 sm:px-6">
                                    <p class="text-sm text-gray-600 dark:text-gray-300">{{ $order->customer_name }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->customer_email }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->customer_phone ?: 'No phone number' }}</p>
                                </td>
                                <td class="px-5 py-4 sm:px-6 text-sm text-gray-500 dark:text-gray-400">{{ $order->ordered_at->format('Y-m-d H:i') }}</td>
                                <td class="px-5 py-4 sm:px-6 text-sm text-gray-500 dark:text-gray-400">${{ number_format((float) $order->total_amount, 2) }}</td>
                                <td class="px-5 py-4 sm:px-6">
                                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-medium capitalize text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 sm:px-6">
                                    <div class="space-y-2">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium capitalize {{ $order->payment_status === 'paid' ? 'bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-400' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400' }}">
                                            {{ $order->payment_status }}
                                        </span>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ str_replace('_', ' ', $order->payment_method ?? 'N/A') }}</p>
                                    </div>
                                </td>
                                <td class="px-5 py-4 sm:px-6">
                                    <div class="flex flex-col gap-2">
                                        <a href="{{ route('orders.show', $order) }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">View detail</a>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">Update status in detail page</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($orders->hasPages())
            {{ $orders->links() }}
        @endif
    </div>
@endsection