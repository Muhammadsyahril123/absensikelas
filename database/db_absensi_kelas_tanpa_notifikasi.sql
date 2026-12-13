-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2026 pada 14.41
-- Versi server: 10.4.6-MariaDB
-- Versi PHP: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_absensi_kelas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_absen` time DEFAULT NULL,
  `status` enum('hadir','terlambat') COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `jarak_meter` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id`, `siswa_id`, `tanggal`, `waktu_absen`, `status`, `latitude`, `longitude`, `jarak_meter`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-10-20', '11:49:19', 'terlambat', -6.8355904, 107.9232264, 40, '2026-10-19 21:49:19', '2026-10-19 21:49:19'),
(2, 1, '2026-12-11', '18:47:18', 'terlambat', -6.8216949, 107.9656981, 22, '2026-12-11 11:47:18', '2026-12-11 11:47:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_absensi`
--

CREATE TABLE `catatan_absensi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('dispensasi','sakit_mendadak','pulang_awal','ketidakhadiran_pelajaran') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_mulai` time DEFAULT NULL,
  `waktu_selesai` time DEFAULT NULL,
  `kegiatan` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_tindak_lanjut` enum('belum','sudah_dihubungi','perlu_tindak_lanjut','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `catatan_tindak_lanjut` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ditindaklanjuti_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `ditindaklanjuti_at` timestamp NULL DEFAULT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED NOT NULL,
  `guru_pelapor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `catatan_absensi`
--

INSERT INTO `catatan_absensi` (`id`, `siswa_id`, `jenis`, `tanggal`, `waktu_mulai`, `waktu_selesai`, `kegiatan`, `keterangan`, `status_tindak_lanjut`, `catatan_tindak_lanjut`, `ditindaklanjuti_oleh`, `ditindaklanjuti_at`, `dibuat_oleh`, `guru_pelapor_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'ketidakhadiran_pelajaran', '2026-10-20', '14:00:00', '14:30:00', 'PAI', 'Tidak ada di kelas', 'sudah_dihubungi', 'Ke uks', 3, '2026-10-20 05:34:21', 3, 3, '2026-10-19 22:32:55', '2026-10-19 22:34:21'),
(2, 2, 'ketidakhadiran_pelajaran', '2026-10-20', '12:35:00', '13:35:00', 'Matematika', 'Tidak ada di kelas', 'belum', NULL, NULL, NULL, 2, 2, '2026-10-19 22:35:28', '2026-10-19 22:35:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dispensasi`
--

CREATE TABLE `dispensasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `guru_piket_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_mulai` time DEFAULT NULL,
  `waktu_selesai` time DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`id`, `user_id`, `nip`, `nama`, `created_at`, `updated_at`) VALUES
(1, 1, '99999999', 'Ahmad Fauzi', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(2, 2, '88888888', 'Siti Rahayu', '2026-10-17 20:39:40', '2026-10-17 20:39:40'),
(3, 3, '77777777', 'Budi Santoso', '2026-10-17 20:39:40', '2026-10-17 20:39:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru_kelas`
--

CREATE TABLE `guru_kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `peran` enum('wali_kelas','pengajar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `guru_kelas`
--

INSERT INTO `guru_kelas` (`id`, `guru_id`, `kelas_id`, `peran`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'pengajar', '2026-10-17 20:39:40', '2026-10-17 20:39:40'),
(4, 3, 4, 'wali_kelas', '2026-12-09 14:43:00', '2026-12-09 14:43:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kalender_sekolah`
--

CREATE TABLE `kalender_sekolah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('hari_sekolah','libur') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kalender_sekolah`
--

INSERT INTO `kalender_sekolah` (`id`, `tanggal`, `jenis`, `keterangan`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
(2, '2026-12-25', 'libur', 'Libur Nasional: Hari Raya Natal', NULL, '2026-12-09 14:44:27', '2026-12-09 14:44:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `jurusan`, `created_at`, `updated_at`) VALUES
(1, 'XII RPL 1', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(2, 'XII RPL 2', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(3, 'XII RPL 3', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(4, 'XII RPL 4', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(5, 'XII RPL 5', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(6, 'XII RPL 6', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(7, 'XII RPL 7', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(8, 'XII RPL 8', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(9, 'XII RPL 9', 'RPL', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(10, 'XII DKV 1', 'DKV', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(11, 'XII DKV 2', 'DKV', '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(12, 'XII DKV 3', 'DKV', '2026-10-17 20:39:39', '2026-10-17 20:39:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_10_002332_create_kelas_table', 1),
(5, '2026_10_10_002432_create_siswa_table', 1),
(6, '2026_10_10_002525_create_guru_table', 1),
(7, '2026_10_10_002555_create_guru_kelas_table', 1),
(8, '2026_10_10_002747_create_absensi_table', 1),
(9, '2026_10_10_002819_create_pengajuan_izin_sakit_table', 1),
(10, '2026_10_10_002849_create_pengajuan_keterlambatan_table', 1),
(11, '2026_10_10_002926_create_catatan_absensi_table', 1),
(12, '2026_10_10_003027_create_pengaturan_sekolah_table', 1),
(13, '2026_10_10_003100_create_dispensasi_table', 1),
(14, '2026_10_10_003551_add_username_and_role_to_users_table', 1),
(15, '2026_10_15_000001_add_jam_tutup_absen_and_izin_range', 1),
(16, '2026_12_06_000001_create_kalender_sekolah_table', 2),
(17, '2026_12_09_000001_add_admin_role_to_users_table', 3),
(18, '2026_12_10_000001_create_riwayat_koreksi_absensi_table', 4);


-- --------------------------------------------------------

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan_izin_sakit`
--

CREATE TABLE `pengajuan_izin_sakit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `jenis` enum('izin','sakit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `diperiksa_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `diperiksa_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan_keterlambatan`
--

CREATE TABLE `pengajuan_keterlambatan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `absensi_id` bigint(20) UNSIGNED NOT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `diperiksa_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `diperiksa_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_sekolah`
--

CREATE TABLE `pengaturan_sekolah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_sekolah` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude_sekolah` decimal(10,7) NOT NULL,
  `longitude_sekolah` decimal(10,7) NOT NULL,
  `radius_meter` int(10) UNSIGNED NOT NULL DEFAULT 100,
  `jam_masuk` time NOT NULL DEFAULT '06:30:00',
  `batas_toleransi` time NOT NULL DEFAULT '06:40:00',
  `batas_wajib_alasan` time NOT NULL DEFAULT '08:00:00',
  `jam_tutup_absen` time NOT NULL DEFAULT '10:00:00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengaturan_sekolah`
--

INSERT INTO `pengaturan_sekolah` (`id`, `nama_sekolah`, `latitude_sekolah`, `longitude_sekolah`, `radius_meter`, `jam_masuk`, `batas_toleransi`, `batas_wajib_alasan`, `jam_tutup_absen`, `created_at`, `updated_at`) VALUES
(1, 'SMK Informatika Sumedang', -6.8215000, 107.9656800, 150, '18:30:00', '06:40:00', '08:00:00', '23:00:00', '2026-10-17 20:39:39', '2026-12-11 11:46:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_koreksi_absensi`
--

CREATE TABLE `riwayat_koreksi_absensi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `absensi_id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `diperbaiki_oleh` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `status_sebelum` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_sesudah` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu_sebelum` time DEFAULT NULL,
  `waktu_sesudah` time DEFAULT NULL,
  `alasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ATxeNyYVKB5LhHTbCsMCDrPFkyhDOVTDnDzjE1yu', 8, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJNYlJTQVU1ZVUxT0w0azNMVTBOZmU2SHZ0ZEFkVk9xM21ZUUFUUjlPIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvcGVudWdhc2FuIiwicm91dGUiOiJhZG1pbi5wZW51Z2FzYW4uaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6OCwicGFzc3dvcmRfaGFzaF93ZWIiOiI4M2I4YjkwM2RjNjdhNjM5NWI5NmY0YTU2MjBhMjFjNDcxYmRlNjA2ODFlODE1MTc1YTBhZDk5Y2MxYzk0YTgxIn0=', 1797084792),
('di1wLMnx4zC51wR9OHkU8629Ny6zmqT0YfHOCNEa', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJYTWMzclk2amVjcGFleEh1SE5wZnF1MUtuUU5vUFBldUlINkdDR2x6IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1797073389),
('MgMw6EYtSZeEgOYqOUVGmMIczHXFGLtQhCiVSkKp', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJWcWZobFQ2OHhTM0w2MnE1a250elR0NzdobVFWZDA3alh0RThORDFhIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMC4wLjAuMDo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifX0=', 1797037757),
('TmYypz2WS61BDoZUfYyQX8RtpqDsIEd9dF4NmvyA', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJpSURqM0JwdHQwSlVjR1hwaTdCMmZlQ1N4Tm1jNlN0bGhmZWdveENQIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZFwvc2lzd2EifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1797038861);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `nis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `user_id`, `kelas_id`, `nis`, `nama`, `created_at`, `updated_at`) VALUES
(1, 4, 1, '11111111', 'Andi Pratama', '2026-10-17 20:39:41', '2026-10-17 20:39:41'),
(2, 5, 1, '22222222', 'Siti Aminah', '2026-10-17 20:39:41', '2026-10-17 20:39:41'),
(3, 6, 2, '33333333', 'Rizki Maulana', '2026-10-17 20:39:42', '2026-10-17 20:39:42'),
(4, 7, 10, '44444444', 'Dewi Lestari', '2026-10-17 20:39:42', '2026-10-17 20:39:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','siswa','guru','guru_piket') COLLATE utf8mb4_unicode_ci NOT NULL,
  `wajib_ganti_password` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `username`, `password`, `role`, `wajib_ganti_password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Ahmad Fauzi', NULL, NULL, '99999999', '$2y$12$X/IvYOD259dr5n0BXVwqou4LxD3HRuZeOk0rgO2P2ocF4R1qzwCI2', 'guru_piket', 0, NULL, '2026-10-17 20:39:39', '2026-10-17 20:39:39'),
(2, 'Siti Rahayu', NULL, NULL, '88888888', '$2y$12$ZkH/vNlidKl6RX4s5xFdiO3WRfsZqr9727TB5FFjU/3YFF5loosfq', 'guru', 0, NULL, '2026-10-17 20:39:40', '2026-10-17 20:39:40'),
(3, 'Budi Santoso', NULL, NULL, '77777777', '$2y$12$7.vp8GHcVxxdkCYgW0/oBen.beysP.Dfddt5bYgMKDfPPebZWYDM.', 'guru', 0, NULL, '2026-10-17 20:39:40', '2026-10-17 20:39:40'),
(4, 'Andi Pratama', NULL, NULL, '11111111', '$2y$12$XiJdBtedFGtYR/zz4GNCpusPatmQCS8bxpZJSKenwoEfN3WzKlBF6', 'siswa', 0, NULL, '2026-10-17 20:39:41', '2026-10-17 20:43:41'),
(5, 'Siti Aminah', NULL, NULL, '22222222', '$2y$12$/JW2W1tWFFMAiQpxXjqwoe2S5DvymNYx5U5ISJ3zhaBtT4xvF8PLm', 'siswa', 0, NULL, '2026-10-17 20:39:41', '2026-10-19 22:43:29'),
(6, 'Rizki Maulana', NULL, NULL, '33333333', '$2y$12$HwrwpQskBqN04hfJhtmluefuztzic8i6MfkLedT3wRvq1rQykGraO', 'siswa', 1, NULL, '2026-10-17 20:39:42', '2026-10-17 20:39:42'),
(7, 'Dewi Lestari', NULL, NULL, '44444444', '$2y$12$ChjR.zXPUkn/f7UHKVqhr.LWFO8in1u6B/GENsHJG34yiPLndDD..', 'siswa', 1, NULL, '2026-10-17 20:39:42', '2026-10-17 20:39:42'),
(8, 'Admin Ifsu', NULL, NULL, '11112222', '$2y$12$MT7oZoWQc5ZaPS.SylS8HuigD9GpoK4sNKw7Ug86RbQohvjlB4Eai', 'admin', 0, NULL, '2026-12-09 14:37:58', '2026-12-09 14:37:58');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `absensi_siswa_id_tanggal_unique` (`siswa_id`,`tanggal`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `catatan_absensi`
--
ALTER TABLE `catatan_absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `catatan_absensi_siswa_id_foreign` (`siswa_id`),
  ADD KEY `catatan_absensi_ditindaklanjuti_oleh_foreign` (`ditindaklanjuti_oleh`),
  ADD KEY `catatan_absensi_dibuat_oleh_foreign` (`dibuat_oleh`),
  ADD KEY `catatan_absensi_guru_pelapor_id_foreign` (`guru_pelapor_id`);

--
-- Indeks untuk tabel `dispensasi`
--
ALTER TABLE `dispensasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dispensasi_siswa_id_foreign` (`siswa_id`),
  ADD KEY `dispensasi_kelas_id_foreign` (`kelas_id`),
  ADD KEY `dispensasi_guru_piket_id_foreign` (`guru_piket_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guru_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `guru_nip_unique` (`nip`);

--
-- Indeks untuk tabel `guru_kelas`
--
ALTER TABLE `guru_kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guru_kelas_guru_id_kelas_id_unique` (`guru_id`,`kelas_id`),
  ADD KEY `guru_kelas_kelas_id_foreign` (`kelas_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kalender_sekolah`
--
ALTER TABLE `kalender_sekolah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kalender_sekolah_tanggal_unique` (`tanggal`),
  ADD KEY `kalender_sekolah_dibuat_oleh_foreign` (`dibuat_oleh`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_nama_kelas_unique` (`nama_kelas`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pengajuan_izin_sakit`
--
ALTER TABLE `pengajuan_izin_sakit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_izin_sakit_siswa_id_foreign` (`siswa_id`),
  ADD KEY `pengajuan_izin_sakit_diperiksa_oleh_foreign` (`diperiksa_oleh`);

--
-- Indeks untuk tabel `pengajuan_keterlambatan`
--
ALTER TABLE `pengajuan_keterlambatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengajuan_keterlambatan_absensi_id_unique` (`absensi_id`),
  ADD KEY `pengajuan_keterlambatan_siswa_id_foreign` (`siswa_id`),
  ADD KEY `pengajuan_keterlambatan_diperiksa_oleh_foreign` (`diperiksa_oleh`);

--
-- Indeks untuk tabel `pengaturan_sekolah`
--
ALTER TABLE `pengaturan_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `riwayat_koreksi_absensi`
--
ALTER TABLE `riwayat_koreksi_absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayat_koreksi_absensi_absensi_id_foreign` (`absensi_id`),
  ADD KEY `riwayat_koreksi_absensi_diperbaiki_oleh_foreign` (`diperbaiki_oleh`),
  ADD KEY `riwayat_koreksi_absensi_siswa_id_tanggal_index` (`siswa_id`,`tanggal`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswa_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `siswa_nis_unique` (`nis`),
  ADD KEY `siswa_kelas_id_foreign` (`kelas_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `catatan_absensi`
--
ALTER TABLE `catatan_absensi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `dispensasi`
--
ALTER TABLE `dispensasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `guru_kelas`
--
ALTER TABLE `guru_kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kalender_sekolah`
--
ALTER TABLE `kalender_sekolah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `pengajuan_izin_sakit`
--
ALTER TABLE `pengajuan_izin_sakit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengajuan_keterlambatan`
--
ALTER TABLE `pengajuan_keterlambatan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_sekolah`
--
ALTER TABLE `pengaturan_sekolah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `riwayat_koreksi_absensi`
--
ALTER TABLE `riwayat_koreksi_absensi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_absensi`
--
ALTER TABLE `catatan_absensi`
  ADD CONSTRAINT `catatan_absensi_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `catatan_absensi_ditindaklanjuti_oleh_foreign` FOREIGN KEY (`ditindaklanjuti_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `catatan_absensi_guru_pelapor_id_foreign` FOREIGN KEY (`guru_pelapor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `catatan_absensi_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `dispensasi`
--
ALTER TABLE `dispensasi`
  ADD CONSTRAINT `dispensasi_guru_piket_id_foreign` FOREIGN KEY (`guru_piket_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `dispensasi_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `dispensasi_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `guru_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `guru_kelas`
--
ALTER TABLE `guru_kelas`
  ADD CONSTRAINT `guru_kelas_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `guru_kelas_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kalender_sekolah`
--
ALTER TABLE `kalender_sekolah`
  ADD CONSTRAINT `kalender_sekolah_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `pengajuan_izin_sakit`
--
ALTER TABLE `pengajuan_izin_sakit`
  ADD CONSTRAINT `pengajuan_izin_sakit_diperiksa_oleh_foreign` FOREIGN KEY (`diperiksa_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengajuan_izin_sakit_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengajuan_keterlambatan`
--
ALTER TABLE `pengajuan_keterlambatan`
  ADD CONSTRAINT `pengajuan_keterlambatan_absensi_id_foreign` FOREIGN KEY (`absensi_id`) REFERENCES `absensi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengajuan_keterlambatan_diperiksa_oleh_foreign` FOREIGN KEY (`diperiksa_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengajuan_keterlambatan_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `riwayat_koreksi_absensi`
--
ALTER TABLE `riwayat_koreksi_absensi`
  ADD CONSTRAINT `riwayat_koreksi_absensi_absensi_id_foreign` FOREIGN KEY (`absensi_id`) REFERENCES `absensi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_koreksi_absensi_diperbaiki_oleh_foreign` FOREIGN KEY (`diperbaiki_oleh`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `riwayat_koreksi_absensi_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
