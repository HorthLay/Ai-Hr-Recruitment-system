<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class TelegramBotController extends Controller
{
    public function webhook(Request $request)
    {
        $data = $request->all();
        $botToken = env('TELEGRAM_BOT_TOKEN');

        if (isset($data['message'])) {
            $message = $data['message'];
            // chat_id is what we MUST use to send messages back — in private chats this equals user_id
            $chatId = $message['chat']['id'];
            $telegramUserId = $message['from']['id'] ?? $chatId;

            // Parse text command
            if (isset($message['text'])) {
                $text = trim($message['text']);
                // Strip bot username suffix e.g. "/start@mybotname" -> "/start"
                $text = explode('@', $text)[0];

                if (str_starts_with($text, '/start login') || $text === '/login') {
                    // Extract session ID if present (e.g. /start login_abc123)
                    $sessionId = null;
                    if (str_starts_with($text, '/start login_')) {
                        $sessionId = str_replace('/start login_', '', $text);
                        // Save session ID for this chat so we know what they are trying to log into
                        Cache::put('telegram_pending_session_' . $chatId, $sessionId, now()->addMinutes(10));
                    }

                    // Check if this user is already linked
                    $existingUser = User::where('telegram_id', (string)$telegramUserId)->first();
                    
                    if ($existingUser) {
                        // Already linked!
                        if ($sessionId) {
                            // Approve session immediately for auto-login
                            Cache::put('telegram_auth_success_' . $sessionId, $existingUser->id, now()->addMinutes(5));
                            $this->sendMessage($botToken, $chatId,
                                "✅ *Login successful!*\n\nWelcome back, *{$existingUser->name}*. Your web browser will now automatically redirect to the dashboard.",
                                null,
                                'Markdown'
                            );
                        } else {
                            $this->sendMessage($botToken, $chatId, "👋 Welcome back, *{$existingUser->name}*! Your account is already linked.");
                        }
                    } else {
                        // Not linked yet — ask to share contact
                        $this->sendMessage($botToken, $chatId,
                            "👋 Welcome! Please share your contact to securely log in to the website.",
                            ['keyboard' => [[['text' => '📱 Share Contact for Login', 'request_contact' => true]]], 'resize_keyboard' => true, 'one_time_keyboard' => true]
                        );
                    }
                } elseif (str_starts_with($text, '/start bind_')) {
                    $sessionId = str_replace('/start bind_', '', $text);
                    $userId = Cache::get('telegram_bind_user_' . $sessionId);
                    
                    if ($userId) {
                        $user = User::find($userId);
                        if ($user) {
                            // Check if this telegram account is already used by someone else
                            $existing = User::where('telegram_id', (string)$telegramUserId)->where('id', '!=', $userId)->first();
                            if ($existing) {
                                $this->sendMessage($botToken, $chatId, "❌ This Telegram account is already linked to another user on the website.");
                            } else {
                                $user->update(['telegram_id' => (string)$telegramUserId]);
                                Cache::put('telegram_bind_success_' . $sessionId, true, now()->addMinutes(5));
                                $this->sendMessage($botToken, $chatId, "✅ *Account successfully linked!*\n\nYour Telegram account is now bound to your web profile.", null, 'Markdown');
                            }
                        }
                    } else {
                        $this->sendMessage($botToken, $chatId, "❌ Invalid or expired binding session. Please generate a new code in your settings.");
                    }
                } elseif ($text === '/status') {
                    $user = User::where('telegram_id', (string)$telegramUserId)->first();
                    if ($user) {
                        $this->sendMessage($botToken, $chatId,
                            "✅ *Account Linked*\n\n👤 Name: {$user->name}\n📞 Phone: " . ($user->phone ?? 'N/A'),
                            null, 'Markdown'
                        );
                    } else {
                        $this->sendMessage($botToken, $chatId,
                            "❌ You are not linked to any website account.\nUse /login to link your account."
                        );
                    }
                } elseif ($text === '/unbind') {
                    $user = User::where('telegram_id', (string)$telegramUserId)->first();
                    if ($user) {
                        $user->update(['telegram_id' => null]);
                        $this->sendMessage($botToken, $chatId,
                            "✅ Your Telegram account has been *unlinked* from the website.\nYou can /login again anytime.",
                            null, 'Markdown'
                        );
                    } else {
                        $this->sendMessage($botToken, $chatId,
                            "❌ Your account is not linked, so there is nothing to unbind."
                        );
                    }
                } elseif ($text === '/help' || $text === '/start') {
                    $this->sendMessage($botToken, $chatId,
                        "🤖 *AI HR Recruitment Bot*\n\n" .
                        "Here are the available commands:\n\n" .
                        "🔑 /login — Link your account & log in to the website\n" .
                        "📋 /status — Check your current account link status\n" .
                        "🔓 /unbind — Unlink your Telegram from the website\n" .
                        "❓ /help — Show this help message",
                        null, 'Markdown'
                    );
                }
            }
            
            // Handle contact sharing
            if (isset($message['contact'])) {
                $contact = $message['contact'];
                $phone = $contact['phone_number'];
                // contact['user_id'] is the actual Telegram user id — same as from.id in private chats
                $contactTelegramId = (string)($contact['user_id'] ?? $telegramUserId);

                // Prevent sharing someone else's contact
                if ($contact['user_id'] != $telegramUserId) {
                    $this->sendMessage($botToken, $chatId, "❌ Please share your own contact, not someone else's.");
                    return response('OK', 200);
                }

                // Clean phone number (ensure starting with +)
                if (!str_starts_with($phone, '+')) {
                    $phone = '+' . $phone;
                }

                // Check or create user — store telegram_id as a string to avoid type mismatches
                $user = User::where('telegram_id', $contactTelegramId)
                    ->orWhere('phone', $phone)
                    ->first();
                
                if (!$user) {
                    $name = trim(($message['from']['first_name'] ?? '') . ' ' . ($message['from']['last_name'] ?? ''));
                    $user = User::create([
                        'telegram_id' => $contactTelegramId,
                        'username'    => $message['from']['username'] ?? null,
                        'name'        => $name ?: 'Telegram User',
                        'phone'       => $phone,
                        'password'    => bcrypt(Str::random(16)),
                        'active'      => true,
                        'gender'      => 'other',
                    ]);
                } else {
                    // Ensure both fields are always up to date
                    $user->update([
                        'phone'       => $phone,
                        'telegram_id' => $contactTelegramId,
                    ]);
                }

                // Store chat_id in cache alongside user_id so we can message back from the web
                Cache::put('telegram_chat_id_' . $user->id, $chatId, now()->addDays(30));

                $sessionId = Cache::pull('telegram_pending_session_' . $chatId);

                if ($sessionId) {
                    // Approve the session for auto-login
                    Cache::put('telegram_auth_success_' . $sessionId, $user->id, now()->addMinutes(5));
                    
                    $this->sendMessage($botToken, $chatId,
                        "✅ *Account linked & Login successful!*\n\nYour web browser will now automatically redirect to the dashboard.",
                        ['remove_keyboard' => true],
                        'Markdown'
                    );
                } else {
                    $this->sendMessage($botToken, $chatId,
                        "✅ *Account linked!*\n\nYou can now log in seamlessly from the website.",
                        ['remove_keyboard' => true],
                        'Markdown'
                    );
                }
            }
        }

        return response('OK', 200);
    }

    public function checkLoginStatus($sessionId)
    {
        $userId = Cache::pull('telegram_auth_success_' . $sessionId);
        
        if ($userId) {
            $user = User::find($userId);
            if ($user) {
                Auth::login($user);
                return response()->json(['status' => 'success']);
            }
        }

        return response()->json(['status' => 'pending']);
    }

    private function sendMessage($botToken, $chatId, $text, $replyMarkup = null, $parseMode = null)
    {
        $payload = [
            'chat_id' => $chatId,
            'text'    => $text,
        ];
        
        if ($parseMode) {
            $payload['parse_mode'] = $parseMode;
        }

        if ($replyMarkup) {
            $payload['reply_markup'] = json_encode($replyMarkup);
        }

        $response = Http::withoutVerifying()->post("https://api.telegram.org/bot{$botToken}/sendMessage", $payload);

        if (!$response->json('ok')) {
            Log::error('Telegram sendMessage failed', [
                'chat_id' => $chatId,
                'response' => $response->json(),
            ]);
        }
    }
}
