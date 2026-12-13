@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="smk-card">
    <span class="badge-role">ADMINISTRATOR</span>
    <h1 class="smk-title">Dashboard Administrasi</h1>
    <p class="smk-sub">Kelola data utama dan konfigurasi Sistem Informasi Absensi Kelas.</p>
</div>
<div class="smk-grid" style="margin-bottom:1rem">
    <div class="smk-card"><div class="smk-sub">Guru</div><div class="smk-title">{{ $jumlahGuru }}</div></div>
    <div class="smk-card"><div class="smk-sub">Guru Piket</div><div class="smk-title">{{ $jumlahPiket }}</div></div>
    <div class="smk-card"><div class="smk-sub">Siswa</div><div class="smk-title">{{ $jumlahSiswa }}</div></div>
    <div class="smk-card"><div class="smk-sub">Kelas</div><div class="smk-title">{{ $jumlahKelas }}</div></div>
    <div class="smk-card"><div class="smk-sub">Absensi hari ini</div><div class="smk-title">{{ $hadirHariIni }}</div></div>
</div>
<h2 class="smk-section-title">Manajemen Sistem</h2>
<p class="smk-section-sub">Pengaturan utama hanya dapat diakses oleh admin.</p>
<div class="smk-grid">
    <a class="smk-menu" href="{{ route('admin.guru.index') }}"><h3><i class="bi bi-person-badge"></i> Kelola Guru</h3><p>Tambah guru dan perbarui data guru.</p></a>
    <a class="smk-menu" href="{{ route('admin.kelas.index') }}"><h3><i class="bi bi-building"></i> Kelola Kelas</h3><p>Tambah dan perbarui data kelas.</p></a>
    <a class="smk-menu" href="{{ route('admin.penugasan.index') }}"><h3><i class="bi bi-diagram-3"></i> Penugasan Guru</h3><p>Tentukan wali kelas dan guru pengajar.</p></a>
    <a class="smk-menu" href="{{ route('admin.pengaturan.edit') }}"><h3>Pengaturan Absensi</h3><p>Lokasi sekolah, radius GPS, dan jam absensi.</p></a>
    <a class="smk-menu" href="{{ route('admin.kalender.index') }}"><h3><i class="bi bi-calendar3"></i> Kalender Sekolah</h3><p>Atur hari sekolah dan hari libur.</p></a>
</div>
@endsection
