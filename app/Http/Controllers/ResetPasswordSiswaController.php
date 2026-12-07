<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ResetPasswordSiswaController extends Controller
{
    public function reset(Siswa $siswa): RedirectResponse
    {
        $user = Auth::user();

        abort_unless(
            $user->role === 'guru' && $user->guru,
            403,
            'Akses hanya untuk guru.'
        );

        $guru = $user->guru;

        $berwenang = $guru->kelasWali()
            ->where('kelas.id', $siswa->kelas_id)
            ->exists();

        abort_unless(
            $berwenang,
            403,
            'Lu bukan wali kelas siswa ini.'
        );

        $akunSiswa = $siswa->user;

        if (!$akunSiswa) {
            return back()->withErrors([
                'reset_password' => 'Akun siswa tidak ditemukan.',
            ]);
        }

        $passwordSementara = bin2hex(random_bytes(5));
        $akunSiswa->password = Hash::make($passwordSementara);
        $akunSiswa->wajib_ganti_password = true;
        $akunSiswa->save();

        return back()->with(
            'success',
            'Password sementara berhasil dibuat. Sampaikan kepada siswa secara langsung.'
        )->with('kredensial_reset', [
            'nis' => $siswa->nis,
            'nama' => $siswa->nama,
            'password' => $passwordSementara,
        ]);
    }
}