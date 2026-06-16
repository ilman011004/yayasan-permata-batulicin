@extends('layouts.public')

@section('title', 'Berita')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- ================= FLASH DATA ================= --}}
@if(session('success') || session('error'))
    <div id="flash-message"
         data-success="{{ session('success') }}"
         data-error="{{ session('error') }}">
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const flashElement = document.getElementById('flash-message');
            if (!flashElement) return;
            const successMessage = flashElement.getAttribute('data-success');
            const errorMessage   = flashElement.getAttribute('data-error');
            if (successMessage) {
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: successMessage, confirmButtonColor: '#198754', timer: 2500, showConfirmButton: false });
            }
            if (errorMessage) {
                Swal.fire({ icon: 'warning', title: 'Oops!', text: errorMessage, confirmButtonColor: '#dc3545' });
            }
        });
    </script>
@endif


{{-- ================= HERO ================= --}}
<div class="berita-hero">
    <div class="hero-overlay"></div>

    <div class="hero-bg-decor">
        <span class="decor-circle c1"></span>
        <span class="decor-circle c2"></span>
        <span class="decor-circle c3"></span>
        <span class="decor-glow"></span>
        <div class="decor-grid"></div>
    </div>

    <div class="container">
        <div class="hero-inner">
            <span class="hero-eyebrow">Informasi & Kabar Terbaru</span>
            <h1 class="hero-title">
                Berita <em>Yayasan</em>
            </h1>
            <p class="hero-subtitle">
                Ikuti perkembangan terkini program, kegiatan, dan pencapaian yayasan kami
            </p>
        </div>
    </div>
</div>


{{-- ================= BODY ================= --}}
<div class="berita-body">
<div class="container">

    {{-- ================= SEARCH ================= --}}
    <form method="GET" action="{{ route('berita') }}" class="filter-card">

        <div class="filter-field search-field">
            <div class="field-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </div>
            <input type="text" name="search" placeholder="Cari berita..." value="{{ request('search') }}">
        </div>

        <button type="submit" class="filter-btn">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            Cari
        </button>

        @if(request('search'))
        <a href="{{ route('berita') }}" class="filter-reset">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
            Reset
        </a>
        @endif
    </form>

    {{-- ================= RESULT INFO ================= --}}
    @if(request('search'))
    <div class="result-info">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        Menampilkan hasil untuk: <strong>"{{ request('search') }}"</strong>
        — {{ $news->total() }} berita ditemukan
    </div>
    @endif


    {{-- ================= BERITA UTAMA (Featured) ================= --}}
    @if($news->count() && $news->currentPage() === 1 && !request('search'))
        @php $featured = $news->first(); @endphp
        <a href="{{ route('berita.detail', $featured->id) }}" class="featured-card">
            <div class="featured-img">
                @if($featured->photo)
                    <img src="{{ asset('storage/' . $featured->photo) }}" alt="{{ $featured->title }}">
                @else
                    <div class="featured-img-placeholder">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                        </svg>
                    </div>
                @endif
                <div class="featured-img-overlay"></div>
                <span class="featured-badge">✦ Berita Terbaru</span>
            </div>
            <div class="featured-body">
                <div class="featured-date">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    {{ \Carbon\Carbon::parse($featured->publish_date)->translatedFormat('d F Y') }}
                </div>
                <h2 class="featured-title">{{ $featured->title }}</h2>
                <p class="featured-desc">{{ \Illuminate\Support\Str::limit(strip_tags($featured->description), 200) }}</p>
                <span class="featured-cta">
                    Baca Selengkapnya
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </div>
        </a>
    @endif


    {{-- ================= GRID BERITA ================= --}}
    @php
        $gridNews = ($news->currentPage() === 1 && !request('search'))
            ? $news->skip(1)
            : $news;
    @endphp

    <div class="berita-grid">
        @forelse($gridNews as $item)
        <a href="{{ route('berita.detail', $item->id) }}" class="news-card">

            <div class="news-card-img">
                @if($item->photo)
                    <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->title }}" loading="lazy">
                @else
                    <div class="news-img-placeholder">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                        </svg>
                    </div>
                @endif
                <div class="news-card-overlay"></div>
            </div>

            <div class="news-card-body">
                <div class="news-card-date">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    {{ \Carbon\Carbon::parse($item->publish_date)->translatedFormat('d M Y') }}
                </div>
                <h5 class="news-card-title">{{ \Illuminate\Support\Str::limit($item->title, 65) }}</h5>
                <p class="news-card-desc">{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 100) }}</p>
                <span class="news-card-link">
                    Baca
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </div>

        </a>
        @empty
            <div class="grid-empty">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <p>Belum ada berita tersedia</p>
            </div>
        @endforelse
    </div>


    {{-- ================= PAGINATION ================= --}}
    @if($news->hasPages())
    <div class="pagination-wrap">
        @if($news->onFirstPage())
            <span class="page-btn page-btn-nav disabled">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </span>
        @else
            <a href="{{ $news->previousPageUrl() }}" class="page-btn page-btn-nav">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </a>
        @endif

        @foreach($news->getUrlRange(max(1, $news->currentPage()-2), min($news->lastPage(), $news->currentPage()+2)) as $page => $url)
            @if($page == $news->currentPage())
                <span class="page-btn page-btn-active">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
            @endif
        @endforeach

        @if($news->hasMorePages())
            <a href="{{ $news->nextPageUrl() }}" class="page-btn page-btn-nav">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        @else
            <span class="page-btn page-btn-nav disabled">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </span>
        @endif
    </div>
    @endif

