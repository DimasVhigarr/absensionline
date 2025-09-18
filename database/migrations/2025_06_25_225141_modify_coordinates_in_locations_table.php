<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            // 1. Tambah kolom baru 'coordinates' setelah kolom 'address'
            $table->string('coordinates')->after('address')->nullable();

            // 2. Hapus kolom lama
            $table->dropColumn(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            // Jika ingin rollback, buat kembali kolom lama
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 11, 7);

            // Hapus kolom 'coordinates'
            $table->dropColumn('coordinates');
        });
    }
};
