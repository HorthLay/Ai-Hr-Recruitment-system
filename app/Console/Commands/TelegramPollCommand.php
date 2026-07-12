<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class TelegramPollCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:poll';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Locally poll Telegram for updates and forward them to the webhook controller (for localhost testing)';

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

        // Before polling, we must delete the webhook if it's set, because Telegram
        // won't allow getUpdates if a webhook is currently active.
        $this->info("Deleting any existing webhook to enable polling...");
        Http::withoutVerifying()->post("https://api.telegram.org/bot{$botToken}/deleteWebhook");

        $this->info("Starting Telegram local polling... (Press Ctrl+C to stop)");

        $offset = 0;

        while (true) {
            try {
                $response = Http::withoutVerifying()->timeout(35)->get("https://api.telegram.org/bot{$botToken}/getUpdates", [
                    'offset' => $offset,
                    'timeout' => 30, // Long polling
                ]);

                if ($response->successful() && $response->json('ok')) {
                    $updates = $response->json('result');

                    foreach ($updates as $update) {
                        $offset = $update['update_id'] + 1; // Increment offset to acknowledge this update

                        $this->info("Received update ID: " . $update['update_id']);

                        if (isset($update['message']['text'])) {
                            $this->line(" ├─ Message: " . $update['message']['text']);
                        } elseif (isset($update['message']['contact'])) {
                            $this->line(" ├─ Contact received: " . $update['message']['contact']['phone_number']);
                        }

                        // Forward the update internally to the webhook route
                        $request = Request::create('/webhook/telegram', 'POST', $update);
                        
                        // Pass request through the application to hit the controller
                        $appResponse = app()->handle($request);
                        
                        if ($appResponse->getStatusCode() === 200) {
                            $this->info(" └─ Successfully processed (Status 200) ✅");
                        } else {
                            $this->error(" └─ Failed processing (Status " . $appResponse->getStatusCode() . ") ❌");
                        }
                    }
                }
            } catch (\Exception $e) {
                $this->error("Polling error: " . $e->getMessage());
                sleep(2); // Wait a bit before retrying on error
            }
        }
    }
}