</div>
</div>


<style>
/* ========== BASE ========== */
* { box-sizing: border-box; }

.berita-hero,
.berita-body,
.filter-card,
.featured-card,
.news-card {
    font-family: 'DM Sans', sans-serif;
}

/* ========== HERO ========== */
.berita-hero {
    position: relative;
    padding: 130px 0 80px;
    overflow: hidden;
    background:
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.08), transparent 40%),
        linear-gradient(135deg, #14532d 0%, #16a34a 55%, #22c55e 100%);
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.15), transparent 40%);
}

.hero-bg-decor { position: absolute; inset: 0; pointer-events: none; }

.decor-circle {
    position: absolute;
    border-radius: 50%;
    background: white;
    opacity: 0.06;
}
.c1 { width: 520px; height: 520px; top: -220px; right: -180px; }
.c2 { width: 260px; height: 260px; bottom: -100px; left: -80px; }
.c3 { width: 120px; height: 120px; bottom: 40px; right: 20%; opacity: 0.04; }

.decor-glow {
    position: absolute;
    top: -100px; right: -100px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(255,255,255,0.15), transparent 70%);
    filter: blur(60px);
}

.decor-grid {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 40px 40px;
    mask-image: linear-gradient(to bottom, transparent, rgba(0,0,0,0.3) 30%, rgba(0,0,0,0.3) 70%, transparent);
}

.hero-inner {
    position: relative;
    z-index: 2;
    max-width: 620px;
}

.hero-eyebrow {
    display: block;
    font-size: 12px;
    letter-spacing: 3px;
    color: #facc15;
    text-transform: uppercase;
    margin-bottom: 18px;
}
.hero-eyebrow::before {
    content: '';
    display: block;
    width: 24px; height: 2px;
    background: #a8c5a0;
    border-radius: 2px;
    margin-bottom: 10px;
}

.hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(38px, 5vw, 56px);
    font-weight: 700;
    color: #fff;
    margin-bottom: 14px;
    line-height: 1.1;
}
.hero-title em {
    color: #facc15;
    text-shadow: 0 0 15px rgba(250,204,21,0.5);
    font-style: italic;
}

.hero-subtitle {
    font-size: 15px;
    color: rgba(255,255,255,0.85);
    line-height: 1.7;
    font-weight: 300;
    margin: 0;
}

/* ========== BODY ========== */
.berita-body {
    margin-top: -40px;
    border-radius: 30px 30px 0 0;
    background: #f9fafb;
    padding: 40px 0 80px;
}

/* ========== FILTER CARD ========== */
.filter-card {
    display: flex;
    align-items: center;
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(22,163,74,0.15);
    overflow: hidden;
    margin-bottom: 32px;
    flex-wrap: wrap;
}

.filter-field {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    flex: 1;
    min-width: 180px;
}

