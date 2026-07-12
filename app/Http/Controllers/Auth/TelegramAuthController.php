<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TelegramAuthController extends Controller
{
    public function handleCallback(Request $request)
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        if (!$botToken) {
            return redirect()->route('login')->withErrors(['msg' => 'Telegram Bot Token not configured.']);
        }

        $allData = $request->all();
        $authData = [];
        // Only include fields that Telegram might send to avoid hash mismatch
        $allowedFields = ['id', 'first_name', 'last_name', 'username', 'photo_url', 'auth_date', 'hash'];
        foreach ($allowedFields as $field) {
            if (isset($allData[$field])) {
                $authData[$field] = $allData[$field];
            }
        }

        if (!isset($authData['hash'])) {
            return redirect()->route('login')->withErrors(['msg' => 'Invalid authentication data.']);
        }
        
        $checkHash = $authData['hash'];
        unset($authData['hash']);
        
        $dataCheckArr = [];
        foreach ($authData as $key => $value) {
            $dataCheckArr[] = $key . '=' . $value;
        }
        sort($dataCheckArr);
        $dataCheckString = implode("\n", $dataCheckArr);
        
        $secretKey = hash('sha256', $botToken, true);
        $hash = hash_hmac('sha256', $dataCheckString, $secretKey);
        
        if (strcmp($hash, $checkHash) !== 0) {
            return redirect()->route('login')->withErrors(['msg' => 'Data is NOT from Telegram.']);
        }
        
        if ((time() - $authData['auth_date']) > 86400) {
            return redirect()->route('login')->withErrors(['msg' => 'Data is outdated.']);
        }
        
        $user = User::where('telegram_id', $authData['id'])->first();
        
        if (!$user) {
            // Check if user with this username already exists and link it if needed
            // Or just create a new one
            $name = trim(($authData['first_name'] ?? '') . ' ' . ($authData['last_name'] ?? ''));
            $user = User::create([
                'telegram_id' => $authData['id'],
                'username' => $authData['username'] ?? null,
                'name' => $name ?: 'Telegram User',
                'password' => Hash::make(Str::random(16)),
                'active' => true,
                'photo' => $authData['photo_url'] ?? null,
                'gender' => 'other', // Provide default gender because it is required
            ]);
        } else {
            // Update photo/name if they changed
            $user->update([
                'username' => $authData['username'] ?? $user->username,
                'photo' => $authData['photo_url'] ?? $user->photo,
            ]);
        }
        
        Auth::login($user);
        
        return redirect()->route('dashboard');
    }
}
