@extends('layouts.public')

@section('title','Galeri')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<section class="gallery-section">

    {{-- ================= HERO HEADER ================= --}}
    <div class="gallery-hero">
            <div class="hero-overlay"></div>

    <div class="hero-bg-decor">
        <span class="decor-circle c1"></span>
        <span class="decor-circle c2"></span>
        <span class="decor-glow"></span>
    </div>
    <div class="container">
        <div class="hero-inner">
                <span class="hero-eyebrow">Dokumentasi Kegiatan</span>
                <h1 class="hero-title">Galeri <em>Yayasan</em></h1>
                <p class="hero-subtitle">Kumpulan momen berharga dari setiap aktivitas dan kegiatan kami</p>
            </div>
        </div>
    </div>

    <div class="container">

        {{-- ================= FILTER ================= --}}
        <div class="filter-wrapper">
            <form method="GET" action="{{ route('galeri') }}" class="filter-form">
                <div class="filter-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                    </svg>
                    <span>Filter</span>
                </div>

                <div class="filter-divider"></div>

                <select name="agenda">
                    <option value="">Semua Agenda</option>
                    @foreach($agendas as $agenda)
                        <option value="{{ $agenda->id }}"
                            {{ request('agenda') == $agenda->id ? 'selected' : '' }}>
                            {{ $agenda->nama_kegiatan }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">
                    Terapkan
                </button>
            </form>

            @if(!$galleries->isEmpty())
            <div class="gallery-count">
                <span>{{ $galleries->count() }} foto</span>
            </div>
            @endif
        </div>

        {{-- ================= GRID ================= --}}
        @if($galleries->isEmpty())

            <div class="empty-state">
                <div class="empty-icon-wrap">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <polyline points="21 15 16 10 5 21"/>
                    </svg>
                </div>
                <h3>Belum Ada Foto</h3>
                <p>Foto untuk kategori ini belum tersedia saat ini.</p>
            </div>

        @else

        <div class="gallery-grid">

            @foreach($galleries as $item)
            <div class="gallery-item" style="animation-delay: {{ $loop->index * 60 }}ms">
                <div class="gallery-image">
                    <img src="{{ asset('storage/'.$item->photo) }}" alt="Galeri" loading="lazy">

                    <div class="overlay">
                        <div class="overlay-content">
                            <div class="overlay-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                    <line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
                                </svg>
                            </div>
                            <span class="overlay-label">
                                {{ $item->agenda?->nama_kegiatan ?? 'Tanpa Agenda' }}
                            </span>
                        </div>
                    </div>

                    <div class="card-badge">
                        {{ $item->agenda?->nama_kegiatan ?? 'Umum' }}
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        @endif

    </div>

</section>


<style>

/* ========== BASE ========== */
.gallery-section {
    font-family: 'DM Sans', sans-serif;
    background: #f5f5f0;
    min-height: 100vh;
    padding-bottom: 100px;
}

/* ========== HERO ========== */
.gallery-hero {
    position: relative;
    padding: 140px 0 60px;
    overflow: hidden;
    background:
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.08), transparent 40%),
        linear-gradient(135deg, #14532d 0%, #16a34a 55%, #22c55e 100%);
}
.hero-bg-decor { position: absolute; inset: 0; pointer-events: none; }

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.15), transparent 40%);
}

.decor-circle {
    position: absolute;
    border-radius: 50%;
    background: white;
    opacity: 0.06;
}

.c1 {
    width: 520px;
    height: 520px;
    top: -220px;
    right: -180px;
}

.c2 {
    width: 260px;
    height: 260px;
    bottom: -100px;
    left: -80px;
}



.decor-line {
    position: absolute;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
    height: 1px;
    width: 100%;
}

.l1 { top: 35%; }
.l2 { top: 65%; opacity: 0.5; }

.hero-inner {
    position: relative;
    z-index: 2;
    max-width: 620px;
}



.hero-eyebrow {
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
}


.hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(38px, 5vw, 56px);
    font-weight: 700;
    color: #fff;
    margin-bottom: 14px;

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

/* ========== FILTER ========== */
.filter-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 40px;
    flex-wrap: wrap;
    gap: 12px;
}

