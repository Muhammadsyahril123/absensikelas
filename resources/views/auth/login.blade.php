<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123b78">
    <title>Masuk — Absensi Kelas</title>
    <link rel="icon" href="{{ asset('images/logo-smk.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--school-blue:#123b78;--school-blue-2:#1e5aa6;--ink:#172b4d;--muted:#718096}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f4f7fb;color:var(--ink);font-family:system-ui,-apple-system,"Segoe UI",sans-serif}
        .login-shell{min-height:100vh;display:grid;grid-template-columns:minmax(0,1.12fr) minmax(390px,.88fr)}
        .school-panel{position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:clamp(2rem,5vw,5rem);color:#fff;background:linear-gradient(145deg,#0d2d5e 0%,#164b91 58%,#236bb7 100%)}
        .school-panel:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,transparent 49.8%,rgba(255,255,255,.045) 50%,transparent 50.2%),linear-gradient(transparent 49.8%,rgba(255,255,255,.045) 50%,transparent 50.2%);background-size:48px 48px;opacity:.45;pointer-events:none}
        .school-brand,.school-copy,.school-foot{position:relative;z-index:1}.school-brand{display:flex;align-items:center;gap:1rem}.school-brand img{width:68px;height:68px;object-fit:contain;background:#fff;border-radius:16px;padding:7px}.school-brand small{display:block;color:#c7dcf7;letter-spacing:.12em;text-transform:uppercase;font-size:.7rem;font-weight:700}.school-brand strong{font-size:1.05rem;line-height:1.3}.school-copy{max-width:650px;padding:4rem 0}.eyebrow{font-size:.75rem;letter-spacing:.18em;text-transform:uppercase;color:#b9d7fa;font-weight:700}.school-copy h1{font-size:clamp(2.25rem,4.5vw,4.5rem);line-height:1.06;letter-spacing:-.045em;font-weight:750;margin:1rem 0}.school-copy p{max-width:520px;color:#d8e7fa;font-size:1.03rem;line-height:1.8;margin:0}.school-line{width:64px;height:4px;background:#8fc5ff;border-radius:8px;margin:1.6rem 0}.school-foot{font-size:.78rem;color:#c7dcf7}
        .form-panel{display:flex;align-items:center;justify-content:center;padding:clamp(1.5rem,5vw,4.5rem);background:#fff}.login-box{width:100%;max-width:420px;animation:rise .55s ease both}.mobile-brand{display:none;align-items:center;gap:.75rem;margin-bottom:2.2rem}.mobile-brand img{width:46px;height:46px;object-fit:contain}.mobile-brand strong{font-size:.9rem}.login-kicker{color:var(--school-blue-2);font-size:.76rem;font-weight:750;letter-spacing:.12em;text-transform:uppercase}.login-box h2{font-size:clamp(1.8rem,3vw,2.25rem);font-weight:750;letter-spacing:-.04em;margin:.55rem 0}.login-desc{color:var(--muted);font-size:.94rem;margin-bottom:2rem}.form-label{font-size:.84rem;font-weight:650;color:#334766;margin-bottom:.5rem}.form-control{min-height:50px;border-color:#dce4ef;border-radius:10px;padding:.75rem .9rem}.form-control:focus{border-color:#3978c8;box-shadow:0 0 0 .22rem rgba(39,105,184,.13)}.password-wrap{position:relative}.password-wrap .form-control{padding-right:3.2rem}.password-toggle{position:absolute;right:.65rem;top:50%;transform:translateY(-50%);border:0;background:transparent;color:#527097;padding:.4rem}.submit-btn{min-height:51px;border:0;border-radius:10px;background:var(--school-blue);font-weight:700;letter-spacing:.01em;transition:background .2s,transform .2s}.submit-btn:hover{background:#1d5598;transform:translateY(-1px)}.login-note{font-size:.76rem;color:#8794a8;text-align:center;margin-top:2rem}
        @keyframes rise{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
        @media(max-width:850px){.login-shell{grid-template-columns:1fr}.school-panel{display:none}.form-panel{min-height:100vh;padding:1.5rem}.mobile-brand{display:flex}.login-box{max-width:440px}}
        @media(prefers-reduced-motion:reduce){*,*:before,*:after{animation:none!important;transition:none!important}}
    </style>
</head>
<body>
<div class="login-shell">
    <aside class="school-panel">
        <div class="school-brand">
            <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Informatika Sumedang">
            <div><small>Sistem Informasi Sekolah</small><strong>SMK Informatika Sumedang</strong></div>
        </div>
        <div class="school-copy">
            <div class="eyebrow">Portal Kehadiran Siswa</div>
            <h1>Disiplin hari ini,<br>lebih siap esok hari.</h1>
            <div class="school-line"></div>
            <p>Sistem Informasi Absensi Kelas untuk mendukung pencatatan kehadiran, pemantauan kelas, dan pengelolaan data sekolah secara terintegrasi.</p>
        </div>
        <div class="school-foot">&copy; {{ date('Y') }} SMK Informatika Sumedang</div>
    </aside>
    <main class="form-panel">
        <div class="login-box">
            <div class="mobile-brand">
                <img src="{{ asset('images/logo-smk.png') }}" alt="Logo sekolah">
                <strong>SMK Informatika Sumedang</strong>
            </div>
            <div class="login-kicker">Area Login</div>
            <h2>Selamat datang</h2>
            <p class="login-desc">Masuk menggunakan akun yang telah diberikan sekolah.</p>
            @if($errors->any())
                <div class="alert alert-danger py-2" role="alert">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="username">NIS / NIP / Username</label>
                    <input class="form-control" type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Masukkan username">
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Kata sandi</label>
                    <div class="password-wrap">
                        <input class="form-control" type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
                        <button class="password-toggle" type="button" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false">
                            <svg class="eye-on" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" hidden><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-3.1 3.9M6.2 6.2A16.7 16.7 0 0 0 2 12s3.6 7 10 7a10.8 10.8 0 0 0 4-.8"/></svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary submit-btn w-100">Masuk ke Sistem</button>
            </form>
            <div class="login-note">Sistem Informasi Absensi Kelas &bull; SMK Informatika Sumedang</div>
        </div>
    </main>
</div>
<script>
(() => {
    const input = document.getElementById('password');
    const button = document.getElementById('togglePassword');
    if (!input || !button) return;
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.querySelector('.eye-on').hidden = show;
        button.querySelector('.eye-off').hidden = !show;
        button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('aria-pressed', String(show));
    });
})();
</script>
</body>
</html>
