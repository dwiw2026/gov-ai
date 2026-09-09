<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\RoutingService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HermesWebhookController extends Controller
{
    protected RoutingService $routingService;

    protected TelegramService $telegramService;

    public function __construct(RoutingService $routingService, TelegramService $telegramService)
    {
        $this->routingService = $routingService;
        $this->telegramService = $telegramService;
    }

    /**
     * Handle incoming webhooks from Hermes Agent (Hermes -> Laravel Webhook)
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();
        Log::info('Hermes Webhook Received:', $payload);

        $text = $payload['text'] ?? $payload['prompt'] ?? $payload['message'] ?? null;
        if (! $text) {
            return response()->json(['status' => 'error', 'message' => 'Text or message payload required'], 400);
        }

        $nextId = (Report::max('id') ?? 0) + 1;
        $ticketNumber = 'ADUAN-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        $report = Report::create([
            'ticket_number' => $ticketNumber,
            'citizen_name' => $payload['citizen_name'] ?? 'Warga Telegram/Hermes',
            'citizen_phone' => $payload['citizen_phone'] ?? null,
            'description' => $text,
            'location' => $payload['location'] ?? 'Kota Mojokerto',
            'status' => 'new',
        ]);

        $this->routingService->processReport($report);

        if ($report->status === 'assigned' || $report->is_emergency) {
            $this->telegramService->sendComplaintNotification($report);
        }

        return response()->json([
            'status' => 'success',
            'ticket_number' => $report->ticket_number,
            'data' => $report->load(['category', 'department']),
            'tracking_url' => route('reports.track', $report->ticket_number),
        ]);
    }
}
