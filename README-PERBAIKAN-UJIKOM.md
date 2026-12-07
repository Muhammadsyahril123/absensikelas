# Catatan Perbaikan Ujikom

Paket ini merupakan pembaruan project Laravel yang sudah ada. Paket tidak menyertakan `.env`, `vendor`, `storage`, atau `node_modules` agar konfigurasi, dependensi, dan file unggahan lokal tidak tertimpa.

## Perubahan di paket ini

1. Login memiliki tombol mata untuk menampilkan/menyembunyikan password tanpa library tambahan.
2. Zona waktu aplikasi diseragamkan ke `Asia/Jakarta`.
3. Absensi baru dibuka tepat pada jam masuk yang diatur sekolah.
4. Import siswa dibatasi untuk wali kelas yang berwenang, mendeteksi NIS duplikat di CSV, dan tidak membocorkan pesan exception database.
5. Password awal import dan reset sekarang dibuat acak per siswa. Password sementara ditampilkan sekali setelah proses, wajib diganti saat login, dan harus disampaikan secara pribadi. Jangan sebarkan hasilnya di grup umum.
6. Catatan ketidakhadiran dibatasi berdasarkan kelas yang terhubung dengan guru, termasuk validasi endpoint AJAX dan penyimpanan.
7. Export CSV melindungi NIS/nama dari formula injection.
8. Kalender sekolah ditambahkan. Guru piket dapat menandai tanggal sebagai `Hari Sekolah` atau `Libur`, beserta keterangan. Tanggal yang belum ditandai tidak otomatis dihitung Alpa; tanggal libur tidak dihitung Alpa. Hari ini yang belum ditandai juga tidak akan memunculkan Alpa di pemeriksaan.
9. Pengajuan alasan keterlambatan sekarang memiliki pemeriksaan aktif oleh guru piket (setujui/tolak), dan menyimpan pemeriksa serta waktu pemeriksaan.
10. Pengambilan GPS menggunakan mode akurasi tinggi dan menolak hasil dengan akurasi yang dilaporkan browser lebih buruk dari 100 meter.

## Cara memasang

1. Backup folder project dan export database terlebih dahulu.
2. Ekstrak seluruh isi ZIP langsung ke root project Laravel yang sedang dipakai, lalu pilih Replace/Timpa.
3. Jangan menghapus atau mengganti `.env`, `vendor`, `storage`, atau `node_modules`.
4. Jalankan `php artisan migrate` untuk membuat tabel `kalender_sekolah`.
5. Jalankan `php artisan optimize:clear`.
6. Jalankan `php artisan test`.

Jangan menjalankan `php artisan migrate:fresh` karena perintah itu menghapus seluruh tabel dan data.

## Pengaturan kalender

Masuk sebagai Guru Piket → Kalender Sekolah. Tandai tanggal yang memang hari belajar sebagai `Hari Sekolah`, dan tanggal libur sebagai `Libur`. Sistem sengaja tidak menebak bahwa Sabtu/Minggu libur atau sekolah, karena jadwal hari efektif harus mengikuti kebijakan sekolah. Jika tanggal belum diatur, rekap tidak akan mengarang status Alpa.

## Batasan dan pemeriksaan yang masih harus dilakukan di perangkat sekolah

- Akurasi GPS adalah nilai yang dilaporkan browser/perangkat, bukan bukti anti-spoofing. Lokasi browser masih mungkin dimanipulasi; pemeriksaan radius dan akurasi hanya lapisan validasi tambahan.
- Password sementara yang muncul sekali harus disalin dan diberikan secara privat. Jika halaman ditutup sebelum dicatat, lakukan reset ulang.
- Tabel kalender baru membutuhkan migrasi `php artisan migrate` (bukan `migrate:fresh`).
- Jalankan pengujian Laravel di lingkungan project yang memiliki `vendor` dan database lokal. Paket ini tidak menyertakan kredensial `.env` atau database aktif, sehingga pengujian integrasi MySQL/MariaDB, alur semua role, upload bukti, dan perangkat Android tidak dapat diklaim sudah lolos dari proses pembuatan ZIP.
- Uji satu akun untuk tiap role, kelas yang ditugaskan/tidak ditugaskan, tanggal sekolah/libur/belum diatur, import CSV, reset password, izin GPS, batas radius, dan pengajuan alasan terlambat sebelum dipakai sungguhan.


## Aturan kalender sekolah

- Senin sampai Jumat otomatis dianggap hari sekolah.
- Sabtu dan Minggu otomatis dianggap libur.
- Entri manual Guru Piket pada kalender mengesampingkan aturan otomatis untuk tanggal tersebut.
- Hari libur nasional, cuti bersama, libur khusus sekolah, atau kegiatan sekolah perlu dimasukkan Guru Piket; kalender belum tersinkron otomatis dengan pemerintah.
- Untuk kegiatan yang tetap mewajibkan siswa hadir, pilih `Hari Sekolah` dan isi keterangan kegiatan.


## Sinkronisasi kalender libur nasional (API)

Fitur sinkronisasi memakai API.co.id untuk mengambil hari libur nasional dan cuti bersama. Buat/ambil API key dari penyedia, lalu tambahkan ke file `.env` (jangan dibagikan atau dimasukkan ke Git):

```env
KALENDER_LIBUR_API_KEY=isi_api_key_milik_sekolah
```

Jalankan `php artisan config:clear`, login sebagai Guru Piket, buka Kalender Sekolah, pilih tahun, lalu tekan **Sinkronkan Kalender**. Data akan disimpan di database lokal. Sinkronisasi berikutnya memperbarui data yang berasal dari API, tetapi tidak menimpa tanggal yang diubah manual oleh Guru Piket. Hari peringatan (observance) tidak otomatis dianggap libur. API memerlukan internet dan API key; bila gagal, kalender lokal tetap dapat dipakai. Verifikasi hasil sinkronisasi dengan SKB 3 Menteri yang berlaku.
