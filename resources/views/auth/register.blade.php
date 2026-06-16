@extends('layouts.public')

@section('title','Register')

@section('content')

<div class="auth-wrapper">
    <div class="auth-overlay"></div>

    {{-- KIRI: HERO --}}
    <div class="auth-hero">
        <div class="hero-badge">
            <span class="badge-dot"></span>
            Learning & Community Center
        </div>
        <div class="hero-text">
            <h2 class="hero-title">
                Bergabung &amp; Wujudkan<br>
                Masa Depan <em>Bersama</em>
            </h2>
            <p class="hero-desc">
                Daftarkan diri Anda untuk mengakses program pendidikan,
                agenda kegiatan, dan informasi terkini dari Yayasan Permata Batulicin.
            </p>
        </div>
    </div>

    {{-- KANAN: FORM --}}
    <div class="auth-panel">

        <div class="auth-brand">
            <div class="auth-brand-icon">
                <img src="{{ asset('images/logoyayasan.png') }}" alt="Logo Yayasan" style="width:100%;height:100%;object-fit:contain;">
            </div>
            <span class="auth-brand-name">Yayasan Permata Batulicin</span>
        </div>

        <div class="auth-head">
            <h1 class="auth-title">Buat Akun</h1>
            <p class="auth-subtitle">Isi data di bawah untuk mendaftar. Gratis &amp; mudah!</p>
        </div>

        @if ($errors->any())
            <div class="auth-alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                Terjadi kesalahan. Periksa kembali data Anda.
            </div>
        @endif

        <form method="POST" action="/register" class="auth-form">
            @csrf

            <div class="field-group">
                <label class="field-label">
                    <i class="bi bi-person me-1"></i> Nama Lengkap
                </label>
                <input type="text" name="name"
                       class="field-input @error('name') is-invalid @enderror"
                       placeholder="Nama lengkap Anda"
                       value="{{ old('name') }}" required>
                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field-group">
                <label class="field-label">
                    <i class="bi bi-envelope me-1"></i> Email
                </label>
                <input type="email" name="email"
                       class="field-input @error('email') is-invalid @enderror"
                       placeholder="contoh@email.com"
                       value="{{ old('email') }}" required>
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field-group">
                <label class="field-label">
                    <i class="bi bi-lock me-1"></i> Password
                </label>
                <div class="password-wrap">
                    <input type="password" name="password" id="password"
                           class="field-input input-password @error('password') is-invalid @enderror"
                           placeholder="Min. 6 karakter" required>
                    <span class="toggle-pw" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field-group">
                <label class="field-label">
                    <i class="bi bi-lock-fill me-1"></i> Konfirmasi Password
                </label>
                <div class="password-wrap">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="field-input input-password @error('password_confirmation') is-invalid @enderror"
                           placeholder="Ulangi password Anda" required>
                    <span class="toggle-pw" id="togglePasswordConfirm">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
                @error('password_confirmation')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-auth">
                <span class="btn-text">
                    <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                </span>
                <span class="btn-loader d-none">
                    <span class="spinner-border spinner-border-sm me-2"></span>
                    Memproses...
                </span>
            </button>

            <div class="auth-divider"><span>atau</span></div>

            <p class="auth-switch">
                Sudah punya akun?
                <a href="/login">Masuk di sini</a>
            </p>

        </form>

        <p class="auth-footer">© {{ date('Y') }} Yayasan Permata Batulicin. All rights reserved.</p>
    </div>
</div>

<style>
body, html { margin: 0; padding: 0; }

.auth-wrapper {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    font-family: 'Poppins', sans-serif;
    background: url('/images/BCC2.jpg') center/cover no-repeat;
}
.auth-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.54);
    z-index: 0;
}

/* ===== HERO KIRI ===== */
.auth-hero {
    flex: 1;
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 32px;
    padding: 110px 52px 52px;
}
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.13);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 999px;
    padding: 7px 18px;
    font-size: 12px;
    color: #fff;
    font-weight: 500;
    width: fit-content;
}
.badge-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #facc15;
    animation: pulse 2s infinite;
    flex-shrink: 0;
}
@keyframes pulse {
    0%,100% { opacity:1; }
    50%      { opacity:0.3; }
}
.hero-text { max-width: 500px; }
.hero-title {
    font-size: 34px;
    font-weight: 800;
    color: #fff;
    line-height: 1.18;
    margin-bottom: 16px;
    text-shadow: 0 2px 16px rgba(0,0,0,0.2);
}
.hero-title em {
    font-style: italic;
    color: #facc15;
    font-family: 'Georgia', serif;
    font-weight: 400;
}
.hero-desc {
    font-size: 14px;
    color: rgba(255,255,255,0.75);
    line-height: 1.85;
    margin-bottom: 0;
}

