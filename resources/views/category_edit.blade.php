@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')

<style>
    /* ── Lavender Theme Variables ── */
    :root {
        --lav-50:   #faf8ff;
        --lav-100:  #ede8ff;
        --lav-200:  #d4c8f5;
        --lav-300:  #bbaee0;
        --lav-600:  #7c5cbf;
        --lav-700:  #6a4da8;
        --lav-800:  #3d2a72;
        --lav-text: #6b549e;
        --lav-muted: #7c6aac;
    }

    /* ── Page Background ── */
    .lav-page {
        min-height: 100vh;
        background: linear-gradient(160deg, #f0ebff 0%, #faf8ff 50%, #f3eeff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
    }

    /* ── Wrapper ── */
    .lav-wrap {
        width: 100%;
        max-width: 500px;
    }

    /* ── Badge ── */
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

    .lav-icon-wrap i {
        font-size: 19px;
        color: #fff;
    }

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

    /* ── Edit notice pill ── */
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
    }

    /* ── Card Body ── */
    .lav-body {
        padding: 1.75rem;
        background: var(--lav-50);
    }

    /* ── Form Group ── */
    .lav-group {
        margin-bottom: 1.25rem;
    }

    .lav-group:last-child {
        margin-bottom: 0;
    }

    .lav-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 500;
        color: var(--lav-text);
        margin-bottom: 7px;
    }

    .lav-label i {
        font-size: 14px;
    }

    /* ── Input ── */
    .lav-input {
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
    }

    .lav-input::placeholder {
        color: var(--lav-300);
    }

    .lav-input:focus {
        border-color: var(--lav-600);
        box-shadow: 0 0 0 3px rgba(124, 92, 191, 0.15);
    }

    .lav-input.is-invalid {
        border-color: #c0527a;
        box-shadow: 0 0 0 3px rgba(192, 82, 122, 0.12);
    }

    /* ── Slug Preview ── */
    .lav-preview {
        display: none;
        margin-top: 6px;
        padding: 4px 10px;
        background: var(--lav-100);
        border-radius: 8px;
        font-size: 12px;
        font-family: 'Courier New', monospace;
        color: var(--lav-600);
        letter-spacing: 0.01em;
    }

    /* ── Hint & Error ── */
    .lav-hint {
        font-size: 12px;
        color: var(--lav-300);
        margin-top: 5px;
    }

    .lav-error {
        font-size: 12px;
        color: #b54b7a;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ── Divider ── */
    .lav-divider {
        height: 1px;
        background: var(--lav-200);
        margin: 1.25rem 0;
        opacity: 0.6;
    }

    /* ── Card Footer ── */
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

    .lav-back-link:hover {
        color: var(--lav-600);
    }

    .lav-back-link i {
        font-size: 14px;
    }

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
        padding: 9px 22px;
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

    .lav-btn-submit:active {
        transform: scale(0.97);
    }

    .lav-btn-submit i {
        font-size: 15px;
    }

    /* ── Changed indicator ── */
    .lav-input.changed {
        border-color: var(--lav-600);
        background: #fdfcff;
    }
</style>

<div class="lav-page">
    <div class="lav-wrap">

        {{-- Breadcrumb Badge --}}
        <div class="lav-badge">
            <i class="bi bi-grid-3x3-gap"></i> Dashboard &rsaquo; Kategori &rsaquo; Edit
        </div>

        <div class="lav-card">

            {{-- Header --}}
            <div class="lav-header">
                <div class="lav-icon-wrap">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div class="lav-header-text">
                    <h5>Edit Kategori</h5>
                    <p>Perbarui detail kategori yang sudah ada</p>
                </div>
                <div class="lav-edit-pill">
                    <i class="bi bi-tag"></i> {{ $category->name }}
                </div>
            </div>

            {{-- Body --}}
            <div class="lav-body">
                <form action="/kategori/{{ $category->id }}" method="POST" id="editForm">
                    @csrf
                    @method('PUT')

                    {{-- Nama Kategori --}}
                    <div class="lav-group">
                        <label class="lav-label" for="name">
                            <i class="bi bi-input-cursor-text"></i>
                            Nama Kategori
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="lav-input @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name) }}"
                            placeholder="Nama kategori..."
                            required
                            autocomplete="off"
                        >
                        @error('name')
                            <div class="lav-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="lav-divider"></div>

                    {{-- URL Slug --}}
                    <div class="lav-group">
                        <label class="lav-label" for="slug">
                            <i class="bi bi-link-45deg"></i>
                            URL Slug
                        </label>
                        <input
                            type="text"
                            name="slug"
                            id="slug"
                            class="lav-input @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $category->slug) }}"
                            placeholder="url-slug..."
                            required
                            autocomplete="off"
                        >
                        <div class="lav-preview" id="slugPreview"></div>
                        <div class="lav-hint">
                            <i class="bi bi-info-circle"></i>
                            Hanya huruf kecil, angka, dan tanda hubung.
                        </div>
                        @error('slug')
                            <div class="lav-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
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
                    <button type="submit" form="editForm" class="lav-btn-submit">
                        <i class="bi bi-check-lg"></i> Simpan Perubahan
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const slugPreview = document.getElementById('slugPreview');

    const originalName = nameInput.value;
    const originalSlug = slugInput.value;

    function toSlug(val) {
        return val.toLowerCase().trim()
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9-]/g, '')
            .replace(/-+/g, '-');
    }

    function updatePreview(val) {
        if (val) {
            slugPreview.style.display = 'block';
            slugPreview.innerHTML = '<i class="bi bi-link"></i> /kategori/' + val;
        } else {
            slugPreview.style.display = 'none';
        }
    }

    function markChanged(el, original) {
        if (el.value !== original) {
            el.classList.add('changed');
        } else {
            el.classList.remove('changed');
        }
    }

    nameInput.addEventListener('input', function () {
        markChanged(this, originalName);
        if (!slugInput.dataset.manual) {
            const s = toSlug(this.value);
            slugInput.value = s;
            updatePreview(s);
            markChanged(slugInput, originalSlug);
        }
    });

    slugInput.addEventListener('input', function () {
        slugInput.dataset.manual = '1';
        const s = toSlug(this.value);
        slugInput.value = s;
        updatePreview(s);
        markChanged(this, originalSlug);
    });

    // Init preview on load
    updatePreview(slugInput.value);
</script>

@endsection
