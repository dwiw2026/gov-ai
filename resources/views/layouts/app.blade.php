<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CivicAI Admin Workspace - Kota Mojokerto')</title>
    
    <!-- Google Fonts & Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/gov-ai.css') }}">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Leaflet.js CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false, modalOpen: false }">

<main class="app-shell">
    <!-- Sidebar -->
    <aside class="sidebar" :class="{ 'open': sidebarOpen }">
        <div class="brand">
            <div class="brand-mark"><i data-lucide="shield-check" style="width:21px;height:21px;"></i></div>
            <div><strong>GOV AI</strong><span>COMPLAINT CENTER</span></div>
            <button class="close-mobile" @click="sidebarOpen = false" aria-label="Tutup menu"><i data-lucide="x" style="width:18px;height:18px;"></i></button>
        </div>
        
        <div class="workspace">
            <div class="workspace-icon">MK</div>
            <div><b>Pemkot Mojokerto</b><span>CivicAI Core Workspace</span></div>
            <i data-lucide="chevron-down" style="width:15px;height:15px;"></i>
        </div>

        <nav>
            <div class="nav-label">WORKSPACE ADMIN</div>
            <a href="{{ route('dashboard.index') }}" class="nav-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" style="width:18px;height:18px;"></i>
                <span>Ringkasan & Map</span>
            </a>
            <a href="{{ route('dashboard.index') }}#antrean" class="nav-item">
                <i data-lucide="file-text" style="width:18px;height:18px;"></i>
                <span>Semua Aduan</span>
                <em>{{ \App\Models\Report::count() }}</em>
            </a>
            <a href="{{ route('dashboard.index', ['status' => 'verified']) }}" class="nav-item">
                <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
                <span>Perlu Tindakan</span>
                <em class="nav-danger">{{ \App\Models\Report::whereIn('status', ['new', 'verified'])->count() }}</em>
            </a>

            <div class="nav-label second">KONFIGURASI & AKSES</div>
            <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
                <i data-lucide="users" style="width:18px;height:18px;"></i>
                <span>Manajemen Pengguna</span>
            </a>
            <a href="{{ route('departments.index') }}" class="nav-item {{ request()->routeIs('departments.index') ? 'active' : '' }}">
                <i data-lucide="building-2" style="width:18px;height:18px;"></i>
                <span>Menu Dinas & Petugas</span>
            </a>
            <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.index') ? 'active' : '' }}">
                <i data-lucide="list" style="width:18px;height:18px;"></i>
                <span>Kategori Aduan</span>
            </a>
            
            <div class="nav-label second">SISTEM & TRANSPARANSI</div>
            <a href="{{ route('ai-audit.index') }}" class="nav-item {{ request()->routeIs('ai-audit.index') ? 'active' : '' }}">
                <i data-lucide="bot" style="width:18px;height:18px;"></i>
                <span>AI Audit Trail</span>
                <span class="live-dot"></span>
            </a>
            <a href="{{ route('front.index') }}" target="_blank" class="nav-item">
                <i data-lucide="globe" style="width:18px;height:18px;"></i>
                <span>Portal Publik Warga ↗</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="system-card">
                <div class="pulse"><span></span></div>
                <div><b>Hermes Agent Active</b><small>Safety Gate Enabled</small></div>
            </div>
            <div class="profile">
                <div class="top-avatar">RP</div>
                <div>
                    <b>{{ Auth::user()?->name ?? 'Admin Pemkot' }}</b>
                    <small>{{ Auth::user()?->email ?? 'admin@mojokertokota.go.id' }}</small>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin-left:auto;">
                    @csrf
                    <button type="submit" style="background:none;border:0;color:#c6d2e4;cursor:pointer;" title="Logout">
                        <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <button class="sidebar-overlay" x-show="sidebarOpen" @click="sidebarOpen = false" aria-label="Tutup sidebar" style="display:none;"></button>

    <!-- Main Content Area -->
    <section class="content-area">
        <header class="topbar">
            <button class="mobile-menu" @click="sidebarOpen = true" aria-label="Buka menu">
                <i data-lucide="menu" style="width:20px;height:20px;"></i>
            </button>
            <div class="breadcrumbs">
                <span>CivicAI Core</span><b>/</b><strong>@yield('breadcrumb', 'Ringkasan Dashboard')</strong>
            </div>
            <div class="top-actions">
                <button class="primary-button" @click="modalOpen = true">
                    <i data-lucide="plus-circle" style="width:16px;height:16px;"></i> + Buat Aduan Baru
                </button>
                <button class="icon-button" aria-label="Notifikasi"><i data-lucide="bell" style="width:19px;height:19px;"></i><i></i></button>
                <div class="top-avatar">RP</div>
            </div>
        </header>

        <div class="page-content">
            @if(session('success'))
                <div class="toast" x-data="{ show: true }" x-show="show" style="margin-bottom: 20px; position: static;">
                    <i data-lucide="check-circle-2" style="width:17px;height:17px;"></i>
                    <span>{{ session('success') }}</span>
                    <button @click="show = false"><i data-lucide="x" style="width:15px;height:15px;"></i></button>
                </div>
            @endif

            @if($errors->any())
                <div class="toast" x-data="{ show: true }" x-show="show" style="margin-bottom: 20px; position: static; background:#8a1c1c;">
                    <i data-lucide="alert-triangle" style="width:17px;height:17px;"></i>
                    <span>{{ $errors->first() }}</span>
                    <button @click="show = false"><i data-lucide="x" style="width:15px;height:15px;"></i></button>
                </div>
            @endif

            @yield('content')
        </div>
    </section>
</main>

<!-- Modal Input Aduan Baru -->
<div class="modal-overlay" x-show="modalOpen" style="display:none;" x-cloak>
    <div class="modal-card" @click.away="modalOpen = false">
        <div class="modal-head">
            <h3><i data-lucide="sparkles" style="width:20px;height:20px;color:#175cd3;display:inline-block;vertical-align:middle;margin-right:6px;"></i> Buat Laporan Pengaduan Baru</h3>
            <button class="close-detail" @click="modalOpen = false"><i data-lucide="x" style="width:18px;height:18px;"></i></button>
        </div>
        <form action="{{ route('reports.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Pelapor *</label>
                <input type="text" name="citizen_name" required placeholder="Contoh: Ahmad Razi">
            </div>
            <div class="form-group">
                <label>Nomor HP / Whatsapp (Opsional)</label>
                <input type="text" name="citizen_phone" placeholder="Contoh: 081234567890">
            </div>
            <div class="form-group">
                <label>Lokasi Kejadian</label>
                <input type="text" name="location" placeholder="Contoh: Jl. Sudirman, Magersari, Kota Mojokerto">
            </div>
            <div class="form-group">
                <label>Isi Laporan Pengaduan * (Tuliskan secara alami)</label>
                <textarea name="description" rows="4" required placeholder="Jelaskan masalah secara mendetail, contoh: Jalan di depan sekolah berlubang banyak motor hampir jatuh..."></textarea>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
                <button type="button" class="outline-button" @click="modalOpen = false">Batal</button>
                <button type="submit" class="primary-button"><i data-lucide="send" style="width:16px;height:16px;"></i> Kirim & Analisis via Hermes AI</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>
@stack('scripts')
</body>
</html>
