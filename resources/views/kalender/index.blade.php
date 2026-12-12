@extends('layouts.app')
@section('title', 'Kalender Sekolah')
@section('content')
<a href="{{ route('admin.dashboard') }}" class="smk-back">Kembali</a>
<h1 class="smk-section-title">Kalender Hari Sekolah</h1>
@if(session('success'))<div class="smk-alert smk-alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="smk-alert smk-alert-danger">{{ session('error') }}</div>@endif
<p class="smk-section-sub">Senin–Jumat otomatis menjadi Hari Sekolah, sedangkan Sabtu–Minggu otomatis Libur. Admin dapat mengubah status tanggal tertentu dan menambahkan keterangan, misalnya libur nasional, kegiatan sekolah, atau hari belajar khusus.</p>
<div class="smk-card" style="margin-bottom:1rem">
<h2>Sinkronisasi Libur Nasional</h2>
<p class="smk-section-sub">Ambil data libur nasional dan cuti bersama dari API, lalu simpan ke database lokal. Entri manual Admin tidak akan ditimpa. Sabtu–Minggu tetap otomatis libur.</p>
<form method="POST" action="{{ route('admin.kalender.sinkronkan') }}" class="smk-row">
@csrf
<div><label class="smk-label">Tahun</label><input class="smk-input" type="number" name="tahun" min="2020" max="2100" value="{{ now('Asia/Jakarta')->year }}" required></div>
<button class="smk-btn smk-btn-primary" type="submit" onclick="return confirm('Sinkronkan data libur nasional dan cuti bersama untuk tahun ini?')">Sinkronkan Kalender</button>
</form>
<p class="smk-section-sub" style="margin-top:.5rem">Memerlukan API key di konfigurasi .env. Data yang sudah tersimpan tetap dapat digunakan saat internet/API tidak tersedia.</p>
</div>
<div class="smk-card">
<form method="POST" action="{{ route('admin.kalender.store') }}" class="smk-stack">
@csrf
<div><label class="smk-label">Tanggal</label><input class="smk-input" type="date" name="tanggal" required value="{{ old('tanggal', now('Asia/Jakarta')->toDateString()) }}"></div>
<div><label class="smk-label">Jenis tanggal</label><select class="smk-select" name="jenis" required><option value="hari_sekolah">Hari Sekolah</option><option value="libur">Libur</option></select></div>
<div><label class="smk-label">Keterangan (opsional)</label><input class="smk-input" name="keterangan" maxlength="150" placeholder="Contoh: Hari Lahir Pancasila / kegiatan sekolah / libur khusus"></div>
<button class="smk-btn smk-btn-primary">Simpan tanggal</button>
</form></div>
<div class="smk-card" style="margin-top:1rem"><form method="GET" class="smk-row"><div><label class="smk-label">Dari</label><input class="smk-input" type="date" name="mulai" value="{{ $tanggalMulai }}"></div><div><label class="smk-label">Sampai</label><input class="smk-input" type="date" name="akhir" value="{{ $tanggalAkhir }}"></div><button class="smk-btn smk-btn-outline">Tampilkan</button></form></div>
<div class="smk-table-wrap"><table class="smk-table"><thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>
@forelse($kalender as $item)<tr><td>{{ $item->tanggal->format('d-m-Y') }}</td><td>{{ $item->jenis === 'hari_sekolah' ? 'Hari Sekolah' : 'Libur' }}</td><td>{{ $item->keterangan ?: '-' }}</td><td><form method="POST" action="{{ route('admin.kalender.destroy', $item) }}" onsubmit="return confirm('Hapus tanggal ini?')">@csrf @method('DELETE')<button class="smk-btn smk-btn-danger">Hapus</button></form></td></tr>
@empty<tr><td colspan="4">Belum ada tanggal pada rentang ini.</td></tr>@endforelse
</tbody></table></div>
@endsection
