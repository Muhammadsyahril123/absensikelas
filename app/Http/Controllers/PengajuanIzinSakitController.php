<?php

namespace App\Http\Controllers;

use App\Models\PengajuanIzinSakit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Notifications\SistemNotification;

class PengajuanIzinSakitController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;

        if (! $siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $pengajuan = PengajuanIzinSakit::where('siswa_id', $siswa->id)
            ->orderByDesc('created_at')
            ->get();

        return view('pengajuan.index', compact('pengajuan'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::user()->siswa;

        if (! $siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        $data = $request->validate([
            'jenis' => ['required', 'in:izin,sakit'],
            'tanggal' => ['required', 'date', 'after_or_equal:' . Carbon::now('Asia/Jakarta')->subDays(30)->toDateString(), 'before_or_equal:' . Carbon::now('Asia/Jakarta')->addDays(90)->toDateString()],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal'],
            'alasan' => ['required', 'string', 'max:2000'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'jenis.required' => 'Pilih jenis pengajuan.',
            'tanggal.required' => 'Tanggal mulai wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal pengajuan maksimal 30 hari ke belakang.',
            'tanggal.before_or_equal' => 'Tanggal mulai tidak boleh lebih dari 90 hari ke depan.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'alasan.required' => 'Alasan wajib diisi.',
            'bukti.mimes' => 'Bukti harus JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);

        $tanggalMulai = $data['tanggal'];
        $tanggalSelesai = $data['tanggal_selesai'] ?? $tanggalMulai;

        // Cegah pengajuan aktif dengan rentang tanggal yang saling bertumpuk.
        $overlap = PengajuanIzinSakit::where('siswa_id', $siswa->id)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->whereDate('tanggal', '<=', $tanggalSelesai)
            ->whereRaw('COALESCE(tanggal_selesai, tanggal) >= ?', [$tanggalMulai])
            ->exists();

        if ($overlap) {
            return back()->withErrors([
                'pengajuan' => 'Sudah ada pengajuan aktif pada rentang tanggal tersebut.',
            ])->withInput();
        }

        $path = null;

        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('bukti-pengajuan', 'local');
        }

        try {
            PengajuanIzinSakit::create([
                'siswa_id' => $siswa->id,
                'tanggal' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'jenis' => $data['jenis'],
                'alasan' => $data['alasan'],
                'bukti' => $path,
                'status' => 'menunggu',
            ]);
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $e;
        }

        User::where('role', 'guru_piket')->get()->each(function ($petugas) use ($siswa, $data) {
            $petugas->notify(new SistemNotification(
                'Pengajuan izin/sakit baru',
                $siswa->nama . ' mengajukan ' . $data['jenis'] . ' dan menunggu pemeriksaan.',
                '/guru-piket/pemeriksaan'
            ));
        });

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim dan menunggu pemeriksaan.');
    }
}