/* ===== PANEL KANAN ===== */
.auth-panel {
    width: 420px;
    min-width: 360px;
    position: relative;
    z-index: 1;
    background: rgba(0,0,0,0.38);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    border-left: 1px solid rgba(255,255,255,0.12);
    padding: 80px 44px 36px;
    display: flex;
    flex-direction: column;
}
.auth-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 28px;
}
.auth-brand-icon {
    width: 48px; height: 48px;
    border-radius: 11px;
    background: rgba(255,255,255,0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 6px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.3);
    flex-shrink: 0;
}
.auth-brand-name {
    font-size: 12px;
    font-weight: 700;
    color: #fff;
    line-height: 1.35;
    max-width: 160px;
}
.auth-head { margin-bottom: 20px; }
.auth-title {
    font-size: 24px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 5px;
}
.auth-subtitle {
    font-size: 13px;
    color: rgba(255,255,255,0.65);
    line-height: 1.6;
    margin: 0;
}
.auth-alert {
    background: rgba(254,226,226,0.15);
    border: 1px solid rgba(252,165,165,0.35);
    color: #fca5a5;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
    margin-bottom: 16px;
}
.field-group { margin-bottom: 14px; }
.field-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: rgba(255,255,255,0.82);
    margin-bottom: 6px;
}
.field-input {
    width: 100%;
    background: rgba(255,255,255,0.1);
    border: 1.5px solid rgba(255,255,255,0.18);
    border-radius: 9px;
    padding: 11px 14px;
    font-size: 13.5px;
    color: #fff;
    outline: none;
    transition: border-color .2s, background .2s;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
.field-input::placeholder { color: rgba(255,255,255,0.35); }
.field-input:focus {
    border-color: #facc15;
    background: rgba(255,255,255,0.14);
}
.field-input.is-invalid { border-color: #f87171; }
.field-error { font-size: 12px; color: #fca5a5; margin-top: 4px; }
.password-wrap { position: relative; }
.input-password { padding-right: 42px !important; }
.toggle-pw {
    position: absolute;
    right: 13px; top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: rgba(255,255,255,0.42);
    font-size: 14px;
    transition: color .2s;
}
.toggle-pw:hover { color: #facc15; }
.btn-auth {
    width: 100%;
    background: #facc15;
    color: #000;
    border: none;
    border-radius: 22px;
    padding: 12px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s, transform .15s, box-shadow .2s;
    box-shadow: 0 4px 16px rgba(250,204,21,0.3);
    font-family: 'Poppins', sans-serif;
    margin-top: 4px;
}
.btn-auth:hover {
    background: #eab308;
    transform: translateY(-1px);
    box-shadow: 0 6px 22px rgba(250,204,21,0.45);
}
.auth-divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 18px 0 14px;
}
.auth-divider::before, .auth-divider::after {
    content: ''; flex: 1;
    height: 1px;
    background: rgba(255,255,255,0.14);
}
.auth-divider span { color: rgba(255,255,255,0.38); font-size: 12px; white-space: nowrap; }
.auth-switch {
    text-align: center;
    font-size: 13px;
    color: rgba(255,255,255,0.62);
    margin: 0;
}
.auth-switch a { color: #facc15; font-weight: 700; text-decoration: none; }
.auth-switch a:hover { text-decoration: underline; }
.auth-footer {
    font-size: 10.5px;
    color: rgba(255,255,255,0.28);
    text-align: center;
    margin-top: auto;
    padding-top: 20px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 820px) {
    .auth-wrapper { flex-direction: column; }
    .auth-hero { padding: 90px 24px 28px; gap: 20px; }
    .hero-title { font-size: 28px; }
    .auth-panel {
        width: 100%; min-width: unset;
        border-left: none;
        border-top: 1px solid rgba(255,255,255,0.12);
        padding: 28px 24px 32px;
    }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    [["togglePassword","password"],["togglePasswordConfirm","password_confirmation"]].forEach(function([btnId,inputId]) {
        const toggle = document.getElementById(btnId);
        const input  = document.getElementById(inputId);
        const icon   = toggle.querySelector("i");
        toggle.addEventListener("click", function () {
            const isPw = input.getAttribute("type") === "password";
            input.setAttribute("type", isPw ? "text" : "password");
            icon.className = isPw ? "bi bi-eye-slash" : "bi bi-eye";
        });
    });
    const form = document.querySelector('.auth-form');
    form.addEventListener('submit', function () {
        document.querySelector('.btn-text').classList.add('d-none');
        document.querySelector('.btn-loader').classList.remove('d-none');
    });
});
</script>

@endsection