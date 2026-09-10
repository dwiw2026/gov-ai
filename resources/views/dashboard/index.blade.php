@extends('layouts.app')

@section('title', 'CivicAI Admin Workspace - Operations Overview Kota Mojokerto')
@section('breadcrumb', 'Ringkasan & Map')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow"><span class="live-dot"></span> LIVE OVERVIEW • KOTA MOJOKERTO</div>
        <h1>Selamat Pagi, {{ Auth::user()?->name ?? 'Admin CivicAI' }}</h1>
        <p>Pantau dan kelola aduan warga secara cerdas dengan analisis Hermes AI & Safety Gate.</p>
    </div>
    <button class="date-picker">
        <i data-lucide="clock-3" style="width:16px;height:16px;"></i> Mode Hackathon Live <i data-lucide="chevron-down" style="width:15px;height:15px;"></i>
    </button>
</div>

<!-- Stat Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-top">
            <span>Total Aduan</span>
            <div class="stat-icon blue-bg"><i data-lucide="file-text" style="width:18px;height:18px;"></i></div>
        </div>
        <div class="stat-value">{{ number_format($totalCount) }}</div>
        <div class="stat-foot"><span class="positive">+12.5%</span><span>vs. minggu lalu</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span>Perlu Tindakan (Safety Gate)</span>
            <div class="stat-icon orange-bg"><i data-lucide="alert-triangle" style="width:18px;height:18px;"></i></div>
        </div>
        <div class="stat-value">{{ $actionNeededCount }}</div>
        <div class="stat-foot"><span class="negative">+4.2%</span><span>membutuhkan verifikasi</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span>Sedang Diproses</span>
            <div class="stat-icon green-bg"><i data-lucide="timer" style="width:18px;height:18px;"></i></div>
        </div>
        <div class="stat-value">{{ $inProgressCount }}</div>
        <div class="stat-foot"><span class="positive">Diteruskan</span><span>ke instansi terkait</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span>Selesai Ditangani</span>
            <div class="stat-icon purple-bg"><i data-lucide="thumbs-up" style="width:18px;height:18px;"></i></div>
        </div>
        <div class="stat-value">{{ $resolvedCount }}</div>
        <div class="stat-foot"><span class="positive">94.2%</span><span>kepuasan warga</span></div>
    </div>
</div>

<!-- Operations Map Panel with Leaflet.js + OpenStreetMap -->
<section class="panel incident-map-panel">
    <div class="panel-header map-heading">
        <div>
            <div class="section-kicker"><i data-lucide="map-pin" style="width:14px;height:14px;"></i> LIVE LEAFLET.JS & OPENSTREETMAP</div>
            <h2>Peta Kejadian Kota Mojokerto</h2>
            <p>Pantau persebaran lokasi aduan warga dan progres penanganan secara real-time.</p>
        </div>
        <div class="map-tools">
            <span class="sync-status"><i data-lucide="refresh-cw" style="width:13px;height:13px;"></i> Live Sync</span>
        </div>
    </div>

    <div class="map-layout" x-data="{ 
        selectedIncident: {
            title: '{{ $selectedReport?->description ? \Illuminate\Support\Str::limit($selectedReport->description, 45) : "Laporan Pengaduan" }}',
            area: '{{ $selectedReport?->location ?? "Kota Mojokerto" }}',
            status: '{{ strtoupper($selectedReport?->status ?? "NEW") }}',
            category: '{{ $selectedReport?->category?->name ?? "Infrastruktur" }}',
            time: '{{ $selectedReport?->created_at?->diffForHumans() ?? "Baru saja" }}',
            response: '{{ $selectedReport?->ai_recommendation ?? "Tugaskan tim teknisi instansi" }}'
        }
    }">
        <div id="admin-leaflet-map" style="height:320px;border-radius:9px;border:1px solid #dfe8f1;"></div>

        <div class="map-side">
            <div class="map-side-title">
                <div>
                    <span class="detail-label">KEJADIAN TERPILIH</span>
                    <h3 x-text="selectedIncident.title">Genangan air di Jalan Benteng Pancasila</h3>
                </div>
                <span class="mini-status diproses" x-text="selectedIncident.status">DIPROSES</span>
            </div>
            <p class="map-location"><i data-lucide="navigation" style="width:13px;height:13px;"></i> <span x-text="selectedIncident.area">Meri • Magersari</span></p>
            <div class="map-response">
                <i data-lucide="radio" style="width:15px;height:15px;"></i>
                <span x-text="selectedIncident.response">Petugas DLH / DPU menuju lokasi</span>
            </div>
            <div class="incident-meta">
                <div><b x-text="selectedIncident.category">Infrastruktur</b><small>Kategori</small></div>
                <div><b x-text="selectedIncident.time">8 menit lalu</b><small>Masuk</small></div>
            </div>
            <div class="map-legend">
                <span><i class="legend-pin red"></i> Baru <b>{{ $reports->where('status', 'new')->count() }}</b></span>
                <span><i class="legend-pin orange"></i> Diproses <b>{{ $reports->whereIn('status', ['assigned', 'in_progress'])->count() }}</b></span>
                <span><i class="legend-pin green"></i> Selesai <b>{{ $reports->whereIn('status', ['resolved', 'closed'])->count() }}</b></span>
            </div>
        </div>
    </div>
