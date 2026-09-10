<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Tracking - {{ $report->ticket_number }} | CivicAI</title>
    <link rel="stylesheet" href="{{ asset('css/gov-ai.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background: #f0f4f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .track-card { background: white; border-radius: 12px; max-width: 650px; width: 100%; padding: 32px; box-shadow: 0 10px 30px rgba(11,31,58,.08); border: 1px solid #e2e8f0; }
        .track-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #edf2f7; padding-bottom: 18px; margin-bottom: 24px; }
        .track-brand { display: flex; align-items: center; gap: 10px; }
        .track-brand-mark { width: 36px; height: 36px; border-radius: 9px; background: #175cd3; color: white; display: grid; place-items: center; font-weight: 800; }
        .public-timeline { margin-top: 28px; position: relative; padding-left: 28px; border-left: 2px solid #e2e8f0; }
        .public-step { position: relative; margin-bottom: 24px; }
        .public-step-dot { position: absolute; left: -36px; top: 0; width: 18px; height: 18px; border-radius: 50%; background: #e2e8f0; border: 3px solid white; display: grid; place-items: center; }
        .public-step.active .public-step-dot { background: #175cd3; box-shadow: 0 0 0 4px rgba(23,92,211,.15); }
        .public-step.completed .public-step-dot { background: #188555; }
        .public-step h4 { margin: 0; font-size: 13px; color: #1e2d47; }
        .public-step p { margin: 4px 0 0; font-size: 11px; color: #718097; }
        .privacy-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #eef5ff; color: #175cd3; border-radius: 6px; font-size: 10px; font-weight: 700; margin-top: 15px; }
    </style>
</head>
<body>

<div class="track-card">
    <div class="track-header">
        <div class="track-brand">
            <div class="track-brand-mark"><i data-lucide="shield-check" style="width:22px;height:22px;"></i></div>
            <div>
                <strong style="font-size:16px;color:#0b1f3a;display:block;">CivicAI Public Tracking</strong>
                <span style="font-size:10px;color:#718097;">Transparansi Pengaduan Masyarakat Kota Mojokerto</span>
            </div>
        </div>
        <span class="badge {{ $report->status }}" style="font-size:11px;padding:6px 12px;">{{ strtoupper($report->status) }}</span>
    </div>

    <div style="background:#fafbfc;padding:16px;border-radius:8px;border:1px solid #edf0f4;margin-bottom:20px;">
        <div style="font-size:10px;color:#8fa1b8;font-weight:700;letter-spacing:.08em;">NOMOR TIKET ADUAN</div>
        <div style="font-size:22px;font-weight:800;color:#175cd3;margin:4px 0;">{{ $report->ticket_number }}</div>
        
        <div style="margin-top:12px;">
            <div style="font-size:10px;color:#8fa1b8;">ISI LAPORAN (PII SANITIZED):</div>
            <div style="font-size:12px;color:#334155;margin-top:4px;line-height:1.5;">
                "{{ $report->masked_description ?? $report->description }}"
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:24px;">
        <div style="background:#f8fafc;padding:12px;border-radius:7px;">
            <span style="font-size:10px;color:#8fa1b8;display:block;">INSTANSI TUJUAN</span>
            <strong style="font-size:12px;color:#1e293b;">{{ $report->department?->name ?? 'Instansi Terkait' }}</strong>
        </div>
        <div style="background:#f8fafc;padding:12px;border-radius:7px;">
            <span style="font-size:10px;color:#8fa1b8;display:block;">LOKASI KEJADIAN</span>
            <strong style="font-size:12px;color:#1e293b;">{{ $report->location ?? 'Kota Mojokerto' }}</strong>
        </div>
    </div>

    <div style="font-size:11px;font-weight:800;color:#94a3b8;letter-spacing:.08em;">TIMELINE PENANGANAN</div>
    
    <div class="public-timeline">
        <div class="public-step completed">
            <div class="public-step-dot"></div>
            <h4>1. Laporan Diterima Sistem</h4>
            <p>{{ $report->created_at->format('d M Y, H:i') }} WIB • Diterima via Portal CivicAI</p>
        </div>
        
        <div class="public-step completed">
            <div class="public-step-dot"></div>
            <h4>2. Analisis AI & Safety Gate Selesai</h4>
            <p>Kategori terverifikasi: <strong>{{ $report->category?->name ?? 'Pengaduan Umum' }}</strong> (Confidence {{ $report->ai_confidence }}%)</p>
        </div>

        <div class="public-step {{ in_array($report->status, ['assigned', 'in_progress', 'resolved', 'closed']) ? 'completed' : 'active' }}">
            <div class="public-step-dot"></div>
            <h4>3. Diteruskan ke Instansi Pembina</h4>
            <p>Laporan telah diteruskan ke <strong>{{ $report->department?->name }}</strong> untuk penanganan lapangan.</p>
        </div>

        <div class="public-step {{ in_array($report->status, ['in_progress', 'resolved', 'closed']) ? 'completed' : ($report->status === 'assigned' ? 'active' : '') }}">
            <div class="public-step-dot"></div>
            <h4>4. Petugas Sedang Menangani di Lapangan</h4>
            <p>Tim teknisi instansi sedang memproses perbaikan / tindakan.</p>
        </div>

        <div class="public-step {{ in_array($report->status, ['resolved', 'closed']) ? 'completed' : '' }}">
            <div class="public-step-dot"></div>
            <h4>5. Penanganan Selesai</h4>
            <p>{{ $report->resolved_at ? $report->resolved_at->format('d M Y, H:i') . ' WIB' : 'Menunggu konfirmasi penyelesaian dari instansi.' }}</p>

            @if(in_array($report->status, ['resolved', 'closed']) && ($report->resolution_note || $report->resolution_image))
                <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;padding:16px;margin-top:14px;">
                    <div style="font-size:12px;font-weight:800;color:#065f46;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                        <i data-lucide="check-circle-2" style="width:16px;height:16px;color:#059669;"></i>
                        HASIL & BUKTI PENANGANAN PETUGAS
                    </div>
                    @if($report->resolution_image)
                        <div style="border-radius:8px;overflow:hidden;margin-bottom:10px;border:1px solid #6ee7b7;">
                            <img src="{{ asset($report->resolution_image) }}" alt="Bukti Selesai" style="width:100%;max-height:240px;object-fit:cover;">
                        </div>
                    @endif
                    @if($report->resolution_note)
                        <div style="font-size:12px;color:#047857;line-height:1.6;background:white;padding:10px;border-radius:6px;border:1px solid #d1fae5;">
                            <strong>Catatan Lapangan:</strong><br>
                            {{ $report->resolution_note }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="privacy-badge">
        <i data-lucide="shield-check" style="width:14px;height:14px;"></i>
        Public Good & Privacy Guaranteed (Data pribadi warga dilindungi oleh Safety Gate)
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>
</body>
</html>
