<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // If user is already logged in, they are trying to bind their account
            if (Auth::check()) {
                $user = Auth::user();
                
                // Check if this Google ID is already bound to another account
                $existing = User::where('google_id', $googleUser->getId())->where('id', '!=', $user->id)->first();
                if ($existing) {
                    return redirect()->route('settings')->withErrors(['google' => 'This Google account is already linked to another user.']);
                }

                $user->update(['google_id' => $googleUser->getId()]);
                return redirect()->route('settings')->with('success', 'Google account successfully linked!');
            }

            // Normal Login Flow
            // Find existing user by Google ID or Email
            $user = User::where('google_id', $googleUser->getId())
                        ->orWhere('email', $googleUser->getEmail())
                        ->first();

            if ($user) {
                // Update Google ID if matched by email but ID is missing
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->getId()]);
                }
            } else {
                // Create a new user if one doesn't exist
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => bcrypt(\Illuminate\Support\Str::random(24)), // Generate random password
                ]);
            }

            Auth::login($user);
            return redirect()->intended(route('dashboard'))->with('success', 'Successfully logged in with Google!');

        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['msg' => 'Failed to login with Google. Please try again.']);
        }
    }
}
