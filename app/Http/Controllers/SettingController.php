<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $user = auth()->user()->load('role');

        // System info
        $system = [
            'php_version'     => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment'     => app()->environment(),
            'debug_mode'      => config('app.debug'),
            'timezone'        => config('app.timezone'),
            'locale'          => config('app.locale'),
            'db_connection'   => config('database.default'),
            'db_name'         => config('database.connections.' . config('database.default') . '.database'),
        ];

        return view('tabs.settings.index', compact('user', 'system'));
    }

    /**
     * Update the current user's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'gender'        => 'nullable|in:male,female,other',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->photo);
            }
            $validated['photo'] = $request->file('photo')->store('users/photos', 'public');
        }

        $user->update($validated);

        if ($user->date_of_birth) {
            $user->updateAgeFromDob();
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Change the current user's password.
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => $request->new_password]);

        return back()->with('success', 'Password changed successfully.');
    }

    /**
     * Unbind Telegram account
     */
    public function unbindTelegram()
    {
        $user = auth()->user();
        if (!$user->password && !$user->google_id) {
            return back()->withErrors(['telegram' => 'You must set a password or link a Google account before unbinding Telegram to prevent losing access to your account.']);
        }
        $user->update(['telegram_id' => null]);
        return back()->with('success', 'Telegram account successfully unlinked.');
    }

    /**
     * Unbind Google account
     */
    public function unbindGoogle()
    {
        $user = auth()->user();
        if (!$user->password && !$user->telegram_id) {
            return back()->withErrors(['google' => 'You must set a password or link a Telegram account before unbinding Google to prevent losing access to your account.']);
        }
        $user->update(['google_id' => null]);
        return back()->with('success', 'Google account successfully unlinked.');
    }

    /**
     * Generate Telegram Bind Session
     */
    public function generateTelegramBindSession()
    {
        $sessionId = \Illuminate\Support\Str::random(16);
        Cache::put('telegram_bind_user_' . $sessionId, auth()->id(), now()->addMinutes(10));
        return response()->json(['session_id' => $sessionId]);
    }

    /**
     * Check Telegram Bind Status
     */
    public function checkTelegramBindStatus($sessionId)
    {
        if (Cache::has('telegram_bind_success_' . $sessionId)) {
            Cache::forget('telegram_bind_success_' . $sessionId);
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'pending']);
    }

    /**
     * Clear application caches.
     */
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            Artisan::call('config:clear');

            return back()->with('success', 'All caches cleared successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['cache' => 'Failed to clear cache: ' . $e->getMessage()]);
        }
    }
}
