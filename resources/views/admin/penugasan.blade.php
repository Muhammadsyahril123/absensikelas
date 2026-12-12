@extends('layouts.app')
@section('title', 'Penugasan Guru')
@section('content')
<a class="smk-back" href="{{ route('admin.dashboard') }}">← Dashboard Admin</a>
<h1 class="smk-section-title">Penugasan Guru ke Kelas</h1>
<p class="smk-section-sub">Tentukan guru wali kelas dan guru pengajar. Satu kelas hanya boleh memiliki satu wali kelas.</p>
<div class="smk-card">
<form method="POST" action="{{ route('admin.penugasan.store') }}" class="smk-stack">@csrf
<div class="smk-row">
<div><label class="smk-label">Guru</label><select class="smk-select" name="guru_id" required><option value="">Pilih guru</option>@foreach($guru as $g)<option value="{{ $g->id }}">{{ $g->nama }} ({{ $g->nip }})</option>@endforeach</select></div>
<div><label class="smk-label">Kelas</label><select class="smk-select" name="kelas_id" required><option value="">Pilih kelas</option>@foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach</select></div>
<div><label class="smk-label">Peran</label><select class="smk-select" name="peran" required><option value="wali_kelas">Wali Kelas</option><option value="pengajar">Guru Pengajar</option></select></div>
</div><button class="smk-btn smk-btn-primary">Simpan penugasan</button>
</form>
</div>
<div class="smk-card"><h2 class="smk-title">Daftar Penugasan</h2><div class="smk-table-wrap"><table class="smk-table"><thead><tr><th>Guru</th><th>Kelas</th><th>Peran</th><th>Aksi</th></tr></thead><tbody>
@forelse($penugasan as $p)<tr><td>{{ $p->nama_guru }}<br><small>{{ $p->nip }}</small></td><td>{{ $p->nama_kelas }}</td><td>{{ $p->peran === 'wali_kelas' ? 'Wali Kelas' : 'Pengajar' }}</td><td><form method="POST" action="{{ route('admin.penugasan.destroy', $p->id) }}" onsubmit="return confirm('Hapus penugasan ini?')">@csrf @method('DELETE')<button class="smk-btn smk-btn-danger">Hapus</button></form></td></tr>
@empty <tr><td colspan="4">Belum ada penugasan guru.</td></tr> @endforelse
</tbody></table></div></div>
@endsection
