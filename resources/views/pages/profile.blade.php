@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="User Profile" />
    <div class="space-y-6">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="bg-gradient-to-r from-sky-500 via-cyan-500 to-emerald-500 px-6 py-8">
                <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-4">
                        <img
                            class="h-24 w-24 rounded-full border-4 border-white object-cover shadow-lg"
                            src="{{ $profile?->avatarUrl() ?? 'https://via.placeholder.com/200x200?text=Avatar' }}"
                            alt="{{ $profile->full_name ?? $user->name }}"
                        >
                        <div class="text-white">
                            <p class="text-sm uppercase tracking-[0.2em] text-white/80">Profile Overview</p>
                            <h2 class="mt-1 text-2xl font-bold">
                                {{ $profile->full_name ?? $user->name }}
                            </h2>
                            <p class="mt-1 text-sm text-white/85">{{ $user->email }}</p>
                        </div>
                    </div>

                    <a
                        href="{{ route('settings.profile.edit') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-sky-700 transition hover:bg-sky-50"
                    >
                        Cap nhat profile
                    </a>
                </div>
            </div>

            <div class="grid gap-4 p-6 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Full Name</p>
                    <p class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
                        {{ $profile->full_name ?? $user->name }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Birthday</p>
                    <p class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
                        {{ $profile?->birthday ? \Carbon\Carbon::parse($profile->birthday)->format('d/m/Y') : 'Chua cap nhat' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Gender</p>
                    <p class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
                        {{ $profile->gender ?? 'Chua cap nhat' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Phone</p>
                    <p class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
                        {{ $profile->phone ?? 'Chua cap nhat' }}
                    </p>
                </div>
            </div>

            <div class="border-t border-gray-200 px-6 py-5 dark:border-gray-800">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">Address</h3>
                <p class="mt-2 text-sm leading-6 text-gray-600 dark:text-gray-400">
                    {{ $profile->address ?? 'Chua cap nhat dia chi' }}
                </p>
            </div>
        </div>
    </div>
@endsection
