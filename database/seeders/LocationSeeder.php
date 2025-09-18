<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mengosongkan tabel lokasi terlebih dahulu untuk memastikan data bersih
        // dan menghindari duplikasi saat menjalankan seeder berulang kali.
        DB::table('locations')->truncate();

        // Data lokasi baru
        $locations = [
            [
                'name' => 'Dinas Lingkungan Hidup Kabupaten Bantul (Pusat)',
                'address' => 'Jl. Lingkar Timur Manding, Trirenggo, Kec. Bantul, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55714',
                'coordinates' => '-7.9050575655872635,110.34756717116426',
                'radius' => 100, // Radius 100 meter untuk kantor pusat
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TPST 3R DINGKIKAN',
                'address' => 'Jl. Argodadi, Dingkikan, Argodadi, Kec. Sedayu, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55752',
                'coordinates' => '-7.830582575842473,110.2379288424958',
                'radius' => 100, // Radius 100 meter untuk kantor pusat
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TPST Modalan',
                'address' => 'Modalan, Banguntapan, Kec. Banguntapan, Kabupaten Bantul, Daerah Istimewa Yogyakarta',
                'coordinates' => '-7.821371696817024,110.41128167116428',
                'radius' => 100, // Radius 100 meter untuk kantor pusat
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tamanan',
                'address' => '598G+69F Tamanan, Kabupaten Bantul, Daerah Istimewa Yogyakarta',
                'coordinates' => '-7.8344387074856625,110.37592489319837',
                'radius' => 100, // Radius 100 meter untuk kantor pusat
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tirtonirmolo',
                'address' => '5952+H27 Tirtonirmolo, Kabupaten Bantul, Daerah Istimewa Yogyakarta',
                'coordinates' => '-7.840989343271962,110.350056',
                'radius' => 100, // Radius 100 meter untuk kantor pusat
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UPTD Laboratorium Lingkungan Dinas Lingkungan Hidup Kabupaten Bantul',
                'address' => 'Jl. Dr. Wahidin Sudiro Husodo No.1, Area Sawah, Trirenggo, Kec. Bantul, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55714',
                'coordinates' => '-7.894664223601747,110.34598994312124',
                'radius' => 100, // Radius 100 meter untuk kantor pusat
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UPT KPP Dinas Lingkungan Hidup Kabupaten Bantul',
                'address' => 'Jl. Bantul Km. 6,5, Kweni, Panggungharjo, Kec. Sewon, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55188',
                'coordinates' => '-7.889737645416981,110.31737322698567',
                'radius' => 100, // Radius 50 meter untuk kantor UPT
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Memasukkan data ke dalam tabel 'locations'
        Location::insert($locations);
    }
}
