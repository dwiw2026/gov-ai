@extends('layouts.app')

@section('title', 'CivicAI - Kategori Aduan per Dinas')
@section('breadcrumb', 'Kategori Aduan')

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow"><span class="live-dot"></span> CLASSIFICATION KNOWLEDGE BASE</div>
        <h1>Submenu Kategori Aduan per Dinas</h1>
        <p>Pengetahuan dasar (Knowledge Base) klasifikasi aduan yang dipahami Hermes AI.</p>
    </div>
    <div>
        <a href="{{ route('departments.index') }}" class="outline-button">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke Menu Dinas
        </a>
    </div>
</div>

<section class="panel">
    <div class="panel-header" style="margin-bottom:18px;">
        <div>
            <h2>Daftar Subkategori Aduan (Total: {{ $categories->total() }})</h2>
            <p>Digunakan oleh Hermes AI untuk memetakan intent aduan ke instansi secara deterministik</p>
        </div>

        <form action="{{ route('categories.index') }}" method="GET" style="display:flex;gap:8px;">
            <select name="department_id" onchange="this.form.submit()" class="outline-button" style="padding:6px 10px;">
                <option value="">Semua Dinas</option>
                @foreach($departments as $d)
                    <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->code }} - {{ $d->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>KODE KATEGORI</th>
                    <th>NAMA KATEGORI ADUAN</th>
                    <th>INSTANSI PEMBINA</th>
                    <th>DEFAULT PRIORITY</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                    <tr>
                        <td style="font-family:monospace;font-weight:700;color:#175cd3;">{{ $cat->code }}</td>
                        <td><b>{{ $cat->name }}</b></td>
                        <td>
                            <span class="badge diproses">{{ $cat->department?->code }} - {{ $cat->department?->name }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $cat->default_priority }}">{{ strtoupper($cat->default_priority) }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $cat->is_active ? 'selesai' : 'menunggu' }}">
                                {{ $cat->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $categories->links() }}
    </div>
</section>
@endsection
