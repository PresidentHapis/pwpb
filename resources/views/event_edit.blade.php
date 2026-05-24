@extends('layouts.app')
@section('title', 'Edit Acara')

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
        max-width: 680px;
        margin: 0 auto;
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
        padding: 4px 12px;
        margin-bottom: 1rem;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .lav-card {
        background: #fff;
        border: 1px solid var(--lav-200);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(124, 92, 191, 0.1), 0 1px 4px rgba(124, 92, 191, 0.06);
    }

    .lav-header {
        background: linear-gradient(135deg, #ede8ff 0%, #f5f0ff 100%);
        border-bottom: 1px solid var(--lav-200);
        padding: 1.5rem 1.75rem;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .lav-icon-wrap {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--lav-600);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(124, 92, 191, 0.3);
    }

    .lav-icon-wrap i { font-size: 19px; color: #fff; }

    .lav-header-text h5 {
        font-size: 16px;
        font-weight: 600;
        color: var(--lav-800);
        margin: 0 0 2px;
    }

    .lav-header-text p {
        font-size: 12.5px;
        color: var(--lav-muted);
        margin: 0;
    }

    .lav-edit-pill {
        margin-left: auto;
        font-size: 11px;
        font-weight: 500;
        background: #fff;
        color: var(--lav-text);
        border: 1px solid var(--lav-200);
        border-radius: 20px;
        padding: 4px 10px;
        display: flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
        max-width: 160px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .lav-body {
        padding: 1.75rem;
        background: var(--lav-50);
    }

    .lav-section {
        font-size: 11px;
        font-weight: 600;
        color: var(--lav-300);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin: 1.5rem 0 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .lav-section::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--lav-200);
    }

    .lav-section:first-child { margin-top: 0; }

    .lav-group { margin-bottom: 1.1rem; }
    .lav-group:last-child { margin-bottom: 0; }

    .lav-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 500;
        color: var(--lav-text);
        margin-bottom: 7px;
    }

    .lav-label i { font-size: 14px; }

    .lav-input,
    .lav-select,
    .lav-textarea {
        width: 100%;
        background: #ffffff;
        border: 1px solid var(--lav-200);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
        color: #2d1f55;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        box-sizing: border-box;
        font-family: inherit;
    }

    .lav-input::placeholder,
    .lav-textarea::placeholder { color: var(--lav-300); }

    .lav-input:focus,
    .lav-select:focus,
    .lav-textarea:focus {
        border-color: var(--lav-600);
        box-shadow: 0 0 0 3px rgba(124, 92, 191, 0.15);
    }

    .lav-input.changed,
    .lav-select.changed,
    .lav-textarea.changed {
        border-color: var(--lav-600);
        background: #fdfcff;
    }

    .lav-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238b68d4' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 36px;
        cursor: pointer;
    }

    .lav-textarea { resize: vertical; min-height: 100px; line-height: 1.6; }

    .lav-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 14px;
    }

    @media (max-width: 580px) {
        .lav-row { grid-template-columns: 1fr; }
    }

    /* ── Poster area ── */
    .lav-poster-current {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--lav-200);
        margin-bottom: 10px;
        position: relative;
    }

    .lav-poster-current img {
        width: 100%;
        max-height: 220px;
        object-fit: cover;
        display: block;
    }

    .lav-poster-badge {
        position: absolute;
        top: 8px;
        left: 8px;
        background: rgba(61, 42, 114, 0.75);
        color: #fff;
        font-size: 11px;
        padding: 3px 10px;
        border-radius: 20px;
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .lav-no-poster {
        background: var(--lav-100);
        border: 1px dashed var(--lav-300);
        border-radius: 12px;
        padding: 1.25rem;
        text-align: center;
        margin-bottom: 10px;
    }

    .lav-no-poster i { font-size: 28px; color: var(--lav-300); display: block; margin-bottom: 4px; }
    .lav-no-poster p { font-size: 13px; color: var(--lav-muted); margin: 0; }

    .lav-file-zone {
        border: 1.5px dashed var(--lav-300);
        border-radius: 12px;
        padding: 1rem;
        background: #fff;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
        display: block;
    }

    .lav-file-zone:hover {
        border-color: var(--lav-600);
        background: var(--lav-100);
    }

    .lav-file-zone i { font-size: 22px; color: var(--lav-300); display: block; margin-bottom: 4px; }
    .lav-file-zone p { font-size: 13px; color: var(--lav-muted); margin: 0 0 2px; }
    .lav-file-zone span { font-size: 11px; color: var(--lav-300); }
    .lav-file-input { display: none; }

    .lav-file-name {
        display: none;
        font-size: 12px;
        color: var(--lav-text);
        background: var(--lav-100);
        border-radius: 8px;
        padding: 4px 10px;
        margin-top: 8px;
        align-items: center;
        gap: 5px;
    }

    .lav-error {
        font-size: 12px;
        color: #b54b7a;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .lav-footer {
        padding: 1.25rem 1.75rem;
        border-top: 1px solid var(--lav-200);
        background: linear-gradient(135deg, #f5f0ff 0%, #ede8ff 100%);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .lav-back-link {
        font-size: 13px;
        color: var(--lav-muted);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: color 0.15s;
    }

    .lav-back-link:hover { color: var(--lav-600); }

    .lav-btn-cancel {
        background: #fff;
        border: 1px solid var(--lav-200);
        border-radius: 10px;
        padding: 9px 18px;
        font-size: 13px;
        color: var(--lav-text);
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s, border-color 0.15s;
    }

    .lav-btn-cancel:hover {
        background: var(--lav-100);
        border-color: var(--lav-300);
        color: var(--lav-800);
    }

    .lav-btn-submit {
        background: var(--lav-600);
        border: none;
        border-radius: 10px;
        padding: 9px 24px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 4px 12px rgba(124, 92, 191, 0.35);
        transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
    }

    .lav-btn-submit:hover {
        background: var(--lav-700);
        box-shadow: 0 6px 16px rgba(124, 92, 191, 0.4);
    }

    .lav-btn-submit:active { transform: scale(0.97); }
    .lav-btn-submit i { font-size: 15px; }
</style>

<div class="lav-page">
    <div class="lav-wrap">

        {{-- Breadcrumb --}}
        <div class="lav-badge">
            <i class="bi bi-grid-3x3-gap"></i> Dashboard &rsaquo; Acara &rsaquo; Edit
        </div>

        <div class="lav-card">

            {{-- Header --}}
            <div class="lav-header">
                <div class="lav-icon-wrap">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="lav-header-text">
                    <h5>Edit Acara</h5>
                    <p>Perbarui detail acara yang sudah ada</p>
                </div>
                <div class="lav-edit-pill">
                    <i class="bi bi-calendar2-event"></i> {{ $event->title }}
                </div>
            </div>

            {{-- Body --}}
            <div class="lav-body">
                <form action="/event/{{ $event->id }}" method="POST" enctype="multipart/form-data" id="editEventForm">
                    @csrf
                    @method('PUT')

                    {{-- Section: Informasi Dasar --}}
                    <div class="lav-section">Informasi Dasar</div>

                    <div class="lav-group">
                        <label class="lav-label" for="category_id">
                            <i class="bi bi-tag"></i> Kategori Acara
                        </label>
                        <select name="category_id" id="category_id" class="lav-select" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $event->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="lav-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="lav-group">
                        <label class="lav-label" for="title">
                            <i class="bi bi-card-heading"></i> Judul Acara
                        </label>
                        <input type="text" name="title" id="title" class="lav-input"
                            value="{{ old('title', $event->title) }}" required>
                        @error('title')
                            <div class="lav-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Section: Waktu & Tempat --}}
                    <div class="lav-section">Waktu &amp; Tempat</div>

                    <div class="lav-row">
                        <div class="lav-group">
                            <label class="lav-label" for="event_date">
                                <i class="bi bi-calendar-event"></i> Tanggal
                            </label>
                            <input type="date" name="event_date" id="event_date" class="lav-input"
                                value="{{ old('event_date', $event->event_date) }}" required>
                            @error('event_date')
                                <div class="lav-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="lav-group">
                            <label class="lav-label" for="location">
                                <i class="bi bi-geo-alt"></i> Lokasi
                            </label>
                            <input type="text" name="location" id="location" class="lav-input"
                                value="{{ old('location', $event->location) }}" required>
                            @error('location')
                                <div class="lav-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="lav-group">
                            <label class="lav-label" for="quota">
                                <i class="bi bi-people"></i> Kuota
                            </label>
                            <input type="number" name="quota" id="quota" class="lav-input"
                                value="{{ old('quota', $event->quota) }}" min="1" required>
                            @error('quota')
                                <div class="lav-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Section: Detail --}}
                    <div class="lav-section">Detail Acara</div>

                    <div class="lav-group">
                        <label class="lav-label" for="description">
                            <i class="bi bi-text-paragraph"></i> Deskripsi
                        </label>
                        <textarea name="description" id="description" class="lav-textarea"
                            required>{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <div class="lav-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Section: Poster --}}
                    <div class="lav-section">Poster Acara</div>

                    <div class="lav-group">
                        {{-- Current / Preview poster --}}
                        @if($event->poster)
                            <div class="lav-poster-current" id="posterCurrent">
                                <img src="{{ asset('storage/' . $event->poster) }}"
                                    id="imgPreview" alt="Poster {{ $event->title }}">
                                <div class="lav-poster-badge">
                                    <i class="bi bi-image"></i> Poster saat ini
                                </div>
                            </div>
                        @else
                            <div class="lav-no-poster" id="noPoster">
                                <i class="bi bi-image-alt"></i>
                                <p>Belum ada poster untuk acara ini</p>
                            </div>
                            <img id="imgPreview" style="display:none; width:100%; max-height:220px;
                                object-fit:cover; border-radius:12px; border:1px solid var(--lav-200);
                                margin-bottom:10px;" alt="Preview poster">
                        @endif

                        {{-- Upload zone --}}
                        <label class="lav-file-zone" for="poster" id="fileZone">
                            <i class="bi bi-arrow-repeat"></i>
                            <p>Klik untuk ganti poster</p>
                            <span>PNG, JPG, JPEG &mdash; Maks. 2MB &mdash; Kosongkan jika tidak diganti</span>
                        </label>
                        <input type="file" class="lav-file-input" id="poster" name="poster"
                            accept="image/*" onchange="previewImage()">
                        <div class="lav-file-name" id="fileName">
                            <i class="bi bi-image"></i>
                            <span id="fileNameText"></span>
                        </div>
                        @error('poster')
                            <div class="lav-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                </form>
            </div>

            {{-- Footer --}}
            <div class="lav-footer">
                <a href="/dashboard" class="lav-back-link">
                    <i class="bi bi-arrow-left"></i> Kembali ke dashboard
                </a>
                <div style="display:flex; gap:8px;">
                    <a href="/dashboard" class="lav-btn-cancel">Batal</a>
                    <button type="submit" form="editEventForm" class="lav-btn-submit">
                        <i class="bi bi-check-lg"></i> Update Acara
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function previewImage() {
        const input    = document.getElementById('poster');
        const preview  = document.getElementById('imgPreview');
        const noPoster = document.getElementById('noPoster');
        const current  = document.getElementById('posterCurrent');
        const fileName = document.getElementById('fileName');
        const fileZone = document.getElementById('fileZone');

        if (!input.files || !input.files[0]) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            preview.style.cssText += '; width:100%; max-height:220px; object-fit:cover; border-radius:12px; border:1px solid var(--lav-200); margin-bottom:10px;';

            if (current) {
                const badge = current.querySelector('.lav-poster-badge');
                if (badge) badge.innerHTML = '<i class="bi bi-arrow-repeat"></i> Preview poster baru';
            }
            if (noPoster) noPoster.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);

        document.getElementById('fileNameText').textContent = input.files[0].name;
        fileName.style.display = 'flex';
        fileZone.querySelector('p').textContent = 'Klik untuk ganti lagi';
    }

    // Mark changed on edit
    ['title','event_date','location','quota','description','category_id'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        const orig = el.value;
        el.addEventListener('input', () => {
            el.classList.toggle('changed', el.value !== orig);
        });
    });
</script>

@endsection
