<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kalender_sekolah', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->enum('jenis', ['hari_sekolah', 'libur']);
            $table->string('keterangan', 150)->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kalender_sekolah');
    }
};
