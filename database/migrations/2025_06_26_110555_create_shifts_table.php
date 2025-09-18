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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();

            // Kolom ini akan menghubungkan shift ke lokasi
            $table->foreignId('location_id')->constrained()->onDelete('cascade');

            $table->string('name'); // Contoh: "Pagi", "Siang", "Jam Kantor"
            $table->time('start_time'); // Jam mulai
            $table->time('end_time');   // Jam selesai

            // Kolom penting untuk shift yang melewati tengah malam (contoh: 22:00 - 06:00)
            $table->boolean('is_overnight')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
