<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Notifications\DashboardNotification;

class SendAdminNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $message = '';
        $identifier = $event->user->email ?? $event->user->phone ?? 'Unknown ID';
        
        if ($event instanceof Login) {
            $message = "👤 User logged in: " . $event->user->name . " (" . $identifier . ")";
        } elseif ($event instanceof Registered) {
            $message = "🎉 New user registered: " . $event->user->name . " (" . $identifier . ")";
        } else {
            return;
        }

        $admins = User::whereHas('role', function($query) {
            $query->where('slug', 'admin');
        })->get();
        
        foreach ($admins as $admin) {
            // 1. Database Insert
            $dbNotification = \App\Models\Notification::create([
                'user_id' => $admin->id,
                'title' => 'System Alert',
                'message' => $message,
            ]);

            // 2. Web Broadcast (Synchronous)
            event(new \App\Events\AdminAlertEvent($admin->id, $message, $dbNotification->id));
            
            // 2. Telegram Alert
            if ($admin->telegram_id) {
                $botToken = env('TELEGRAM_BOT_TOKEN');
                if ($botToken) {
                    $payload = [
                        'chat_id' => $admin->telegram_id,
                        'text'    => $message,
                    ];

                    $response = Http::withoutVerifying()->post("https://api.telegram.org/bot{$botToken}/sendMessage", $payload);

                    if (!$response->json('ok')) {
                        Log::error('Telegram admin alert failed', [
                            'chat_id' => $admin->telegram_id,
                            'response' => $response->json(),
                        ]);
                    }
                }
            }
        }

    }
}
