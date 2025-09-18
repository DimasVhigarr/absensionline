<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Kolom untuk status: pending, approved, rejected
            $table->string('approval_status')->default('approved')->after('notes');
            // Kolom untuk keterangan tambahan dari admin (opsional)
            $table->text('rejection_reason')->nullable()->after('approval_status');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('approval_status');
            $table->dropColumn('rejection_reason');
        });
    }
};
