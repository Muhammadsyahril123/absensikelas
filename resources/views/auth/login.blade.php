<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Absensi Kelas</title>
    <link rel="icon" href="{{ asset('images/logo-smk.png') }}">
    <link href="{{ asset('css/smk-ui.css') }}" rel="stylesheet">
</head>
<body>
<div class="smk-login-page">
    <div class="smk-login-card">
        <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Informatika Sumedang">
        <h1>Absensi Kelas</h1>
        <p class="sub">SMK Informatika Sumedang</p>

        @if($errors->any())
            <div class="smk-alert smk-alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="smk-stack">
            @csrf
            <div>
                <label class="smk-label" for="username">NIS / NIP</label>
                <input class="smk-input" type="text" id="username" name="username"
                       value="{{ old('username') }}" required autofocus autocomplete="username">
            </div>
            <div>
                <label class="smk-label" for="password">Kata sandi</label>
                <div class="smk-password-field">
                    <input class="smk-input" type="password" id="password" name="password"
                           required autocomplete="current-password">
                    <button class="smk-password-toggle" type="button"
                            id="togglePassword" aria-label="Tampilkan kata sandi"
                            aria-pressed="false">
                        <svg class="password-eye" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="password-eye-off" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden>
                            <path d="m3 3 18 18"></path>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-3.1 3.9"></path>
                            <path d="M6.2 6.2A16.7 16.7 0 0 0 2 12s3.6 7 10 7a10.8 10.8 0 0 0 4-.8"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="smk-btn smk-btn-block">Masuk</button>
        </form>
    </div>
</div>
<style>
.smk-password-field { position: relative; }
.smk-password-field .smk-input { padding-right: 4.5rem; }
.smk-password-toggle {
    position: absolute; top: 50%; right: .75rem; transform: translateY(-50%);
    border: 0; background: transparent; color: #1769aa; font: inherit;
    font-weight: 600; cursor: pointer; padding: .35rem;
    display: inline-flex; align-items: center; justify-content: center;
}
.smk-password-toggle svg { width: 1.25rem; height: 1.25rem; }
.smk-password-toggle svg[hidden] { display: none; }
.smk-password-toggle:focus-visible { outline: 2px solid #1769aa; outline-offset: 2px; border-radius: 4px; }
</style>
<script>
(() => {
    const input = document.getElementById('password');
    const button = document.getElementById('togglePassword');
    if (!input || !button) return;

    button.addEventListener('click', () => {
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        button.querySelector('.password-eye').hidden = tampil;
        button.querySelector('.password-eye-off').hidden = !tampil;
        button.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('aria-pressed', String(tampil));
    });
})();
</script>
</body>
</html>
