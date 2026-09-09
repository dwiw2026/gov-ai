<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'code' => 'DPU',
                'name' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'description' => 'Penanganan infrastruktur jalan, jembatan, drainase dan fasilitas umum.',
                'telegram_chat_id' => '-1001234567890',
            ],
            [
                'code' => 'DLH',
                'name' => 'Dinas Lingkungan Hidup',
                'description' => 'Penanganan sampah, lingkungan, pencemaran dan ruang terbuka hijau.',
                'telegram_chat_id' => '-1001234567891',
            ],
            [
                'code' => 'DINKES',
                'name' => 'Dinas Kesehatan',
                'description' => 'Pelayanan dan permasalahan kesehatan masyarakat serta fasilitas kesehatan.',
                'telegram_chat_id' => '-1001234567892',
            ],
            [
                'code' => 'DISDIK',
                'name' => 'Dinas Pendidikan dan Kebudayaan',
                'description' => 'Permasalahan pendidikan, sekolah, dan sarana prasarana pendidikan.',
                'telegram_chat_id' => '-1001234567893',
            ],
            [
                'code' => 'DISHUB',
                'name' => 'Dinas Perhubungan',
                'description' => 'Transportasi, penerangan jalan umum (PJU), lalu lintas, dan parkir.',
                'telegram_chat_id' => '-1001234567894',
            ],
            [
                'code' => 'DINSOS',
                'name' => 'Dinas Sosial',
                'description' => 'Pelayanan sosial, perlindungan anak, dan bantuan masyarakat miskin.',
                'telegram_chat_id' => '-1001234567895',
            ],
            [
                'code' => 'SATPOL',
                'name' => 'Satuan Polisi Pamong Praja',
                'description' => 'Ketertiban umum, penegakan peraturan daerah, dan ketenteraman warga.',
                'telegram_chat_id' => '-1001234567896',
            ],
            [
                'code' => 'BPBD',
                'name' => 'Badan Penanggulangan Bencana Daerah',
                'description' => 'Penanganan bencana alam, banjir, pohon tumbang, dan kondisi darurat.',
                'telegram_chat_id' => '-1001234567897',
            ],
            [
                'code' => 'ADM',
                'name' => 'Dinas Kependudukan dan Pencatatan Sipil',
                'description' => 'Administrasi kependudukan (KTP, KK, Akta) dan pelayanan publik.',
                'telegram_chat_id' => '-1001234567898',
            ],
            [
                'code' => 'LAIN',
                'name' => 'Instansi / Sekretariat Daerah Lainnya',
                'description' => 'Pengaduan umum yang belum masuk kategori instansi tertentu.',
                'telegram_chat_id' => '-1001234567899',
            ],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(
                ['code' => $dept['code']],
                $dept
            );
        }
    }
}
