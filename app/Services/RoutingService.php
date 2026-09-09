<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\ComplaintCategory;
use App\Models\Department;
use App\Models\Report;

class RoutingService
{
    protected SafetyService $safetyService;

    protected HermesService $hermesService;

    public function __construct(SafetyService $safetyService, HermesService $hermesService)
    {
        $this->safetyService = $safetyService;
        $this->hermesService = $hermesService;
    }

    /**
     * Process report: PII Masking -> Hermes AI Reasoning -> Safety Gate Rules -> Deterministic Routing
     */
    public function processReport(Report $report): Report
    {
        // 1. PII Detection & Protection
        $piiResult = $this->safetyService->detectAndMaskPii($report->description);
        $report->masked_description = $piiResult['masked_text'];

        if ($piiResult['has_pii']) {
            AuditLog::create([
                'actor' => 'Safety Gate',
                'action' => 'PII_DETECTED_AND_MASKED',
                'entity' => 'Report',
                'entity_id' => $report->id,
                'metadata' => [
                    'pii_types' => $piiResult['pii_types'],
                    'ticket_number' => $report->ticket_number,
                ],
            ]);
        }

        // 2. Hermes AI Reasoning
        $aiResult = $this->hermesService->analyzeComplaint($report->description, $report->id);

        // 3. Safety Gate Evaluation & Confidence Check
        $confidence = (float) ($aiResult['confidence'] ?? 0.0);
        $confidenceStatus = $this->safetyService->evaluateConfidence($confidence);
        $isEmergency = $this->safetyService->isEmergency($aiResult, $report->description);

        // Update AI fields on report model
        $report->ai_summary = $aiResult['summary'] ?? null;
        $report->ai_confidence = $confidence <= 1.0 ? ($confidence * 100) : $confidence;
        $report->ai_reason = "Kategori '{$aiResult['category']}' direkomendasikan dengan keyakinan {$report->ai_confidence}%";
        $report->risk_level = $aiResult['risk_level'] ?? 'medium';
        $report->is_emergency = $isEmergency;
        $report->needs_clarification = $aiResult['needs_clarification'] ?? false;
        $report->clarification_question = $aiResult['clarification_question'] ?? null;
        $report->priority = $isEmergency ? 'critical' : ($aiResult['priority'] ?? 'medium');

        if (! empty($aiResult['location']) && $aiResult['location'] !== 'Lokasi belum spesifik') {
            $report->location = $aiResult['location'];
        }

        // 4. Deterministic Department Routing (Laravel Enforces Policy)
        $departmentCode = $aiResult['department_code'] ?? 'LAIN';
        if ($isEmergency) {
            $departmentCode = 'BPBD'; // Emergency routing policy override
        }

        $department = Department::where('code', $departmentCode)->first() ?? Department::where('code', 'LAIN')->first();
        $report->department_id = $department?->id;

        // Find matching category in DB
        $categoryName = $aiResult['subcategory'] ?? ($aiResult['category'] ?? null);
        if ($categoryName) {
            $category = ComplaintCategory::where('department_id', $department?->id)
                ->where('name', 'like', '%' . $categoryName . '%')
                ->first();
            if ($category) {
                $report->category_id = $category->id;
            }
        }

        // Enforce Status based on Safety Gate
        if ($report->needs_clarification || $confidenceStatus === 'NEEDS_CLARIFICATION') {
            $report->status = 'new';
            $report->needs_clarification = true;
            $report->ai_recommendation = 'MEMBUTUHKAN KLARIFIKASI: AI tidak cukup yakin (confidence < 65%). Pelapor perlu memberikan informasi tambahan.';
        } elseif ($confidenceStatus === 'HUMAN_REVIEW') {
            $report->status = 'verified';
            $report->ai_recommendation = 'REVIEW PETUGAS: Rekomendasi AI memerlukan verifikasi manual oleh petugas (confidence 65-84%).';
        } else {
            // AUTO_ROUTE (confidence >= 85%)
            $report->status = 'assigned';
            $report->ai_recommendation = "OTOMATIS DITERUSKAN ke {$department?->name} ({$department?->code}) berdasar aturan kebijakan deterministik.";
        }

        $report->save();

        // 5. Audit Log Entry
        AuditLog::create([
            'actor' => 'Safety Gate Rules',
            'action' => $isEmergency ? 'EMERGENCY_ROUTED' : ($confidenceStatus === 'AUTO_ROUTE' ? 'AUTO_ROUTED' : 'ROUTED_HUMAN_REVIEW'),
            'entity' => 'Report',
            'entity_id' => $report->id,
            'metadata' => [
                'ticket_number' => $report->ticket_number,
                'confidence' => $report->ai_confidence,
                'safety_gate_passed' => true,
                'pii_checked' => true,
                'confidence_status' => $confidenceStatus,
                'is_emergency' => $isEmergency,
                'department' => $department?->code,
                'status' => $report->status,
            ],
        ]);

        return $report;
    }
}
