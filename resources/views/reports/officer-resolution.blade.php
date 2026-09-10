<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penyelesaian Petugas - {{ $report->ticket_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen pb-12">

    <!-- Top Navigation Header -->
    <header class="bg-slate-800/90 backdrop-blur border-b border-slate-700/80 sticky top-0 z-50">
        <div class="max-w-2xl mx-auto px-4 py-3.5 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="bg-gradient-to-tr from-emerald-600 to-teal-400 p-2 rounded-xl text-white shadow-lg shadow-emerald-900/30">
                    <i class="fa-solid fa-clipboard-check text-xl"></i>
                </div>
                <div>
                    <h1 class="font-bold text-slate-100 text-base leading-tight">Laporan Hasil Penanganan</h1>
                    <p class="text-xs text-slate-400">Penyelesaian Aduan Petugas Lapangan</p>
                </div>
            </div>
            <a href="{{ route('reports.track', $report->ticket_number) }}" class="text-xs text-emerald-400 hover:text-emerald-300 bg-emerald-950/60 border border-emerald-800/50 px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition">
                <i class="fa-solid fa-eye"></i>
                <span>Lacak</span>
            </a>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-4 mt-5 space-y-5">

        <!-- Success Alert -->
        @if(session('success'))
            <div class="bg-emerald-900/40 border border-emerald-500/50 rounded-2xl p-4 flex items-start gap-3 text-emerald-200 shadow-lg animate-pulse">
                <i class="fa-solid fa-circle-check text-emerald-400 text-xl mt-0.5"></i>
                <div class="flex-1">
                    <h4 class="font-bold text-emerald-300 text-sm">Berhasil Disimpan</h4>
                    <p class="text-xs mt-0.5 text-emerald-200/90">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Error Alert -->
        @if($errors->any())
            <div class="bg-rose-900/40 border border-rose-500/50 rounded-2xl p-4 flex items-start gap-3 text-rose-200 shadow-lg">
                <i class="fa-solid fa-triangle-exclamation text-rose-400 text-xl mt-0.5"></i>
                <div class="flex-1 text-xs">
                    <h4 class="font-bold text-rose-300 mb-1">Periksa Inputan Anda:</h4>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Summary Card Aduan -->
        <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-4 space-y-3">
            <div class="flex items-center justify-between border-b border-slate-700/50 pb-2.5">
                <span class="text-xs font-mono font-bold text-emerald-400 bg-emerald-950/80 border border-emerald-800/60 px-2.5 py-1 rounded-md">
                    {{ $report->ticket_number }}
                </span>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full border
                    @if($report->status === 'resolved') bg-emerald-950/80 text-emerald-300 border-emerald-800
                    @elseif($report->status === 'in_progress') bg-amber-950/80 text-amber-300 border-amber-800
                    @else bg-blue-950/80 text-blue-300 border-blue-800 @endif">
                    <i class="fa-solid fa-circle text-[8px] mr-1.5"></i>
                    {{ strtoupper($report->status) }}
                </span>
            </div>

            <div class="space-y-1.5 text-xs">
                <div class="flex items-center text-slate-300 gap-2">
                    <i class="fa-solid fa-building-user text-slate-400 w-4 text-center"></i>
                    <span class="text-slate-400">Dinas Tujuan:</span>
                    <strong class="text-slate-200">{{ $report->department->name ?? 'Instansi Terkait' }}</strong>
                </div>
                <div class="flex items-center text-slate-300 gap-2">
                    <i class="fa-solid fa-folder-open text-slate-400 w-4 text-center"></i>
                    <span class="text-slate-400">Kategori:</span>
                    <strong class="text-slate-200">{{ $report->category->name ?? 'Pengaduan Umum' }}</strong>
                </div>
                <div class="flex items-center text-slate-300 gap-2">
                    <i class="fa-solid fa-location-dot text-slate-400 w-4 text-center"></i>
                    <span class="text-slate-400">Lokasi:</span>
                    <strong class="text-slate-200">{{ $report->location ?? 'Kota Mojokerto' }}</strong>
                </div>
            </div>

            <div class="bg-slate-900/60 rounded-xl p-3 border border-slate-700/40 text-xs text-slate-300 leading-relaxed">
                <div class="font-semibold text-slate-400 mb-1"><i class="fa-solid fa-quote-left mr-1"></i> Deskripsi Pengaduan:</div>
                <p class="italic text-slate-200">"{{ $report->ai_summary ?? $report->description }}"</p>
            </div>
        </div>

        <!-- Existing Resolution Display if already resolved -->
        @if($report->status === 'resolved' && ($report->resolution_note || $report->resolution_image))
            <div class="bg-emerald-950/30 border border-emerald-700/50 rounded-2xl p-4 space-y-3">
                <h3 class="font-bold text-sm text-emerald-300 flex items-center gap-2">
                    <i class="fa-solid fa-check-double text-emerald-400"></i>
                    <span>Hasil Penanganan yang Sudah Tersimpan</span>
                </h3>
                @if($report->resolution_image)
                    <div class="rounded-xl overflow-hidden border border-emerald-800/60">
                        <img src="{{ asset($report->resolution_image) }}" alt="Foto Bukti Penanganan" class="w-full h-48 object-cover">
                    </div>
                @endif
                @if($report->resolution_note)
                    <p class="text-xs text-emerald-100/90 leading-relaxed bg-emerald-900/20 p-3 rounded-xl border border-emerald-800/40">
                        {{ $report->resolution_note }}
                    </p>
                @endif
                <p class="text-[10px] text-emerald-400/70 text-right">
                    Diselesaikan pada: {{ $report->resolved_at ? $report->resolved_at->format('d M Y, H:i') . ' WIB' : '-' }}
                </p>
            </div>
        @endif

        <!-- Form Update / Input Penyelesaian -->
        <form action="{{ route('reports.submit-resolution', $report->ticket_number) }}" method="POST" enctype="multipart/form-data" class="bg-slate-800/80 border border-slate-700/80 rounded-2xl p-5 space-y-4 shadow-xl">
            @csrf

            <h2 class="font-bold text-slate-100 text-sm flex items-center gap-2 border-b border-slate-700/60 pb-3">
                <i class="fa-solid fa-pen-to-square text-emerald-400"></i>
                <span>{{ $report->status === 'resolved' ? 'Perbarui Bukti Penanganan' : 'Isi Bukti Penanganan & Selesaikan' }}</span>
            </h2>

            <!-- File / Camera Upload -->
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                    <i class="fa-solid fa-camera text-emerald-400 mr-1"></i> Foto Bukti Hasil Penanganan (Opsional / Disarankan)
                </label>
                <div class="mt-1 flex flex-col items-center justify-center border-2 border-dashed border-slate-600 hover:border-emerald-500 rounded-xl p-4 text-center cursor-pointer transition bg-slate-900/50 hover:bg-slate-900/80" onclick="document.getElementById('resolution_image').click()">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-emerald-400 mb-2"></i>
                    <p class="text-xs font-medium text-slate-200">Klik untuk mengambil foto atau pilih gambar</p>
                    <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maksimal 10MB)</p>
                    <input type="file" id="resolution_image" name="resolution_image" accept="image/*" capture="environment" class="hidden" onchange="previewImage(this)">
                </div>

                <!-- Live Image Preview -->
                <div id="image_preview_container" class="mt-3 hidden">
                    <p class="text-[11px] font-medium text-slate-300 mb-1">Pratinjau Foto Bukti Baru:</p>
                    <div class="relative rounded-xl overflow-hidden border border-emerald-500/50 max-h-56">
                        <img id="image_preview" src="#" alt="Preview" class="w-full h-48 object-cover">
                    </div>
                </div>
            </div>

            <!-- Description Note -->
            <div>
                <label for="resolution_note" class="block text-xs font-semibold text-slate-300 mb-1.5">
                    <i class="fa-solid fa-file-lines text-emerald-400 mr-1"></i> Catatan Deskripsi Penanganan <span class="text-rose-400">*</span>
                </label>
                <textarea id="resolution_note" name="resolution_note" rows="4" required
                    placeholder="Tuliskan tindakan penanganan yang telah dilakukan oleh petugas di lapangan..."
                    class="w-full bg-slate-900/90 border border-slate-700 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 rounded-xl p-3 text-xs text-slate-100 placeholder-slate-500 outline-none leading-relaxed transition">{{ old('resolution_note', $report->resolution_note) }}</textarea>
                <p class="text-[10px] text-slate-400 mt-1">Minimal 5 karakter. Catatan ini dapat dilihat oleh warga pada halaman lacak aduan.</p>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-teal-500 hover:from-emerald-500 hover:to-teal-400 text-white font-bold text-xs py-3.5 px-4 rounded-xl shadow-lg shadow-emerald-900/40 flex items-center justify-center gap-2 transition active:scale-[0.99]">
                <i class="fa-solid fa-circle-check text-base"></i>
                <span>Simpan & Tandai Aduan SELESAI</span>
            </button>
        </form>

        <div class="text-center pt-2">
            <a href="{{ route('reports.track', $report->ticket_number) }}" class="text-xs text-slate-400 hover:text-slate-200 transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Halaman Lacak Aduan Warga
            </a>
        </div>

    </main>

    <script>
        function previewImage(input) {
            const container = document.getElementById('image_preview_container');
            const preview = document.getElementById('image_preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
