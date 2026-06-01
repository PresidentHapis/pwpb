@extends('layouts.app')
@section('title', 'Login')

@section('content')
<style>
    .lv-root {
        min-height: calc(100vh - 130px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
        position: relative;
        overflow: hidden;
    }
    .lv-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(60px);
        opacity: 0.35;
        pointer-events: none;
    }
    .lv-orb-1 { width: 320px; height: 320px; background: #c4aff5; top: -80px; right: -60px; }
    .lv-orb-2 { width: 200px; height: 200px; background: #a78bdc; bottom: -60px; left: -40px; }

    .lv-card {
        background: rgba(255,255,255,0.88);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(187,174,224,0.45);
        border-radius: 24px;
        padding: 2.5rem 2.25rem;
        width: 100%;
        max-width: 440px;
        position: relative;
        box-shadow: 0 8px 40px rgba(106,77,168,0.1), 0 1px 0 rgba(255,255,255,0.9) inset;
        animation: lvSlideUp 0.5s cubic-bezier(.22,.68,0,1.2) both;
    }
    @keyframes lvSlideUp {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .lv-badge {
        position: absolute;
        top: -13px; left: 50%; transform: translateX(-50%);
        background: linear-gradient(135deg, #7c5cbf, #6a4da8);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        padding: 4px 16px;
        border-radius: 20px;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(106,77,168,0.3);
    }

    .lv-heading { font-size: 22px; font-weight: 700; color: #3d2a72; text-align: center; margin: 0 0 4px; }
    .lv-sub { font-size: 13px; color: #7c6aac; text-align: center; margin: 0 0 1.75rem; }

    .lv-divider { display: flex; align-items: center; gap: 10px; margin: 0 0 1.5rem; }
    .lv-divider-line { flex: 1; height: 1px; background: #d4c8f5; }
    .lv-divider-text { font-size: 11px; color: #bbaee0; font-weight: 700; letter-spacing: 0.5px; white-space: nowrap; }

    .lv-label {
        display: block;
        font-size: 12.5px; font-weight: 600;
        color: #6a4da8; margin-bottom: 6px; letter-spacing: 0.3px;
    }
    .lv-input-wrap { position: relative; margin-bottom: 1rem; }
    .lv-input-icon {
        position: absolute; left: 13px; top: 50%;
        transform: translateY(-50%); color: #bbaee0;
        pointer-events: none;
    }
    .lv-input {
        width: 100%; box-sizing: border-box;
        padding: 11px 14px 11px 40px;
        font-size: 14px; color: #3d2a72;
        background: rgba(250,248,255,0.85);
        border: 1.5px solid #d4c8f5;
        border-radius: 12px; outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    .lv-input::placeholder { color: #bbaee0; }
    .lv-input:focus {
        border-color: #7c5cbf;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(124,92,191,0.12);
    }
    .lv-toggle-pw {
        position: absolute; right: 13px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none; cursor: pointer;
        color: #bbaee0; padding: 0;
        transition: color 0.15s;
    }
    .lv-toggle-pw:hover { color: #7c5cbf; }

    .lv-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; }
    .lv-check-wrap { display: flex; align-items: center; gap: 7px; }
    .lv-check { width: 15px; height: 15px; accent-color: #7c5cbf; cursor: pointer; }
    .lv-check-label { font-size: 13px; color: #7c6aac; cursor: pointer; }
    .lv-forgot { font-size: 13px; font-weight: 600; color: #7c5cbf; text-decoration: none; }
    .lv-forgot:hover { color: #6a4da8; }

    .lv-btn {
        width: 100%; padding: 12px;
        font-size: 15px; font-weight: 700; color: #fff;
        background: linear-gradient(135deg, #7c5cbf 0%, #6a4da8 100%);
        border: none; border-radius: 14px; cursor: pointer;
        box-shadow: 0 4px 18px rgba(106,77,168,0.32);
        transition: transform 0.12s, box-shadow 0.12s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        margin-bottom: 1.25rem;
    }
    .lv-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 22px rgba(106,77,168,0.4); }
    .lv-btn:active { transform: scale(0.98); }

    .lv-register { text-align: center; font-size: 13px; color: #7c6aac; margin: 0; }
    .lv-register a { color: #7c5cbf; font-weight: 700; text-decoration: none; }
    .lv-register a:hover { color: #6a4da8; }
</style>

<div class="lv-root">
    <div class="lv-orb lv-orb-1"></div>
    <div class="lv-orb lv-orb-2"></div>

    <div class="lv-card">
        <div class="lv-badge">✦ Login</div>

        <h1 class="lv-heading">Selamat Datang</h1>
        <p class="lv-sub">Masuk untuk mengelola acara sekolah Anda</p>

        <div class="lv-divider">
            <div class="lv-divider-line"></div>
            <span class="lv-divider-text">MASUK DENGAN EMAIL</span>
            <div class="lv-divider-line"></div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 mb-3 rounded-3" style="font-size:13px;">
                <i class="bi bi-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <label class="lv-label" for="email">Alamat Email</label>
            <div class="lv-input-wrap">
                <span class="lv-input-icon">
                    <i class="bi bi-envelope" style="font-size:15px;"></i>
                </span>
                <input class="lv-input" id="email" type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="email@sekolah.sch.id" autofocus autocomplete="email" />
            </div>

            <label class="lv-label" for="password">Kata Sandi</label>
            <div class="lv-input-wrap">
                <span class="lv-input-icon">
                    <i class="bi bi-lock" style="font-size:15px;"></i>
                </span>
                <input class="lv-input" id="password" type="password" name="password"
                       placeholder="••••••••" autocomplete="current-password" />
                <button class="lv-toggle-pw" type="button"
                        onclick="togglePw()" aria-label="Tampilkan kata sandi">
                    <i class="bi bi-eye" id="eyeIcon" style="font-size:16px;"></i>
                </button>
            </div>

            <div class="lv-row">
                <div class="lv-check-wrap">
                    <input class="lv-check" type="checkbox" name="remember" id="remember" />
                    <label class="lv-check-label" for="remember">Ingat saya</label>
                </div>
                <a href="#" class="lv-forgot">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="lv-btn">
                <i class="bi bi-box-arrow-in-right" style="font-size:17px;"></i>
                Masuk ke Akun
            </button>
        </form>

        <p class="lv-register">
            Belum punya akun?
            <a href="/register">Daftar di sini</a>
        </p>
    </div>
</div>

<script>
    function togglePw() {
        const pw = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (pw.type === 'password') {
            pw.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pw.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>
@endsection
