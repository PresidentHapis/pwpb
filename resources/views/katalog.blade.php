@extends('layouts.app')
@section('title', 'Katalog Acara')

@section('content')
<style>
    .ev-hero {
        text-align: center;
        padding: 2.5rem 1rem 2rem;
    }
    .ev-hero-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: var(--lav-100); color: var(--lav-700);
        border: 1px solid var(--lav-200);
        border-radius: 20px; padding: 4px 14px;
        font-size: 12px; font-weight: 600; margin-bottom: 1rem;
    }
    .ev-hero h1 {
        font-size: clamp(22px, 4vw, 34px);
        font-weight: 700; color: var(--lav-800); margin: 0 0 8px;
    }
    .ev-hero p { font-size: 14px; color: var(--lav-muted); margin: 0; }

    .ev-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.25rem;
        padding-bottom: 2.5rem;
    }

    .ev-card {
        background: #fff;
        border: 1px solid var(--lav-200);
        border-radius: 18px; overflow: hidden;
        box-shadow: 0 2px 12px rgba(124,92,191,0.07);
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex; flex-direction: column;
    }
    .ev-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 28px rgba(124,92,191,0.16);
    }

    .ev-poster {
        width: 100%; aspect-ratio: 16/9;
        object-fit: cover; display: block;
    }
    .ev-poster-placeholder {
        width: 100%; aspect-ratio: 16/9;
        background: linear-gradient(135deg, var(--lav-100), var(--lav-200));
        display: flex; align-items: center; justify-content: center;
    }
    .ev-poster-placeholder i { font-size: 36px; color: var(--lav-300); }

    .ev-body {
        padding: 1.1rem 1.25rem;
        flex: 1; display: flex; flex-direction: column; gap: 8px;
    }

    .ev-cat {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11px; font-weight: 600;
        background: var(--lav-100); color: var(--lav-700);
        border-radius: 6px; padding: 3px 9px; width: fit-content;
    }

    .ev-title {
        font-size: 15px; font-weight: 700; color: var(--lav-800); margin: 0;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
    }

    .ev-meta { display: flex; flex-direction: column; gap: 5px; }
    .ev-meta-item {
        display: flex; align-items: center; gap: 7px;
        font-size: 12.5px; color: var(--lav-muted);
    }
    .ev-meta-item i { font-size: 13px; color: var(--lav-300); width: 14px; text-align: center; }

    .ev-footer { padding: 0 1.25rem 1.25rem; }
    .ev-btn-detail {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        width: 100%; padding: 9px;
        font-size: 13px; font-weight: 600;
        color: var(--lav-700);
        background: var(--lav-100);
        border: 1.5px solid var(--lav-200);
        border-radius: 11px; text-decoration: none;
        transition: all 0.15s;
    }
    .ev-btn-detail:hover {
        background: var(--lav-600); color: #fff;
        border-color: var(--lav-600);
        box-shadow: 0 4px 14px rgba(124,92,191,0.3);
    }

    .ev-empty {
        text-align: center; padding: 4rem 1rem; grid-column: 1/-1;
    }
    .ev-empty-icon {
        width: 64px; height: 64px; border-radius: 18px;
        background: var(--lav-100);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1rem;
    }
    .ev-empty-icon i { font-size: 30px; color: var(--lav-300); }
    .ev-empty h5 { font-size: 16px; font-weight: 700; color: var(--lav-800); margin: 0 0 6px; }
    .ev-empty p  { font-size: 13px; color: var(--lav-muted); margin: 0; }
</style>

<div class="ev-hero">
    <div class="ev-hero-badge"><i class="bi bi-stars"></i> Acara Sekolah</div>
    <h1>Katalog Acara</h1>
    <p>Temukan dan ikuti berbagai acara seru dari sekolah kami</p>
</div>

<div class="ev-grid">
    @forelse($events as $event)
    <div class="ev-card">

        @if($event->poster)
            <img class="ev-poster"
                 src="{{ asset('storage/' . $event->poster) }}"
                 alt="{{ $event->title }}">
        @else
            <div class="ev-poster-placeholder">
                <i class="bi bi-image"></i>
            </div>
        @endif

        <div class="ev-body">
            <span class="ev-cat">
                <i class="bi bi-tag"></i>
                {{ $event->category->name ?? 'Umum' }}
            </span>

            <p class="ev-title">{{ $event->title }}</p>

            <div class="ev-meta">
                <div class="ev-meta-item">
                    <i class="bi bi-calendar3"></i>
                    {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}
                </div>
                <div class="ev-meta-item">
                    <i class="bi bi-geo-alt"></i>
                    {{ $event->location }}
                </div>
                <div class="ev-meta-item">
                    <i class="bi bi-people"></i>
                    Kuota {{ number_format($event->quota) }} peserta
                </div>
            </div>
        </div>

        <div class="ev-footer">
            {{-- Tombol yang bisa diklik, mengarah ke halaman detail --}}
            <a href="{{ route('events.show', $event->id) }}" class="ev-btn-detail">
                <i class="bi bi-arrow-right-circle"></i> Lihat Detail Acara
            </a>
        </div>

    </div>
    @empty
    <div class="ev-empty">
        <div class="ev-empty-icon"><i class="bi bi-calendar-x"></i></div>
        <h5>Belum ada acara</h5>
        <p>Pantau terus halaman ini untuk info acara terbaru.</p>
    </div>
    @endforelse
</div>
@endsection
