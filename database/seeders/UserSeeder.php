<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $dpu = Department::where('code', 'DPU')->first();
        $dlh = Department::where('code', 'DLH')->first();
        $satpol = Department::where('code', 'SATPOL')->first();
        $bpbd = Department::where('code', 'BPBD')->first();
        $dishub = Department::where('code', 'DISHUB')->first();

        $dummyAccounts = [
            // 1. Super Admin Pemkot
            [
                'email' => 'superadmin@mojokertokota.go.id',
                'name' => 'Raka Pratama (Super Admin)',
                'role' => 'superadmin',
                'department_id' => null,
                'phone' => '081234567890',
                'telegram_chat_id' => '148226581',
            ],
            // 2. Admin Kota / Regional
            [
                'email' => 'admin.kota@mojokertokota.go.id',
                'name' => 'Siti Aminah (Admin Kota)',
                'role' => 'admin',
                'department_id' => null,
                'phone' => '082198765432',
                'telegram_chat_id' => '148226581',
            ],
            // 3. Operator Layanan Pengaduan
            [
                'email' => 'operator@mojokertokota.go.id',
                'name' => 'Budi Santoso (Operator Pengaduan)',
                'role' => 'operator',
                'department_id' => null,
                'phone' => '083812345678',
                'telegram_chat_id' => '148226581',
            ],
            // 4. Pimpinan / Kepala Dinas (Eksekutif)
            [
                'email' => 'pimpinan@mojokertokota.go.id',
                'name' => 'Drs. H. Ahmad Wijaya, M.Si (Kadis/Pimpinan)',
                'role' => 'pimpinan',
                'department_id' => null,
                'phone' => '085212345678',
                'telegram_chat_id' => '148226581',
            ],
            // 5. Auditor Safety AI & Transparansi
            [
                'email' => 'auditor@mojokertokota.go.id',
                'name' => 'Dr. Hendra Setyawan (Auditor AI Safety)',
                'role' => 'auditor',
                'department_id' => null,
                'phone' => '087712345678',
                'telegram_chat_id' => '148226581',
            ],
            // 6. Admin / Petugas Dinas DPU
            [
                'email' => 'petugas.dpu@mojokertokota.go.id',
                'name' => 'Ir. Bambang Triyono (Petugas DPU)',
                'role' => 'dinas',
                'department_id' => $dpu?->id,
                'phone' => '081299887766',
                'telegram_chat_id' => $dpu?->telegram_chat_id,
            ],
            // 7. Admin / Petugas Dinas DLH
            [
                'email' => 'petugas.dlh@mojokertokota.go.id',
                'name' => 'Dewi Lestari, S.T. (Petugas DLH)',
                'role' => 'dinas',
                'department_id' => $dlh?->id,
                'phone' => '081388776655',
                'telegram_chat_id' => $dlh?->telegram_chat_id,
            ],
            // 8. Admin / Petugas Satpol PP
            [
                'email' => 'petugas.satpol@mojokertokota.go.id',
                'name' => 'Komandan Agus (Petugas Satpol PP)',
                'role' => 'dinas',
                'department_id' => $satpol?->id,
                'phone' => '081477665544',
                'telegram_chat_id' => $satpol?->telegram_chat_id,
            ],
            // 9. Admin / Petugas BPBD
            [
                'email' => 'petugas.bpbd@mojokertokota.go.id',
                'name' => 'Rahmat Hidayat (Tim Reaksi Cepat BPBD)',
                'role' => 'dinas',
                'department_id' => $bpbd?->id,
                'phone' => '081566554433',
                'telegram_chat_id' => $bpbd?->telegram_chat_id,
            ],
            // 10. Admin / Petugas Dishub
            [
                'email' => 'petugas.dishub@mojokertokota.go.id',
                'name' => 'Farhan Ardiansyah (Petugas Dishub)',
                'role' => 'dinas',
                'department_id' => $dishub?->id,
                'phone' => '081655443322',
                'telegram_chat_id' => $dishub?->telegram_chat_id,
            ],
        ];

        foreach ($dummyAccounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'password' => Hash::make('password123'),
                    'role' => $acc['role'],
                    'department_id' => $acc['department_id'],
                    'phone' => $acc['phone'],
                    'telegram_chat_id' => $acc['telegram_chat_id'],
                    'is_active' => true,
                ]
            );
        }
    }
}