.filter-form {
    display: flex;
    align-items: center;
    gap: 0;
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.06);
    overflow: hidden;
    padding: 0;
}

.filter-icon {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 18px;
    font-size: 13px;
    font-weight: 500;
    color: #555;
    background: #fafafa;
    border-right: 1px solid #f0f0f0;
    white-space: nowrap;
}

.filter-divider {
    width: 1px;
    height: 24px;
    background: #f0f0f0;
    display: none;
}

.filter-form select {
    border: none;
    outline: none;
    padding: 12px 20px;
    background: transparent;
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    color: #333;
    min-width: 220px;
    cursor: pointer;
    appearance: auto;
}

.filter-form button {
    border: none;
    background: #16a34a;
    color: #fff;
    padding: 12px 24px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    letter-spacing: 0.3px;
    cursor: pointer;
    transition: background 0.25s ease;
    white-space: nowrap;
}

.filter-form button:hover {
    background: #facc15;
}

.gallery-count {
    font-size: 13px;
    color: #999;
    font-weight: 400;
    background: #fff;
    padding: 10px 18px;
    border-radius: 10px;
    border: 1px solid #eee;
}

.gallery-count span {
    font-weight: 600;
    color: #555;
}

/* ========== GRID ========== */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 22px;
}

/* ========== CARD ========== */
.gallery-item {
    border-radius: 18px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 4px 24px rgba(0,0,0,0.05);
    border: 1px solid rgba(0,0,0,0.04);
    transition: transform 0.35s cubic-bezier(0.23,1,0.32,1),
                box-shadow 0.35s ease;
    animation: fadeUp 0.5s both ease;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(24px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.gallery-item:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.1);
}

/* ========== IMAGE ========== */
.gallery-image {
    position: relative;
    width: 100%;
    height: 270px;
    background: #eeeee8;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 10px;
    transition: transform 0.5s cubic-bezier(0.23,1,0.32,1);
    display: block;
}

.gallery-item:hover img {
    transform: scale(1.07);
}

/* ========== BADGE ========== */
.card-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    color: #1a1a2e;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    padding: 5px 12px;
    border-radius: 30px;
    border: 1px solid rgba(255,255,255,0.6);
    max-width: calc(100% - 28px);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    transition: opacity 0.3s ease;
    z-index: 3;
}

.gallery-item:hover .card-badge {
    opacity: 0;
}

/* ========== OVERLAY ========== */
.overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(26, 26, 46, 0.88) 0%,
        rgba(26, 26, 46, 0.3) 50%,
        transparent 100%
    );
    display: flex;
    align-items: flex-end;
    opacity: 0;
    transition: opacity 0.35s ease;
    z-index: 2;
}

.gallery-item:hover .overlay {
    opacity: 1;
}

.overlay-content {
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
}

.overlay-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(168,197,160,0.2);
    border: 1px solid rgba(168,197,160,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #a8c5a0;
    flex-shrink: 0;
}

.overlay-label {
    color: rgba(255,255,255,0.9);
    font-size: 13px;
    font-weight: 500;
    line-height: 1.4;
}

/* ========== EMPTY ========== */
.empty-state {
    text-align: center;
    padding: 90px 20px;
    color: #999;
}

.empty-icon-wrap {
    width: 90px;
    height: 90px;
    border-radius: 24px;
    background: #fff;
    border: 1px solid #eee;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    color: #ccc;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}

.empty-state h3 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    color: #444;
    margin: 0 0 10px;
}

.empty-state p {
    font-size: 14px;
    color: #aaa;
    font-weight: 300;
    margin: 0;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 640px) {
    .gallery-hero {
        padding: 110px 0 60px;
    }

    .gallery-grid {
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .gallery-image {
        height: 180px;
    }

    .filter-wrapper {
        flex-direction: column;
        align-items: flex-start;
    }

    .filter-form {
        width: 100%;
    }

    .filter-form select {
        min-width: unset;
        flex: 1;
    }
}

@media (max-width: 400px) {
    .gallery-grid {
        grid-template-columns: 1fr;
    }
}

</style>

@endsection