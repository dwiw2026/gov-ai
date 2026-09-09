<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\RoutingService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    protected RoutingService $routingService;

    protected TelegramService $telegramService;

    public function __construct(RoutingService $routingService, TelegramService $telegramService)
    {
        $this->routingService = $routingService;
        $this->telegramService = $telegramService;
    }

    /**
     * Handle incoming updates from Telegram Bot Webhook (Warga -> Bot Telegram -> Laravel)
     */
    public function handleWebhook(Request $request)
    {
        $update = $request->all();
        Log::info('Telegram Webhook Received:', $update);

        // Check if update contains a message
        if (! isset($update['message'])) {
            return response()->json(['status' => 'ok']);
        }

        $message = $update['message'];
        $chatId = $message['chat']['id'] ?? null;
        $text = trim($message['text'] ?? '');
        $senderName = trim(($message['from']['first_name'] ?? '') . ' ' . ($message['from']['last_name'] ?? ''));

        if (! $chatId || empty($text)) {
            return response()->json(['status' => 'ok']);
        }

        // Handle /start or /help commands
        if ($text === '/start' || $text === '/help') {
            $welcomeMsg = "🏛 *Selamat datang di Bot Pengaduan CivicAI Kota Mojokerto*\n\n";
            $welcomeMsg .= "Silakan tuliskan laporan pengaduan Anda menggunakan bahasa sehari-hari secara alami.\n\n";
            $welcomeMsg .= "*Contoh:* _Jalan di depan sekolah berlubang banyak motor hampir jatuh di Jl. Sudirman._\n\n";
            $welcomeMsg .= "Hermes AI & Safety Gate akan secara otomatis mengklasifikasikan aduan Anda dan meneruskannya ke instansi yang tepat.";

            $this->replyTelegram($chatId, $welcomeMsg);

            return response()->json(['status' => 'ok']);
        }

        // Process Complaint via Hermes AI & Safety Gate
        $nextId = (Report::max('id') ?? 0) + 1;
        $ticketNumber = 'ADUAN-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        $report = Report::create([
            'ticket_number' => $ticketNumber,
            'citizen_name' => $senderName ?: 'Warga Telegram',
            'citizen_phone' => 'Telegram ID: ' . $chatId,
            'description' => $text,
            'location' => 'Kota Mojokerto',
            'status' => 'new',
        ]);

        // Process AI Reasoning & Safety Gate Rules
        $this->routingService->processReport($report);

        // Send Notification to Department Group if auto-routed or emergency
        if ($report->status === 'assigned' || $report->is_emergency) {
            $this->telegramService->sendComplaintNotification($report);
        }

        // Reply to Citizen on Telegram with status & public tracking link
        $trackingUrl = route('reports.track', $report->ticket_number);

        $reply = "✅ *LAPORAN ADUAN DITERIMA*\n";
        $reply .= "───────────────────────\n";
        $reply .= "🎫 *Nomor Tiket:* `{$report->ticket_number}`\n";
        $reply .= "📁 *Kategori:* " . ($report->category?->name ?? 'Pengaduan Umum') . "\n";
        $reply .= "🏢 *Instansi Tujuan:* " . ($report->department?->name ?? 'Instansi Terkait') . "\n";
        $reply .= "⚡ *Prioritas:* " . strtoupper($report->priority) . ($report->is_emergency ? " (🚨 DARURAT)" : "") . "\n\n";

        if ($report->needs_clarification) {
            $reply .= "⚠️ *MINTA KLARIFIKASI:* " . ($report->clarification_question ?? 'Mohon berikan informasi lebih detail tentang lokasi kejadian.') . "\n\n";
        } else {
            $reply .= "🤖 *AI Confidence:* {$report->ai_confidence}%\n";
            $reply .= "📌 *Status:* " . strtoupper($report->status) . "\n\n";
        }

        $reply .= "🔗 *Lacak Progres Aduan Anda (Aman PII):*\n{$trackingUrl}";

        $this->replyTelegram($chatId, $reply);

        return response()->json([
            'status' => 'success',
            'ticket_number' => $report->ticket_number,
        ]);
    }

    /**
     * Helper to reply back to citizen on Telegram
     */
    protected function replyTelegram(string|int $chatId, string $text): void
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        if (! $botToken) {
            return;
        }

        try {
            Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'Markdown',
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed replying to Telegram user: ' . $e->getMessage());
        }
    }
}
