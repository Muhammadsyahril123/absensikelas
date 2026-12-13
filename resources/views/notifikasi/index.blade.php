@extends('layouts.app')
@section('title', 'Notifikasi')
@section('content')
<h1 class="smk-section-title"><i class="bi bi-bell"></i> Notifikasi</h1>
<p class="smk-section-sub">Informasi terbaru terkait absensi dan kegiatan sekolah.</p>
<div class="smk-card">
    <div class="smk-row" style="justify-content:space-between;align-items:center">
        <strong>Daftar pemberitahuan</strong>
        <form method="POST" action="{{ route('notifikasi.read-all') }}">@csrf @method('PATCH')
            <button class="smk-btn smk-btn-outline" type="submit">Tandai semua dibaca</button>
        </form>
    </div>
    @forelse($notifikasi as $item)
        <form method="POST" action="{{ route('notifikasi.read', $item->id) }}" class="notification-item {{ $item->read_at ? '' : 'is-unread' }}">
            @csrf @method('PATCH')
            <button type="submit" class="notification-open">
                <span class="notification-dot"></span>
                <span><strong>{{ $item->data['judul'] ?? 'Pemberitahuan' }}</strong><small>{{ $item->data['pesan'] ?? '' }}</small><small>{{ $item->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</small></span>
                <i class="bi bi-chevron-right"></i>
            </button>
        </form>
    @empty
        <div class="smk-alert smk-alert-info">Belum ada notifikasi.</div>
    @endforelse
    {{ $notifikasi->links() }}
</div>
@endsection
