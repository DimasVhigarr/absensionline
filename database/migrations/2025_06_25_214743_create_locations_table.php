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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama lokasi, contoh: "Kantor Pusat DLH"
            $table->text('address')->nullable(); // Alamat lengkap (opsional)
            $table->decimal('latitude', 10, 7); // Latitude dengan presisi tinggi
            $table->decimal('longitude', 10, 7); // Longitude dengan presisi tinggi
            $table->integer('radius')->default(20); // Radius dalam meter
            $table->boolean('is_active')->default(true); // Untuk menonaktifkan lokasi tanpa menghapusnya
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
