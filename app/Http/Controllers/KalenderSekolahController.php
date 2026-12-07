<?php

namespace App\Http\Controllers;

use App\Models\KalenderSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KalenderSekolahController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === 'guru_piket', 403);
        $tanggalMulai = request('mulai', now('Asia/Jakarta')->startOfMonth()->toDateString());
        $tanggalAkhir = request('akhir', now('Asia/Jakarta')->endOfMonth()->toDateString());
        abort_if($tanggalMulai > $tanggalAkhir, 422, 'Rentang tanggal tidak valid.');
        $kalender = KalenderSekolah::whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])->orderBy('tanggal')->get();
        return view('kalender.index', compact('kalender', 'tanggalMulai', 'tanggalAkhir'));
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'guru_piket', 403);
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:hari_sekolah,libur'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);
        $data['dibuat_oleh'] = Auth::id();
        KalenderSekolah::updateOrCreate(['tanggal' => $data['tanggal']], $data);
        return back()->with('success', 'Tanggal kalender berhasil disimpan.');
    }


    /**
     * Mengambil libur nasional dan cuti bersama dari API, lalu menyimpannya lokal.
     * Entri manual Guru Piket (dibuat_oleh tidak null) tidak pernah ditimpa.
     */
    public function sinkronkan(Request $request)
    {
        abort_unless(Auth::user()->role === 'guru_piket', 403);

        $tahun = (int) $request->input('tahun', now('Asia/Jakarta')->year);
        if ($tahun < 2020 || $tahun > 2100) {
            return back()->with('error', 'Tahun kalender tidak valid.');
        }

        $apiKey = config('services.kalender_libur.api_key');
        if (!$apiKey) {
            return back()->with('error', 'API key kalender belum diatur. Tambahkan KALENDER_LIBUR_API_KEY di file .env, lalu jalankan php artisan config:clear.');
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['x-api-co-id' => $apiKey])
                ->connectTimeout(10)
                ->timeout(25)
                ->get('https://use.api.co.id/holidays/indonesia/', ['year' => $tahun]);

            if (!$response->successful()) {
                Log::warning('Sinkronisasi kalender gagal dari penyedia API.', [
                    'status' => $response->status(),
                    'tahun' => $tahun,
                ]);
                return back()->with('error', 'API kalender tidak dapat diakses (HTTP '.$response->status().'). Data kalender lokal tidak dihapus.');
            }

            $daftar = $response->json('data');
            if (!is_array($daftar)) {
                return back()->with('error', 'Format data dari API kalender tidak sesuai. Data lokal tidak diubah.');
            }

            $jumlahBaru = 0;
            $jumlahDiperbarui = 0;
            $jumlahDilewati = 0;

            foreach ($daftar as $item) {
                $tanggal = $item['date'] ?? null;
                $nama = trim((string) ($item['name'] ?? ''));
                $tipe = strtolower((string) ($item['type'] ?? ''));

                if (!$tanggal || !$nama || !in_array($tipe, ['public holiday', 'joint holiday', 'national holiday', 'observance'], true)) {
                    $jumlahDilewati++;
                    continue;
                }

                try {
                    $tanggalValid = \Carbon\Carbon::createFromFormat('Y-m-d', $tanggal)->format('Y-m-d');
                } catch (\Throwable $e) {
                    $jumlahDilewati++;
                    continue;
                }

                // Hari peringatan bukan otomatis hari libur sekolah.
                if ($tipe === 'observance') {
                    $jumlahDilewati++;
                    continue;
                }

                $keterangan = ($tipe === 'joint holiday' ? 'Cuti Bersama: ' : 'Libur Nasional: ').$nama;
                $existing = KalenderSekolah::whereDate('tanggal', $tanggalValid)->first();

                // Entri manual punya prioritas dan tidak ditimpa oleh sinkronisasi.
                if ($existing && $existing->dibuat_oleh !== null) {
                    $jumlahDilewati++;
                    continue;
                }

                if ($existing) {
                    $existing->update(['jenis' => 'libur', 'keterangan' => mb_substr($keterangan, 0, 150)]);
                    $jumlahDiperbarui++;
                } else {
                    KalenderSekolah::create([
                        'tanggal' => $tanggalValid,
                        'jenis' => 'libur',
                        'keterangan' => mb_substr($keterangan, 0, 150),
                        'dibuat_oleh' => null,
                    ]);
                    $jumlahBaru++;
                }
            }

            return back()->with('success', "Sinkronisasi {$tahun} selesai. {$jumlahBaru} data baru, {$jumlahDiperbarui} diperbarui, {$jumlahDilewati} dilewati (termasuk pengaturan manual). Data tersimpan di database lokal.");
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Sinkronisasi gagal karena koneksi atau respons API bermasalah. Data kalender lokal tetap aman.');
        }
    }

    public function destroy(KalenderSekolah $kalender)
    {
        abort_unless(Auth::user()->role === 'guru_piket', 403);
        $kalender->delete();
        return back()->with('success', 'Tanggal kalender dihapus.');
    }
}
