@extends('layouts.app')

@section('content')
<div class="grid grid-cols-12 gap-4 md:gap-6">
    <div class="col-span-12 space-y-6 xl:col-span-12">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-medium uppercase tracking-[0.24em] text-brand-500">Dashboard</p>
                    <h1 class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">Overview</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Track the overview and open AI chat in a dedicated page.
                    </p>
                </div>

                <a
                    href="{{ route('chat') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-3 text-sm font-medium text-white transition hover:bg-brand-600"
                >
                    <span class="text-base font-semibold">AI</span>
                    Open AI Chat
                </a>
            </div>
        </div>

        <x-ecommerce.ecommerce-metrics />
    </div>
</div>
@endsection
