<?php

use App\Http\Controllers\AiAuditController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Main Dashboard & Admin Workspace
Route::get('/', [ReportController::class, 'index'])->name('dashboard.index');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.update-status');

// AI Audit Trail & Transparency Page
Route::get('/ai-audit', [AiAuditController::class, 'index'])->name('ai-audit.index');

// Public Citizen Ticket Tracking Page (No login required)
Route::get('/c/{ticket}', [ReportController::class, 'track'])->name('reports.track');
