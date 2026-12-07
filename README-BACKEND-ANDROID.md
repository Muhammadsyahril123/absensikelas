# Absensi Kelas — panduan backend Android

Proyek ini menggunakan Laravel 13, PHP, dan MySQL. Tampilan memakai Blade, CSS biasa, dan JavaScript biasa dari folder `public`. Tailwind CSS, Bootstrap, React, Vite, dan proses Node.js tidak dipakai.

## Instalasi setelah ZIP diekstrak

1. Ekstrak ZIP ke folder proyek baru.
2. Pastikan folder proyek berisi `artisan`, `app`, `bootstrap`, `config`, `database`, `public`, `resources`, dan `routes`.
3. Jika folder `vendor` belum ada, jalankan `composer install` dari folder proyek. Composer harus sudah terpasang di Termux.
4. Salin file `.env` dari proyek lama jika ingin mempertahankan konfigurasi dan APP_KEY. Jika belum ada, buat dari contoh:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Buka `.env` dan isi koneksi MySQL sesuai konfigurasi server MySQL Android:

   ```env
   APP_TIMEZONE=Asia/Jakarta
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_absensi_sekolah
   DB_USERNAME=root
   DB_PASSWORD=
   CACHE_STORE=file
   ```

   Isi `DB_PASSWORD` sesuai password MySQL. Jangan membagikan file `.env`.

6. Bersihkan cache konfigurasi:

   ```bash
   php artisan optimize:clear
   ```

7. Periksa status migrasi:

   ```bash
   php artisan migrate:status
   ```

   Paket perbaikan ini tidak menambah atau menghapus tabel, sehingga tidak perlu menjalankan `migrate:fresh`.

8. Jalankan server Laravel:

   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

9. Buka browser Android ke `http://127.0.0.1:8000`.

## Penting

- Jangan menjalankan `npm install`, `npm run dev`, atau `npm run build`.
- Jangan menjalankan `php artisan migrate:fresh`; perintah itu menghapus seluruh tabel.
- Jangan hapus folder inti Laravel.
- ZIP tidak menyertakan `.env` atau `vendor`. `.env` berisi rahasia koneksi dan `vendor` dibuat oleh Composer.
- Pastikan MySQL server aktif sebelum menjalankan aplikasi.
- Atur koordinat sekolah, radius, dan jam absensi dari menu Pengaturan Sekolah. Koordinat awal di seeder hanyalah nilai bawaan dan perlu diverifikasi.

## Aturan absensi yang diterapkan

- Absensi dibuka tepat pada `jam_masuk` (bawaan 06:30).
- Sampai dengan `batas_toleransi` (bawaan 06:40) berstatus Hadir.
- Setelah batas toleransi berstatus Terlambat.
- Jika waktu absensi sama dengan atau melewati `batas_wajib_alasan` (bawaan 08:00), siswa wajib mengirim alasan keterlambatan.
- Setelah `jam_tutup_absen` (bawaan 10:00), absensi ditutup.
- Siswa tanpa absensi dan tanpa pengajuan Sakit/Izin yang disetujui baru dihitung Alpa setelah jam tutup. Untuk tanggal lampau, status dihitung Alpa kecuali ada absensi atau pengajuan yang disetujui.
- Jika absensi GPS tercatat, status hadir/terlambat menjadi status utama walaupun ada pengajuan izin pada tanggal yang sama.
