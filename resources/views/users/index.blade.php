@extends('layouts.app')

@section('title', 'CivicAI - Manajemen Pengguna & Hak Akses Role')
@section('breadcrumb', 'Manajemen Pengguna')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow"><span class="live-dot"></span> USER MANAGEMENT & ROLE HAK AKSES</div>
        <h1>Manajemen Pengguna & Role System</h1>
        <p>Kelola akun pengguna, penetapan role (Super Admin, Admin, Dinas, Operator, Pimpinan, Auditor), dan hak akses instansi.</p>
    </div>
    <button class="primary-button" onclick="openCreateUserModal()">
        <i data-lucide="user-plus" style="width:16px;height:16px;"></i> + Tambah Pengguna Baru
    </button>
</div>

<!-- Stat Cards per Role -->
<div class="stats-grid" style="margin-bottom:24px;grid-template-columns:repeat(6, 1fr);">
    <div class="stat-card" style="padding:12px;">
        <div class="stat-top"><span>Super Admin</span></div>
        <div class="stat-value" style="font-size:20px;margin:6px 0;">{{ $roleStats['superadmin'] }}</div>
        <div class="stat-foot"><span>Full System</span></div>
    </div>
    <div class="stat-card" style="padding:12px;">
        <div class="stat-top"><span>Admin Kota</span></div>
        <div class="stat-value" style="font-size:20px;margin:6px 0;">{{ $roleStats['admin'] }}</div>
        <div class="stat-foot"><span>Regional Admin</span></div>
    </div>
    <div class="stat-card" style="padding:12px;">
        <div class="stat-top"><span>Admin Dinas</span></div>
        <div class="stat-value" style="font-size:20px;margin:6px 0;">{{ $roleStats['dinas'] }}</div>
        <div class="stat-foot"><span>Instansi Pemkot</span></div>
    </div>
    <div class="stat-card" style="padding:12px;">
        <div class="stat-top"><span>Operator</span></div>
        <div class="stat-value" style="font-size:20px;margin:6px 0;">{{ $roleStats['operator'] }}</div>
        <div class="stat-foot"><span>Input & Verifikasi</span></div>
    </div>
    <div class="stat-card" style="padding:12px;">
        <div class="stat-top"><span>Pimpinan</span></div>
        <div class="stat-value" style="font-size:20px;margin:6px 0;">{{ $roleStats['pimpinan'] }}</div>
        <div class="stat-foot"><span>Eksekutif Kadis</span></div>
    </div>
    <div class="stat-card" style="padding:12px;">
        <div class="stat-top"><span>Auditor</span></div>
        <div class="stat-value" style="font-size:20px;margin:6px 0;">{{ $roleStats['auditor'] }}</div>
        <div class="stat-foot"><span>AI Safety Audit</span></div>
    </div>
</div>

<!-- Reference Card Akun Dummy -->
<div class="panel" style="margin-bottom:24px;background:#f0f5ff;border-color:#cce0ff;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div>
            <h3 style="margin:0;font-size:14px;color:#175cd3;display:flex;align-items:center;gap:6px;">
                <i data-lucide="key" style="width:16px;height:16px;"></i> Referensi Akun Uji Coba (Dummy Accounts)
            </h3>
            <p style="margin:4px 0 0;font-size:11px;color:#475569;">Gunakan akun berikut untuk menguji hak akses role yang berbeda. Password semua akun: <strong>password123</strong></p>
        </div>
        <a href="{{ route('login') }}" target="_blank" class="outline-button" style="background:white;color:#175cd3;">
            <i data-lucide="external-link" style="width:14px;height:14px;"></i> Uji Coba Login
        </a>
    </div>
</div>

