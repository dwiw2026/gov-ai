<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Report;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected ?string $botToken;

    public function __construct()
    {
        $this->botToken = env('TELEGRAM_BOT_TOKEN');
    }

    /**
     * Send structured complaint notification to target Department Telegram Chat/Group
     */
    public function sendComplaintNotification(Report $report): bool
    {
        $chatId = $report->department?->telegram_chat_id ?? env('TELEGRAM_DEFAULT_CHAT_ID');

        $message = "🏛 *CIVICAI | PENGADUAN BARU*\n";
        $message .= "───────────────────────\n";
        $message .= "🎫 *Ticket:* `{$report->ticket_number}`\n";
        $message .= "📁 *Kategori:* " . ($report->category?->name ?? 'Pengaduan Umum') . "\n";
        $message .= "🏢 *Instansi:* " . ($report->department?->name ?? 'Instansi Terkait') . "\n";
        $message .= "⚡ *Prioritas:* " . strtoupper($report->priority) . ($report->is_emergency ? " (🚨 DARURAT)" : "") . "\n";
        $message .= "📍 *Lokasi:* " . ($report->location ?? 'Kota Mojokerto') . "\n\n";
        $message .= "📝 *Ringkasan Laporan:*\n" . ($report->ai_summary ?? $report->masked_description ?? $report->description) . "\n\n";
        $message .= "🤖 *AI Confidence:* {$report->ai_confidence}%\n";
        $message .= "🔄 *Status:* " . strtoupper($report->status) . "\n";

        if ($this->botToken && $chatId) {
            try {
                $response = Http::post("https://api.telegram.org/bot{$this->botToken}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'Markdown',
                    'reply_markup' => [
                        'inline_keyboard' => [
                            [
                                ['text' => '✅ TERIMA', 'callback_data' => 'accept_' . $report->ticket_number],
                                ['text' => '⚙️ PROSES', 'callback_data' => 'process_' . $report->ticket_number],
                                ['text' => '✔️ SELESAI', 'callback_data' => 'complete_' . $report->ticket_number],
                            ],
                        ],
                    ],
                ]);

                if ($response->successful()) {
                    AuditLog::create([
                        'actor' => 'Telegram Notification Service',
                        'action' => 'TELEGRAM_NOTIFICATION_SENT',
                        'entity' => 'Report',
                        'entity_id' => $report->id,
                        'metadata' => ['chat_id' => $chatId, 'ticket' => $report->ticket_number],
                    ]);

                    return true;
                }
            } catch (\Throwable $e) {
                Log::error("Failed sending Telegram message for report {$report->ticket_number}: " . $e->getMessage());
            }
        }

        // Log simulated Telegram message for local development/demonstration
        Log::info("Simulated Telegram Notification [{$chatId}]:\n" . $message);

        AuditLog::create([
            'actor' => 'Telegram Notification Service',
            'action' => 'TELEGRAM_NOTIFICATION_SIMULATED',
            'entity' => 'Report',
            'entity_id' => $report->id,
            'metadata' => ['chat_id' => $chatId, 'ticket' => $report->ticket_number, 'simulated' => true],
        ]);

        return true;
    }
}
