@extends('layouts.app')

@section('title', 'CivicAI - Menu Dinas & Manajemen Petugas Telegram')
@section('breadcrumb', 'Menu Dinas')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow"><span class="live-dot"></span> MANAJEMEN INSTANSI & NOTIFIKASI TELEGRAM</div>
        <h1>Menu Dinas & Petugas Instansi</h1>
        <p>Atur konfigurasi Telegram Chat ID per instansi, kelola petugas dinas, dan lakukan pengujian notifikasi.</p>
    </div>
    <div>
        <a href="{{ route('categories.index') }}" class="outline-button">
            <i data-lucide="list" style="width:16px;height:16px;"></i> Submenu Kategori Aduan (105)
        </a>
    </div>
</div>

<div class="stats-grid" style="margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-top">
            <span>Total Instansi Pemkot</span>
            <div class="stat-icon blue-bg"><i data-lucide="building-2" style="width:18px;height:18px;"></i></div>
        </div>
        <div class="stat-value">{{ $departments->count() }}</div>
        <div class="stat-foot"><span class="positive">100% Aktif</span><span>terhubung ke CivicAI</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span>Terhubung ke Telegram</span>
            <div class="stat-icon green-bg"><i data-lucide="send" style="width:18px;height:18px;"></i></div>
        </div>
        <div class="stat-value">{{ $departments->whereNotNull('telegram_chat_id')->count() }}</div>
        <div class="stat-foot"><span class="positive">Auto Notification</span><span>grup Telegram dinas</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span>Total Petugas Dinas</span>
            <div class="stat-icon purple-bg"><i data-lucide="users" style="width:18px;height:18px;"></i></div>
        </div>
        <div class="stat-value">{{ $users->count() }}</div>
        <div class="stat-foot"><span class="positive">Akun Terverifikasi</span><span>petugas & admin</span></div>
    </div>
</div>

<section class="panel" style="margin-bottom:30px;">
    <div class="panel-header" style="margin-bottom:18px;">
        <div>
            <h2>Daftar Instansi / Dinas Pemkot Mojokerto</h2>
            <p>Konfigurasi ID Telegram Chat/Grup untuk penerimaan aduan otomatis</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>KODE & NAMA DINAS</th>
                    <th>DESKRIPSI WEWENANG</th>
                    <th>TELEGRAM CHAT ID</th>
                    <th>KATEGORI</th>
                    <th>AKSI & UJI TELEGRAM</th>
                </tr>
            </thead>
            <tbody>
                @foreach($departments as $dept)
                    <tr>
                        <td>
                            <div class="complaint-title">
                                <div class="avatar blue"><b>{{ $dept->code }}</b></div>
                                <div>
                                    <b>{{ $dept->name }}</b>
                                    <small>Code: {{ $dept->code }}</small>
                                </div>
                            </div>
                        </td>
                        <td style="max-width:300px;font-size:10px;color:#64748b;">
                            {{ $dept->description }}
                        </td>
                        <td>
                            @if($dept->telegram_chat_id)
                                <span class="badge diproses" style="font-family:monospace;font-size:10px;">
                                    <i data-lucide="send" style="width:12px;height:12px;margin-right:4px;"></i> {{ $dept->telegram_chat_id }}
                                </span>
                            @else
                                <span class="badge menunggu" style="font-size:9px;">Belum Diatur</span>
                            @endif
                        </td>
                        <td><span class="badge">{{ $dept->categories_count }} Kategori</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <!-- Form Test Telegram Button -->
                                <form action="{{ route('departments.test-telegram', $dept->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="outline-button" style="padding:5px 9px;font-size:10px;color:#175cd3;border-color:#bfdbfe;background:#eff6ff;" title="Kirim Pesan Uji Coba ke Telegram Chat ID">
                                        <i data-lucide="send" style="width:12px;height:12px;"></i> Uji Telegram
                                    </button>
                                </form>

                                <!-- Button Modal Edit Telegram Chat ID -->
                                <button class="outline-button" style="padding:5px 9px;font-size:10px;" 
                                        onclick="openEditModal({{ $dept->id }}, '{{ addslashes($dept->name) }}', '{{ $dept->telegram_chat_id }}', '{{ addslashes($dept->description) }}')">
                                    <i data-lucide="edit-3" style="width:12px;height:12px;"></i> Edit ID
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<!-- Tabel Daftar Petugas per Dinas -->
<section class="panel">
    <div class="panel-header" style="margin-bottom:18px;">
        <div>
            <h2>Daftar Akun Petugas Instansi</h2>
            <p>Petugas terverifikasi yang menangani aduan lapangan per dinas</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NAMA PETUGAS</th>
                    <th>EMAIL AKUN</th>
                    <th>INSTANSI DINAS</th>
                    <th>ROLE / WEWENANG</th>
                    <th>TELEGRAM CHAT ID</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>
                            <div class="complaint-title">
                                <div class="avatar purple">{{ strtoupper(substr($u->name, 0, 2)) }}</div>
                                <div>
                                    <b>{{ $u->name }}</b>
                                    <small>Telp: {{ $u->phone ?? '08123456789' }}</small>
                                </div>
                            </div>
                        </td>
                        <td style="font-family:monospace;font-size:11px;">{{ $u->email }}</td>
                        <td>
                            <b>{{ $u->department?->name ?? 'Seluruh Pemkot (Super Admin)' }}</b>
                        </td>
                        <td>
                            <span class="badge {{ $u->role === 'superadmin' ? 'tinggi' : 'selesai' }}">
                                {{ strtoupper($u->role) }}
                            </span>
                        </td>
                        <td style="font-family:monospace;font-size:10px;color:#64748b;">
                            {{ $u->telegram_chat_id ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<!-- Modal Edit Department Telegram Chat ID -->
<div id="editDeptModal" class="modal-overlay" style="display:none;">
    <div class="modal-card">
        <div class="modal-head">
            <h3>Edit Konfigurasi Telegram Dinas</h3>
            <button class="close-detail" onclick="closeEditModal()"><i data-lucide="x" style="width:18px;height:18px;"></i></button>
        </div>
        <form id="editDeptForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label>Nama Instansi / Dinas</label>
                <input type="text" id="edit_name" name="name" required>
            </div>
            <div class="form-group">
                <label>Telegram Chat ID (Contoh: -1001234567890 atau ID Chat Petugas)</label>
                <input type="text" id="edit_telegram_chat_id" name="telegram_chat_id" placeholder="-1001234567890">
                <small style="color:#64748b;font-size:10px;margin-top:4px;display:block;">Dapatkan Chat ID grup Telegram instansi dengan menambahkan bot ke grup lalu kirim pesan.</small>
            </div>
            <div class="form-group">
                <label>Deskripsi Wewenang Dinas</label>
                <textarea id="edit_description" name="description" rows="3"></textarea>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
                <button type="button" class="outline-button" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="primary-button">Simpan Konfigurasi</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditModal(id, name, telegramId, description) {
        document.getElementById('editDeptForm').action = '/departments/' + id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_telegram_chat_id').value = telegramId;
        document.getElementById('edit_description').value = description;
        document.getElementById('editDeptModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editDeptModal').style.display = 'none';
    }
</script>
@endpush
@endsection
