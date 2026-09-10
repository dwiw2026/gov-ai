<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Report;
use App\Models\User;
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
     * Send structured complaint notification to target Department Telegram Group & Individual Officers
     */
    public function sendComplaintNotification(Report $report): bool
    {
        $department = $report->department;
        $targets = [];

        // 1. Target Grup Telegram Dinas (Hanya jika terisi dan bukan dummy)
        if (! empty($department?->telegram_chat_id) && ! str_contains($department->telegram_chat_id, '123456789')) {
            $targets[] = [
                'type' => 'Grup Dinas (' . $department->code . ')',
                'chat_id' => $department->telegram_chat_id,
            ];
        } elseif (! empty(env('TELEGRAM_DEFAULT_CHAT_ID')) && ! str_contains(env('TELEGRAM_DEFAULT_CHAT_ID'), '123456789')) {
            $targets[] = [
                'type' => 'Grup Telegram Default',
                'chat_id' => env('TELEGRAM_DEFAULT_CHAT_ID'),
            ];
        }

        // 2. Target Petugas-Petugas Individual Dinas Terkait (Users with matching department_id)
        if ($department) {
            $officers = User::where('department_id', $department->id)
                ->where('is_active', true)
                ->whereNotNull('telegram_chat_id')
                ->where('telegram_chat_id', '!=', '')
                ->get();

            foreach ($officers as $officer) {
                // Avoid duplicating if officer telegram_chat_id matches department group ID
                $alreadyAdded = collect($targets)->pluck('chat_id')->contains($officer->telegram_chat_id);
                if (! $alreadyAdded) {
                    $targets[] = [
                        'type' => 'Petugas ' . $officer->name,
                        'chat_id' => $officer->telegram_chat_id,
                    ];
                }
            }
        }

        // HTML Parse Mode for 100% Robust Telegram Parsing
        $message = "<b>🏛 CIVICAI | PENGADUAN BARU</b>\n";
        $message .= "───────────────────────\n";
        $message .= "🎫 <b>Ticket:</b> <code>" . e($report->ticket_number) . "</code>\n";
        $message .= "📁 <b>Kategori:</b> " . e($report->category?->name ?? 'Pengaduan Umum') . "\n";
        $message .= "🏢 <b>Instansi:</b> " . e($department?->name ?? 'Instansi Terkait') . "\n";
        $message .= "⚡ <b>Prioritas:</b> " . e(strtoupper($report->priority)) . ($report->is_emergency ? " (🚨 DARURAT)" : "") . "\n";
        $message .= "📍 <b>Lokasi:</b> " . e($report->location ?? 'Kota Mojokerto') . "\n\n";
        $message .= "📝 <b>Ringkasan Laporan:</b>\n" . e($report->ai_summary ?? $report->masked_description ?? $report->description) . "\n\n";
        $message .= "🤖 <b>AI Confidence:</b> {$report->ai_confidence}%\n";
        $message .= "📌 <b>Status:</b> " . e(strtoupper($report->status)) . "\n";

        $webResolutionUrl = config('app.url') . '/p/' . $report->ticket_number;

        $sentCount = 0;

        foreach ($targets as $target) {
            $chatId = $target['chat_id'];
            if ($this->botToken && $chatId) {
                try {
                    $response = Http::post("https://api.telegram.org/bot{$this->botToken}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $message,
                        'parse_mode' => 'HTML',
                        'reply_markup' => [
                            'inline_keyboard' => [
                                [
                                    ['text' => '✅ TERIMA', 'callback_data' => 'accept_' . $report->ticket_number],
                                    ['text' => '⚙️ PROSES', 'callback_data' => 'process_' . $report->ticket_number],
                                    ['text' => '✔️ SELESAI', 'callback_data' => 'complete_' . $report->ticket_number],
                                ],
                                [
                                    ['text' => '📝 Form Selesai (Web)', 'url' => $webResolutionUrl],
                                ],
                            ],
                        ],
                    ]);

                    if ($response->successful()) {
                        $sentCount++;
                        AuditLog::create([
                            'actor' => 'Telegram Notification Service',
                            'action' => 'TELEGRAM_NOTIFICATION_SENT',
                            'entity' => 'Report',
                            'entity_id' => $report->id,
                            'metadata' => [
                                'target_type' => $target['type'],
                                'chat_id' => $chatId,
                                'ticket' => $report->ticket_number,
                            ],
                        ]);
                    } else {
                        Log::warning("Telegram API response failed for {$target['type']} [{$chatId}]: " . $response->body());
                    }
                } catch (\Throwable $e) {
                    Log::error("Failed sending Telegram message to {$target['type']} [{$chatId}] for report {$report->ticket_number}: " . $e->getMessage());
                }
            } else {
                Log::info("Simulated Telegram Notification [{$target['type']} - {$chatId}]:\n" . $message);
            }
        }

        return $sentCount > 0;
    }

    /**
     * Send notification to citizen when complaint is resolved
     */
    public function sendCitizenResolutionNotification(Report $report, string $chatId): bool
    {
        if (! $this->botToken || ! $chatId) {
            return false;
        }

        $message = "🎉 <b>ADUAN ANDA TELAH SELESAI DITANGANI</b>\n";
        $message .= "───────────────────────\n";
        $message .= "🎫 <b>Nomor Tiket:</b> <code>" . e($report->ticket_number) . "</code>\n";
        $message .= "📁 <b>Kategori:</b> " . e($report->category?->name ?? 'Pengaduan') . "\n";
        $message .= "🏢 <b>Instansi:</b> " . e($report->department?->name ?? 'Instansi Terkait') . "\n\n";
        $message .= "📝 <b>Catatan Penanganan:</b>\n" . e($report->resolution_note ?? 'Telah ditangani oleh petugas di lapangan.') . "\n\n";
        $message .= "🔗 <b>Lihat Hasil & Bukti Penanganan:</b>\n";
        $message .= config('app.url') . "/c/" . e($report->ticket_number) . "\n\n";
        $message .= "<i>Terima kasih telah melaporkan untuk kemajuan kota!</i>";

        try {
            if ($report->resolution_image && file_exists(public_path($report->resolution_image))) {
                $imageUrl = config('app.url') . $report->resolution_image;
                $response = Http::post("https://api.telegram.org/bot{$this->botToken}/sendPhoto", [
                    'chat_id' => $chatId,
                    'photo' => $imageUrl,
                    'caption' => $message,
                    'parse_mode' => 'HTML',
                ]);
                if (! $response->successful()) {
                    $response = Http::post("https://api.telegram.org/bot{$this->botToken}/sendMessage", [
                        'chat_id' => $chatId,
                        'text' => $message,
                        'parse_mode' => 'HTML',
                    ]);
                }
            } else {
                $response = Http::post("https://api.telegram.org/bot{$this->botToken}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML',
                ]);
            }

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error("Failed sending Telegram resolution notification to citizen [{$chatId}]: " . $e->getMessage());
            return false;
        }
    }
}