</section>

<!-- Graphs & Channels -->
<div class="insight-grid">
    <section class="panel trend-panel">
        <div class="panel-header">
            <div>
                <h2>Tren Aduan Masuk</h2>
                <p>Jumlah aduan berdasarkan periode waktu</p>
            </div>
            <button class="select-button">7 Hari Terakhir <i data-lucide="chevron-down" style="width:15px;height:15px;"></i></button>
        </div>
        <div class="legend">
            <span><i class="legend-dot blue"></i>Total Aduan</span>
            <span><i class="legend-dot yellow"></i>Selesai</span>
        </div>
        <div class="chart">
            <div class="y-axis"><span>300</span><span>200</span><span>100</span><span>0</span></div>
            <div class="chart-area">
                <div class="grid-lines"><i></i><i></i><i></i><i></i></div>
                <svg viewBox="0 0 640 180" preserveAspectRatio="none" aria-label="Grafik tren aduan">
                    <path class="area" d="M0,127 C25,116 42,111 66,119 S105,139 132,114 S167,92 198,111 S234,125 265,99 S302,78 332,104 S366,137 397,91 S436,64 464,90 S500,105 530,70 S568,65 596,45 S623,52 640,26 L640,180 L0,180Z" />
                    <path class="line" d="M0,127 C25,116 42,111 66,119 S105,139 132,114 S167,92 198,111 S234,125 265,99 S302,78 332,104 S366,137 397,91 S436,64 464,90 S500,105 530,70 S568,65 596,45 S623,52 640,26" />
                    <path class="secondary-line" d="M0,150 C28,149 44,141 66,148 S105,157 132,146 S167,132 198,142 S234,150 265,137 S302,121 332,142 S366,152 397,130 S436,105 464,123 S500,133 530,110 S568,115 596,91 S623,101 640,76" />
                </svg>
                <div class="x-axis"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div>
            </div>
        </div>
    </section>

    <section class="panel channel-panel">
        <div class="panel-header">
            <div>
                <h2>Distribusi Kanal</h2>
                <p>Sumber aduan warga</p>
            </div>
            <button class="more-button" aria-label="Opsi"><i data-lucide="more-horizontal" style="width:18px;height:18px;"></i></button>
        </div>
        <div class="donut-wrap">
            <div class="donut">
                <div><strong>{{ number_format($totalCount) }}</strong><span>Total Aduan</span></div>
            </div>
            <div class="channel-legend">
                <span><i class="legend-dot telegram"></i>Telegram Bot <b>46%</b></span>
                <span><i class="legend-dot web"></i>Portal Web <b>32%</b></span>
                <span><i class="legend-dot whatsapp"></i>WhatsApp <b>15%</b></span>
                <span><i class="legend-dot other"></i>Lainnya <b>7%</b></span>
            </div>
        </div>
    </section>
</div>

