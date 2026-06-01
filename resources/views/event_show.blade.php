@extends('layouts.app')
@section('title', $event->title)

@section('content')
<style>
    .det-wrap {
        max-width: 820px;
        margin: 0 auto;
        padding: 1.5rem 0 3rem;
    }

    .det-back {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 13px; font-weight: 600;
        color: var(--lav-muted); text-decoration: none;
        margin-bottom: 1.5rem; transition: color 0.15s;
    }
    .det-back:hover { color: var(--lav-700); }

    .det-poster-wrap {
        width: 100%; border-radius: 20px; overflow: hidden;
        border: 1px solid var(--lav-200);
        box-shadow: 0 8px 32px rgba(124,92,191,0.13);
        margin-bottom: 1.75rem;
        background: var(--lav-100);
        aspect-ratio: 16/7;
    }
    .det-poster-wrap img {
        width: 100%; height: 100%; object-fit: cover; display: block;
    }
    .det-poster-placeholder {
        width: 100%; height: 100%;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center; gap: 10px;
    }
    .det-poster-placeholder i { font-size: 52px; color: var(--lav-300); }
    .det-poster-placeholder span { font-size: 13px; color: var(--lav-300); }

    .det-card {
        background: #fff;
        border: 1px solid var(--lav-200);
        border-radius: 20px; overflow: hidden;
        box-shadow: 0 4px 24px rgba(124,92,191,0.08);
    }

    .det-card-header {
        background: linear-gradient(135deg, #ede8ff 0%, #f5f0ff 100%);
        border-bottom: 1px solid var(--lav-200);
        padding: 1.5rem 1.75rem;
    }

    .det-cat {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11.5px; font-weight: 600;
        background: var(--lav-600); color: #fff;
        border-radius: 7px; padding: 4px 11px;
        margin-bottom: 0.75rem;
    }

    .det-title {
        font-size: clamp(20px, 3vw, 26px);
        font-weight: 700; color: var(--lav-800);
        margin: 0 0 1rem; line-height: 1.3;
    }

    .det-pills {
        display: flex; flex-wrap: wrap; gap: 8px;
    }
    .det-pill {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; border: 1px solid var(--lav-200);
        border-radius: 10px; padding: 7px 14px;
        font-size: 13px; color: var(--lav-800);
    }
    .det-pill i { font-size: 14px; color: var(--lav-600); }
    .det-pill strong { font-weight: 600; }

    .det-desc-section { padding: 1.5rem 1.75rem; }

    .det-desc-label {
        display: flex; align-items: center; gap: 7px;
        font-size: 12px; font-weight: 700;
        color: var(--lav-600); text-transform: uppercase;
        letter-spacing: 0.07em; margin-bottom: 0.85rem;
    }
    .det-desc-label i { font-size: 14px; }

    .det-desc-body {
        font-size: 14.5px; line-height: 1.8;
        color: #3a2a5e; white-space: pre-line;
    }

    .det-card-footer {
        border-top: 1px solid var(--lav-100);
        padding: 1rem 1.75rem;
        background: var(--lav-50);
        display: flex; align-items: center;
        justify-content: space-between;
        flex-wrap: wrap; gap: 8px;
    }
    .det-footer-note {
        font-size: 12px; color: var(--lav-muted);
        display: flex; align-items: center; gap: 5px;
    }
    .det-footer-note i { font-size: 13px; }
    .det-back-sm {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 13px; font-weight: 600;
        color: var(--lav-muted); text-decoration: none;
        transition: color 0.15s;
    }
    .det-back-sm:hover { color: var(--lav-700); }
</style>

<div class="det-wrap">

    {{-- Tombol kembali --}}
    <a href="{{ route('events.katalog') }}" class="det-back">
        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
    </a>

    {{-- Poster besar --}}
    <div class="det-poster-wrap">
        @if($event->poster)
            <img src="{{ asset('storage/' . $event->poster) }}"
                 alt="Poster {{ $event->title }}">
        @else
            <div class="det-poster-placeholder">
                <i class="bi bi-image"></i>
                <span>Poster belum tersedia</span>
            </div>
        @endif
    </div>

    {{-- Card detail --}}
    <div class="det-card">

        {{-- Header: kategori + judul + pills --}}
        <div class="det-card-header">

            <div class="det-cat">
                <i class="bi bi-tag-fill"></i>
                {{ $event->category->name ?? 'Umum' }}
            </div>

            <h1 class="det-title">{{ $event->title }}</h1>

            <div class="det-pills">
                <div class="det-pill">
                    <i class="bi bi-calendar-event"></i>
                    <span>
                        <strong>Tanggal</strong>&nbsp;
                        {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}
                    </span>
                </div>
                <div class="det-pill">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>
                        <strong>Lokasi</strong>&nbsp;{{ $event->location }}
                    </span>
                </div>
                <div class="det-pill">
                    <i class="bi bi-people-fill"></i>
                    <span>
                        <strong>Kuota</strong>&nbsp;{{ number_format($event->quota) }} peserta
                    </span>
                </div>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="det-desc-section">
            <div class="det-desc-label">
                <i class="bi bi-file-text"></i> Deskripsi Acara
            </div>
            <div class="det-desc-body">{{ $event->description }}</div>
        </div>

        {{-- Footer --}}
        <div class="det-card-footer">
            <span class="det-footer-note">
                <i class="bi bi-clock"></i>
                Dipublikasikan {{ \Carbon\Carbon::parse($event->created_at)->diffForHumans() }}
            </span>
            <a href="{{ route('events.katalog') }}" class="det-back-sm">
                <i class="bi bi-grid-3x3-gap"></i> Lihat Acara Lain
            </a>
        </div>

    </div>
</div>
@endsection
