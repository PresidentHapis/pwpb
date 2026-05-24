@extends('layouts.app')
@section('title', 'Manajemen Acara')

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
        padding: 2.5rem 1rem;
    }

    .lav-wrap {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
    }

    /* ── Top bar ── */
    .lav-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 1.25rem;
        flex-wrap: wrap;
    }

    .lav-topbar-left { display: flex; flex-direction: column; gap: 2px; }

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
        padding: 4px 12px;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        width: fit-content;
        margin-bottom: 4px;
    }

    .lav-page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--lav-800);
        margin: 0;
        line-height: 1.2;
    }

    .lav-page-sub {
        font-size: 13px;
        color: var(--lav-muted);
        margin: 0;
    }

    .lav-btn-add {
        background: var(--lav-600);
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 4px 12px rgba(124, 92, 191, 0.35);
        transition: background 0.15s, transform 0.1s;
        white-space: nowrap;
    }

    .lav-btn-add:hover {
        background: var(--lav-700);
        color: #fff;
        transform: translateY(-1px);
    }

    .lav-btn-add i { font-size: 15px; }

    /* ── Alert ── */
    .lav-alert {
        background: #f0faf4;
        border: 1px solid #a8dfc0;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 1.25rem;
        font-size: 13.5px;
        color: #1a6640;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .lav-alert-left { display: flex; align-items: center; gap: 8px; }
    .lav-alert i { font-size: 16px; }

    .lav-alert-close {
        background: none;
        border: none;
        font-size: 16px;
        color: #1a6640;
        cursor: pointer;
        opacity: 0.6;
        padding: 0;
        line-height: 1;
    }

    .lav-alert-close:hover { opacity: 1; }

    /* ── Card ── */
    .lav-card {
        background: #fff;
        border: 1px solid var(--lav-200);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(124, 92, 191, 0.1), 0 1px 4px rgba(124, 92, 191, 0.06);
    }

    /* ── Table ── */
    .lav-table-wrap { overflow-x: auto; }

    .lav-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .lav-table thead tr {
        background: linear-gradient(135deg, #ede8ff 0%, #f5f0ff 100%);
        border-bottom: 1px solid var(--lav-200);
    }

    .lav-table thead th {
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 600;
        color: var(--lav-text);
        text-transform: uppercase;
        letter-spacing: 0.07em;
        white-space: nowrap;
    }

    .lav-table thead th.center { text-align: center; }
    .lav-table thead th.start  { text-align: left; }

    .lav-table tbody tr {
        border-bottom: 1px solid var(--lav-100);
        transition: background 0.12s;
    }

    .lav-table tbody tr:last-child { border-bottom: none; }
    .lav-table tbody tr:hover { background: var(--lav-50); }

    .lav-table td {
        padding: 14px 16px;
        color: #2d1f55;
        vertical-align: middle;
    }

    .lav-table td.center { text-align: center; }
    .lav-table td.start  { text-align: left; }

    /* ── Poster thumbnail ── */
    .lav-thumb {
        width: 54px;
        height: 54px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid var(--lav-200);
        display: block;
        margin: 0 auto;
    }

    .lav-no-img {
        width: 54px;
        height: 54px;
        border-radius: 10px;
        background: var(--lav-100);
        border: 1px dashed var(--lav-300);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .lav-no-img i { font-size: 20px; color: var(--lav-300); }

    /* ── Judul ── */
    .lav-title-cell { font-weight: 600; color: var(--lav-800); }

    /* ── Badges ── */
    .lav-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-weight: 500;
        border-radius: 20px;
        padding: 4px 10px;
        white-space: nowrap;
    }

    .lav-pill-cat {
        background: var(--lav-100);
        color: var(--lav-text);
        border: 1px solid var(--lav-200);
    }

    .lav-pill-quota {
        background: #f0faf4;
        color: #1a6640;
        border: 1px solid #a8dfc0;
    }

    /* ── Date & location ── */
    .lav-date { font-weight: 600; color: var(--lav-800); font-size: 13px; display: block; }
    .lav-loc  { font-size: 12px; color: var(--lav-muted); display: block; margin-top: 2px; }

    /* ── Action buttons ── */
    .lav-actions { display: flex; align-items: center; justify-content: center; gap: 6px; }

    .lav-btn-edit {
        background: var(--lav-100);
        border: 1px solid var(--lav-200);
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 500;
        color: var(--lav-text);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: background 0.15s, border-color 0.15s;
    }

    .lav-btn-edit:hover {
        background: var(--lav-200);
        border-color: var(--lav-300);
        color: var(--lav-800);
    }

    .lav-btn-delete {
        background: #fff0f4;
        border: 1px solid #f5c0cf;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 500;
        color: #b54b7a;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: background 0.15s;
    }

    .lav-btn-delete:hover { background: #ffe0ea; border-color: #e8a0b8; }

    /* ── Empty state ── */
    .lav-empty {
        padding: 4rem 1rem;
        text-align: center;
    }

    .lav-empty-icon {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        background: var(--lav-100);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .lav-empty-icon i { font-size: 28px; color: var(--lav-300); }
    .lav-empty h6 { font-size: 15px; font-weight: 600; color: var(--lav-800); margin-bottom: 4px; }
    .lav-empty p  { font-size: 13px; color: var(--lav-muted); margin: 0; }

    /* ── Table footer ── */
    .lav-table-footer {
        padding: 12px 16px;
        border-top: 1px solid var(--lav-100);
        background: var(--lav-50);
        font-size: 12px;
        color: var(--lav-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }
</style>

<div class="lav-page">
    <div class="lav-wrap">

        {{-- Top bar --}}
        <div class="lav-topbar">
            <div class="lav-topbar-left">
                <div class="lav-badge"><i class="bi bi-grid-3x3-gap"></i> Dashboard &rsaquo; Acara</div>
                <h1 class="lav-page-title">Manajemen Acara</h1>
                <p class="lav-page-sub">Kelola seluruh data acara yang terdaftar</p>
            </div>
            <a href="/event/create" class="lav-btn-add">
                <i class="bi bi-plus-lg"></i> Tambah Acara Baru
            </a>
        </div>

        {{-- Alert sukses --}}
        @if(session('success'))
        <div class="lav-alert" id="lavAlert">
            <div class="lav-alert-left">
                <i class="bi bi-check-circle-fill"></i>
                <span><strong>Sukses!</strong> {{ session('success') }}</span>
            </div>
            <button class="lav-alert-close" onclick="document.getElementById('lavAlert').remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
        @endif

        {{-- Table card --}}
        <div class="lav-card">
            <div class="lav-table-wrap">
                <table class="lav-table">
                    <thead>
                        <tr>
                            <th class="center" style="width:5%">No</th>
                            <th class="center" style="width:8%">Poster</th>
                            <th class="start">Judul Acara</th>
                            <th class="center">Kategori</th>
                            <th class="center">Tanggal &amp; Lokasi</th>
                            <th class="center">Kuota</th>
                            <th class="center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                        <tr>
                            {{-- No --}}
                            <td class="center">{{ $loop->iteration }}</td>

                            {{-- Poster --}}
                            <td class="center">
                                @if($event->poster)
                                    <img src="{{ asset('storage/' . $event->poster) }}"
                                        class="lav-thumb" alt="Poster {{ $event->title }}">
                                @else
                                    <div class="lav-no-img">
                                        <i class="bi bi-image-alt"></i>
                                    </div>
                                @endif
                            </td>

                            {{-- Judul --}}
                            <td class="start lav-title-cell">{{ $event->title }}</td>

                            {{-- Kategori --}}
                            <td class="center">
                                <span class="lav-pill lav-pill-cat">
                                    <i class="bi bi-tag" style="font-size:11px"></i>
                                    {{ $event->category->name }}
                                </span>
                            </td>

                            {{-- Tanggal & Lokasi --}}
                            <td class="center">
                                <span class="lav-date">
                                    <i class="bi bi-calendar3" style="font-size:11px"></i>
                                    {{ date('d M Y', strtotime($event->event_date)) }}
                                </span>
                                <span class="lav-loc">
                                    <i class="bi bi-geo-alt" style="font-size:11px"></i>
                                    {{ $event->location }}
                                </span>
                            </td>

                            {{-- Kuota --}}
                            <td class="center">
                                <span class="lav-pill lav-pill-quota">
                                    <i class="bi bi-people" style="font-size:11px"></i>
                                    {{ $event->quota }} Orang
                                </span>
                            </td>

                            {{-- Aksi --}}
                            <td class="center">
                                <div class="lav-actions">
                                    <a href="/event/{{ $event->id }}/edit" class="lav-btn-edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="/event/{{ $event->id }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Peringatan: Poster acara ini juga akan dihapus. Lanjutkan?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lav-btn-delete">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="7">
                                <div class="lav-empty">
                                    <div class="lav-empty-icon">
                                        <i class="bi bi-calendar-x"></i>
                                    </div>
                                    <h6>Belum ada acara terdaftar</h6>
                                    <p>Klik tombol "Tambah Acara Baru" untuk mulai menambahkan data.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer info --}}
            @if($events->count() > 0)
            <div class="lav-table-footer">
                <i class="bi bi-info-circle"></i>
                Menampilkan {{ $events->count() }} acara terdaftar
            </div>
            @endif
        </div>

    </div>
</div>

@endsection
