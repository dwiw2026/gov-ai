<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Report;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OfficerResolutionController extends Controller
{
    public function showForm(string $ticket)
    {
        $report = Report::with(['category', 'department'])
            ->where('ticket_number', $ticket)
            ->firstOrFail();

        return view('reports.officer-resolution', compact('report'));
    }

    public function submitResolution(Request $request, string $ticket)
    {
        $report = Report::where('ticket_number', $ticket)->firstOrFail();

        $request->validate([
            'resolution_note' => 'required|string|min:5',
            'resolution_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ], [
            'resolution_note.required' => 'Catatan deskripsi penanganan wajib diisi.',
            'resolution_note.min' => 'Catatan deskripsi penanganan minimal 5 karakter.',
            'resolution_image.image' => 'File bukti harus berupa gambar (jpg, png, webp).',
            'resolution_image.max' => 'Ukuran gambar maksimal 10 MB.',
        ]);

        $imagePath = $report->resolution_image;

        if ($request->hasFile('resolution_image')) {
            $file = $request->file('resolution_image');
            $filename = 'resolution_' . Str::slug($ticket) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/resolutions');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $filename);
            $imagePath = '/uploads/resolutions/' . $filename;
        }

        $report->status = 'resolved';
        $report->resolved_at = now();
        $report->resolution_note = $request->resolution_note;
        $report->resolution_image = $imagePath;
        $report->save();

        AuditLog::create([
            'actor' => 'Petugas Lapangan',
            'action' => 'OFFICER_RESOLUTION_SUBMITTED',
            'entity' => 'Report',
            'entity_id' => $report->id,
            'metadata' => [
                'ticket_number' => $report->ticket_number,
                'resolution_note' => $report->resolution_note,
                'has_image' => !empty($report->resolution_image),
            ],
        ]);

        // If Telegram notification needed for citizen / group:
        if (!empty($report->citizen_phone) && Str::startsWith($report->citizen_phone, ['telegram:', 'tg:'])) {
            $chatId = Str::after($report->citizen_phone, ':');
            if (is_numeric($chatId)) {
                $telegramService = app(TelegramService::class);
                $telegramService->sendCitizenResolutionNotification($report, $chatId);
            }
        }

        return redirect()->route('reports.officer-resolution', $ticket)
            ->with('success', 'Berhasil! Laporan penanganan aduan telah disimpan dan status aduan kini SELESAI.');
    }
}
