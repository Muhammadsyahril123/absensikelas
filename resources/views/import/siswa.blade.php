@extends('layouts.app')
@section('title', 'Import Siswa')

@section('content')
<h1 class="smk-section-title">Import Siswa</h1>
<p class="smk-section-sub">Upload CSV per kelas. Dari Excel: Simpan sebagai → CSV.</p>

<div class="smk-card smk-card-soft" style="margin-bottom:1rem">
    <strong>Format file</strong>
    <pre style="background:#f8fafc;padding:0.75rem;border-radius:10px;font-size:0.8rem;overflow:auto">nis,nama
2024001010,Budi Setiawan
2024001011,Ani Lestari</pre>
    <p style="margin:0.5rem 0 0;font-size:0.8rem;color:#64748b">Setiap akun mendapat password sementara acak dan wajib menggantinya saat login. Simpan hasil kredensial yang muncul setelah import.</p>
</div>

@if(session('kredensial_sementara') && count(session('kredensial_sementara')))
<div class="smk-card" style="margin-bottom:1rem"><strong>Daftar password sementara — tampil sekali</strong><p class="smk-sub">Salin dan serahkan secara pribadi kepada siswa. Jangan bagikan di grup umum.</p><div class="smk-table-wrap"><table class="smk-table"><thead><tr><th>NIS</th><th>Nama</th><th>Password sementara</th></tr></thead><tbody>@foreach(session('kredensial_sementara') as $akun)<tr><td>{{ $akun['nis'] }}</td><td>{{ $akun['nama'] }}</td><td><code>{{ $akun['password'] }}</code></td></tr>@endforeach</tbody></table></div></div>
@endif
<div class="smk-card">
    <form method="POST" action="{{ route('import.siswa.store') }}" enctype="multipart/form-data" class="smk-stack">
        @csrf
        <div>
            <label class="smk-label">Kelas tujuan</label>
            @if($kelas->count() === 1)
                <input type="hidden" name="kelas_id" value="{{ $kelas->first()->id }}">
                <div class="smk-input" aria-readonly="true">{{ $kelas->first()->nama_kelas }}</div>
                <small class="smk-sub">Kelas tujuan mengikuti penugasan wali kelas Anda.</small>
            @elseif($kelas->count() > 1)
                <select name="kelas_id" class="smk-select" required>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" @selected(old('kelas_id')==$k->id)>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            @else
                <div class="smk-alert smk-alert-info">Belum ada kelas yang ditugaskan sebagai wali kelas pada akun Anda.</div>
            @endif
        </div>
        <div>
            <label class="smk-label">File CSV</label>
            <input type="file" name="file" class="smk-input" accept=".csv,.txt" required>
        </div>
        <button type="submit" class="smk-btn smk-btn-primary">Import</button>
        <a href="{{ route('dashboard.guru') }}" class="smk-btn smk-btn-outline">Kembali</a>
    </form>
</div>
@endsection
