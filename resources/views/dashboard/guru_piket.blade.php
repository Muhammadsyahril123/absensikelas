@extends('layouts.app')
@section('title', 'Dashboard Guru Piket')
@section('content')
<div class="smk-card">
    <h1 class="smk-title">Selamat datang, {{ auth()->user()->name ?? auth()->user()->username }}</h1>
    <p class="smk-sub">Guru piket · Pemeriksaan dan pemantauan absensi harian</p>
</div>
<div class="smk-grid">
    <a class="smk-menu" href="{{ route('guru-piket.pemeriksaan') }}"><h3><i class="bi bi-clipboard-check"></i> Pemeriksaan Pengajuan</h3><p>Izin, sakit, dan keterlambatan siswa</p></a>
    <a class="smk-menu" href="{{ route('dispensasi.piket') }}"><h3><i class="bi bi-megaphone"></i> Dispensasi</h3><p>Catat dan kelola dispensasi siswa</p></a>
    <a class="smk-menu" href="{{ route('guru-piket.catatan') }}"><h3><i class="bi bi-journal-x"></i> Catatan Ketidakhadiran</h3><p>Tindak lanjut laporan ketidakhadiran saat pelajaran</p></a>
</div>
@endsection
