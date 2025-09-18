<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Shift;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel user terlebih dahulu (opsional, tapi disarankan)
        // Pastikan foreign key check dinonaktifkan di DatabaseSeeder.php
        DB::table('users')->truncate();

        // 1. Buat Pengguna Admin
        $admin = User::create([
            'name' => 'Sugeng Admin Aplikasi',
            'nik' => '1974019970551601',
            'email' => 'admin@absensi.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'jabatan' => 'Administrator Sistem',
            'email_verified_at' => now(),
        ]);

        // 2. Buat Karyawan Contoh Satu
        $karyawan1 = User::create([
            'name' => 'Karyawan Contoh Satu',
            'nik' => '4727382746121997',
            'email' => 'karyawan1@absensi.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_EMPLOYEE,
            'jabatan' => 'Staf IT',
            'email_verified_at' => now(),
        ]);

        // 3. Buat Karyawan Contoh Dua
        $karyawan2 = User::create([
            'name' => 'Karyawan Contoh Dua',
            'nik' => '8362917392019980',
            'email' => 'karyawan2@absensi.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_EMPLOYEE,
            'jabatan' => 'Staf Administrasi',
            'email_verified_at' => now(),
        ]);

        // --- Logika Penugasan Shift ---
        // Ambil data shift yang sudah dibuat oleh ShiftSeeder
        $shiftJamKantor = Shift::where('name', 'Jam Kantor')->first();
        $shiftPagi = Shift::where('name', 'Pagi')->first();
        $shiftSiang = Shift::where('name', 'Siang')->first();

        // Tugaskan shift ke masing-masing user
        if ($admin && $shiftJamKantor) {
            $admin->shifts()->attach($shiftJamKantor->id);
        }

        if ($karyawan1 && $shiftPagi) {
            $karyawan1->shifts()->attach($shiftPagi->id);
        }

        if ($karyawan2 && $shiftSiang) {
            $karyawan2->shifts()->attach($shiftSiang->id);
        }
    }
}
