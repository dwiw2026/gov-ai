<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas & Admin - CivicAI Kota Mojokerto</title>
    <link rel="stylesheet" href="{{ asset('css/gov-ai.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background: #0b1f3a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; color: #f5f8fc; }
        .login-card { background: white; color: #17233b; border-radius: 14px; padding: 36px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,.3); }
        .login-brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 20px; }
        .login-brand-mark { width: 42px; height: 42px; background: #175cd3; color: white; border-radius: 10px; display: grid; place-items: center; font-weight: 800; }
        .demo-accounts { background: #f0f5ff; border: 1px solid #d4e3fc; border-radius: 9px; padding: 14px; margin-top: 20px; font-size: 11px; color: #2e4b77; }
        .demo-badge-btn { display: inline-block; padding: 4px 8px; background: white; border: 1px solid #bfdbfe; border-radius: 5px; color: #175cd3; font-weight: 600; cursor: pointer; margin: 3px 2px; font-size: 10px; }
        .demo-badge-btn:hover { background: #175cd3; color: white; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-brand">
        <div class="login-brand-mark"><i data-lucide="shield-check" style="width:24px;height:24px;"></i></div>
        <div>
            <strong style="font-size:18px;color:#0b1f3a;display:block;">CivicAI Admin Core</strong>
            <span style="font-size:9px;color:#718097;letter-spacing:.12em;">PEMKOT MOJOKERTO</span>
        </div>
    </div>

    <h2 style="font-size:18px;margin:0 0 6px;text-align:center;">Login Petugas & Admin</h2>
    <p style="color:#718097;font-size:12px;text-align:center;margin:0 0 24px;">Masukkan email dan password akun instansi Anda.</p>

    @if(session('success'))
        <div style="background:#eefbe7;color:#1e7e45;padding:10px 14px;border-radius:7px;font-size:11px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fde8e8;color:#b91c1c;padding:10px 14px;border-radius:7px;font-size:11px;margin-bottom:16px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Email Instansi / Petugas</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="admin@mojokertokota.go.id">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" id="password" name="password" required placeholder="••••••••" value="password123">
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;font-size:11px;">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                <input type="checkbox" name="remember" checked> Ingat Saya
            </label>
            <a href="{{ route('front.index') }}" style="color:#175cd3;text-decoration:none;font-weight:600;">← Portal Publik</a>
        </div>

        <button type="submit" class="primary-button" style="width:100%;justify-content:center;padding:12px;font-size:12px;">
            <i data-lucide="log-in" style="width:16px;height:16px;"></i> Masuk ke Dashboard Admin
        </button>
    </form>

    <div class="demo-accounts">
        <strong>🔑 Pilih Akun Uji Coba (1-Click Fill):</strong>
        <div style="margin-top:8px;">
            <button type="button" class="demo-badge-btn" onclick="fillAccount('superadmin@mojokertokota.go.id')">⚡ Super Admin</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('admin.kota@mojokertokota.go.id')">🏛️ Admin Kota</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('operator@mojokertokota.go.id')">🎧 Operator</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('pimpinan@mojokertokota.go.id')">👔 Pimpinan</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('auditor@mojokertokota.go.id')">🔍 Auditor AI</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('petugas.dpu@mojokertokota.go.id')">🚧 Dinas DPU</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('petugas.dlh@mojokertokota.go.id')">🌱 Dinas DLH</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('petugas.satpol@mojokertokota.go.id')">🛡️ Dinas Satpol</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('petugas.bpbd@mojokertokota.go.id')">🚨 Dinas BPBD</button>
            <button type="button" class="demo-badge-btn" onclick="fillAccount('petugas.dishub@mojokertokota.go.id')">🚦 Dinas Dishub</button>
        </div>
        <div style="margin-top:6px;font-size:10px;color:#64748b;">• Password Semua Akun: <code>password123</code></div>
    </div>
</div>

<script>
    function fillAccount(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password123';
    }

    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>
</body>
</html>
