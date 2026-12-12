<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('absensi:buat-admin', function () {
    $this->info('Membuat akun administrator Sistem Informasi Absensi Kelas.');
    $nama = trim((string) $this->ask('Nama admin'));
    $username = trim((string) $this->ask('Username admin'));

    if ($nama === '' || $username === '') {
        $this->error('Nama dan username wajib diisi.');
        return 1;
    }

    if (\App\Models\User::where('username', $username)->exists()) {
        $this->error('Username tersebut sudah digunakan.');
        return 1;
    }

    $password = (string) $this->secret('Password (minimal 8 karakter)');
    $konfirmasi = (string) $this->secret('Ulangi password');
    if (strlen($password) < 8 || $password !== $konfirmasi) {
        $this->error('Password minimal 8 karakter dan kedua password harus sama.');
        return 1;
    }

    \App\Models\User::create([
        'name' => $nama,
        'username' => $username,
        'password' => \Illuminate\Support\Facades\Hash::make($password),
        'role' => 'admin',
        'wajib_ganti_password' => false,
    ]);

    $this->info('Akun admin berhasil dibuat. Silakan login menggunakan username dan password tadi.');
    return 0;
})->purpose('Membuat akun administrator secara aman melalui terminal');
