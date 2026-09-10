<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Report;
use App\Models\User;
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
     * Handle incoming updates from Telegram Bot Webhook (Messages & Inline Keyboard Callbacks)
     */
    public function handleWebhook(Request $request)
    {
        $update = $request->all();
        Log::info('Telegram Webhook Received:', $update);

        // 1. Handle Inline Keyboard Button Taps (callback_query)
        if (isset($update['callback_query'])) {
            return $this->handleCallbackQuery($update['callback_query']);
        }

        // 2. Handle Incoming Complaint Messages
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
            $welcomeMsg = "<b>🏛 Selamat datang di Bot Pengaduan CivicAI Kota Mojokerto</b>\n\n";
            $welcomeMsg .= "Silakan tuliskan laporan pengaduan Anda menggunakan bahasa sehari-hari secara alami.\n\n";
            $welcomeMsg .= "<b>Contoh:</b> <i>Jalan di depan sekolah berlubang banyak motor hampir jatuh di Jl. Sudirman.</i>\n\n";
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

        // Send Notification to Department Group & Individual Officers
        if ($report->status === 'assigned' || $report->status === 'verified' || $report->is_emergency) {
            $this->telegramService->sendComplaintNotification($report);
        }

        // Reply to Citizen on Telegram with status & public tracking link
        $trackingUrl = route('reports.track', $report->ticket_number);

        $reply = "✅ <b>LAPORAN ADUAN DITERIMA</b>\n";
        $reply .= "───────────────────────\n";
        $reply .= "🎫 <b>Nomor Tiket:</b> <code>" . e($report->ticket_number) . "</code>\n";
        $reply .= "📁 <b>Kategori:</b> " . e($report->category?->name ?? 'Pengaduan Umum') . "\n";
        $reply .= "🏢 <b>Instansi Tujuan:</b> " . e($report->department?->name ?? 'Instansi Terkait') . "\n";
        $reply .= "⚡ <b>Prioritas:</b> " . e(strtoupper($report->priority)) . ($report->is_emergency ? " (🚨 DARURAT)" : "") . "\n\n";

        if ($report->needs_clarification) {
            $reply .= "⚠️ <b>MINTA KLARIFIKASI:</b> " . e($report->clarification_question ?? 'Mohon berikan informasi lebih detail tentang lokasi kejadian.') . "\n\n";
        } else {
            $reply .= "🤖 <b>AI Confidence:</b> {$report->ai_confidence}%\n";
            $reply .= "📌 <b>Status:</b> " . e(strtoupper($report->status)) . "\n\n";
        }

        $reply .= "🔗 <b>Lacak Progres Aduan Anda (Aman PII):</b>\n" . e($trackingUrl);

        $this->replyTelegram($chatId, $reply);

        return response()->json([
            'status' => 'success',
            'ticket_number' => $report->ticket_number,
        ]);
    }

    /**
     * Handle Inline Keyboard Button Taps from Telegram Officers
     */
    protected function handleCallbackQuery(array $callbackQuery)
    {
        $callbackId = $callbackQuery['id'] ?? null;
        $data = $callbackQuery['data'] ?? '';
        $from = $callbackQuery['from'] ?? [];
        $officerName = trim(($from['first_name'] ?? '') . ' ' . ($from['last_name'] ?? ''));
        $officerChatId = (string) ($from['id'] ?? '');

        Log::info("Telegram Callback Query [Data: {$data}] from {$officerName} ({$officerChatId})");

        // Parse callback data e.g. accept_ADUAN-000007, process_ADUAN-000007, complete_ADUAN-000007
        $parts = explode('_', $data, 2);
        $action = $parts[0] ?? '';
        $ticketNumber = $parts[1] ?? '';

        $report = Report::where('ticket_number', $ticketNumber)->first();
        if (! $report) {
            $this->answerCallbackQuery($callbackId, "Tiket aduan {$ticketNumber} tidak ditemukan.", true);

            return response()->json(['status' => 'error', 'message' => 'Report not found']);
        }

        $oldStatus = $report->status;
        $newStatus = $oldStatus;
        $statusLabel = '';

        if ($action === 'accept') {
            $newStatus = 'assigned';
            $statusLabel = 'DITERIMA (ASSIGNED)';
        } elseif ($action === 'process') {
            $newStatus = 'in_progress';
            $statusLabel = 'SEDANG DIPROSES';
        } elseif ($action === 'complete') {
            $newStatus = 'resolved';
            $report->resolved_at = now();
            $statusLabel = 'SELESAI DITANGANI';
        }

        // Direct Database Update in Laravel MariaDB
        $report->status = $newStatus;
        $report->save();

        // Audit Log Entry
        AuditLog::create([
            'actor' => 'Petugas Telegram: ' . $officerName,
            'action' => 'TELEGRAM_BUTTON_' . strtoupper($action),
            'entity' => 'Report',
            'entity_id' => $report->id,
            'metadata' => [
                'ticket_number' => $report->ticket_number,
                'officer_name' => $officerName,
                'officer_chat_id' => $officerChatId,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ],
        ]);

        // Popup Toast Notification in Telegram Interface
        $toastText = "✅ Tiket {$ticketNumber} berhasil diubah ke {$statusLabel}!";
        $this->answerCallbackQuery($callbackId, $toastText);

        // If complete action, reply with Web Form link for uploading photo proof
        if ($action === 'complete' && $officerChatId) {
            $webUrl = config('app.url') . '/p/' . $ticketNumber;
            $msg = "<b>✔️ TIKET " . e($ticketNumber) . " DITANDAI SELESAI</b>\n\n";
            $msg .= "Silakan unggah 📸 <b>Foto Bukti Penanganan</b> dan 📝 <b>Catatan Hasil</b> melalui Form Penyelesaian Petugas:\n";
            $msg .= "<a href=\"{$webUrl}\">{$webUrl}</a>";
            $this->replyTelegram($officerChatId, $msg);
        }

        return response()->json([
            'status' => 'success',
            'ticket_number' => $ticketNumber,
            'new_status' => $newStatus,
        ]);
    }

    /**
     * Answer Telegram Callback Query (Shows popup toast on Telegram screen)
     */
    protected function answerCallbackQuery(string $callbackId, string $text, bool $showAlert = false): void
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        if (! $botToken || ! $callbackId) {
            return;
        }

        try {
            Http::post("https://api.telegram.org/bot{$botToken}/answerCallbackQuery", [
                'callback_query_id' => $callbackId,
                'text' => $text,
                'show_alert' => $showAlert,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed answering Telegram callback query: ' . $e->getMessage());
        }
    }

    /**
     * Helper to reply back to citizen on Telegram using HTML formatting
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
                'parse_mode' => 'HTML',
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed replying to Telegram user: ' . $e->getMessage());
        }
    }
}
