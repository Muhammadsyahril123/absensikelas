<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('riwayat_koreksi_absensi')) return;

        Schema::create('riwayat_koreksi_absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('absensi_id')->constrained('absensi')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('diperbaiki_oleh')->constrained('users');
            $table->date('tanggal');
            $table->string('status_sebelum', 20)->nullable();
            $table->string('status_sesudah', 20);
            $table->time('waktu_sebelum')->nullable();
            $table->time('waktu_sesudah')->nullable();
            $table->text('alasan');
            $table->timestamps();
            $table->index(['siswa_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_koreksi_absensi');
    }
};
