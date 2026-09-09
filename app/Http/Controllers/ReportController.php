<?php

namespace App\Http\Controllers;

use App\Models\AgentAction;
use App\Models\AuditLog;
use App\Models\ComplaintCategory;
use App\Models\Department;
use App\Models\Report;
use App\Services\RoutingService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    protected RoutingService $routingService;

    protected TelegramService $telegramService;

    public function __construct(RoutingService $routingService, TelegramService $telegramService)
    {
        $this->routingService = $routingService;
        $this->telegramService = $telegramService;
    }

    /**
     * Display Main Dashboard (Overview, Incident Map, Reports Table, Drawer Details)
     */
    public function index(Request $request)
    {
        $query = Report::with(['category', 'department', 'actions'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('citizen_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        $reports = $query->paginate(15)->withQueryString();

        // Statistical aggregates for overview cards
        $totalCount = Report::count();
        $actionNeededCount = Report::whereIn('status', ['new', 'verified'])
            ->orWhere('needs_clarification', true)
            ->orWhere('ai_confidence', '<', 85)
            ->count();
        $inProgressCount = Report::where('status', 'in_progress')->count();
        $resolvedCount = Report::where('status', 'resolved')->count();

        // Selected report for drawer detail
        $selectedReport = null;
        if ($request->filled('selected_id')) {
            $selectedReport = Report::with(['category', 'department', 'actions'])->find($request->input('selected_id'));
        }
        if (! $selectedReport && $reports->count() > 0) {
            $selectedReport = $reports->first();
        }

        // Departments & categories for dropdown filters
        $departments = Department::where('is_active', true)->get();

        return view('dashboard.index', compact(
            'reports',
            'totalCount',
            'actionNeededCount',
            'inProgressCount',
            'resolvedCount',
            'selectedReport',
            'departments'
        ));
    }

    /**
     * Submit new complaint from Public Web Form / Dashboard Modal
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'citizen_name' => 'required|string|max:100',
            'citizen_phone' => 'nullable|string|max:30',
            'description' => 'required|string|min:10',
            'location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // Generate unique ticket number (ADUAN-XXXXXX)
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
            'priority' => 'medium',
        ]);

        // Process through Hermes AI & Safety Gate
        $this->routingService->processReport($report);

        // Send Telegram notification if auto-routed or emergency
        if ($report->status === 'assigned' || $report->is_emergency) {
            $this->telegramService->sendComplaintNotification($report);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil dikirim dan dianalisis oleh CivicAI Safety Gate.',
                'data' => $report->fresh(['category', 'department']),
                'tracking_url' => route('reports.track', $report->ticket_number),
            ]);
        }

        return redirect()->route('dashboard.index', ['selected_id' => $report->id])
            ->with('success', "Laporan [{$report->ticket_number}] berhasil dibuat dan dianalisis oleh Hermes AI.");
    }

    /**
     * Update Report Status (Admin / Officer Action)
     */
    public function updateStatus(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,verified,assigned,in_progress,resolved,rejected,closed',
            'note' => 'nullable|string',
        ]);

        $oldStatus = $report->status;
        $newStatus = $validated['status'];

        $report->status = $newStatus;
        if ($newStatus === 'resolved') {
            $report->resolved_at = now();
        } elseif ($newStatus === 'closed') {
            $report->closed_at = now();
        }

        $report->save();

        AuditLog::create([
            'actor' => 'Officer Admin',
            'action' => 'STATUS_UPDATED',
            'entity' => 'Report',
            'entity_id' => $report->id,
            'metadata' => [
                'ticket_number' => $report->ticket_number,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $validated['note'] ?? null,
            ],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Status laporan {$report->ticket_number} diperbarui ke " . strtoupper($newStatus),
                'report' => $report,
            ]);
        }

        return redirect()->back()->with('success', "Status laporan [{$report->ticket_number}] diperbarui menjadi " . strtoupper($newStatus));
    }

    /**
     * Public Ticket Tracking Page (/c/{ticket_number})
     */
    public function track(string $ticket)
    {
        $report = Report::with(['category', 'department'])
            ->where('ticket_number', $ticket)
            ->firstOrFail();

        return view('reports.public-tracking', compact('report'));
    }
}
