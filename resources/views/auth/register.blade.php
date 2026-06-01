@extends('layouts.app')
@section('title', 'Register')

@section('content')
<style>
    .lv-root {
        min-height: calc(100vh - 130px);
        display: flex; align-items: center; justify-content: center;
        padding: 2rem 1rem; position: relative; overflow: hidden;
    }
    .lv-orb { position: absolute; border-radius: 50%; filter: blur(60px); opacity: 0.32; pointer-events: none; }
    .lv-orb-1 { width: 300px; height: 300px; background: #c4aff5; top: -70px; left: -50px; }
    .lv-orb-2 { width: 220px; height: 220px; background: #a78bdc; bottom: -60px; right: -40px; }

    .lv-card {
        background: rgba(255,255,255,0.88);
        backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(187,174,224,0.45);
        border-radius: 24px; padding: 2.25rem 2.25rem 2rem;
        width: 100%; max-width: 440px; position: relative;
        box-shadow: 0 8px 40px rgba(106,77,168,0.1), 0 1px 0 rgba(255,255,255,0.9) inset;
        animation: lvUp 0.5s cubic-bezier(.22,.68,0,1.2) both;
    }
    @keyframes lvUp {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .lv-badge {
        position: absolute; top: -13px; left: 50%; transform: translateX(-50%);
        background: linear-gradient(135deg, #7c5cbf, #6a4da8);
        color: #fff; font-size: 11px; font-weight: 700;
        letter-spacing: 0.8px; padding: 4px 16px;
        border-radius: 20px; white-space: nowrap;
        box-shadow: 0 3px 10px rgba(106,77,168,0.3);
    }
    .lv-heading { font-size: 21px; font-weight: 700; color: #3d2a72; text-align: center; margin: 0 0 4px; }
    .lv-sub { font-size: 13px; color: #7c6aac; text-align: center; margin: 0 0 1.5rem; }
    .lv-divider { display: flex; align-items: center; gap: 10px; margin: 0 0 1.35rem; }
    .lv-divider-line { flex: 1; height: 1px; background: #d4c8f5; }
    .lv-divider-text { font-size: 11px; color: #bbaee0; font-weight: 700; letter-spacing: 0.5px; white-space: nowrap; }

    .lv-label { display: block; font-size: 12.5px; font-weight: 600; color: #6a4da8; margin-bottom: 6px; letter-spacing: 0.3px; }
    .lv-label-mt { margin-top: 0.85rem; }
    .lv-input-wrap { position: relative; margin-bottom: 0.9rem; }
    .lv-input-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #bbaee0; pointer-events: none; }
    .lv-input {
        width: 100%; box-sizing: border-box;
        padding: 11px 14px 11px 40px; font-size: 14px;
        color: #3d2a72; background: rgba(250,248,255,0.85);
        border: 1.5px solid #d4c8f5; border-radius: 12px; outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        font-family: inherit;
    }
    .lv-input::placeholder { color: #bbaee0; }
    .lv-input:focus { border-color: #7c5cbf; background: #fff; box-shadow: 0 0 0 4px rgba(124,92,191,0.12); }
    .lv-input.is-valid { border-color: #5dca9c; }
    .lv-input.is-error { border-color: #e2574a; }

    .lv-toggle-pw {
        position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
        background: none; border: none; cursor: pointer;
        color: #bbaee0; padding: 0; transition: color 0.15s;
    }
    .lv-toggle-pw:hover { color: #7c5cbf; }

    .lv-strength { margin-top: 6px; margin-bottom: 0.85rem; }
    .lv-strength-bars { display: flex; gap: 4px; margin-bottom: 4px; }
    .lv-strength-bar { flex: 1; height: 4px; border-radius: 4px; background: #e8e0f7; transition: background 0.25s; }
    .lv-strength-bar.weak   { background: #e2574a; }
    .lv-strength-bar.medium { background: #ef9f27; }
    .lv-strength-bar.strong { background: #5dca9c; }
    .lv-strength-label { font-size: 11.5px; color: #bbaee0; }

    .lv-match { font-size: 11.5px; margin-top: 5px; display: none; align-items: center; gap: 5px; }
    .lv-match.ok  { color: #27500a; display: flex; }
    .lv-match.err { color: #791f1f; display: flex; }

    .lv-btn {
        width: 100%; padding: 12px; font-size: 15px; font-weight: 700; color: #fff;
        background: linear-gradient(135deg, #7c5cbf 0%, #6a4da8 100%);
        border: none; border-radius: 14px; cursor: pointer;
        box-shadow: 0 4px 18px rgba(106,77,168,0.32);
        transition: transform 0.12s, box-shadow 0.12s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        margin: 1.1rem 0 1.1rem; font-family: inherit;
    }
    .lv-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 22px rgba(106,77,168,0.4); }
    .lv-btn:active { transform: scale(0.98); }

    .lv-login { text-align: center; font-size: 13px; color: #7c6aac; margin: 0; }
    .lv-login a { color: #7c5cbf; font-weight: 700; text-decoration: none; }
    .lv-login a:hover { color: #6a4da8; }
    .lv-terms { font-size: 11.5px; color: #bbaee0; text-align: center; margin: 0.6rem 0 0; }
    .lv-terms a { color: #7c5cbf; text-decoration: none; }
</style>

<div class="lv-root">
    <div class="lv-orb lv-orb-1"></div>
    <div class="lv-orb lv-orb-2"></div>

    <div class="lv-card">
        <div class="lv-badge">✦ DAFTAR AKUN BARU</div>

        <h1 class="lv-heading">Buat Akun</h1>
        <p class="lv-sub">Daftar sebagai panitia / admin acara sekolah</p>

        <div class="lv-divider">
            <div class="lv-divider-line"></div>
            <span class="lv-divider-text">ISI DATA DIRI</span>
            <div class="lv-divider-line"></div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 mb-3 rounded-3" style="font-size:13px;">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf

            <label class="lv-label" for="name">Nama Lengkap</label>
            <div class="lv-input-wrap">
                <span class="lv-input-icon"><i class="bi bi-person" style="font-size:15px;"></i></span>
                <input class="lv-input" id="name" type="text" name="name"
                       value="{{ old('name') }}" placeholder="Nama lengkapmu" autofocus />
            </div>

            <label class="lv-label" for="email">Alamat Email</label>
            <div class="lv-input-wrap">
                <span class="lv-input-icon"><i class="bi bi-envelope" style="font-size:15px;"></i></span>
                <input class="lv-input" id="email" type="email" name="email"
                       value="{{ old('email') }}" placeholder="email@sekolah.sch.id" />
            </div>

            <label class="lv-label" for="password">Kata Sandi</label>
            <div class="lv-input-wrap">
                <span class="lv-input-icon"><i class="bi bi-lock" style="font-size:15px;"></i></span>
                <input class="lv-input" id="password" type="password" name="password"
                       placeholder="Min. 8 karakter" oninput="checkStrength(this.value)" />
                <button class="lv-toggle-pw" type="button" onclick="togglePw('password','eye1')" aria-label="Tampilkan kata sandi">
                    <i class="bi bi-eye" id="eye1" style="font-size:16px;"></i>
                </button>
            </div>
            <div class="lv-strength">
                <div class="lv-strength-bars">
                    <div class="lv-strength-bar" id="sb1"></div>
                    <div class="lv-strength-bar" id="sb2"></div>
                    <div class="lv-strength-bar" id="sb3"></div>
                    <div class="lv-strength-bar" id="sb4"></div>
                </div>
                <span class="lv-strength-label" id="slabel">Masukkan kata sandi</span>
            </div>

            <label class="lv-label lv-label-mt" for="password_confirmation">Konfirmasi Kata Sandi</label>
            <div class="lv-input-wrap">
                <span class="lv-input-icon"><i class="bi bi-shield-lock" style="font-size:15px;"></i></span>
                <input class="lv-input" id="password_confirmation" type="password"
                       name="password_confirmation" placeholder="Ulangi kata sandi"
                       oninput="checkMatch()" />
                <button class="lv-toggle-pw" type="button" onclick="togglePw('password_confirmation','eye2')" aria-label="Tampilkan konfirmasi">
                    <i class="bi bi-eye" id="eye2" style="font-size:16px;"></i>
                </button>
            </div>
            <div class="lv-match" id="matchMsg"></div>

            <button type="submit" class="lv-btn">
                <i class="bi bi-person-plus" style="font-size:17px;"></i>
                Daftar Sekarang
            </button>
        </form>

        <p class="lv-login">Sudah punya akun? <a href="/login">Login di sini</a></p>
        <p class="lv-terms">Dengan mendaftar, kamu menyetujui <a href="#">Syarat & Ketentuan</a> kami.</p>
    </div>
</div>

<script>
    function togglePw(id, eyeId) {
        var el = document.getElementById(id);
        var icon = document.getElementById(eyeId);
        var show = el.type === 'password';
        el.type = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    }

    function checkStrength(val) {
        var bars = ['sb1','sb2','sb3','sb4'].map(function(id){ return document.getElementById(id); });
        var label = document.getElementById('slabel');
        bars.forEach(function(b){ b.className = 'lv-strength-bar'; });

        if (!val) { label.textContent = 'Masukkan kata sandi'; label.style.color = '#bbaee0'; return; }

        var score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        var cls = score <= 1 ? 'weak' : score <= 2 ? 'medium' : 'strong';
        var texts = { 1:'Lemah', 2:'Cukup', 3:'Kuat', 4:'Sangat Kuat' };
        var colors = { weak:'#791f1f', medium:'#633806', strong:'#27500a' };

        for (var i = 0; i < score; i++) bars[i].classList.add(cls);
        label.textContent = texts[score] || '';
        label.style.color = colors[cls] || '#bbaee0';
        checkMatch();
    }

    function checkMatch() {
        var pw  = document.getElementById('password').value;
        var pc  = document.getElementById('password_confirmation').value;
        var msg = document.getElementById('matchMsg');
        var inp = document.getElementById('password_confirmation');
        if (!pc) { msg.className = 'lv-match'; inp.className = 'lv-input'; return; }
        if (pw === pc) {
            msg.className = 'lv-match ok';
            msg.innerHTML = '<i class="bi bi-check-circle" style="font-size:13px;"></i> Kata sandi cocok';
            inp.className = 'lv-input is-valid';
        } else {
            msg.className = 'lv-match err';
            msg.innerHTML = '<i class="bi bi-x-circle" style="font-size:13px;"></i> Kata sandi tidak cocok';
            inp.className = 'lv-input is-error';
        }
    }
</script>
@endsection
