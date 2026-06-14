<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $user->profile()->first();

        return view('pages.auth.settings.profile', compact('user', 'profile'));
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        $profile = $user->profile()->first();

        return view('pages.profile', compact('profile', 'user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
            'full_name' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'birthday' => ['nullable', 'date'],
        ]);

        if (array_key_exists('name', $validated) && $validated['name']) {
            $user->name = $validated['name'];
        }

        if (array_key_exists('email', $validated) && $validated['email']) {
            if ($user->email !== $validated['email']) {
                $user->email_verified_at = null;
            }

            $user->email = $validated['email'];
        }

        $user->save();

        $profile = $user->profile()->first() ?? new Profile(['user_id' => $user->id]);

        $profile->full_name = $validated['full_name'] ?? $user->name;
        $profile->gender = $validated['gender'] ?? null;
        $profile->phone = $validated['phone'] ?? null;
        $profile->address = $validated['address'] ?? null;
        $profile->birthday = $validated['birthday'] ?? null;

        if ($request->hasFile('avatar')) {
            if ($profile->avatar && ! Str::startsWith($profile->avatar, ['http://', 'https://'])) {
                Storage::disk('public')->delete($profile->avatar);
            }

            $profile->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $profile->save();

        return to_route('settings.profile.edit')->with('status', __('Profile updated successfully'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
