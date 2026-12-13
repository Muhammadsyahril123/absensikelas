@extends('layouts.app')
@section('title', 'Kelola Kelas')
@section('content')
<a class="smk-back" href="{{ route('admin.dashboard') }}">← Dashboard Admin</a>
<h1 class="smk-section-title">Kelola Kelas</h1>
<p class="smk-section-sub">Kelola daftar kelas yang digunakan dalam pencatatan absensi.</p>
<div class="smk-card">
    <h2 class="smk-title">Tambah Kelas</h2>
    <form method="POST" action="{{ route('admin.kelas.store') }}" class="smk-row">@csrf
        <div><label class="smk-label">Nama kelas</label><input class="smk-input" name="nama_kelas" placeholder="Contoh: XII RPL 1" maxlength="20" required></div>
        <div><label class="smk-label">Jurusan</label><input class="smk-input" name="jurusan" placeholder="Contoh: RPL" maxlength="10" required></div>
        <button class="smk-btn smk-btn-primary">Tambah kelas</button>
    </form>
</div>
<div class="smk-card"><h2 class="smk-title">Daftar Kelas</h2><div class="smk-table-wrap"><table class="smk-table"><thead><tr><th>Kelas</th><th>Jurusan</th><th>Jumlah siswa</th><th>Perbarui</th><th>Hapus</th></tr></thead><tbody>
@forelse($kelas as $item)
<tr><td>{{ $item->nama_kelas }}</td><td>{{ $item->jurusan }}</td><td>{{ $item->siswa_count }}</td><td>
<form method="POST" action="{{ route('admin.kelas.update', $item) }}" class="smk-stack">@csrf @method('PUT')
<input class="smk-input" name="nama_kelas" value="{{ $item->nama_kelas }}" required maxlength="20" aria-label="Nama kelas">
<input class="smk-input" name="jurusan" value="{{ $item->jurusan }}" required maxlength="10" aria-label="Jurusan">
<button class="smk-btn smk-btn-secondary">Simpan perubahan</button></form></td><td>
<form method="POST" action="{{ route('admin.kelas.destroy', $item) }}" onsubmit="return confirm('Hapus kelas ini? Kelas yang masih memiliki siswa atau guru tidak dapat dihapus.')">@csrf @method('DELETE')
<button class="smk-btn smk-btn-danger" type="submit">Hapus</button></form></td></tr>
@empty <tr><td colspan="5">Belum ada kelas.</td></tr> @endforelse
</tbody></table></div></div>
@endsection
