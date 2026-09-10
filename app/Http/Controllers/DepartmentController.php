<?php

namespace App\Http\Controllers;

use App\Models\ComplaintCategory;
use App\Models\Department;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    protected TelegramService $telegramService;

    public function __construct(TelegramService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    /**
     * Menu Dinas Utama - List All Departments, Officers, Telegram Config
     */
    public function index()
    {
        $departments = Department::withCount(['categories', 'reports', 'categories as officers_count' => function ($q) {
            // Count officers associated with this department
        }])->get();

        $users = User::with('department')->latest()->get();

        return view('departments.index', compact('departments', 'users'));
    }

    /**
     * Update Department Settings & Telegram Chat ID
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'telegram_chat_id' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $department->update([
            'name' => $validated['name'],
            'telegram_chat_id' => $validated['telegram_chat_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->back()->with('success', "Konfigurasi instansi [{$department->code}] berhasil diperbarui.");
    }

    /**
     * Test Sending Telegram Message to Department Chat ID
     */
    public function testTelegram(Department $department)
    {
        if (empty($department->telegram_chat_id)) {
            return redirect()->back()->withErrors(['telegram' => "Instansi {$department->code} belum memiliki Telegram Chat ID yang dikonfigurasi."]);
        }

        // Create temporary sample report for testing notification
        $sampleReport = new \App\Models\Report([
            'ticket_number' => 'ADUAN-TEST-' . strtoupper($department->code),
            'description' => "UJI COBA NOTIFIKASI TELEGRAM: Pengujian sistem pengiriman pesan otomatis ke grup/chat instansi {$department->name}.",
            'location' => 'Kota Mojokerto',
            'ai_confidence' => 99.0,
            'priority' => 'high',
            'status' => 'assigned',
        ]);
        $sampleReport->department = $department;

        $this->telegramService->sendComplaintNotification($sampleReport);

        return redirect()->back()->with('success', "Pesan notifikasi uji coba berhasil dikirim ke Telegram Chat ID [{$department->telegram_chat_id}] untuk instansi {$department->code}.");
    }

    /**
     * Submenu Kategori Aduan per Dinas
     */
    public function categories(Request $request)
    {
        $query = ComplaintCategory::with('department')->latest();

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        $categories = $query->paginate(20)->withQueryString();
        $departments = Department::where('is_active', true)->get();

        return view('categories.index', compact('categories', 'departments'));
    }
}
