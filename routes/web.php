<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\GantiPasswordController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\RiwayatAbsensiController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\PengajuanIzinSakitController;
use App\Http\Controllers\PengajuanKeterlambatanController;
use App\Http\Controllers\RekapKelasSiswaController;
use App\Http\Controllers\DispensasiController;
use App\Http\Controllers\PemeriksaanPengajuanController;
use App\Http\Controllers\CatatanAbsensiController;
use App\Http\Controllers\ResetPasswordSiswaController;
use App\Http\Controllers\SiswaWaliKelasController;
use App\Http\Controllers\PengaturanSekolahController;
use App\Http\Controllers\ImportSiswaController;
use App\Http\Controllers\KalenderSekolahController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotifikasiController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Login dan Logout
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [
        LoginController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'store',
    ])->name('login.store');
});

Route::post('/logout', [
    LoginController::class,
    'destroy',
])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'readAll'])->name('notifikasi.read-all');
    Route::patch('/notifikasi/{id}/baca', [NotifikasiController::class, 'read'])->name('notifikasi.read');
});

/*
|--------------------------------------------------------------------------
| Ganti Password
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/ganti-password', [
        GantiPasswordController::class,
        'index',
    ])->name('password.change');

    Route::post('/ganti-password', [
        GantiPasswordController::class,
        'update',
    ])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    return match ($role) {
        'siswa' => redirect()->route('dashboard.siswa'),
        'guru' => redirect()->route('dashboard.guru'),
        'guru_piket' => redirect()->route('dashboard.guru_piket'),
        'admin' => redirect()->route('admin.dashboard'),
        default => abort(403),
    };
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Dashboard dan Fitur Siswa
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:siswa',
    'wajib.ganti.password',
    'wajib.alasan.keterlambatan',
])->group(function () {

    // Dashboard Siswa
    Route::get('/dashboard/siswa', function () {
        $siswa = auth()->user()->siswa;
        $absenHariIni = null;
        if ($siswa) {
            $absenHariIni = \App\Models\Absensi::where('siswa_id', $siswa->id)
                ->whereDate('tanggal', now('Asia/Jakarta')->toDateString())
                ->first();
        }

        return view('dashboard.siswa', compact('siswa', 'absenHariIni'));
    })->name('dashboard.siswa');

    // Absensi GPS
    Route::post('/absensi', [
        AbsensiController::class,
        'absen',
    ])->name('absensi.absen');

    // Riwayat Absensi
    Route::get('/absensi/riwayat', [
        RiwayatAbsensiController::class,
        'index',
    ])->name('absensi.riwayat');

    // Pengajuan Izin dan Sakit
    Route::get('/pengajuan-izin-sakit', [
        PengajuanIzinSakitController::class,
        'index',
    ])->name('pengajuan.index');

    Route::post('/pengajuan-izin-sakit', [
        PengajuanIzinSakitController::class,
        'store',
    ])->name('pengajuan.store');

    // Pengajuan Keterlambatan
    Route::get('/pengajuan-keterlambatan', [
        PengajuanKeterlambatanController::class,
        'index',
    ])->name('keterlambatan.index');

    Route::post('/pengajuan-keterlambatan', [
        PengajuanKeterlambatanController::class,
        'store',
    ])->name('keterlambatan.store');

    // Rekap Kehadiran Kelas
    Route::get('/rekap-kelas', [
        RekapKelasSiswaController::class,
        'index',
    ])->name('rekap-kelas.index');

    // Informasi Dispensasi Siswa
    Route::get('/siswa/dispensasi', [
        DispensasiController::class,
        'siswa',
    ])->name('dispensasi.siswa');
});

/*
|--------------------------------------------------------------------------
| Dashboard dan Fitur Guru
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:guru',
])->group(function () {

    // Dashboard Guru
    Route::get('/dashboard/guru', function () {
        return view('dashboard.guru');
    })->name('dashboard.guru');

    // Rekap Absensi
    Route::get('/rekap-absensi', [
        RekapAbsensiController::class,
        'index',
    ])->name('rekap.index');

    Route::get('/rekap-absensi/export', [
        RekapAbsensiController::class,
        'export',
    ])->name('rekap.export');

    Route::get('/import-siswa', [
        ImportSiswaController::class,
        'index',
    ])->name('import.siswa');

    Route::post('/import-siswa', [
        ImportSiswaController::class,
        'store',
    ])->name('import.siswa.store');

    // Informasi Dispensasi Guru
    Route::get('/guru/dispensasi', [
        DispensasiController::class,
        'guru',
    ])->name('dispensasi.guru');

    /*
    |--------------------------------------------------------------------------
    | Data Siswa Wali Kelas
    |--------------------------------------------------------------------------
    */

    Route::get('/guru-kelas/siswa', [
        SiswaWaliKelasController::class,
        'index',
    ])->name('guru-kelas.siswa.index');

    // Reset Password Siswa oleh Wali Kelas
    Route::patch('/wali-kelas/siswa/{siswa}/reset-password', [
        ResetPasswordSiswaController::class,
        'reset',
    ])->name('wali-kelas.siswa.reset-password');

    /*
    |--------------------------------------------------------------------------
    | Catatan Ketidakhadiran Saat Pelajaran
    |--------------------------------------------------------------------------
    */

    Route::get('/catatan', [
        CatatanAbsensiController::class,
        'index',
    ])->name('catatan.index');

    Route::get('/catatan/buat', [
        CatatanAbsensiController::class,
        'create',
    ])->name('catatan.create');

    Route::post('/catatan', [
        CatatanAbsensiController::class,
        'store',
    ])->name('catatan.store');

    // AJAX: Mengambil Siswa Berdasarkan Kelas
    Route::get('/catatan/siswa-by-kelas', [
        CatatanAbsensiController::class,
        'siswaByKelas',
    ])->name('catatan.siswa-by-kelas');

    // Tindak Lanjut Catatan
    Route::patch('/catatan/{catatan}/tindak-lanjut', [
        CatatanAbsensiController::class,
        'tindakLanjut',
    ])->name('catatan.tindak-lanjut');
});

