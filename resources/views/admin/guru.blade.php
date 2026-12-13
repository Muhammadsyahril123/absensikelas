@extends('layouts.app')
@section('title', 'Kelola Guru')
@section('content')
<a class="smk-back" href="{{ route('admin.dashboard') }}">← Dashboard Admin</a>
<h1 class="smk-section-title">Kelola Guru</h1>
<p class="smk-section-sub">Buat akun guru dan perbarui identitas/NIP. Akun guru piket yang sudah ada tetap dikelola sebagai role terpisah.</p>
<div class="smk-card">
    <h2 class="smk-title">Tambah Guru</h2>
    <form method="POST" action="{{ route('admin.guru.store') }}" class="smk-stack">
        @csrf
        <div class="smk-row">
            <div><label class="smk-label">Nama guru</label><input class="smk-input" name="nama" value="{{ old('nama') }}" required maxlength="100"></div>
            <div><label class="smk-label">NIP</label><input class="smk-input" name="nip" value="{{ old('nip') }}" required maxlength="30"></div>
        </div>
        <div class="smk-row">
            <div><label class="smk-label">Username login</label><input class="smk-input" name="username" value="{{ old('username') }}" required maxlength="50"></div>
            <div><label class="smk-label">Password awal (min. 8 karakter)</label><input class="smk-input" type="password" name="password" required minlength="8" autocomplete="new-password"></div>
            <div><label class="smk-label">Jenis akun</label><select class="smk-select" name="role" required><option value="guru">Guru</option><option value="guru_piket">Guru Piket</option></select></div>
        </div>
        <button class="smk-btn smk-btn-primary">Buat akun guru</button>
    </form>
</div>
<div class="smk-card">
    <h2 class="smk-title">Daftar Guru</h2>
    <div class="smk-table-wrap"><table class="smk-table"><thead><tr><th>Nama</th><th>NIP</th><th>Username</th><th>Role</th><th>Kelas ditugaskan</th><th>Perbarui</th><th>Hapus</th></tr></thead><tbody>
    @forelse($guru as $item)
        <tr><td>{{ $item->nama }}</td><td>{{ $item->nip }}</td><td>{{ $item->user->username }}</td><td>{{ $item->user->role === 'guru_piket' ? 'Guru Piket' : 'Guru' }}</td><td>{{ $item->kelas_count }}</td><td>
            <form method="POST" action="{{ route('admin.guru.update', $item) }}" class="smk-stack">@csrf @method('PUT')
                <input class="smk-input" name="nama" value="{{ $item->nama }}" required aria-label="Nama guru">
                <input class="smk-input" name="nip" value="{{ $item->nip }}" required aria-label="NIP guru">
                <select class="smk-select" name="role" required><option value="guru" @selected($item->user->role === 'guru')>Guru</option><option value="guru_piket" @selected($item->user->role === 'guru_piket')>Guru Piket</option></select>
                <button class="smk-btn smk-btn-secondary">Simpan perubahan</button>
            </form>
        </td><td>
            <form method="POST" action="{{ route('admin.guru.destroy', $item) }}" onsubmit="return confirm('Hapus akun guru ini? Riwayat aktivitas akan dipertahankan dan dapat mencegah penghapusan.')">
                @csrf @method('DELETE')
                <button class="smk-btn smk-btn-danger" type="submit">Hapus</button>
            </form>
        </td></tr>
    @empty <tr><td colspan="7">Belum ada data guru.</td></tr> @endforelse
    </tbody></table></div>
</div>
@endsection