<!-- Antrean Aduan Table -->
<section class="panel complaints-panel" id="antrean">
    <div class="panel-header queue-header">
        <div>
            <h2>Antrean Aduan Masyarakat</h2>
            <p>Diproses secara cerdas oleh Hermes AI & Safety Gate Rules</p>
        </div>
        <a href="{{ route('dashboard.index') }}" class="outline-button"><i data-lucide="list-filter" style="width:16px;height:16px;"></i> Reset Filter</a>
    </div>

    <form action="{{ route('dashboard.index') }}" method="GET" class="toolbar">
        <div class="search-box">
            <i data-lucide="search" style="width:17px;height:17px;"></i>
            <input name="search" placeholder="Cari nomor tiket atau kata kunci..." value="{{ request('search') }}">
        </div>
        
        <select name="department_id" onchange="this.form.submit()" class="outline-button" style="padding:7px 10px;">
            <option value="">Semua Instansi</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->code }} - {{ $dept->name }}</option>
            @endforeach
        </select>

        <select name="status" onchange="this.form.submit()" class="outline-button" style="padding:7px 10px;">
            <option value="">Semua Status</option>
            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>BARU</option>
            <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>VERIFIED (Human Review)</option>
            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>ASSIGNED (Routed)</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>DIPROSES</option>
            <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>SELESAI</option>
        </select>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ADUAN</th>
                    <th>KATEGORI</th>
                    <th>STATUS</th>
                    <th>PRIORITAS</th>
                    <th>WAKTU</th>
                    <th>TRACKING</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $rep)
                    <tr class="{{ $selectedReport?->id === $rep->id ? 'selected-row' : '' }}" style="cursor:pointer;" onclick="window.location='{{ route('dashboard.index', ['selected_id' => $rep->id]) }}'">
                        <td>
                            <div class="complaint-title">
                                <div class="avatar {{ ['blue','orange','green','purple','teal'][$rep->id % 5] }}">
                                    {{ strtoupper(substr($rep->citizen_name, 0, 2)) }}
                                </div>
                                <div>
                                    <b>{{ \Illuminate\Support\Str::limit($rep->description, 50) }}</b>
                                    <small>{{ $rep->ticket_number }} • {{ $rep->citizen_name }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="category">{{ $rep->category?->name ?? 'Pengaduan Umum' }}</span>
                            <small class="agency">{{ $rep->department?->name ?? 'Belum ditentukan' }}</small>
                        </td>
                        <td><span class="badge {{ $rep->status }}">{{ strtoupper($rep->status) }}</span></td>
                        <td><span class="badge {{ $rep->priority }}">{{ strtoupper($rep->priority) }}</span></td>
                        <td class="time">{{ $rep->created_at->diffForHumans() }}</td>
                        <td>
                            <a href="{{ route('reports.track', $rep->ticket_number) }}" target="_blank" class="outline-button" style="padding:4px 8px;font-size:10px;" onclick="event.stopPropagation();">
                                <i data-lucide="external-link" style="width:12px;height:12px;"></i> Public
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:30px;color:#8a98ac;">Belum ada aduan yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<!-- Detail Drawer Panel -->
@if($selectedReport)
<section class="detail-panel" style="margin-top:24px;">
    <div class="detail-head">
        <div>
            <div class="detail-id"><span class="live-dot"></span> {{ $selectedReport->ticket_number }}</div>
            <h2>{{ $selectedReport->description }}</h2>
            <p>Dikirim oleh <strong>{{ $selectedReport->citizen_name }}</strong> • {{ $selectedReport->created_at->format('d M Y, H:i') }} WIB</p>
        </div>
        <a href="{{ route('reports.track', $selectedReport->ticket_number) }}" target="_blank" class="primary-button" style="padding:6px 12px;font-size:11px;">
            <i data-lucide="eye" style="width:14px;height:14px;"></i> Lihat Public View
        </a>
    </div>

    <div class="detail-grid">
        <div>
            <div class="detail-label">RINGKASAN & ANALISIS HERMES AI</div>
            <div class="ai-summary">
                <i data-lucide="sparkles" style="width:22px;height:22px;flex-shrink:0;"></i>
                <div>
                    <p><strong>Ringkasan:</strong> {{ $selectedReport->ai_summary ?? 'Dalam proses analisis AI...' }}</p>
                    <p style="margin-top:4px;"><strong>Safety Gate Status:</strong> {{ $selectedReport->ai_recommendation }}</p>
                </div>
            </div>

            <div class="detail-fields">
                <div>
                    <span>Kategori Terklasifikasi</span>
                    <b>{{ $selectedReport->category?->name ?? 'Pengaduan Umum' }}</b>
                </div>
                <div>
                    <span>Instansi Tujuan</span>
                    <b>{{ $selectedReport->department?->name ?? 'Dinas Terkait' }} ({{ $selectedReport->department?->code }})</b>
                </div>
                <div>
                    <span>AI Confidence Score</span>
                    <b style="color: {{ $selectedReport->ai_confidence >= 85 ? '#20a36a' : ($selectedReport->ai_confidence >= 65 ? '#c88b2c' : '#bd4547') }}">
                        {{ $selectedReport->ai_confidence }}% 
                        ({{ $selectedReport->ai_confidence >= 85 ? 'Otomatis' : ($selectedReport->ai_confidence >= 65 ? 'Human Review' : 'Tanya Klarifikasi') }})
                    </b>
                </div>
                <div>
                    <span>Prioritas & Darurat</span>
                    <b>{{ strtoupper($selectedReport->priority) }} {{ $selectedReport->is_emergency ? '🚨 (EMERGENCY)' : '' }}</b>
                </div>
            </div>
        </div>

        <div class="timeline">
            <div class="detail-label">KRONOLOGI & SAFETY GATE AUDIT</div>
            <div class="timeline-item">
                <span class="timeline-icon green"><i data-lucide="check-circle-2" style="width:14px;height:14px;"></i></span>
                <div>
                    <b>Laporan Masuk & PII Masking</b>
                    <small>{{ $selectedReport->created_at->format('H:i') }} WIB • Terdeteksi PII: {{ str_contains($selectedReport->masked_description ?? '', '***') ? 'YA (Sanitasi Otomatis)' : 'TIDAK' }}</small>
                </div>
            </div>
            <div class="timeline-item">
                <span class="timeline-icon purple"><i data-lucide="sparkles" style="width:14px;height:14px;"></i></span>
                <div>
                    <b>Hermes AI Reasoning Selesai</b>
                    <small>Skor Keyakinan {{ $selectedReport->ai_confidence }}% • Risk Level: {{ strtoupper($selectedReport->risk_level) }}</small>
                </div>
            </div>
            <div class="timeline-item">
                <span class="timeline-icon blue"><i data-lucide="send" style="width:14px;height:14px;"></i></span>
                <div>
                    <b>Dikirim ke {{ $selectedReport->department?->code }}</b>
                    <small>Notifikasi Telegram dikirim ke {{ $selectedReport->department?->name }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Status Action Buttons -->
    <div class="detail-actions">
        <a href="{{ route('reports.officer-resolution', $selectedReport->ticket_number) }}" target="_blank" class="outline-button" style="background:#e0f2fe;color:#0369a1;border-color:#bae6fd;">
            <i data-lucide="edit-3" style="width:14px;height:14px;"></i> [ FORM PENYELESAIAN PETUGAS ]
        </a>

        <form action="{{ route('reports.update-status', $selectedReport->id) }}" method="POST" style="display:inline-flex;gap:8px;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="in_progress">
            <button type="submit" class="outline-button" style="background:#fff3de;color:#b57920;border-color:#ffe4b3;">
                <i data-lucide="play" style="width:14px;height:14px;"></i> [ PROSES ADUAN ]
            </button>
        </form>

        <form action="{{ route('reports.update-status', $selectedReport->id) }}" method="POST" style="display:inline-flex;gap:8px;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="resolved">
            <button type="submit" class="primary-button" style="background:#188555;">
                <i data-lucide="check-circle" style="width:14px;height:14px;"></i> [ SELESAIKAN ADUAN ]
            </button>
        </form>
    </div>

    @if($selectedReport->resolution_note || $selectedReport->resolution_image)
        <div style="margin-top:20px;padding:16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;">
            <div style="font-size:12px;font-weight:800;color:#166534;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                <i data-lucide="check-circle-2" style="width:16px;height:16px;color:#16a34a;"></i>
                HASIL & BUKTI PENANGANAN PETUGAS LAPANGAN
            </div>
            @if($selectedReport->resolution_image)
                <div style="border-radius:8px;overflow:hidden;margin-bottom:10px;border:1px solid #86efac;max-height:220px;">
                    <img src="{{ asset($selectedReport->resolution_image) }}" alt="Bukti Selesai" style="width:100%;height:200px;object-fit:cover;">
                </div>
            @endif
            @if($selectedReport->resolution_note)
                <div style="font-size:12px;color:#15803d;line-height:1.5;background:white;padding:10px;border-radius:6px;border:1px solid #dcfce7;">
                    <strong>Catatan Penanganan:</strong><br>
                    {{ $selectedReport->resolution_note }}
                </div>
            @endif
        </div>
    @endif
</section>
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Admin Leaflet.js Map
        const adminMap = L.map('admin-leaflet-map').setView([-7.4725, 112.4342], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap | CivicAI Core'
        }).addTo(adminMap);

        const reportsData = @json($reports->items());

        reportsData.forEach(rep => {
            const lat = rep.latitude || (-7.4680 + (Math.random() * 0.02 - 0.01));
            const lng = rep.longitude || (112.4342 + (Math.random() * 0.02 - 0.01));

            let color = '#2475c6';
            if (rep.status === 'new') color = '#e35b5b';
            if (rep.status === 'resolved') color = '#188555';
            if (rep.is_emergency) color = '#8266ca';

            L.circleMarker([lat, lng], {
                radius: 8,
                fillColor: color,
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.9
            }).addTo(adminMap).bindPopup(`
                <div style="font-family:sans-serif;font-size:11px;">
                    <b style="color:#175cd3;">${rep.ticket_number}</b><br>
                    <span>${rep.description.substring(0, 45)}...</span><br>
                    <small style="color:#64748b;">Dinas: <b>${rep.department ? rep.department.code : 'LAIN'}</b></small>
                </div>
            `);
        });
    });
</script>
@endpush
@endsection
