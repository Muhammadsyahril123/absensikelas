<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\PengajuanIzinSakit;
use App\Models\PengaturanSekolah;
use Illuminate\Support\Collection;
use Carbon\Carbon;

/**
 * Satu sumber perhitungan status kehadiran untuk dashboard dan rekap.
 * Status yang dihasilkan: hadir, terlambat, sakit, izin, alpa, belum.
 */
class RekapKehadiranService
{
    public function untukSiswa(Collection $siswa, string $tanggal): Collection
    {
        if ($siswa->isEmpty()) {
            return collect();
        }

        $ids = $siswa->pluck('id');

        $absensi = Absensi::query()
            ->whereIn('siswa_id', $ids)
            ->whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('siswa_id');

        $pengajuanDisetujui = PengajuanIzinSakit::query()
            ->whereIn('siswa_id', $ids)
            ->where('status', 'disetujui')
            ->whereDate('tanggal', '<=', $tanggal)
            ->where(function ($query) use ($tanggal) {
                $query->where(function ($q) use ($tanggal) {
                    $q->whereNull('tanggal_selesai')
                        ->whereDate('tanggal', $tanggal);
                })->orWhere(function ($q) use ($tanggal) {
                    $q->whereNotNull('tanggal_selesai')
                        ->whereDate('tanggal_selesai', '>=', $tanggal);
                });
            })
            ->orderByDesc('id')
            ->get()
            ->groupBy('siswa_id')
            ->map(fn (Collection $items) => $items->first());

        $pengaturan = PengaturanSekolah::query()->first();
        $jamTutup = $pengaturan?->jam_tutup_absen ?? '10:00:00';
        $sekarang = Carbon::now('Asia/Jakarta');
        $hariIni = $sekarang->toDateString();
        $tanggalSudahLewat = $tanggal < $hariIni;
        $hariIniSudahTutup = $tanggal === $hariIni
            && $sekarang->greaterThanOrEqualTo(
                Carbon::parse($tanggal . ' ' . $jamTutup, 'Asia/Jakarta')
            );
        $sudahDitutup = $tanggalSudahLewat || $hariIniSudahTutup;

        return $siswa->mapWithKeys(function ($item) use (
            $absensi,
            $pengajuanDisetujui,
            $sudahDitutup
        ) {
            $recordAbsensi = $absensi->get($item->id);
            $pengajuan = $pengajuanDisetujui->get($item->id);

            // Kehadiran GPS yang tercatat menjadi status utama.
            if ($recordAbsensi) {
                $status = $recordAbsensi->status;
            } elseif ($pengajuan) {
                $status = $pengajuan->jenis;
            } elseif ($sudahDitutup) {
                $status = 'alpa';
            } else {
                $status = 'belum';
            }

            return [$item->id => [
                'status' => $status,
                'waktu_absen' => $recordAbsensi?->waktu_absen,
                'absensi' => $recordAbsensi,
                'pengajuan' => $pengajuan,
            ]];
        });
    }
}
