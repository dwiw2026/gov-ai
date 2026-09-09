<?php

namespace Database\Seeders;

use App\Models\ComplaintCategory;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ComplaintCategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'DPU' => [
                'Jalan berlubang',
                'Jalan rusak',
                'Aspal mengelupas',
                'Jalan tergenang',
                'Trotoar rusak',
                'Jembatan rusak',
                'Drainase tersumbat',
                'Drainase rusak',
                'Saluran air meluap',
                'Gorong-gorong rusak',
                'Bahaya akibat jalan rusak',
                'Fasilitas umum rusak',
            ],
            'DLH' => [
                'Sampah menumpuk',
                'TPS penuh',
                'Pembuangan sampah liar',
                'Sampah tidak diangkut',
                'Jadwal pengangkutan sampah',
                'Pembakaran sampah',
                'Pencemaran sungai',
                'Pencemaran udara',
                'Pencemaran tanah',
                'Limbah usaha',
                'Bau tidak sedap',
                'Pohon mengganggu lingkungan',
            ],
            'DINKES' => [
                'Pelayanan puskesmas',
                'Fasilitas puskesmas rusak',
                'Keluhan tenaga kesehatan',
                'Waktu tunggu pelayanan',
                'Program kesehatan masyarakat',
                'Sanitasi lingkungan',
                'Air bersih',
                'Kebersihan fasilitas kesehatan',
                'Posyandu',
                'Vaksinasi',
            ],
            'DISDIK' => [
                'Fasilitas sekolah rusak',
                'Ruang kelas rusak',
                'Toilet sekolah',
                'Sarana olahraga sekolah',
                'Sarana laboratorium',
                'Perpustakaan sekolah',
                'Pelayanan pendidikan',
                'Administrasi sekolah',
                'Penerimaan peserta didik',
                'Bantuan pendidikan',
            ],
            'DISHUB' => [
                'Lampu jalan mati (PJU)',
                'Lampu lalu lintas rusak (Traffic Light)',
                'Rambu lalu lintas rusak',
                'Marka jalan rusak',
                'Kemacetan',
                'Parkir liar',
                'Halte rusak',
                'Transportasi umum',
                'Pelanggaran lalu lintas',
                'Penerangan jalan',
                'Gangguan fasilitas transportasi',
            ],
            'DINSOS' => [
                'Bantuan sosial',
                'Data penerima bantuan',
                'Bantuan tidak diterima',
                'Permasalahan keluarga miskin',
                'Penyandang disabilitas',
                'Lansia terlantar',
                'Anak terlantar',
                'Orang terlantar',
                'Pelayanan sosial',
                'Kegiatan sosial',
            ],
            'SATPOL' => [
                'Gangguan ketertiban umum',
                'Pedagang menggunakan trotoar',
                'Bangunan tanpa izin',
                'Reklame mengganggu',
                'Aktivitas mengganggu ketertiban',
                'Kerumunan mengganggu jalan',
                'Gangguan ketenteraman',
                'Pelanggaran peraturan daerah',
                'Penggunaan fasilitas umum',
                'Pungutan liar area parkir',
            ],
            'BPBD' => [
                'Banjir',
                'Genangan air meluap',
                'Tanah longsor',
                'Pohon tumbang',
                'Angin kencang',
                'Kebakaran',
                'Bencana akibat hujan',
                'Banjir bandang',
                'Jalan tertutup akibat bencana',
                'Evakuasi warga',
                'Kondisi darurat',
            ],
            'ADM' => [
                'Kartu keluarga',
                'KTP elektronik',
                'Akta kelahiran',
                'Akta kematian',
                'Pindah domisili',
                'Administrasi kependudukan',
                'Data kependudukan',
                'Surat administrasi',
                'Pelayanan kelurahan',
                'Pelayanan kecamatan',
            ],
            'LAIN' => [
                'Pelayanan pemerintah',
                'Informasi layanan',
                'Permintaan informasi',
                'Keluhan fasilitas umum',
                'Keluhan pelayanan publik',
                'Saran masyarakat',
                'Apresiasi pelayanan',
                'Pengaduan belum terklasifikasi',
                'Lainnya',
            ],
        ];

        foreach ($data as $departmentCode => $categories) {
            $department = Department::where('code', $departmentCode)->first();
            if (! $department) {
                continue;
            }

            foreach ($categories as $index => $name) {
                $code = $departmentCode . '-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
                $priority = 'medium';
                if (in_array($name, ['Kebakaran', 'Banjir bandang', 'Kondisi darurat', 'Lampu jalan mati (PJU)', 'Jalan berlubang'])) {
                    $priority = 'high';
                }

                ComplaintCategory::updateOrCreate(
                    ['code' => $code],
                    [
                        'department_id' => $department->id,
                        'name' => $name,
                        'slug' => Str::slug($departmentCode . '-' . $name),
                        'description' => 'Kategori pengaduan ' . $name,
                        'default_priority' => $priority,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
