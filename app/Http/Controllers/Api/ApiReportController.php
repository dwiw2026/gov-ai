<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AgentAction;
use App\Models\Report;
use App\Services\HermesService;
use App\Services\RoutingService;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class ApiReportController extends Controller
{
    protected RoutingService $routingService;

    protected HermesService $hermesService;

    protected TelegramService $telegramService;

    public function __construct(RoutingService $routingService, HermesService $hermesService, TelegramService $telegramService)
    {
        $this->routingService = $routingService;
        $this->hermesService = $hermesService;
        $this->telegramService = $telegramService;
    }

    /**
     * POST /api/reports - Submit complaint
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'citizen_name' => 'required|string|max:100',
            'citizen_phone' => 'nullable|string|max:30',
            'description' => 'required|string|min:10',
            'location' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $nextId = (Report::max('id') ?? 0) + 1;
        $ticketNumber = 'ADUAN-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        $report = Report::create([
            'ticket_number' => $ticketNumber,
            'citizen_name' => $validated['citizen_name'],
            'citizen_phone' => $validated['citizen_phone'] ?? null,
            'description' => $validated['description'],
            'location' => $validated['location'] ?? 'Kota Mojokerto',
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'status' => 'new',
        ]);

        $this->routingService->processReport($report);

        if ($report->status === 'assigned' || $report->is_emergency) {
            $this->telegramService->sendComplaintNotification($report);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Laporan berhasil diproses oleh CivicAI Safety Gate.',
            'ticket_number' => $report->ticket_number,
            'data' => $report->load(['category', 'department']),
            'tracking_url' => route('reports.track', $report->ticket_number),
        ], 201);
    }

    /**
     * GET /api/reports/{ticket} - Get report details & tracking
     */
    public function show(string $ticket)
    {
        $report = Report::with(['category', 'department', 'actions'])
            ->where('ticket_number', $ticket)
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => [
                'ticket_number' => $report->ticket_number,
                'status' => $report->status,
                'description' => $report->masked_description ?? $report->description,
                'location' => $report->location,
                'category' => $report->category?->name,
                'department' => $report->department?->name,
                'priority' => $report->priority,
                'ai_summary' => $report->ai_summary,
                'ai_confidence' => $report->ai_confidence,
                'created_at' => $report->created_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * GET /api/reports - List all reports
     */
    public function index(Request $request)
    {
        $reports = Report::with(['category', 'department'])
            ->latest()
            ->paginate($request->input('per_page', 20));

        return response()->json([
            'status' => 'success',
            'data' => $reports,
        ]);
    }

    /**
     * PATCH /api/reports/{ticket}/status - Update report status by officer
     */
    public function updateStatus(Request $request, string $ticket)
    {
        $report = Report::where('ticket_number', $ticket)->firstOrFail();

        $validated = $request->validate([
            'status' => 'required|in:new,verified,assigned,in_progress,resolved,rejected,closed',
        ]);

        $report->status = $validated['status'];
        if ($validated['status'] === 'resolved') {
            $report->resolved_at = now();
        }
        $report->save();

        return response()->json([
            'status' => 'success',
            'message' => "Status laporan {$ticket} berhasil diubah ke {$report->status}",
            'data' => $report,
        ]);
    }

    /**
     * POST /api/ai/analyze - Directly test Hermes AI analysis
     */
    public function analyze(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string|min:5',
        ]);

        $analysis = $this->hermesService->analyzeComplaint($validated['text']);

        return response()->json([
            'status' => 'success',
            'hermes_reasoning' => $analysis,
        ]);
    }
}
