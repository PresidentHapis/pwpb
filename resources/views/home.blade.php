@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

<style>
    :root {
        --lav-50:    #faf8ff;
        --lav-100:   #ede8ff;
        --lav-200:   #d4c8f5;
        --lav-300:   #bbaee0;
        --lav-600:   #7c5cbf;
        --lav-700:   #6a4da8;
        --lav-800:   #3d2a72;
        --lav-text:  #6b549e;
        --lav-muted: #7c6aac;
    }

    .lav-page {
        min-height: 100vh;
        background: linear-gradient(160deg, #f0ebff 0%, #faf8ff 50%, #f3eeff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1rem;
    }

    .lav-hero-card {
        background: #fff;
        border: 1px solid var(--lav-200);
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(124, 92, 191, 0.1), 0 1px 4px rgba(124, 92, 191, 0.06);
        padding: 3rem 2.5rem;
        text-align: center;
        max-width: 520px;
        width: 100%;
    }

    .lav-hero-icon {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        background: var(--lav-100);
        border: 1px solid var(--lav-200);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
    }

    .lav-hero-icon i {
        font-size: 28px;
        color: var(--lav-600);
    }

    .lav-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 500;
        color: var(--lav-text);
        background: var(--lav-100);
        border: 0.5px solid var(--lav-200);
        border-radius: 20px;
        padding: 4px 14px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 1.25rem;
    }

    .lav-hero-title {
        font-size: 26px;
        font-weight: 700;
        color: var(--lav-800);
        margin: 0 0 0.75rem;
    }

    .lav-hero-sub {
        font-size: 14px;
        color: var(--lav-muted);
        margin: 0 0 1.5rem;
        line-height: 1.6;
    }

    .lav-hero-sub strong {
        color: var(--lav-800);
    }

    .lav-divider {
        border: none;
        border-top: 1px solid var(--lav-200);
        margin: 1.5rem 0;
    }

    .lav-btn-hero {
        background: var(--lav-600);
        border: none;
        border-radius: 12px;
        padding: 11px 28px;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 4px 12px rgba(124, 92, 191, 0.35);
        transition: background 0.15s, transform 0.1s;
    }

    .lav-btn-hero:hover {
        background: var(--lav-700);
        color: #fff;
        transform: translateY(-1px);
    }

    .lav-btn-hero i { font-size: 16px; }
</style>

<div class="lav-page">
    <div class="lav-hero-card">

        {{-- Icon --}}
        <div class="lav-hero-icon">
            <i class="bi bi-calendar-event"></i>
        </div>

        {{-- Badge --}}
        <div class="lav-badge">
            <i class="bi bi-house"></i> Beranda
        </div>

        {{-- Judul --}}
        <h1 class="lav-hero-title">Selamat Datang!</h1>

        {{-- Deskripsi --}}
        <p class="lav-hero-sub">
            Sistem Pendaftaran Event Resmi<br>
            <strong>SMK Plus Pelita Nusantara</strong>
        </p>

        <hr class="lav-divider">

        {{-- CTA --}}
        <a href="/dashboard" class="lav-btn-hero">
            <i class="bi bi-grid-3x3-gap"></i>
            Masuk Dashboard
        </a>

    </div>
</div>

@endsection
