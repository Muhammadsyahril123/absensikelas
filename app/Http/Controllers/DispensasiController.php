<?php

namespace App\Http\Controllers;

use App\Models\Dispensasi;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Notifications\SistemNotification;
use Illuminate\Support\Facades\DB;

class DispensasiController extends Controller
{
    // Daftar dispensasi untuk guru piket.
    public function index()
    {
        $dispensasi = Dispensasi::with([
            'siswa',
            'kelas',
            'guruPiket',
        ])->latest()->get();

        $kelas = Kelas::orderBy('nama_kelas')->get();

        $siswa = Siswa::with('kelas')
            ->orderBy('nama')
            ->get();

        return view('dispensasi.piket', compact(
            'dispensasi',
            'kelas',
            'siswa'
        ));
    }

    // Menyimpan dispensasi untuk sekolah, kelas, atau beberapa siswa sekaligus.
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'keterangan' => ['required', 'string', 'max:3000'],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i', 'after:waktu_mulai'],
            'tujuan' => ['required', Rule::in(['sekolah', 'kelas', 'siswa'])],
            'kelas_id' => ['required_if:tujuan,kelas', 'nullable', 'exists:kelas,id'],
            'siswa_ids' => ['required_if:tujuan,siswa', 'array', 'min:1'],
            'siswa_ids.*' => ['integer', 'distinct', 'exists:siswa,id'],
        ]);

        $recipientQuery = User::query()->where('role', 'siswa');
        $siswaIds = [];
        if ($data['tujuan'] === 'kelas') {
            $recipientQuery->whereHas('siswa', fn ($q) => $q->where('kelas_id', $data['kelas_id']));
        } elseif ($data['tujuan'] === 'siswa') {
            $siswaIds = $data['siswa_ids'];
            $recipientQuery->whereHas('siswa', fn ($q) => $q->whereIn('id', $siswaIds));
        }

        DB::transaction(function () use ($data, $siswaIds) {
            $base = [
                'guru_piket_id' => Auth::id(),
                'judul' => $data['judul'],
                'keterangan' => $data['keterangan'],
                'tanggal' => $data['tanggal'],
                'waktu_mulai' => $data['waktu_mulai'] ?? null,
                'waktu_selesai' => $data['waktu_selesai'] ?? null,
            ];

            if ($data['tujuan'] === 'sekolah') {
                Dispensasi::create($base + ['kelas_id' => null, 'siswa_id' => null]);
            } elseif ($data['tujuan'] === 'kelas') {
                Dispensasi::create($base + ['kelas_id' => $data['kelas_id'], 'siswa_id' => null]);
            } else {
                foreach ($siswaIds as $siswaId) {
                    Dispensasi::create($base + ['kelas_id' => null, 'siswa_id' => $siswaId]);
                }
            }
        });

        $url = '/siswa/dispensasi';
        $recipientQuery->get()->each(function ($user) use ($data, $url) {
            $user->notify(new SistemNotification(
                'Informasi dispensasi baru',
                $data['judul'] . ' — berlaku ' . $data['tanggal'] . '.',
                $url
            ));
        });

        return redirect()->route('dispensasi.piket')->with('success', 'Informasi dispensasi berhasil dibagikan.');
    }

    // Menghapus dispensasi.
    public function destroy(Dispensasi $dispensasi)
    {
        $dispensasi->delete();

        return redirect()
            ->route('dispensasi.piket')
            ->with('success', 'Informasi dispensasi berhasil dihapus.');
    }

    // Daftar dispensasi yang berlaku untuk siswa.
    public function siswa()
    {
        $siswa = Auth::user()->siswa;

        abort_unless($siswa, 403, 'Data siswa tidak ditemukan.');

        $dispensasi = Dispensasi::with([
            'siswa',
            'kelas',
            'guruPiket',
        ])
            ->whereDate(
                'tanggal',
                '>=',
                now('Asia/Jakarta')->toDateString()
            )
            ->where(function ($query) use ($siswa) {
                $query->where(function ($subQuery) {
                    $subQuery->whereNull('siswa_id')
                        ->whereNull('kelas_id');
                })
                ->orWhere('siswa_id', $siswa->id)
                ->orWhere('kelas_id', $siswa->kelas_id);
            })
            ->orderBy('tanggal')
            ->get();

        return view('dispensasi.siswa', compact('dispensasi'));
    }

    // Daftar dispensasi untuk guru.
    public function guru()
    {
        $dispensasi = Dispensasi::with([
            'siswa',
            'kelas',
            'guruPiket',
        ])
            ->whereDate(
                'tanggal',
                '>=',
                now('Asia/Jakarta')->toDateString()
            )
            ->orderBy('tanggal')
            ->get();

        return view('dispensasi.guru', compact('dispensasi'));
    }
}