.field-icon { color: #aaa; flex-shrink: 0; display: flex; align-items: center; }

.filter-field input {
    border: none;
    outline: none;
    background: transparent;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    color: #333;
    width: 100%;
}
.filter-field input::placeholder { color: #bbb; }

.filter-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    border: none;
    background: #facc15;
    color: #000;
    padding: 14px 28px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.25s ease;
    white-space: nowrap;
}
.filter-btn:hover { background: #eab308; }

.filter-reset {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 14px 18px;
    font-size: 13px;
    color: #999;
    text-decoration: none;
    transition: color 0.2s;
    white-space: nowrap;
}
.filter-reset:hover { color: #dc3545; }

/* Result Info */
.result-info {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    color: #888;
    margin-bottom: 24px;
    padding: 12px 18px;
    background: #fff;
    border-radius: 10px;
    border: 1px solid #f0f0f0;
}
.result-info strong { color: #333; }

/* ========== FEATURED CARD ========== */
.featured-card {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid rgba(22,163,74,0.12);
    box-shadow: 0 20px 50px rgba(0,0,0,0.07);
    margin-bottom: 32px;
    text-decoration: none;
    transition: all 0.3s ease;
    min-height: 360px;
}
.featured-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 30px 60px rgba(22,163,74,0.15);
}

.featured-img {
    position: relative;
    overflow: hidden;
}
.featured-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.featured-card:hover .featured-img img { transform: scale(1.04); }

.featured-img-placeholder {
    width: 100%; height: 100%;
    min-height: 300px;
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    display: flex; align-items: center; justify-content: center;
    color: #86efac;
}

.featured-img-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to right, transparent 60%, rgba(255,255,255,0.05));
}

.featured-badge {
    position: absolute;
    top: 18px; left: 18px;
    background: #facc15;
    color: #000;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    padding: 5px 12px;
    border-radius: 20px;
}

.featured-body {
    padding: 36px 32px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.featured-date {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    color: #aaa;
    margin-bottom: 16px;
}

.featured-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(20px, 2.2vw, 26px);
    font-weight: 700;
    color: #1a1a2e;
    line-height: 1.35;
    margin: 0 0 16px;
}

.featured-desc {
    font-size: 14px;
    color: #777;
    line-height: 1.75;
    font-weight: 300;
    margin: 0 0 28px;
    flex: 1;
}

.featured-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #16a34a;
    transition: gap 0.2s;
}
.featured-card:hover .featured-cta { gap: 12px; }

/* ========== BERITA GRID ========== */
.berita-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 48px;
}

/* ========== NEWS CARD ========== */
.news-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #eef2f7;
    text-decoration: none;
    transition: all 0.28s ease;
    display: flex;
    flex-direction: column;
}
.news-card:hover {
    transform: translateY(-4px);
    border-color: #22c55e;
    box-shadow: 0 16px 40px rgba(22,163,74,0.13);
}

.news-card-img {
    position: relative;
    height: 185px;
    overflow: hidden;
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
}
.news-card-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.45s ease;
}
.news-card:hover .news-card-img img { transform: scale(1.06); }

.news-img-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    color: #86efac;
}

.news-card-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to bottom, transparent 50%, rgba(26,26,46,0.15));
    transition: opacity 0.3s;
}
.news-card:hover .news-card-overlay { opacity: 0; }

.news-card-body {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.news-card-date {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: #bbb;
    margin-bottom: 10px;
}

.news-card-title {
    font-size: 15px;
    font-weight: 600;
    color: #1a1a2e;
    line-height: 1.45;
    margin: 0 0 10px;
}

.news-card-desc {
    font-size: 13px;
    color: #999;
    line-height: 1.7;
    font-weight: 300;
    margin: 0 0 16px;
    flex: 1;
}

.news-card-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #16a34a;
    margin-top: auto;
    transition: gap 0.2s;
}
.news-card:hover .news-card-link { gap: 10px; }

/* ========== EMPTY ========== */
.grid-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: #ccc;
    background: #fff;
    border-radius: 16px;
    border: 1px solid #f0f0f0;
}
.grid-empty svg { margin-bottom: 14px; }
.grid-empty p { font-size: 14px; margin: 0; }

/* ========== PAGINATION ========== */
.pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 12px;
}

.page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px; height: 40px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #555;
    background: #fff;
    border: 1px solid #eee;
    text-decoration: none;
    transition: all 0.2s ease;
}
.page-btn:hover:not(.disabled):not(.page-btn-active) {
    border-color: #22c55e;
    color: #16a34a;
}
.page-btn-active {
    background: #16a34a;
    color: #fff !important;
    border-color: #16a34a;
}
.page-btn-nav.disabled { opacity: 0.35; cursor: not-allowed; }

/* ========== RESPONSIVE ========== */
@media (max-width: 1024px) {
    .berita-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .featured-card { grid-template-columns: 1fr; min-height: auto; }
    .featured-img { min-height: 220px; }
}

@media (max-width: 640px) {
    .berita-grid { grid-template-columns: 1fr; }
    .filter-card { flex-direction: column; }
    .filter-field { width: 100%; border-bottom: 1px solid #f0f0f0; }
    .filter-btn { width: 100%; justify-content: center; }
    .filter-reset { justify-content: center; border-top: 1px solid #f0f0f0; width: 100%; }
}
</style>

@endsection