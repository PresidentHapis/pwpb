@extends('layouts.app')
@section('title', 'Dashboard')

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
        padding: 2rem 1rem;
    }

    .lav-wrap {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
    }

    /* ── Alert ── */
    .lav-alert {
        background: #edfdf4;
        border: 1px solid #a8e6c3;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 13.5px;
        color: #1a6b3c;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 1.25rem;
    }

    .lav-alert-left { display: flex; align-items: center; gap: 8px; }
    .lav-alert i { font-size: 16px; color: #2d9e60; }

    .lav-alert-close {
        background: none;
        border: none;
        font-size: 16px;
        color: #2d9e60;
        cursor: pointer;
        opacity: 0.7;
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

    /* ── Card Header ── */
    .lav-header {
        background: linear-gradient(135deg, #ede8ff 0%, #f5f0ff 100%);
        border-bottom: 1px solid var(--lav-200);
        padding: 1.25rem 1.75rem;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .lav-icon-wrap {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: var(--lav-600);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(124, 92, 191, 0.3);
    }

    .lav-icon-wrap i { font-size: 18px; color: #fff; }

    .lav-header-text h5 {
        font-size: 15px;
        font-weight: 600;
        color: var(--lav-800);
        margin: 0 0 2px;
    }

    .lav-header-text p {
        font-size: 12px;
        color: var(--lav-muted);
        margin: 0;
    }

    /* ── Action bar ── */
    .lav-action-bar {
        padding: 1rem 1.75rem;
        border-bottom: 1px solid var(--lav-200);
        background: var(--lav-50);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .lav-section-title {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--lav-800);
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .lav-section-title i { font-size: 15px; color: var(--lav-600); }

    .lav-btn-group { display: flex; gap: 8px; flex-wrap: wrap; }

    .lav-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12.5px;
        font-weight: 500;
        padding: 7px 14px;
        border-radius: 9px;
        border: 1px solid var(--lav-200);
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s;
        white-space: nowrap;
    }

    .lav-btn i { font-size: 13px; }

    .lav-btn-outline {
        background: #fff;
        color: var(--lav-text);
        border-color: var(--lav-200);
    }

    .lav-btn-outline:hover {
        background: var(--lav-100);
        border-color: var(--lav-300);
        color: var(--lav-800);
    }

    .lav-btn-primary {
        background: var(--lav-600);
        color: #fff;
        border-color: var(--lav-600);
        box-shadow: 0 3px 8px rgba(124,92,191,0.3);
    }

    .lav-btn-primary:hover {
        background: var(--lav-700);
        border-color: var(--lav-700);
        color: #fff;
        box-shadow: 0 4px 12px rgba(124,92,191,0.4);
    }

    .lav-btn-success {
        background: #2d9e60;
        color: #fff;
        border-color: #2d9e60;
        box-shadow: 0 3px 8px rgba(45,158,96,0.25);
    }

    .lav-btn-success:hover {
        background: #237a4a;
        border-color: #237a4a;
        color: #fff;
    }

    /* ── Table ── */
    .lav-table-wrap { overflow-x: auto; }

    .lav-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .lav-table thead tr {
        background: var(--lav-800);
    }

    .lav-table thead th {
        padding: 12px 16px;
        font-size: 11.5px;
        font-weight: 600;
        color: rgba(255,255,255,0.85);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }

    .lav-table thead th.center { text-align: center; }
    .lav-table thead th.start  { text-align: left; }

    .lav-table tbody tr {
        border-bottom: 1px solid var(--lav-100);
        transition: background 0.12s;
    }

    .lav-table tbody tr:last-child { border-bottom: none; }

    .lav-table tbody tr:hover { background: #faf8ff; }

    .lav-table td {
        padding: 12px 16px;
        color: #2d1f55;
        vertical-align: middle;
    }

    .lav-table td.center { text-align: center; }

    .lav-num {
        font-size: 12px;
        font-weight: 600;
        color: var(--lav-300);
        width: 40px;
        text-align: center;
    }

    .lav-name {
        font-weight: 600;
        color: var(--lav-800);
    }

    /* ── Badges ── */
    .lav-badge-slug {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-family: 'Courier New', monospace;
        background: var(--lav-100);
        color: var(--lav-600);
        border: 0.5px solid var(--lav-200);
        border-radius: 6px;
        padding: 3px 9px;
    }

    .lav-badge-date {
        font-size: 12px;
        color: var(--lav-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    /* ── Action buttons ── */
    .lav-actions { display: flex; align-items: center; justify-content: center; gap: 6px; }

    .lav-btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        padding: 5px 12px;
        border-radius: 8px;
        background: var(--lav-100);
        color: var(--lav-700);
        border: 1px solid var(--lav-200);
        text-decoration: none;
        transition: all 0.15s;
    }

    .lav-btn-edit:hover {
        background: var(--lav-200);
        color: var(--lav-800);
    }

    .lav-btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 500;
        padding: 5px 12px;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        cursor: pointer;
        transition: all 0.15s;
    }

    .lav-btn-delete:hover {
        background: #fee2e2;
        border-color: #fca5a5;
    }

    /* ── Empty state ── */
    .lav-empty {
        padding: 3.5rem 1rem;
        text-align: center;
    }

    .lav-empty-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: var(--lav-100);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .lav-empty-icon i { font-size: 26px; color: var(--lav-300); }

    .lav-empty h6 {
        font-size: 14px;
        font-weight: 600;
        color: var(--lav-800);
        margin: 0 0 4px;
    }

    .lav-empty p {
        font-size: 13px;
        color: var(--lav-muted);
        margin: 0;
    }

    /* ── Count pill ── */
    .lav-count {
        font-size: 11px;
        font-weight: 600;
        background: var(--lav-600);
        color: #fff;
        border-radius: 20px;
        padding: 2px 9px;
        margin-left: 6px;
    }
</style>

<div class="lav-page">
    <div class="lav-wrap">

        {{-- Alert Sukses --}}
        @if(session('success'))
        <div class="lav-alert" id="lavAlert">
            <div class="lav-alert-left">
                <i class="bi bi-check-circle-fill"></i>
                <span><strong>Berhasil!</strong> {{ session('success') }}</span>
            </div>
            <button class="lav-alert-close" onclick="document.getElementById('lavAlert').remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
        @endif

        <div class="lav-card">

            {{-- Header --}}
            <div class="lav-header">
                <div class="lav-icon-wrap">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <div class="lav-header-text">
                    <h5>Panel Admin</h5>
                    <p>Kelola kategori dan acara dari satu tempat</p>
                </div>
            </div>

            {{-- Action Bar --}}
            <div class="lav-action-bar">
                <div class="lav-section-title">
                    <i class="bi bi-tags"></i>
                    Daftar Kategori Acara
                    <span class="lav-count">{{ $categories->count() }}</span>
                </div>
                <div class="lav-btn-group">
                    <a href="/events" class="lav-btn lav-btn-outline">
                        <i class="bi bi-calendar2-week"></i> Manajemen Acara
                    </a>
                    <a href="/dashboard/category/create" class="lav-btn lav-btn-success">
                        <i class="bi bi-plus-lg"></i> Tambah Kategori
                    </a>
                    <a href="/event/create" class="lav-btn lav-btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah Acara
                    </a>
                </div>
            </div>

            {{-- Table --}}
            <div class="lav-table-wrap">
                <table class="lav-table">
                    <thead>
                        <tr>
                            <th class="center" style="width:48px;">No</th>
                            <th class="start">Nama Kategori</th>
                            <th class="center">URL Slug</th>
                            <th class="center">Tanggal Dibuat</th>
                            <th class="center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td class="lav-num">{{ $loop->iteration }}</td>
                            <td class="lav-name">{{ $category->name }}</td>
                            <td class="center">
                                <span class="lav-badge-slug">
                                    <i class="bi bi-link-45deg"></i>{{ $category->slug }}
                                </span>
                            </td>
                            <td class="center">
                                <span class="lav-badge-date">
                                    <i class="bi bi-calendar3"></i>
                                    {{ date('d M Y', strtotime($category->created_at)) }}
                                </span>
                            </td>
                            <td>
                                <div class="lav-actions">
                                    <a href="/kategori/{{ $category->id }}/edit" class="lav-btn-edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="/kategori/{{ $category->id }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini secara permanen?');">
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
                            <td colspan="5">
                                <div class="lav-empty">
                                    <div class="lav-empty-icon">
                                        <i class="bi bi-tags"></i>
                                    </div>
                                    <h6>Belum ada kategori</h6>
                                    <p>Mulai dengan menambahkan kategori acara pertama.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection
