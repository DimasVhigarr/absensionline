<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Shift;
use Illuminate\Support\Facades\DB;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel shift terlebih dahulu untuk hasil yang bersih
        DB::table('shifts')->truncate();

        // --- Pola Shift Umum ---
        $shiftKantor = [
            'name' => 'Jam Kantor',
            'start_time' => '07:30:00',
            'end_time' => '15:30:00',
            'is_overnight' => false,
        ];

        $shiftOperasional = [
            [
                'name' => 'Pagi',
                'start_time' => '06:00:00',
                'end_time' => '14:00:00',
                'is_overnight' => false,
            ],
            [
                'name' => 'Siang',
                'start_time' => '14:00:00',
                'end_time' => '22:00:00',
                'is_overnight' => false,
            ],
            [
                'name' => 'Malam',
                'start_time' => '22:00:00',
                'end_time' => '06:00:00',
                'is_overnight' => true,
            ],
        ];

        // --- Cari Lokasi & Tugaskan Shift ---

        // 1. Lokasi dengan Jam Kantor
        $lokasiKantorNames = [
            'Dinas Lingkungan Hidup Kabupaten Bantul (Pusat)',
            'UPTD Laboratorium Lingkungan Dinas Lingkungan Hidup Kabupaten Bantul',
        ];

        foreach ($lokasiKantorNames as $name) {
            $location = Location::where('name', $name)->first();
            if ($location) {
                $location->shifts()->create($shiftKantor);
            }
        }

        // 2. Lokasi dengan Shift Operasional (Pagi, Siang, Malam)
        $lokasiOperasionalNames = [
            'TPST 3R DINGKIKAN',
            'TPST Modalan',
            'Tamanan',
            'Tirtonirmolo',
            'UPT KPP Dinas Lingkungan Hidup Kabupaten Bantul',
            'Dinas Lingkungan Hidup Kabupaten Bantul (Pusat)',
            'UPTD Laboratorium Lingkungan Dinas Lingkungan Hidup Kabupaten Bantul',
        ];

        foreach ($lokasiOperasionalNames as $name) {
            $location = Location::where('name', $name)->first();
            if ($location) {
                $location->shifts()->createMany($shiftOperasional);
            }
        }
    }
}
