# Penambahan role Admin

Patch ini menambahkan role `admin` tanpa menghapus role dan data lama.

## Perubahan
- Role baru `admin`.
- Dashboard admin.
- Admin dapat menambah/memperbarui data guru.
- Admin dapat menambah/memperbarui data kelas.
- Admin dapat menetapkan guru sebagai wali kelas atau pengajar.
- Pengaturan absensi dan kalender sekolah dipindahkan dari guru piket ke admin.
- Guru piket tetap menangani pemeriksaan izin/sakit/keterlambatan, dispensasi, dan tindak lanjut catatan.
- Akun admin dibuat secara interaktif melalui `php artisan absensi:buat-admin`; tidak ada password bawaan.

## Perintah setelah file ditimpa
```bash
php artisan migrate
php artisan optimize:clear
php artisan absensi:buat-admin
```

Jangan jalankan `migrate:fresh` karena akan menghapus seluruh data database.
