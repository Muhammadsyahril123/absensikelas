@extends('layouts.app')
@section('title', 'Dashboard Siswa')
@section('content')
<div class="smk-card">
    <h1 class="smk-title">Selamat datang, {{ auth()->user()->name ?? auth()->user()->username }}</h1>
    <p class="smk-sub">Siswa · Absensi berbasis lokasi</p>

    @if($absenHariIni)
        <div class="smk-alert {{ $absenHariIni->status === 'hadir' ? 'smk-alert-success' : 'smk-alert-warning' }}">
            Absensi hari ini:
            <strong>{{ strtoupper($absenHariIni->status) }}</strong>
            pukul {{ $absenHariIni->waktu_absen }}
        </div>
    @else
        <div class="smk-alert smk-alert-info">
            Anda belum absen hari ini.
        </div>
    @endif

    @unless($absenHariIni)
    <form id="form-absen" action="{{ route('absensi.absen') }}" method="POST" class="smk-stack">
        @csrf
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <input type="hidden" name="accuracy" id="accuracy">
        <button type="button" id="btn-absen" class="smk-btn smk-btn-block">Absen sekarang</button>
    </form>
    <p id="absen-status" class="smk-sub" style="margin-top:0.5rem"></p>
    @endunless
</div>

<div class="smk-grid">
    <a class="smk-menu" href="{{ route('absensi.riwayat') }}"><h3><i class="bi bi-clock-history"></i> Riwayat Absensi</h3><p>Riwayat kehadiran</p></a>
    <a class="smk-menu" href="{{ route('pengajuan.index') }}"><h3><i class="bi bi-calendar2-check"></i> Izin / Sakit</h3><p>Pengajuan izin atau sakit</p></a>
    <a class="smk-menu" href="{{ route('rekap-kelas.index') }}"><h3><i class="bi bi-clipboard-data"></i> Rekap Kelas</h3><p>Kehadiran sekelas</p></a>
    <a class="smk-menu" href="{{ route('dispensasi.siswa') }}"><h3><i class="bi bi-megaphone"></i> Dispensasi</h3><p>Informasi dispensasi</p></a>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const button = document.getElementById('btn-absen');
    const form = document.getElementById('form-absen');
    const status = document.getElementById('absen-status');
    if (!button || !form || !status) return;

    const showError = (message) => {
        status.textContent = message;
        button.disabled = false;
        button.textContent = 'Coba lagi';
    };

    const submitLocation = (position) => {
        document.getElementById('latitude').value = position.coords.latitude;
        document.getElementById('longitude').value = position.coords.longitude;
        document.getElementById('accuracy').value = Math.ceil(position.coords.accuracy || 0);
        status.textContent = 'Lokasi ditemukan. Mengirim absensi...';
        form.submit();
    };

    button.addEventListener('click', () => {
        if (!window.isSecureContext) {
            showError('Lokasi hanya dapat diakses melalui HTTPS atau localhost. Buka alamat situs yang aman.');
            return;
        }
        if (!navigator.geolocation) {
            showError('Browser ini belum mendukung layanan lokasi. Gunakan browser versi terbaru.');
            return;
        }

        button.disabled = true;
        button.textContent = 'Mencari lokasi...';
        status.textContent = 'Izinkan akses lokasi pada browser dan tunggu beberapa saat.';

        let fallbackUsed = false;
        const handleLocationError = (error) => {
            if (!fallbackUsed && error.code !== error.PERMISSION_DENIED) {
                fallbackUsed = true;
                status.textContent = 'Mencoba metode pencarian lokasi alternatif...';
                navigator.geolocation.getCurrentPosition(submitLocation, (secondError) => {
                    if (secondError.code === secondError.PERMISSION_DENIED) {
                        showError('Izin lokasi ditolak. Aktifkan izin lokasi untuk situs ini melalui pengaturan browser.');
                    } else if (secondError.code === secondError.POSITION_UNAVAILABLE) {
                        showError('Lokasi belum dapat ditentukan. Periksa layanan lokasi perangkat atau jaringan.');
                    } else {
                        showError('Lokasi belum berhasil diperoleh. Coba kembali atau gunakan perangkat dengan layanan lokasi aktif.');
                    }
                }, { enableHighAccuracy: false, timeout: 20000, maximumAge: 10000 });
                return;
            }
            if (error.code === error.PERMISSION_DENIED) {
                showError('Izin lokasi ditolak. Aktifkan izin lokasi untuk situs ini melalui pengaturan browser.');
            } else {
                showError('Lokasi belum dapat diperoleh. Periksa layanan lokasi perangkat dan coba kembali.');
            }
        };
        navigator.geolocation.getCurrentPosition(submitLocation, handleLocationError, {
            enableHighAccuracy: true, timeout: 12000, maximumAge: 0
        });
    });
})();
</script>
@endpush
