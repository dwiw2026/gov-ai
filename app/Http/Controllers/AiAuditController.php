<?php

namespace App\Http\Controllers;

use App\Models\AgentAction;
use App\Models\AuditLog;
use App\Models\Report;

class AiAuditController extends Controller
{
    public function index()
    {
        $agentActions = AgentAction::with('report')->latest()->paginate(15);
        $auditLogs = AuditLog::latest()->take(20)->get();

        $totalAiActions = AgentAction::count();
        $successRate = $totalAiActions > 0
            ? round((AgentAction::where('status', 'success')->count() / $totalAiActions) * 100, 1)
            : 100;
        $avgProcessingTime = round(AgentAction::avg('processing_time_ms') ?? 1200, 0);

        return view('ai-audit.index', compact('agentActions', 'auditLogs', 'totalAiActions', 'successRate', 'avgProcessingTime'));
    }
}