/*
|--------------------------------------------------------------------------
| Dashboard dan Fitur Guru Piket
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:guru_piket',
])->group(function () {

    // Dashboard Guru Piket
    Route::get('/dashboard/guru-piket', function () {
        return view('dashboard.guru_piket');
    })->name('dashboard.guru_piket');

    // Pengelolaan Dispensasi
    Route::get('/guru-piket/dispensasi', [
        DispensasiController::class,
        'index',
    ])->name('dispensasi.piket');

    Route::post('/guru-piket/dispensasi', [
        DispensasiController::class,
        'store',
    ])->name('dispensasi.store');

    Route::delete('/guru-piket/dispensasi/{dispensasi}', [
        DispensasiController::class,
        'destroy',
    ])->name('dispensasi.destroy');

    // Pemeriksaan Pengajuan Izin dan Sakit
    Route::get('/guru-piket/pemeriksaan', [
        PemeriksaanPengajuanController::class,
        'index',
    ])->name('guru-piket.pemeriksaan');

    Route::patch('/guru-piket/pemeriksaan/izin-sakit/{id}', [
        PemeriksaanPengajuanController::class,
        'periksaIzinSakit',
    ])->name('guru-piket.pemeriksaan.izin-sakit');

    // Pemeriksaan Pengajuan Keterlambatan
    Route::patch('/guru-piket/pemeriksaan/keterlambatan/{id}', [
        PemeriksaanPengajuanController::class,
        'periksaKeterlambatan',
    ])->name('guru-piket.pemeriksaan.keterlambatan');

    // Melihat Catatan Ketidakhadiran
    Route::get('/guru-piket/catatan', [
        CatatanAbsensiController::class,
        'index',
    ])->name('guru-piket.catatan');

    // Tindak Lanjut Catatan
    Route::patch('/guru-piket/catatan/{catatan}/tindak-lanjut', [
        CatatanAbsensiController::class,
        'tindakLanjut',
    ])->name('guru-piket.catatan.tindak-lanjut');

});


/*
|--------------------------------------------------------------------------
| Administrasi Sistem (Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/guru', [AdminController::class, 'guruIndex'])->name('guru.index');
    Route::post('/guru', [AdminController::class, 'guruStore'])->name('guru.store');
    Route::put('/guru/{guru}', [AdminController::class, 'guruUpdate'])->name('guru.update');
    Route::delete('/guru/{guru}', [AdminController::class, 'guruDestroy'])->name('guru.destroy');

    Route::get('/kelas', [AdminController::class, 'kelasIndex'])->name('kelas.index');
    Route::post('/kelas', [AdminController::class, 'kelasStore'])->name('kelas.store');
    Route::put('/kelas/{kelas}', [AdminController::class, 'kelasUpdate'])->name('kelas.update');
    Route::delete('/kelas/{kelas}', [AdminController::class, 'kelasDestroy'])->name('kelas.destroy');

    Route::get('/penugasan', [AdminController::class, 'penugasanIndex'])->name('penugasan.index');
    Route::post('/penugasan', [AdminController::class, 'penugasanStore'])->name('penugasan.store');
    Route::delete('/penugasan/{id}', [AdminController::class, 'penugasanDestroy'])->whereNumber('id')->name('penugasan.destroy');

    // Kalender dan konfigurasi absensi menjadi kewenangan admin.
    Route::get('/kalender', [KalenderSekolahController::class, 'index'])->name('kalender.index');
    Route::post('/kalender', [KalenderSekolahController::class, 'store'])->name('kalender.store');
    Route::post('/kalender/sinkronkan', [KalenderSekolahController::class, 'sinkronkan'])->name('kalender.sinkronkan');
    Route::delete('/kalender/{kalender}', [KalenderSekolahController::class, 'destroy'])->name('kalender.destroy');

    Route::get('/pengaturan', [PengaturanSekolahController::class, 'edit'])->name('pengaturan.edit');
    Route::put('/pengaturan', [PengaturanSekolahController::class, 'update'])->name('pengaturan.update');
});
