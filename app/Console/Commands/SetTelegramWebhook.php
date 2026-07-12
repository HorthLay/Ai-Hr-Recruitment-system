<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SetTelegramWebhook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:set-webhook {url?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set the Telegram Webhook URL. If no URL is provided, it uses APP_URL from .env.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        if (!$botToken) {
            $this->error('TELEGRAM_BOT_TOKEN is not set in .env');
            return;
        }

        $appUrl = $this->argument('url') ?: env('APP_URL');
        $webhookUrl = rtrim($appUrl, '/') . '/webhook/telegram';

        $this->info("Setting webhook to: {$webhookUrl}");

        $response = Http::withoutVerifying()->post("https://api.telegram.org/bot{$botToken}/setWebhook", [
            'url' => $webhookUrl
        ]);

        if ($response->successful() && $response->json('ok')) {
            $this->info('Webhook set successfully!');
        } else {
            $this->error('Failed to set webhook: ' . $response->body());
        }
    }
}