<section class="panel">
    <div class="panel-header" style="margin-bottom:18px;">
        <div>
            <h2>Daftar Pengguna Sistem CivicAI (Total: {{ $users->total() }})</h2>
            <p>Sistem otorisasi berbasis Role-Based Access Control (RBAC)</p>
        </div>

        <form action="{{ route('users.index') }}" method="GET" style="display:flex;gap:8px;">
            <div class="search-box">
                <i data-lucide="search" style="width:16px;height:16px;"></i>
                <input name="search" placeholder="Cari nama, email, telp..." value="{{ request('search') }}">
            </div>

            <select name="role" onchange="this.form.submit()" class="outline-button" style="padding:6px 10px;">
                <option value="">Semua Role</option>
                <option value="superadmin" {{ request('role') == 'superadmin' ? 'selected' : '' }}>SUPERADMIN</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>ADMIN KOTA</option>
                <option value="dinas" {{ request('role') == 'dinas' ? 'selected' : '' }}>DINAS</option>
                <option value="operator" {{ request('role') == 'operator' ? 'selected' : '' }}>OPERATOR</option>
                <option value="pimpinan" {{ request('role') == 'pimpinan' ? 'selected' : '' }}>PIMPINAN</option>
                <option value="auditor" {{ request('role') == 'auditor' ? 'selected' : '' }}>AUDITOR</option>
            </select>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NAMA PENGGUNA</th>
                    <th>EMAIL AKUN</th>
                    <th>ROLE / HAK AKSES</th>
                    <th>INSTANSI DINAS</th>
                    <th>TELEGRAM & TELP</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>
                            <div class="complaint-title">
                                <div class="avatar {{ ['blue','orange','green','purple','teal'][$u->id % 5] }}">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                                <div>
                                    <b>{{ $u->name }}</b>
                                    <small>ID: #{{ $u->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td style="font-family:monospace;font-size:11px;">{{ $u->email }}</td>
                        <td>
                            @php
                                $roleClass = match($u->role) {
                                    'superadmin' => 'kritis',
                                    'admin' => 'tinggi',
                                    'dinas' => 'diproses',
                                    'operator' => 'sedang',
                                    'pimpinan' => 'selesai',
                                    'auditor' => 'menunggu',
                                    default => 'menunggu'
                                };
                            @endphp
                            <span class="badge {{ $roleClass }}">{{ strtoupper($u->role) }}</span>
                        </td>
                        <td>
                            <b>{{ $u->department?->name ?? ($u->role === 'dinas' ? 'Belum Diatur' : 'Semua Instansi (Pemkot)') }}</b>
                        </td>
                        <td style="font-size:10px;color:#64748b;">
                            📱 {{ $u->phone ?? '-' }}<br>
                            💬 Telegram: {{ $u->telegram_chat_id ?? '-' }}
                        </td>
                        <td>
                            <span class="badge {{ $u->is_active ? 'selesai' : 'kritis' }}">
                                {{ $u->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <button class="outline-button" style="padding:4px 8px;font-size:10px;"
                                        onclick="openEditUserModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->email }}', '{{ $u->role }}', '{{ $u->department_id }}', '{{ $u->phone }}', '{{ $u->telegram_chat_id }}', {{ $u->is_active ? 'true' : 'false' }})">
                                    <i data-lucide="edit-3" style="width:12px;height:12px;"></i> Edit
                                </button>

                                <form action="{{ route('users.toggle-active', $u->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="outline-button" style="padding:4px 8px;font-size:10px;color:{{ $u->is_active ? '#b91c1c' : '#15803d' }};">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $users->links() }}
    </div>
</section>

<!-- Modal Create / Edit User -->
<div id="userModal" class="modal-overlay" style="display:none;">
    <div class="modal-card">
        <div class="modal-head">
            <h3 id="userModalTitle">Tambah Pengguna Baru</h3>
            <button class="close-detail" onclick="closeUserModal()"><i data-lucide="x" style="width:18px;height:18px;"></i></button>
        </div>
        <form id="userForm" method="POST">
            @csrf
            <div id="methodContainer"></div>

            <div class="form-group">
                <label>Nama Lengkap Pengguna *</label>
                <input type="text" id="user_name" name="name" required placeholder="Contoh: Ahmad Razi">
            </div>

            <div class="form-group">
                <label>Email Akun (Login) *</label>
                <input type="email" id="user_email" name="email" required placeholder="nama@mojokertokota.go.id">
            </div>

            <div class="form-group">
                <label>Password (Kosongkan jika tidak ingin diubah)</label>
                <input type="password" id="user_password" name="password" placeholder="••••••••">
            </div>

            <div class="form-group">
                <label>Role / Hak Akses *</label>
                <select id="user_role" name="role" required onchange="toggleDepartmentSelect(this.value)">
                    <option value="dinas">DINAS (Admin / Petugas Instansi Spesifik)</option>
                    <option value="superadmin">SUPERADMIN (Akses Penuh Seluruh Sistem)</option>
                    <option value="admin">ADMIN KOTA (Admin Regional Pemkot)</option>
                    <option value="operator">OPERATOR (Input & Verifikasi Aduan Cepat)</option>
                    <option value="pimpinan">PIMPINAN (Eksekutif Kadis / View Analytics)</option>
                    <option value="auditor">AUDITOR (Auditor AI Safety & Transparansi)</option>
                </select>
            </div>

            <div class="form-group" id="deptGroup">
                <label>Instansi Dinas (Wajib untuk Role DINAS)</label>
                <select id="user_department_id" name="department_id">
                    <option value="">-- Pilih Dinas Instansi --</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="form-group">
                    <label>Nomor HP / WA</label>
                    <input type="text" id="user_phone" name="phone" placeholder="081234567890">
                </div>

                <div class="form-group">
                    <label>Telegram Chat ID</label>
                    <input type="text" id="user_telegram_chat_id" name="telegram_chat_id" placeholder="148226581">
                </div>
            </div>

            <div class="form-group" id="activeStatusGroup" style="display:none;">
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                    <input type="checkbox" id="user_is_active" name="is_active" value="1"> Status Akun Aktif
                </label>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
                <button type="button" class="outline-button" onclick="closeUserModal()">Batal</button>
                <button type="submit" class="primary-button">Simpan Data Pengguna</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function toggleDepartmentSelect(role) {
        const deptGroup = document.getElementById('deptGroup');
        if (role === 'dinas') {
            deptGroup.style.display = 'block';
        } else {
            deptGroup.style.display = 'none';
        }
    }

    function openCreateUserModal() {
        document.getElementById('userForm').action = '{{ route("users.store") }}';
        document.getElementById('methodContainer').innerHTML = '';
        document.getElementById('userModalTitle').innerText = 'Tambah Pengguna Baru';
        document.getElementById('user_name').value = '';
        document.getElementById('user_email').value = '';
        document.getElementById('user_password').value = '';
        document.getElementById('user_role').value = 'dinas';
        document.getElementById('user_department_id').value = '';
        document.getElementById('user_phone').value = '';
        document.getElementById('user_telegram_chat_id').value = '';
        document.getElementById('activeStatusGroup').style.display = 'none';
        toggleDepartmentSelect('dinas');
        document.getElementById('userModal').style.display = 'flex';
    }

    function openEditUserModal(id, name, email, role, deptId, phone, telegramId, isActive) {
        document.getElementById('userForm').action = '/users/' + id;
        document.getElementById('methodContainer').innerHTML = '@method("PATCH")';
        document.getElementById('userModalTitle').innerText = 'Edit Data Pengguna #' + id;
        document.getElementById('user_name').value = name;
        document.getElementById('user_email').value = email;
        document.getElementById('user_password').value = '';
        document.getElementById('user_role').value = role;
        document.getElementById('user_department_id').value = deptId || '';
        document.getElementById('user_phone').value = phone || '';
        document.getElementById('user_telegram_chat_id').value = telegramId || '';
        document.getElementById('user_is_active').checked = isActive;
        document.getElementById('activeStatusGroup').style.display = 'block';
        toggleDepartmentSelect(role);
        document.getElementById('userModal').style.display = 'flex';
    }

    function closeUserModal() {
        document.getElementById('userModal').style.display = 'none';
    }
</script>
@endpush
@endsection
