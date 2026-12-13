<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\KalenderSekolah;
use App\Models\PengajuanIzinSakit;
use App\Models\PengaturanSekolah;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/** Satu sumber status kehadiran untuk rekap kelas. */
class RekapKehadiranService
{
    public function untukSiswa(Collection $siswa, string $tanggal): Collection
    {
        if ($siswa->isEmpty()) return collect();

        $ids = $siswa->pluck('id');
        $absensi = Absensi::whereIn('siswa_id', $ids)
            ->whereDate('tanggal', $tanggal)->get()->keyBy('siswa_id');

        $pengajuan = PengajuanIzinSakit::whereIn('siswa_id', $ids)
            ->where('status', 'disetujui')
            ->whereDate('tanggal', '<=', $tanggal)
            ->where(function ($q) use ($tanggal) {
                $q->where(function ($q2) use ($tanggal) {
                    $q2->whereNull('tanggal_selesai')->whereDate('tanggal', $tanggal);
                })->orWhere(function ($q2) use ($tanggal) {
                    $q2->whereNotNull('tanggal_selesai')->whereDate('tanggal_selesai', '>=', $tanggal);
                });
            })->orderByDesc('id')->get()->groupBy('siswa_id')
            ->map(fn (Collection $items) => $items->first());

        $pengaturan = PengaturanSekolah::first();
        $jamTutup = $pengaturan?->jam_tutup_absen ?? '10:00:00';
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();
        $isSchoolDay = KalenderSekolah::jenisUntukTanggal($tanggal) === 'hari_sekolah';
        $closed = $isSchoolDay && ($tanggal < $today || ($tanggal === $today && $now->gte(
            Carbon::parse($tanggal . ' ' . $jamTutup, 'Asia/Jakarta')
        )));

        return $siswa->mapWithKeys(function ($item) use ($absensi, $pengajuan, $closed, $isSchoolDay) {
            $record = $absensi->get($item->id);
            $request = $pengajuan->get($item->id);
            if (! $isSchoolDay) $status = 'libur';
            elseif ($record) $status = $record->status;
            elseif ($request) $status = $request->jenis; // izin atau sakit pada hari sekolah
            elseif ($closed) $status = 'alfa';
            else $status = 'belum';

            return [$item->id => [
                'status' => $status,
                'waktu_absen' => $record?->waktu_absen,
                'absensi' => $record,
                'pengajuan' => $request,
            ]];
        });
    }
}
