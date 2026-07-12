<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SetTelegramCommands extends Command
{
    protected $signature = 'telegram:set-commands';
    protected $description = 'Register bot command menu buttons with Telegram (shows command list in the chat UI)';

    public function handle()
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        if (!$botToken) {
            $this->error('TELEGRAM_BOT_TOKEN is not set in .env');
            return 1;
        }

        $commands = [
            ['command' => 'login',  'description' => 'Link your account & log in to the website'],
            ['command' => 'status', 'description' => 'Check your current account link status'],
            ['command' => 'unbind', 'description' => 'Unlink your Telegram account from the website'],
            ['command' => 'help',   'description' => 'Show all available commands'],
        ];

        $this->info('Registering bot command buttons with Telegram...');

        $response = Http::withoutVerifying()->post("https://api.telegram.org/bot{$botToken}/setMyCommands", [
            'commands' => json_encode($commands),
        ]);

        if ($response->json('ok')) {
            $this->info('✅ Bot commands registered successfully!');
            $this->newLine();
            $this->table(
                ['Command', 'Description'],
                collect($commands)->map(fn($c) => ['/' . $c['command'], $c['description']])->toArray()
            );
            $this->newLine();
            $this->comment('Users will now see a command menu button (/) in the bot chat.');
        } else {
            $this->error('❌ Failed to register commands: ' . $response->body());
            return 1;
        }

        return 0;
    }
}
