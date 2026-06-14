@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Profile">
        <x-slot:breadcrumbs>
            <li>
                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-500">Dashboard</a>
            </li>
            <li>
                <span class="text-gray-700 dark:text-gray-400">Profile</span>
            </li>
        </x-slot:breadcrumbs>
    </x-common.page-breadcrumb>

    <x-layouts.settings title="Profile" description="Cap nhat thong tin user va profile de test du lieu bang profiles">
        @if (session('status'))
            <div class="mb-6">
                <x-ui.alert variant="success" :message="session('status')" />
            </div>
        @endif

        <div class="grid gap-6 xl:grid-cols-[1.5fr_1fr]">
            <form method="POST" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data" class="space-y-6 rounded-2xl border border-gray-200 p-5 dark:border-gray-700">
                @csrf
                @method('PUT')

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-forms.input
                            name="name"
                            label="Name"
                            type="text"
                            :value="old('name', $user->name)"
                            required
                            autofocus
                        />
                    </div>

                    <div>
                        <x-forms.input
                            name="email"
                            label="Email"
                            type="email"
                            :value="old('email', $user->email)"
                            required
                        />
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-forms.input
                            name="full_name"
                            label="Full Name"
                            type="text"
                            :value="old('full_name', $profile->full_name ?? $user->name)"
                        />
                    </div>

                    <div x-data="{ fileName: '{{ basename($profile->avatar ?? '') }}' }">
                        <label for="avatar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Avatar</label>
                        <input
                            type="file"
                            id="avatar"
                            name="avatar"
                            accept="image/*"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200 focus:ring-3 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:file:bg-gray-800 dark:file:text-gray-200"
                            @change="fileName = $event.target.files[0]?.name || fileName"
                        >
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400" x-text="fileName || 'No file chosen'"></p>
                        @error('avatar')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <x-forms.input
                            name="birthday"
                            label="Birthday"
                            type="date"
                            :value="old('birthday', $profile->birthday ?? '')"
                        />
                    </div>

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
                            <option value="Nam" @selected(old('gender', $profile->gender ?? '') === 'Nam')>Nam</option>
                            <option value="Nữ" @selected(old('gender', $profile->gender ?? '') === 'Nữ')>Nữ</option>
                            <option value="Khác" @selected(old('gender', $profile->gender ?? '') === 'Khác')>Khác</option>
                        </select>
                        @error('gender')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-forms.input
                            name="phone"
                            label="Phone"
                            type="text"
                            :value="old('phone', $profile->phone ?? '')"
                        />
                    </div>
                </div>

                <div>
                    <label for="address" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Address
                    </label>
                    <textarea
                        id="address"
                        name="address"
                        rows="4"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-none dark:border-gray-700 dark:text-white/90"
                    >{{ old('address', $profile->address ?? '') }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-ui.button type="submit" variant="primary">
                        Save Profile
                    </x-ui.button>

                    <a
                        href="{{ route('profile.show') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-800"
                    >
                        Xem trang profile
                    </a>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900/40">
                <div class="bg-gradient-to-r from-orange-400 to-rose-500 px-5 py-6 text-white">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/80">Preview</p>
                    <h3 class="mt-2 text-xl font-bold">{{ $profile->full_name ?? $user->name }}</h3>
                    <p class="mt-1 text-sm text-white/85">{{ $user->email }}</p>
                </div>

                <div class="space-y-4 p-5">
                    <div class="flex justify-center">
                        <img
                            src="{{ $profile?->avatarUrl() ?? 'https://via.placeholder.com/160x160?text=Avatar' }}"
                            alt="{{ $profile->full_name ?? $user->name }}"
                            class="h-28 w-28 rounded-full border-4 border-white object-cover shadow-md dark:border-gray-800"
                        >
                    </div>

                    <div class="grid gap-3">
                        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Birthday</p>
                            <p class="mt-1 text-sm text-gray-800 dark:text-gray-200">
                                {{ $profile?->birthday ? \Carbon\Carbon::parse($profile->birthday)->format('d/m/Y') : 'Chua cap nhat' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Gender</p>
                            <p class="mt-1 text-sm text-gray-800 dark:text-gray-200">{{ $profile->gender ?? 'Chua cap nhat' }}</p>
                        </div>

                        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Phone</p>
                            <p class="mt-1 text-sm text-gray-800 dark:text-gray-200">{{ $profile->phone ?? 'Chua cap nhat' }}</p>
                        </div>

                        <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Address</p>
                            <p class="mt-1 text-sm leading-6 text-gray-800 dark:text-gray-200">{{ $profile->address ?? 'Chua cap nhat dia chi' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 border-t border-gray-200 pt-8 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete account</h3>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Delete your account and all of its resources</p>

            <form method="POST" action="{{ route('settings.profile.destroy') }}" class="mt-4"
                  onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <x-ui.button
                    type="submit"
                    variant="primary"
                    className="bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800"
                >
                    Delete account
                </x-ui.button>
            </form>
        </div>
    </x-layouts.settings>
@endsection
