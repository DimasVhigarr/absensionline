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
        Schema::table('users', function (Blueprint $table) {
            // Mengganti nama kolom dari 'nip' menjadi 'nik'
            $table->renameColumn('nip', 'nik');
        });

        // Mengubah panjang kolom NIK jika perlu (opsional, jika sebelumnya tidak 16)
        Schema::table('users', function (Blueprint $table) {
             $table->string('nik', 16)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Mengubah panjang kembali jika perlu sebelum rename
            $table->string('nik', 255)->change();
        });
        Schema::table('users', function (Blueprint $table) {
            // Mengembalikan nama kolom dari 'nik' ke 'nip' jika di-rollback
            $table->renameColumn('nik', 'nip');
        });
    }
};
