<?php

namespace App\Http\Controllers;

use App\Services\RekapKehadiranService;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapAbsensiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        abort_unless($user->role === 'guru' && $user->guru, 403);

        $request->validate([
            'tanggal' => ['nullable', 'date'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
        ]);

        $tanggal = $request->input(
            'tanggal',
            now('Asia/Jakarta')->toDateString()
        );

        $daftarKelas = $user->guru->kelasWali()->orderBy('nama_kelas')->get();

        if ($daftarKelas->isEmpty()) {
            return view('rekap.index', [
                'daftarKelas' => $daftarKelas,
                'kelasTerpilih' => null,
                'tanggal' => $tanggal,
                'siswaRekap' => collect(),
                'jumlahSiswa' => 0,
                'jumlahHadir' => 0,
                'jumlahTerlambat' => 0,
                'jumlahBelumAbsen' => 0,
            ]);
        }

        $kelasId = $request->input('kelas_id', $daftarKelas->first()->id);
        $kelasTerpilih = $daftarKelas->firstWhere('id', (int) $kelasId);

        if (! $kelasTerpilih) {
            return redirect()
                ->route('rekap.index')
                ->with('error', 'Kelas yang dipilih tidak ditemukan.');
        }

        $data = $this->buildRekap($kelasTerpilih->id, $tanggal);

        return view('rekap.index', array_merge($data, [
            'daftarKelas' => $daftarKelas,
            'kelasTerpilih' => $kelasTerpilih,
            'tanggal' => $tanggal,
            'tanggalBelumDiatur' => $data['tanggalBelumDiatur'] ?? false,
        ]));
    }

    public function export(Request $request): StreamedResponse
    {
        $user = Auth::user();
        abort_unless($user->role === 'guru' && $user->guru, 403);

        $request->validate([
            'tanggal' => ['required', 'date'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
        ]);

        $kelasId = (int) $request->kelas_id;
        $punyaAkses = $user->guru->kelasWali()->where('kelas.id', $kelasId)->exists();
        abort_unless($punyaAkses, 403);

        $tanggal = $request->tanggal;
        $data = $this->buildRekap($kelasId, $tanggal);
        $namaKelas = $user->guru->kelasWali()->where('kelas.id', $kelasId)->first()?->nama_kelas ?? 'kelas';

        $filename = 'rekap-' . str_replace(' ', '-', strtolower($namaKelas)) . '-' . $tanggal . '.csv';

        return response()->streamDownload(function () use ($data, $tanggal, $namaKelas) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM Excel
            fputcsv($out, ['Rekap Absensi', $namaKelas, $tanggal]);
            fputcsv($out, ['NIS', 'Nama', 'Waktu Absen', 'Status']);

            foreach ($data['siswaRekap'] as $s) {
                fputcsv($out, [
                    $this->csvSafe($s['nis']),
                    $this->csvSafe($s['nama']),
                    $s['waktu_absen'] ?? '-',
                    $s['status'],
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['Total siswa', $data['jumlahSiswa']]);
            fputcsv($out, ['Hadir', $data['jumlahHadir']]);
            fputcsv($out, ['Terlambat', $data['jumlahTerlambat']]);
            fputcsv($out, ['Belum absen', $data['jumlahBelumAbsen']]);
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** Lindungi nilai teks dari formula injection saat CSV dibuka di spreadsheet. */
    private function csvSafe(string $value): string
    {
        return preg_match('/^[\s]*[=+\-@]/u', $value) ? "'" . $value : $value;
    }

    private function buildRekap(int $kelasId, string $tanggal): array
    {
        $daftarSiswa = Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get();
        $statusPerSiswa = app(RekapKehadiranService::class)->untukSiswa($daftarSiswa, $tanggal);

        $siswaRekap = $daftarSiswa->map(function ($siswa) use ($statusPerSiswa) {
            $hasil = $statusPerSiswa->get($siswa->id, []);
            return [
                'nama' => $siswa->nama,
                'nis' => $siswa->nis,
                'waktu_absen' => $hasil['waktu_absen'] ?? null,
                'status' => $hasil['status'] ?? 'belum',
            ];
        });

        return [
            'siswaRekap' => $siswaRekap,
            'jumlahSiswa' => $siswaRekap->count(),
            'jumlahHadir' => $siswaRekap->where('status', 'hadir')->count(),
            'jumlahTerlambat' => $siswaRekap->where('status', 'terlambat')->count(),
            'jumlahIzin' => $siswaRekap->where('status', 'izin')->count(),
            'jumlahSakit' => $siswaRekap->where('status', 'sakit')->count(),
            'jumlahAlfa' => $siswaRekap->where('status', 'alfa')->count(),
            'jumlahBelumAbsen' => $siswaRekap->where('status', 'belum')->count(),
            'jumlahLibur' => $siswaRekap->where('status', 'libur')->count(),
            'tanggalBelumDiatur' => false,
        ];
    }
}
