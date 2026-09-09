<?php

namespace Database\Seeders;

use App\Models\AgentAction;
use App\Models\AuditLog;
use App\Models\ComplaintCategory;
use App\Models\Department;
use App\Models\Report;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $dishub = Department::where('code', 'DISHUB')->first();
        $dlh = Department::where('code', 'DLH')->first();
        $satpol = Department::where('code', 'SATPOL')->first();
        $bpbd = Department::where('code', 'BPBD')->first();
        $dpu = Department::where('code', 'DPU')->first();

        $catPju = ComplaintCategory::where('name', 'like', '%PJU%')->first() ?? ComplaintCategory::where('department_id', $dishub?->id)->first();
        $catSampah = ComplaintCategory::where('name', 'like', '%Sampah%')->first() ?? ComplaintCategory::where('department_id', $dlh?->id)->first();
        $catPungli = ComplaintCategory::where('name', 'like', '%Pungutan%')->first() ?? ComplaintCategory::where('department_id', $satpol?->id)->first();
        $catBanjir = ComplaintCategory::where('name', 'like', '%Banjir%')->first() ?? ComplaintCategory::where('department_id', $bpbd?->id)->first();
        $catTrotoar = ComplaintCategory::where('name', 'like', '%Trotoar%')->first() ?? ComplaintCategory::where('department_id', $dpu?->id)->first();

        $sampleReports = [
            [
                'ticket_number' => 'ADUAN-000127',
                'citizen_name' => 'Ahmad Razi',
                'citizen_phone' => '081234567890',
                'description' => 'Lampu jalan mati di Jl. Sudirman dekat simpang tiga. Kondisi gelap gulita membahayakan pengendara sepeda motor saat malam hari.',
                'masked_description' => 'Lampu jalan mati di Jl. Sudirman dekat simpang tiga. Kondisi gelap gulita membahayakan pengendara sepeda motor saat malam hari.',
                'category_id' => $catPju?->id,
                'department_id' => $dishub?->id,
                'location' => 'Jl. Sudirman, Magersari, Kota Mojokerto',
                'latitude' => -7.4725,
                'longitude' => 112.4342,
                'ai_summary' => 'Aduan terkait penerangan jalan umum (PJU) mati di Jl. Sudirman. Lokasi teridentifikasi dengan presisi dan memerlukan tindakan teknisi Dishub.',
                'ai_recommendation' => 'Tugaskan teknisi Dishub untuk perbaikan fasilitas lampu penerangan jalan.',
                'ai_confidence' => 98.00,
                'ai_reason' => 'Subkategori PJU cocok 100% dengan Dinas Perhubungan.',
                'risk_level' => 'medium',
                'is_emergency' => false,
                'needs_clarification' => false,
                'priority' => 'high',
                'status' => 'new',
                'privacy_level' => 'public',
                'created_at' => now()->subMinutes(8),
            ],
            [
                'ticket_number' => 'ADUAN-000126',
                'citizen_name' => 'Siti Nurhaliza',
                'citizen_phone' => '082345678901',
                'description' => 'Sampah menumpuk di Pasar Baru Kranggan dan mulai menimbulkan bau tidak sedap. Mohon petugas DLH segera mengangkut.',
                'masked_description' => 'Sampah menumpuk di Pasar Baru Kranggan dan mulai menimbulkan bau tidak sedap. Mohon petugas DLH segera mengangkut.',
                'category_id' => $catSampah?->id,
                'department_id' => $dlh?->id,
                'location' => 'Pasar Baru, Kranggan, Kota Mojokerto',
                'latitude' => -7.4680,
                'longitude' => 112.4390,
                'ai_summary' => 'Tumpukan sampah organik dan anorganik di sekitar area Pasar Baru yang perlu pengangkutan armada DLH.',
                'ai_recommendation' => 'Kirim truk pengangkut sampah DLH ke lokasi Pasar Baru.',
                'ai_confidence' => 95.00,
                'ai_reason' => 'Kategori pengelolaan kebersihan & pengangkutan sampah diampu oleh DLH.',
                'risk_level' => 'medium',
                'is_emergency' => false,
                'needs_clarification' => false,
                'priority' => 'medium',
                'status' => 'in_progress',
                'privacy_level' => 'public',
                'created_at' => now()->subMinutes(24),
            ],
            [
                'ticket_number' => 'ADUAN-000125',
                'citizen_name' => 'Dwi Kurniawan',
                'citizen_phone' => '083456789012',
                'description' => 'Pungutan liar di area parkir RSUD Mojokerto tanpa karcis resmi. Jukir meminta tarif melebihi ketentuan.',
                'masked_description' => 'Pungutan liar di area parkir RSUD Mojokerto tanpa karcis resmi. Jukir meminta tarif melebihi ketentuan.',
                'category_id' => $catPungli?->id,
                'department_id' => $satpol?->id,
                'location' => 'RSUD Mojokerto, Prajurit Kulon',
                'latitude' => -7.4790,
                'longitude' => 112.4280,
                'ai_summary' => 'Laporan indikasi pungutan liar parkir liar tanpa karcis di kawasan fasilitas umum.',
                'ai_recommendation' => 'Lakukan penertiban oleh tim Satpol PP bekerjasama dengan Dinas Perhubungan.',
                'ai_confidence' => 92.00,
                'ai_reason' => 'Penegakan Perda ketertiban umum ditangani oleh Satpol PP.',
                'risk_level' => 'high',
                'is_emergency' => false,
                'needs_clarification' => false,
                'priority' => 'high',
                'status' => 'resolved',
                'privacy_level' => 'public',
                'resolved_at' => now()->subMinutes(10),
                'created_at' => now()->subHours(1),
            ],
            [
                'ticket_number' => 'ADUAN-000124',
                'citizen_name' => 'Mohammad Syarif',
                'citizen_phone' => '084567890123',
                'description' => 'Banjir menggenangi RT 04/RW 02 Meri akibat luapan sungai. Air mencapai ketinggian 50cm dan memasuki rumah warga.',
                'masked_description' => 'Banjir menggenangi RT 04/RW 02 Meri akibat luapan sungai. Air mencapai ketinggian 50cm dan memasuki rumah warga.',
                'category_id' => $catBanjir?->id,
                'department_id' => $bpbd?->id,
                'location' => 'RT 04/RW 02 Meri, Magersari',
                'latitude' => -7.4760,
                'longitude' => 112.4410,
                'ai_summary' => 'Banjir luapan sungai setinggi 50 cm yang menggenangi pemukiman warga Meri.',
                'ai_recommendation' => 'ESKALASI DARURAT: Kerahkan tim evakuasi BPBD dan pompa penyedot air.',
                'ai_confidence' => 99.00,
                'ai_reason' => 'Status darurat bencana banjir mengaktifkan emergency override BPBD.',
                'risk_level' => 'critical',
                'is_emergency' => true,
                'needs_clarification' => false,
                'priority' => 'critical',
                'status' => 'in_progress',
                'privacy_level' => 'public',
                'created_at' => now()->subHours(2),
            ],
            [
                'ticket_number' => 'ADUAN-000123',
                'citizen_name' => 'Fajar Ardiansyah',
                'citizen_phone' => '085678901234',
                'description' => 'Trotoar di Jalan Benteng Pancasila rusak berat dan berlubang besar, membahayakan pejalan kaki dan lansia.',
                'masked_description' => 'Trotoar di Jalan Benteng Pancasila rusak berat dan berlubang besar, membahayakan pejalan kaki dan lansia.',
                'category_id' => $catTrotoar?->id,
                'department_id' => $dpu?->id,
                'location' => 'Jl. Benteng Pancasila, Magersari',
                'latitude' => -7.4710,
                'longitude' => 112.4370,
                'ai_summary' => 'Kerusakan fisik fasilitas trotoar pedestrian di Benteng Pancasila.',
                'ai_recommendation' => 'Masukkan ke daftar perbaikan infrastruktur trotoar DPU.',
                'ai_confidence' => 94.00,
                'ai_reason' => 'Perbaikan fasilitas jalan dan trotoar adalah wewenang DPU.',
                'risk_level' => 'medium',
                'is_emergency' => false,
                'needs_clarification' => false,
                'priority' => 'medium',
                'status' => 'new',
                'privacy_level' => 'public',
                'created_at' => now()->subHours(3),
            ],
        ];

        foreach ($sampleReports as $data) {
            $report = Report::create($data);

            // Seed Agent Action log for Hermes AI reasoning timeline
            AgentAction::create([
                'report_id' => $report->id,
                'agent' => 'hermes',
                'action' => 'analyze_and_classify',
                'input' => json_encode(['text' => $report->description]),
                'output' => json_encode([
                    'category' => $report->category?->name,
                    'department' => $report->department?->code,
                    'confidence' => $report->ai_confidence,
                    'priority' => $report->priority,
                    'risk' => $report->risk_level,
                    'is_emergency' => $report->is_emergency,
                ]),
                'status' => 'success',
                'processing_time_ms' => rand(800, 1850),
            ]);

            // Seed Audit Log
            AuditLog::create([
                'actor' => 'Hermes Safety Gate',
                'action' => 'SAFETY_PASSED',
                'entity' => 'Report',
                'entity_id' => $report->id,
                'metadata' => [
                    'ticket_number' => $report->ticket_number,
                    'confidence' => $report->ai_confidence,
                    'json_valid' => true,
                    'pii_checked' => true,
                    'agency_validated' => true,
                ],
                'created_at' => $report->created_at,
            ]);
        }
    }
}
