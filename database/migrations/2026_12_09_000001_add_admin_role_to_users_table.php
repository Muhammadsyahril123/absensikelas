<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','siswa','guru','guru_piket') NOT NULL");
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('siswa')->change();
        });
    }

    public function down(): void
    {
        if (DB::table('users')->where('role', 'admin')->exists()) {
            throw new RuntimeException('Tidak bisa rollback: masih ada akun admin. Hapus/pindahkan akun admin terlebih dahulu.');
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('siswa','guru','guru_piket') NOT NULL");
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('siswa')->change();
        });
    }
};
