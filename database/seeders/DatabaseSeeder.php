<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Nonaktifkan pengecekan foreign key
        Schema::disableForeignKeyConstraints();

        // 2. Panggil semua seeder Anda
        $this->call([
            LocationSeeder::class,
            ShiftSeeder::class,
            UserSeeder::class,
        ]);

        // 3. Aktifkan kembali pengecekan foreign key
        Schema::enableForeignKeyConstraints();
    }
}
