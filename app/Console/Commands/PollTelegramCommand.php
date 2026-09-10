<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\TelegramWebhookController;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PollTelegramCommand extends Command
{
    protected $signature = 'gov-ai:poll-telegram {--once : Run once and exit}';

    protected $description = 'Poll incoming updates from Telegram Bot API and process complaints via Hermes AI & Safety Gate';

    public function handle(TelegramWebhookController $controller): int
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        if (! $botToken) {
            $this->error('TELEGRAM_BOT_TOKEN is not configured in .env file!');

            return Command::FAILURE;
        }

        $this->info("🤖 Polling Telegram Bot (@gov_ai_laptop_bot)...");
        $offset = 0;
        $isOnce = $this->option('once');

        while (true) {
            try {
                $response = Http::timeout(10)->get("https://api.telegram.org/bot{$botToken}/getUpdates", [
                    'offset' => $offset,
                    'timeout' => 5,
                ]);

                if ($response->successful()) {
                    $updates = $response->json('result', []);
                    foreach ($updates as $update) {
                        $updateId = $update['update_id'];
                        $offset = $updateId + 1;

                        $this->info("📩 Incoming Telegram update [ID: {$updateId}]");
                        
                        // Pass update array to TelegramWebhookController logic
                        $request = new Request([], [], [], [], [], [], json_encode($update));
                        $request->replace($update);

                        $res = $controller->handleWebhook($request);
                        $this->info("   -> Processed: " . json_encode($res->getData()));
                    }
                }
            } catch (\Throwable $e) {
                $this->warn("Polling warning: " . $e->getMessage());
            }

            if ($isOnce) {
                break;
            }

            sleep(2);
        }

        return Command::SUCCESS;
    }
}
