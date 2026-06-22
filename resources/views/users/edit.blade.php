@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit User" />

    <div class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                    Edit: {{ $user->name }}
                </h3>
            </div>

            <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-forms.input label="Name" name="name" :value="$user->name" required />
                    </div>

                    <div>
                        <x-forms.input label="Email" name="email" :value="$user->email" required />
                    </div>
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="role" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Role
                        </label>
                        <select
                            id="role"
                            name="role"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            required
                        >
                            @foreach (['admin' => 'Admin', 'editor' => 'Editor', 'user' => 'User'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="is_active" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Status
                        </label>
                        <select
                            id="is_active"
                            name="is_active"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            required
                        >
                            <option value="1" @selected((string) old('is_active', (int) $user->is_active) === '1')>Active</option>
                            <option value="0" @selected((string) old('is_active', (int) $user->is_active) === '0')>Inactive</option>
                        </select>
                        @error('is_active')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-800">
                    <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">Profile Information</h4>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Admin can review and update the user's profile details here.</p>

                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        <div>
                            <x-forms.input label="Full Name" name="full_name" :value="$user->profile?->full_name ?? $user->name" />
                        </div>

                        <div>
                            <x-forms.input label="Birthday" name="birthday" type="date" :value="$user->profile?->birthday ?? ''" />
                        </div>
                    </div>

                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        <div>
                            <label for="gender" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Gender
                            </label>
                            <select
                                id="gender"
                                name="gender"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            >
                                <option value="">Select gender</option>
                                <option value="Nam" @selected(old('gender', $user->profile?->gender ?? '') === 'Nam')>Nam</option>
                                <option value="Nu" @selected(old('gender', $user->profile?->gender ?? '') === 'Nu')>Nu</option>
                                <option value="Khac" @selected(old('gender', $user->profile?->gender ?? '') === 'Khac')>Khac</option>
                            </select>
                            @error('gender')
                                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <x-forms.input label="Phone" name="phone" :value="$user->profile?->phone ?? ''" />
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="address" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Address</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="4"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-none dark:border-gray-700 dark:text-white/90"
                        >{{ old('address', $user->profile?->address ?? '') }}</textarea>
                        @error('address')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="avatar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Avatar</label>
                        <input
                            type="file"
                            id="avatar"
                            name="avatar"
                            accept="image/*"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 focus:ring-3 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:file:bg-gray-800 dark:file:text-gray-200"
                        >
                        @if ($user->profile?->avatar)
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Current avatar: {{ $user->profile->avatar }}</p>
                        @endif
                        @error('avatar')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 w-full px-2.5">
                    <div class="mt-1 flex items-center gap-3">
                        <button type="submit" class="bg-brand-500 hover:bg-brand-600 flex items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium text-white">
                            Update User
                        </button>
    
                        <a href="{{ route('users.index') }}"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection