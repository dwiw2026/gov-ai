<?php

use App\Http\Controllers\AiAuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FrontPageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// 1. Front Page Publik Warga (Akses terbuka untuk semua orang tanpa login)
Route::get('/', [FrontPageController::class, 'index'])->name('front.index');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
Route::get('/c/{ticket}', [ReportController::class, 'track'])->name('reports.track');

// 1b. Mobile Web Form Penyelesaian Petugas Lapangan
Route::get('/p/{ticket}', [\App\Http\Controllers\OfficerResolutionController::class, 'showForm'])->name('reports.officer-resolution');
Route::post('/p/{ticket}', [\App\Http\Controllers\OfficerResolutionController::class, 'submitResolution'])->name('reports.submit-resolution');

// 2. Autentikasi User / Petugas Admin
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Admin & Officer Protected Workspace (Wajib Login)
Route::middleware('auth')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard.index');
    Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.update-status');

    // Menu User Management & Role Access
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');

    // Menu Dinas & Manajemen Petugas Telegram
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::patch('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::post('/departments/{department}/test-telegram', [DepartmentController::class, 'testTelegram'])->name('departments.test-telegram');

    // Submenu Kategori Aduan
    Route::get('/categories', [DepartmentController::class, 'categories'])->name('categories.index');

    // AI Audit Trail & Transparency
    Route::get('/ai-audit', [AiAuditController::class, 'index'])->name('ai-audit.index');
});
