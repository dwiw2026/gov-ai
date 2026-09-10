<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CivicAI - Layanan Pengaduan Masyarakat Cerdas Kota Mojokerto</title>
    <link rel="stylesheet" href="{{ asset('css/gov-ai.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Leaflet.js CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        .hero { background: linear-gradient(135deg, #0b1f3a 0%, #173963 100%); color: white; padding: 50px 20px; border-bottom: 4px solid #175cd3; }
        .hero-container { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1.2fr 1fr; gap: 40px; align-items: center; }
        .public-nav { display: flex; align-items: center; justify-content: space-between; max-width: 1200px; margin: 0 auto 40px; }
        .hero h1 { font-size: 32px; line-height: 1.2; margin: 0 0 16px; font-weight: 800; }
        .hero p { color: #b0c4de; font-size: 14px; margin: 0 0 24px; line-height: 1.6; }
        .front-card { background: white; color: #17233b; border-radius: 12px; padding: 26px; box-shadow: 0 15px 35px rgba(0,0,0,.2); }
        #leaflet-map { height: 420px; width: 100%; border-radius: 10px; border: 1px solid var(--border); }
        @media(max-width:900px){ .hero-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<!-- Public Hero Section -->
<header class="hero">
    <div class="public-nav">
        <div class="brand" style="padding:0;">
            <div class="brand-mark"><i data-lucide="shield-check" style="width:24px;height:24px;"></i></div>
            <div><strong>CivicAI</strong><span>KOTA MOJOKERTO</span></div>
        </div>
        <div style="display:flex;gap:12px;">
            <a href="#tracking" class="outline-button" style="color:white;border-color:rgba(255,255,255,.3);background:transparent;">
                <i data-lucide="search" style="width:15px;height:15px;"></i> Cek Status Tiket
            </a>
            @auth
                <a href="{{ route('dashboard.index') }}" class="primary-button">
                    <i data-lucide="layout-dashboard" style="width:15px;height:15px;"></i> Ke Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}" class="primary-button" style="background:#175cd3;">
                    <i data-lucide="log-in" style="width:15px;height:15px;"></i> Login Petugas
                </a>
            @endauth
        </div>
    </div>

    <div class="hero-container">
        <div>
            <div class="eyebrow" style="color:#60a5fa;"><span class="live-dot"></span> PORTAL PENGADUAN CERDAS KOTA MOJOKERTO</div>
            <h1>Sampaikan Aduan Anda,<br>Diproses Cerdas & Transparan</h1>
            <p>Sistem CivicAI menggunakan teknologi **Hermes AI** & **Safety Gate Rules** untuk memahami laporan Anda secara otomatis, menjamin perlindungan data pribadi (PII), dan meneruskannya ke dinas terkait tanpa birokrasi berbelit.</p>
            
            <div style="display:flex;gap:20px;margin-top:20px;">
                <div>
                    <strong style="font-size:24px;color:white;display:block;">{{ number_format($totalReports) }}</strong>
                    <span style="font-size:11px;color:#94a3b8;">Total Laporan</span>
                </div>
                <div style="border-left:1px solid rgba(255,255,255,.2);padding-left:20px;">
                    <strong style="font-size:24px;color:#4ade80;display:block;">{{ number_format($resolvedReports) }}</strong>
                    <span style="font-size:11px;color:#94a3b8;">Laporan Selesai</span>
                </div>
                <div style="border-left:1px solid rgba(255,255,255,.2);padding-left:20px;">
                    <strong style="font-size:24px;color:#facc15;display:block;">{{ $satisfactionRate }}%</strong>
                    <span style="font-size:11px;color:#94a3b8;">Kepuasan Warga</span>
                </div>
            </div>
        </div>

        <!-- Form Laporan Pengaduan Cepat -->
        <div class="front-card">
            <h3 style="margin:0 0 16px;font-size:16px;color:#0b1f3a;display:flex;align-items:center;gap:8px;">
                <i data-lucide="sparkles" style="color:#175cd3;"></i> Kirim Laporan Pengaduan Baru
            </h3>
            
            @if(session('success'))
                <div style="background:#eefbe7;color:#1e7e45;padding:10px;border-radius:6px;font-size:11px;margin-bottom:14px;">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('reports.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap Pelapor *</label>
                    <input type="text" name="citizen_name" required placeholder="Contoh: Ahmad Razi">
                </div>
                <div class="form-group">
                    <label>Nomor HP / WhatsApp (Opsional)</label>
                    <input type="text" name="citizen_phone" placeholder="Contoh: 081234567890">
                </div>
                <div class="form-group">
                    <label>Lokasi Kejadian di Kota Mojokerto</label>
                    <input type="text" name="location" placeholder="Contoh: Jl. Majapahit, Magersari, Kota Mojokerto">
                </div>
                <div class="form-group">
                    <label>Isi Laporan Pengaduan *</label>
                    <textarea name="description" rows="3" required placeholder="Tulis aduan secara alami, contoh: Ada jalan berlubang besar membahayakan pengendara di dekat pasar..."></textarea>
                </div>
                
                <button type="submit" class="primary-button" style="width:100%;justify-content:center;padding:11px;">
                    <i data-lucide="send" style="width:15px;height:15px;"></i> Kirim Laporan Publik
                </button>
            </form>
        </div>
    </div>
</header>

<!-- Main Public Content Section -->
<div style="max-width:1200px;margin:40px auto;padding:0 20px;">
    
    <!-- Widget Cek Tiket -->
    <section id="tracking" class="panel" style="margin-bottom:30px;background:#f8fafc;">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <div>
                <h3 style="margin:0;font-size:16px;color:#0b1f3a;">🔍 Melacak Tiket Pengaduan Anda?</h3>
                <p style="margin:4px 0 0;font-size:12px;color:#64748b;">Masukkan nomor tiket (contoh: ADUAN-000127) untuk melihat progres penanganan tanpa login.</p>
            </div>
            <form onsubmit="event.preventDefault(); const t = document.getElementById('ticket_input').value.trim(); if(t) window.location.href = '/c/' + t;" style="display:flex;gap:8px;">
                <input id="ticket_input" placeholder="Masukkan ADUAN-XXXXXX" style="border:1px solid #cbd5e1;border-radius:6px;padding:9px 12px;font-size:12px;width:220px;" required>
                <button type="submit" class="primary-button"><i data-lucide="search" style="width:15px;height:15px;"></i> Lacak Tiket</button>
            </form>
        </div>
    </section>

    <!-- Peta Publik Leaflet.js + OpenStreetMap -->
    <section class="panel" style="margin-bottom:30px;">
        <div class="panel-header" style="margin-bottom:16px;">
            <div>
                <div class="section-kicker"><i data-lucide="map-pin" style="width:14px;height:14px;"></i> LIVE OPENSTREETMAP</div>
                <h2>Peta Persebaran Pengaduan Kota Mojokerto (Leaflet.js)</h2>
                <p>Klik pada marker pin lokasi untuk melihat detail aduan publik.</p>
            </div>
        </div>

        <div id="leaflet-map"></div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();

        // Initialize Leaflet.js Map centered at Kota Mojokerto (-7.4725, 112.4342)
        const map = L.map('leaflet-map').setView([-7.4725, 112.4342], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors | CivicAI Kota Mojokerto'
        }).addTo(map);

        // Custom Leaflet Pin Markers Data from Laravel Backend
        const reports = @json($publicReports);

        reports.forEach(rep => {
            const lat = rep.latitude || (-7.4680 + (Math.random() * 0.02 - 0.01));
            const lng = rep.longitude || (112.4342 + (Math.random() * 0.02 - 0.01));

            let badgeColor = '#2475c6';
            if (rep.status === 'new') badgeColor = '#e35b5b';
            if (rep.status === 'resolved') badgeColor = '#188555';
            if (rep.is_emergency) badgeColor = '#8266ca';

            const popupContent = `
                <div style="font-family:Inter,sans-serif;font-size:12px;">
                    <div style="font-weight:800;color:#175cd3;margin-bottom:4px;">${rep.ticket_number}</div>
                    <div style="font-weight:600;color:#1e293b;margin-bottom:6px;">${rep.description.substring(0, 60)}...</div>
                    <div style="font-size:10px;color:#64748b;margin-bottom:8px;">
                        🏢 Instansi: <b>${rep.department ? rep.department.name : 'Dinas Terkait'}</b><br>
                        📍 Lokasi: <b>${rep.location || 'Kota Mojokerto'}</b>
                    </div>
                    <a href="/c/${rep.ticket_number}" target="_blank" style="display:inline-block;background:#175cd3;color:white;padding:4px 8px;border-radius:4px;text-decoration:none;font-size:10px;font-weight:700;">
                        Lacak Status Tiket →
                    </a>
                </div>
            `;

            L.circleMarker([lat, lng], {
                radius: 9,
                fillColor: badgeColor,
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.9
            }).addTo(map).bindPopup(popupContent);
        });
    });
</script>
</body>
</html>
