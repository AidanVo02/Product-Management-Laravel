@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="User Profile" />

    <div class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $user->name }}</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                </div>
                <a href="{{ route('users.edit', $user) }}" class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white">
                    Edit Profile
                </a>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-xl border border-gray-100 p-5 dark:border-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Role</p>
                    <p class="mt-2 text-base font-medium text-gray-800 dark:text-white/90">{{ ucfirst($user->role) }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 p-5 dark:border-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                    <p class="mt-2 text-base font-medium text-gray-800 dark:text-white/90">{{ $user->is_active ? 'Active' : 'Inactive' }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 p-5 dark:border-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Full Name</p>
                    <p class="mt-2 text-base font-medium text-gray-800 dark:text-white/90">{{ $user->profile?->full_name ?? $user->name }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 p-5 dark:border-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Phone</p>
                    <p class="mt-2 text-base font-medium text-gray-800 dark:text-white/90">{{ $user->profile?->phone ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 p-5 dark:border-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Birthday</p>
                    <p class="mt-2 text-base font-medium text-gray-800 dark:text-white/90">{{ $user->profile?->birthday ? \Carbon\Carbon::parse($user->profile->birthday)->format('Y-m-d') : 'N/A' }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 p-5 dark:border-gray-800">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Updated At</p>
                    <p class="mt-2 text-base font-medium text-gray-800 dark:text-white/90">{{ $user->updated_at?->format('Y-m-d H:i') }}</p>
                </div>
            </div>

            <div class="mt-6 rounded-xl border border-gray-100 p-5 dark:border-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Address</p>
                <p class="mt-2 text-base font-medium text-gray-800 dark:text-white/90 whitespace-pre-line">{{ $user->profile?->address ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
@endsection
