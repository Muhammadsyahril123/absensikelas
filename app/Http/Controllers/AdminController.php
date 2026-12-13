<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'jumlahGuru' => User::where('role', 'guru')->count(),
            'jumlahPiket' => User::where('role', 'guru_piket')->count(),
            'jumlahSiswa' => Siswa::count(),
            'jumlahKelas' => Kelas::count(),
            'hadirHariIni' => Absensi::whereDate('tanggal', now('Asia/Jakarta')->toDateString())->count(),
        ]);
    }

    public function guruIndex()
    {
        $guru = Guru::with('user')->whereHas('user', fn ($q) => $q->whereIn('role', ['guru', 'guru_piket']))
            ->withCount('kelas')->orderBy('nama')->get();

        return view('admin.guru', compact('guru'));
    }

    public function guruStore(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nip' => ['required', 'string', 'max:30', 'unique:guru,nip'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:guru,guru_piket'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'wajib_ganti_password' => false,
            ]);

            Guru::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'nama' => $data['nama'],
            ]);
        });

        return back()->with('success', 'Akun berhasil dibuat. Sampaikan username dan password awal kepada pemilik akun melalui jalur yang aman.');
    }

    public function guruUpdate(Request $request, Guru $guru)
    {
        abort_unless($guru->user && in_array($guru->user->role, ['guru', 'guru_piket'], true), 404);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nip' => ['required', 'string', 'max:30', Rule::unique('guru', 'nip')->ignore($guru->id)],
            'role' => ['required', 'in:guru,guru_piket'],
        ]);

        DB::transaction(function () use ($guru, $data) {
            $guru->update(['nama' => $data['nama'], 'nip' => $data['nip']]);
            $guru->user->update(['name' => $data['nama'], 'role' => $data['role']]);
            if ($data['role'] === 'guru_piket') {
                $guru->kelas()->detach();
            }
        });

        return back()->with('success', 'Data guru berhasil diperbarui.');
    }


    public function guruDestroy(Guru $guru)
    {
        abort_unless($guru->user && in_array($guru->user->role, ['guru', 'guru_piket'], true), 404);

        $userId = $guru->user_id;
        $punyaRiwayat = DB::table('catatan_absensi')->where('dibuat_oleh', $userId)->exists()
            || DB::table('catatan_absensi')->where('guru_pelapor_id', $userId)->exists()
            || DB::table('catatan_absensi')->where('ditindaklanjuti_oleh', $userId)->exists()
            || DB::table('dispensasi')->where('guru_piket_id', $userId)->exists()
            || DB::table('kalender_sekolah')->where('dibuat_oleh', $userId)->exists()
            || DB::table('pengajuan_izin_sakit')->where('diperiksa_oleh', $userId)->exists()
            || DB::table('pengajuan_keterlambatan')->where('diperiksa_oleh', $userId)->exists();

        if ($punyaRiwayat) {
            return back()->with('error', 'Akun tidak dapat dihapus karena sudah memiliki riwayat aktivitas. Ubah role atau nonaktifkan aksesnya agar riwayat tetap terjaga.');
        }

        DB::transaction(fn () => $guru->user->delete());
        return back()->with('success', 'Akun guru berhasil dihapus.');
    }

    public function kelasIndex()
    {
        $kelas = Kelas::withCount('siswa')->with(['guru' => fn ($q) => $q->orderBy('nama')])->orderBy('nama_kelas')->get();
        return view('admin.kelas', compact('kelas'));
    }

    public function kelasStore(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:20', 'unique:kelas,nama_kelas'],
            'jurusan' => ['required', 'string', 'max:10'],
        ]);
        Kelas::create($data);
        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function kelasUpdate(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:20', Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id)],
            'jurusan' => ['required', 'string', 'max:10'],
        ]);
        $kelas->update($data);
        return back()->with('success', 'Data kelas berhasil diperbarui.');
    }


    public function kelasDestroy(Kelas $kelas)
    {
        if ($kelas->siswa()->exists() || $kelas->guru()->exists() || DB::table('dispensasi')->where('kelas_id', $kelas->id)->exists()) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa atau penugasan guru. Pindahkan data terkait terlebih dahulu.');
        }

        $kelas->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    public function penugasanIndex()
    {
        $guru = Guru::with('user')->whereHas('user', fn ($q) => $q->where('role', 'guru'))->orderBy('nama')->get();
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $penugasan = DB::table('guru_kelas')->join('guru', 'guru.id', '=', 'guru_kelas.guru_id')
            ->join('users', 'users.id', '=', 'guru.user_id')
            ->join('kelas', 'kelas.id', '=', 'guru_kelas.kelas_id')
            ->where('users.role', 'guru')
            ->select('guru_kelas.id', 'guru.nama as nama_guru', 'guru.nip', 'kelas.nama_kelas', 'guru_kelas.peran')
            ->orderBy('kelas.nama_kelas')->orderBy('guru_kelas.peran')->get();

        return view('admin.penugasan', compact('guru', 'kelas', 'penugasan'));
    }

    public function penugasanStore(Request $request)
    {
        $data = $request->validate([
            'guru_id' => ['required', 'integer', Rule::exists('guru', 'id')->where(fn ($q) => $q->whereIn('user_id', User::where('role', 'guru')->select('id')))],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'peran' => ['required', 'in:wali_kelas,pengajar'],
        ]);

        DB::transaction(function () use ($data) {
            if ($data['peran'] === 'wali_kelas') {
                DB::table('guru_kelas')->where('kelas_id', $data['kelas_id'])->where('peran', 'wali_kelas')->delete();
            }

            DB::table('guru_kelas')->updateOrInsert(
                ['guru_id' => $data['guru_id'], 'kelas_id' => $data['kelas_id']],
                ['peran' => $data['peran'], 'updated_at' => now(), 'created_at' => now()]
            );
        });

        return back()->with('success', 'Penugasan guru berhasil disimpan.');
    }

    public function penugasanDestroy(int $id)
    {
        DB::table('guru_kelas')->where('id', $id)->delete();
        return back()->with('success', 'Penugasan guru berhasil dihapus.');
    }
}
