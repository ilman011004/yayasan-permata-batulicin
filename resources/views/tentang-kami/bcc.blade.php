@extends('layouts.public')

@section('title','Batulicin Community Center')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:ital,wght@0,300;0,700;1,300&display=swap');

    :root {
        --green-deep:   #0a4a2f;
        --green-mid:    #166534;
        --green-bright: #16a34a;
        --green-light:  #bbf7d0;
        --green-pale:   #f0fdf4;
        --cream:  #f8f7f2;
        --text-dark:  #0f1a12;
        --text-muted: #4b6b55;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-dark);
        overflow-x: hidden;
    }

    /* ══════════ HERO ══════════ */
    .bcc-hero {
        position: relative;
        min-height: 85vh;
        display: flex;
        align-items: center;
        background: var(--cream);
        overflow: hidden;
        padding: 7rem 0 5rem;
    }

    .bcc-hero::before {
        content: '';
        position: absolute; inset: 0;
        background:
            radial-gradient(ellipse 55% 70% at 95% 50%, rgba(187,247,208,.55) 0%, transparent 60%),
            radial-gradient(ellipse 35% 45% at 5% 85%, rgba(22,163,74,.06) 0%, transparent 55%);
        pointer-events: none;
    }

    .bcc-hero-grid {
        position: absolute; inset: 0;
        background-image:
            linear-gradient(rgba(22,101,52,.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(22,101,52,.04) 1px, transparent 1px);
        background-size: 48px 48px;
        pointer-events: none;
    }

    .bcc-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(22,163,74,.1);
        border: 1px solid rgba(22,163,74,.3);
        color: var(--green-mid);
        padding: 7px 18px;
        border-radius: 100px;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        margin-bottom: 1.6rem;
    }

    .bcc-hero-title {
        font-family: 'Fraunces', serif;
        font-size: clamp(2.8rem, 6vw, 4.6rem);
        font-weight: 700;
        color: var(--green-deep);
        line-height: 1.1;
        margin-bottom: 1.6rem;
    }

    .bcc-hero-title em {
        font-style: italic;
        font-weight: 300;
        color: var(--green-bright);
    }

    .bcc-hero-desc {
        color: var(--text-muted);
        font-size: 1.05rem;
        line-height: 1.9;
        max-width: 520px;
        margin-bottom: 2rem;
    }

    /* logo visual */
    .hero-logo-col {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-logo-stage {
        position: relative;
        width: 380px; height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-logo-stage .ring {
        position: absolute;
        border-radius: 50%;
        border: 1px solid rgba(22,163,74,.18);
        animation: ring-spin 22s linear infinite;
    }

    .ring-1 { inset: 0; }
    .ring-1::after {
        content: '';
        position: absolute;
        top: -5px; left: 50%;
        transform: translateX(-50%);
        width: 10px; height: 10px;
        background: var(--green-bright);
        border-radius: 50%;
    }

    .ring-2 {
        inset: 40px;
        border-style: dashed;
        border-color: rgba(22,163,74,.12);
        animation-direction: reverse;
        animation-duration: 16s;
    }

    @keyframes ring-spin { to { transform: rotate(360deg); } }

    .hero-logo-card {
        position: relative; z-index: 2;
        background: transparent;
        border-radius: 32px;
        width: 260px; height: 260px;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: float-card 7s ease-in-out infinite;
        overflow: visible;
        padding: 0;
    }

    @keyframes float-card {
        0%, 100% { transform: translateY(0); }
        50%       { transform: translateY(-14px); }
    }

    .hero-logo-card img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: contain;
    }

    .logo-fallback {
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    @media (max-width: 991px) {
        .hero-logo-stage { width: 280px; height: 280px; }
        .hero-logo-card  { width: 200px; height: 200px; }
        .ring-2 { inset: 28px; }
    }

    @media (max-width: 767px) {
        .bcc-hero { min-height: auto; padding: 5rem 0 3.5rem; }
        .hero-logo-col { display: none; }
    }

    /* ══════════ ABOUT ══════════ */
    .section-about {
        padding: 6rem 0;
        background: #fff;
    }

    .section-label {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--green-bright);
        margin-bottom: .5rem;
    }

    .section-title {
        font-family: 'Fraunces', serif;
        font-size: clamp(1.8rem, 3.5vw, 2.7rem);
        font-weight: 700;
        color: var(--green-deep);
        line-height: 1.25;
        margin-bottom: 1.5rem;
    }

    .section-title em { font-style: italic; font-weight: 300; }

    .body-text {
        color: var(--text-muted);
        font-size: 1rem;
        line-height: 1.9;
        margin-bottom: 1.25rem;
    }

    .about-accent {
        background: var(--green-deep);
        border-radius: 24px;
        padding: 2.5rem;
        color: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .about-accent::before {
        content: 'BCC';
        position: absolute;
        bottom: -20px; right: -10px;
        font-family: 'Fraunces', serif;
        font-size: 7rem;
        font-weight: 700;
        color: rgba(255,255,255,.05);
        line-height: 1;
        pointer-events: none;
    }

    .about-accent-title {
        font-family: 'Fraunces', serif;
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--green-light);
        margin-bottom: 1rem;
        position: relative; z-index: 1;
    }

    .about-accent-body {
        color: rgba(255,255,255,.72);
        font-size: .9rem;
        line-height: 1.8;
        position: relative; z-index: 1;
    }

    .about-accent-logo {
        margin-bottom: 1.5rem;
        position: relative; z-index: 1;
    }

    .about-accent-logo img {
        height: 60px;
        filter: brightness(0) invert(1) opacity(.85);
    }

    .about-accent-footer {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255,255,255,.1);
        position: relative; z-index: 1;
    }

    .about-accent-footer small {
        color: rgba(255,255,255,.4);
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .06em;
        display: block;
        margin-bottom: 4px;
    }

    .about-accent-footer p {
        color: rgba(255,255,255,.8);
        font-size: .9rem;
        font-weight: 600;
        margin: 0;
    }

    /* ══════════ SLIDER ══════════ */
    .section-slider {
        padding: 6rem 0;
        background: var(--cream);
        position: relative;
        overflow: hidden;
    }

    .slider-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 2.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .view-toggle {
        display: flex;
        gap: 6px;
        background: rgba(22,101,52,.08);
        border-radius: 10px;
        padding: 4px;
    }

    .view-btn {
        border: none;
        background: transparent;
        border-radius: 7px;
        padding: 7px 16px;
        font-size: .78rem;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        transition: all .2s;
        display: flex;
        align-items: center;
        gap: 6px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .view-btn.active {
        background: #fff;
        color: var(--green-deep);
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
    }

    .slider-nav-btns { display: flex; gap: 10px; }

    .slider-btn {
        width: 46px; height: 46px;
        border-radius: 50%;
        border: 1.5px solid rgba(22,101,52,.2);
        background: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--green-deep);
        font-size: 1rem;
        transition: all .25s;
    }

    .slider-btn:hover {
        background: var(--green-deep);
        border-color: var(--green-deep);
        color: #fff;
    }

    .slider-track-wrap {
        overflow: hidden;
        border-radius: 18px;
    }

    .slider-track {
        display: flex;
        gap: 18px;
        transition: transform .5s cubic-bezier(.4,0,.2,1);
    }

    .slide-item {
        flex-shrink: 0;
        width: calc(33.333% - 12px);
        border-radius: 14px;
        overflow: hidden;
        position: relative;
        cursor: pointer;
    }

    @media (max-width: 900px) { .slide-item { width: calc(50% - 9px); } }
    @media (max-width: 580px) { .slide-item { width: 82%; } }

    .slide-item img {
        width: 100%; height: 260px;
        object-fit: cover;
        display: block;
        transition: transform .5s ease;
    }

    .slide-item:hover img { transform: scale(1.04); }

    .slide-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(to top, rgba(10,74,47,.75) 0%, transparent 55%);
        opacity: 0;
        transition: opacity .3s;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: flex-end;
        padding: 1rem 1.2rem;
        gap: 4px;
    }

    .slide-item:hover .slide-overlay { opacity: 1; }

    .slide-overlay-title {
        color: #fff;
        font-size: .84rem;
        font-weight: 700;
        line-height: 1.3;
    }

    .slide-overlay-agenda {
        color: var(--green-light);
        font-size: .72rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* single view */
    .single-view-wrap {
        display: none;
        position: relative;
        border-radius: 18px;
        overflow: hidden;
    }

    .single-view-wrap.show { display: block; }

    .single-img {
        width: 100%; height: 500px;
        object-fit: cover;
        display: block;
    }

    @media (max-width: 768px) { .single-img { height: 280px; } }

    .single-nav {
        position: absolute;
        top: 50%; transform: translateY(-50%);
        width: 46px; height: 46px;
        border-radius: 50%;
        background: rgba(255,255,255,.88);
        border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        color: var(--green-deep);
        font-size: 1rem;
        transition: all .2s;
        backdrop-filter: blur(6px);
    }

    .single-nav:hover { background: #fff; box-shadow: 0 4px 16px rgba(0,0,0,.15); }
    .single-nav.prev { left: 14px; }
    .single-nav.next { right: 14px; }

    .single-caption {
        position: absolute;
        bottom: 14px; left: 50%;
        transform: translateX(-50%);
        background: rgba(0,0,0,.5);
        color: #fff;
        font-size: .82rem; font-weight: 600;
        padding: 6px 20px;
        border-radius: 100px;
        backdrop-filter: blur(6px);
        white-space: nowrap;
        max-width: 80%;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .multi-view-wrap      { display: block; }
    .multi-view-wrap.hide { display: none; }

    /* empty state */
    .gallery-empty {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-muted);
    }

    .gallery-empty i {
        font-size: 3rem;
        color: rgba(22,163,74,.2);
        display: block;
        margin-bottom: 1rem;
    }

    /* ══════════ FASILITAS ══════════ */
    .section-fasilitas {
        padding: 6rem 0;
        background: #fff;
    }

    .facility-card {
        border-radius: 20px;
        overflow: hidden;
        background: var(--green-pale);
        border: 1px solid rgba(22,163,74,.12);
        transition: transform .3s, box-shadow .3s;
        height: 100%;
    }

    .facility-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(10,74,47,.12);
    }

    .facility-img-wrap {
        position: relative;
        overflow: hidden;
        height: 220px;
    }

    .facility-img-wrap img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .facility-card:hover .facility-img-wrap img { transform: scale(1.06); }

    .facility-tag {
        position: absolute;
        top: 14px; left: 14px;
        background: var(--green-deep);
        color: var(--green-light);
        font-size: .68rem; font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        padding: 4px 12px;
        border-radius: 100px;
    }

    .facility-body { padding: 1.6rem; }

    .facility-name {
        font-family: 'Fraunces', serif;
        font-size: 1.3rem; font-weight: 700;
        color: var(--green-deep);
        margin-bottom: .6rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .facility-icon {
        width: 34px; height: 34px;
        background: var(--green-deep);
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .95rem;
        flex-shrink: 0;
    }

    .facility-desc {
        color: var(--text-muted);
        font-size: .88rem;
        line-height: 1.75;
        margin: 0;
    }

    /* ══════════ FADE UP ══════════ */
    .fade-up {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity .65s ease, transform .65s ease;
    }
    .fade-up.visible { opacity: 1; transform: translateY(0); }
</style>


{{-- ════ HERO ════ --}}
<section class="bcc-hero mt-5">
    <div class="bcc-hero-grid"></div>
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="bcc-badge">
                    <i class="bi bi-building"></i>
                    Pusat Pendidikan &amp; Pelatihan
                </div>

                <h1 class="bcc-hero-title">
                    Batulicin<br>
                    <em>Community</em><br>
                    Center
                </h1>

                <p class="bcc-hero-desc">
                    Pusat pendidikan dan pelatihan di bawah naungan
                    PT Arutmin Indonesia – Tambang Batulicin dan Yayasan PERMATA Batulicin
                    yang bertujuan mengembangkan keterampilan masyarakat sekitar area tambang.
                </p>
            </div>

            <div class="col-lg-6 hero-logo-col">
                <div class="hero-logo-stage">
                    <div class="ring ring-1"></div>
                    <div class="ring ring-2"></div>
                    <div class="hero-logo-card">
                        <img src="{{ asset('images/logobcc.png') }}"
                             alt="Logo BCC"
                             onerror="this.style.display='none'; document.getElementById('logofallback').style.display='flex';">
                        <div id="logofallback" class="logo-fallback">
                            <span style="font-family:'Fraunces',serif; font-size:3rem; font-weight:700; color:var(--green-deep); line-height:1;">BCC</span>
                            <span style="font-size:.58rem; color:var(--text-muted); letter-spacing:.12em; text-transform:uppercase; margin-top:6px;">Batulicin Community Center</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ════ TENTANG BCC ════ --}}
<section class="section-about">
    <div class="container">
        <div class="row g-5 align-items-stretch">

            <div class="col-lg-7 fade-up">
                <p class="section-label">Tentang Kami</p>
                <h2 class="section-title">Apa itu <em>Batulicin Community Center?</em></h2>

                <p class="body-text">
                    Batulicin Community Center (BCC) adalah pusat pendidikan dan pelatihan di bawah
                    naungan PT Arutmin Indonesia – Tambang Batulicin dan Yayasan PERMATA Batulicin
                    yang bertujuan mengembangkan keterampilan masyarakat sekitar area tambang.
                </p>

                <p class="body-text">
                    Sebagai bagian dari Program Pengembangan dan Pemberdayaan Masyarakat (PPM),
                    BCC berkomitmen memberikan dampak positif, nyata, dan berkelanjutan bagi
                    komunitas lokal. Melalui berbagai program pendidikan dan pelatihan, BCC menjadi
                    wadah yang mendorong peningkatan keterampilan, pengetahuan, dan daya saing masyarakat.
                </p>
            </div>

            <div class="col-lg-5 fade-up" style="transition-delay:.15s;">
                <div class="about-accent">
                    <div>
                        <div class="about-accent-logo">
                            <img src="{{ asset('images/logoyayasan.png') }}" alt="Logo Yayasan">
                        </div>
                        <p class="about-accent-title">Bersama Menuju Masyarakat Berdaya</p>
                        <p class="about-accent-body">
                            BCC hadir sebagai jembatan antara program pemberdayaan perusahaan
                            dan kebutuhan nyata masyarakat — menciptakan perubahan yang
                            terukur dan berkelanjutan.
                        </p>
                    </div>
                    <div class="about-accent-footer">
                        <small>Di bawah naungan</small>
                        <p>PT Arutmin Indonesia &amp; Yayasan PERMATA Batulicin</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ════ FOTO KEGIATAN (dari database Gallery) ════ --}}
<section class="section-slider">
    <div class="container">

        <div class="slider-header">
            <div>
                <p class="section-label">Galeri</p>
                <h2 class="section-title" style="margin-bottom:0;">Foto <em>Kegiatan</em></h2>
            </div>

            @if($galleries->isNotEmpty())
            <div class="d-flex align-items-center gap-3" style="flex-wrap:wrap;">
                <div class="view-toggle">
                    <button class="view-btn active" id="btnMulti" onclick="setView('multi')">
                        <i class="bi bi-grid-3x3-gap"></i> Galeri
                    </button>
                    <button class="view-btn" id="btnSingle" onclick="setView('single')">
                        <i class="bi bi-fullscreen"></i> Slide
                    </button>
                </div>

                <div class="slider-nav-btns" id="multiNavBtns">
                    <button class="slider-btn" onclick="slideMove(-1)" aria-label="Sebelumnya">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                    <button class="slider-btn" onclick="slideMove(1)" aria-label="Berikutnya">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
            @endif
        </div>

        @if($galleries->isEmpty())
            {{-- Empty state --}}
            <div class="gallery-empty">
                <i class="bi bi-images"></i>
                <p style="font-family:'Fraunces',serif; font-size:1.2rem; color:var(--green-deep); margin-bottom:.5rem;">
                    Belum ada foto kegiatan
                </p>
                <p style="font-size:.88rem;">Foto akan tampil setelah ditambahkan di halaman admin.</p>
            </div>
        @else
            {{-- MULTI VIEW --}}
            <div class="multi-view-wrap" id="multiView">
                <div class="slider-track-wrap">
                    <div class="slider-track" id="sliderTrack">
                        @foreach($galleries as $i => $gallery)
                        <div class="slide-item" onclick="openSingle({{ $i }})">
                            <img src="{{ Storage::url($gallery->photo) }}"
                                 alt="{{ $gallery->title }}"
                                 onerror="this.src='https://placehold.co/600x400/0a4a2f/bbf7d0?text={{ urlencode($gallery->title) }}'">
                            <div class="slide-overlay">
                                <span class="slide-overlay-title">{{ $gallery->title }}</span>
                                @if($gallery->agenda)
                                <span class="slide-overlay-agenda">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $gallery->agenda->nama ?? $gallery->agenda->judul ?? '' }}
                                </span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- SINGLE VIEW --}}
            <div class="single-view-wrap" id="singleView">
                <img class="single-img" id="singleImg" src="" alt="">
                <button class="single-nav prev" onclick="singleMove(-1)" aria-label="Sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="single-nav next" onclick="singleMove(1)" aria-label="Berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>
                <div class="single-caption" id="singleCaption"></div>
            </div>
        @endif

    </div>
</section>


{{-- ════ FASILITAS ════ --}}
<section class="section-fasilitas">
    <div class="container">

        <div class="text-center mb-5 fade-up">
            <p class="section-label">Apa yang Kami Sediakan</p>
            <h2 class="section-title">Fasilitas <em>Unggulan</em></h2>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6 fade-up">
                <div class="facility-card">
                    <div class="facility-img-wrap">
                        <img src="{{ asset('images/fasilitas/english-room.jpg') }}"
                             alt="English Room"
                             onerror="this.src='https://placehold.co/600x440/0a4a2f/bbf7d0?text=English+Room'">
                        <span class="facility-tag">Bahasa</span>
                    </div>
                    <div class="facility-body">
                        <h3 class="facility-name">
                            <span class="facility-icon">🗣️</span>
                            English Room
                        </h3>
                        <p class="facility-desc">
                            Ruang khusus pembelajaran bahasa Inggris yang dilengkapi dengan
                            fasilitas audio-visual untuk mendukung pembelajaran interaktif
                            dan praktik percakapan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up" style="transition-delay:.1s;">
                <div class="facility-card">
                    <div class="facility-img-wrap">
                        <img src="{{ asset('images/fasilitas/lab-komputer.jpg') }}"
                             alt="Lab Komputer"
                             onerror="this.src='https://placehold.co/600x440/0a4a2f/bbf7d0?text=Lab+Komputer'">
                        <span class="facility-tag">Teknologi</span>
                    </div>
                    <div class="facility-body">
                        <h3 class="facility-name">
                            <span class="facility-icon">💻</span>
                            Lab Komputer
                        </h3>
                        <p class="facility-desc">
                            Laboratorium dengan perangkat komputer dan akses internet untuk
                            pelatihan teknologi informasi, literasi digital, serta keterampilan
                            berbasis komputer.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 fade-up" style="transition-delay:.2s;">
                <div class="facility-card">
                    <div class="facility-img-wrap">
                        <img src="{{ asset('images/fasilitas/ruang-kreatif.jpg') }}"
                             alt="Ruang Kreatif"
                             onerror="this.src='https://placehold.co/600x440/0a4a2f/bbf7d0?text=Ruang+Kreatif'">
                        <span class="facility-tag">Kreatif</span>
                    </div>
                    <div class="facility-body">
                        <h3 class="facility-name">
                            <span class="facility-icon">🎨</span>
                            Ruang Kreatif
                        </h3>
                        <p class="facility-desc">
                            Area multifungsi untuk menyalurkan ide dan bakat kreatif,
                            seperti desain, podcast, dan berbagai kegiatan kreatif lainnya.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= FOOTER ================= --}}
<footer class="pt-5 pb-4 border-top bg-light">
    <div class="container">

        <div class="row gy-4">

            {{-- LOGO & DESKRIPSI --}}
            <div class="col-md-4">
                <h5 class="fw-bold text-brand mb-3">
                    Yayasan Permata Batulicin
                </h5>

                <p class="text-muted small" style="line-height:1.8;">
                    Lembaga nirlaba yang berkomitmen pada pendidikan,
                    pemberdayaan masyarakat, dan pembangunan berkelanjutan.
                </p>

                <p class="text-muted mb-1 small">
                    Email:
                    <a href="mailto:info@permatabatulicin.org"
                       class="text-decoration-none fw-semibold text-dark">
                        info@permatabatulicin.org
                    </a>
                </p>
            </div>

            {{-- HUBUNGI --}}
            <div class="col-md-4">
                <h6 class="fw-bold mb-3">Hubungi</h6>

                <p class="text-muted mb-1 small">
                    <i class="bi bi-clock me-2"></i>
                    Senin – Jumat: 08.00 – 20.00
                </p>

                <p class="text-muted mb-1 small">
                    <i class="bi bi-clock-history me-2"></i>
                    Sabtu – Minggu: 09.00 – 18.00
                </p>

                <p class="text-muted mb-0 small">
                    <i class="bi bi-telephone me-2"></i>
                    +62 851 6172 4229
                </p>
            </div>

            {{-- HALAMAN --}}
            <div class="col-md-4">
                <h6 class="fw-bold mb-3">Halaman</h6>

                <div class="row">
                    <div class="col-6">
                        <ul class="list-unstyled small">

                            <li class="mb-2">
                                <a href="{{ route('beranda') }}"
                                   class="text-decoration-none text-muted">
                                    Beranda
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="{{ route('agenda') }}"
                                   class="text-decoration-none text-muted">
                                    Agenda
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="{{ route('berita') }}"
                                   class="text-decoration-none text-muted">
                                    Berita
                                </a>
                            </li>

                        </ul>
                    </div>

                    <div class="col-6">
                        <ul class="list-unstyled small">

                            <li class="mb-2">
                                <a href="{{ route('tentang.kami') }}"
                                   class="text-decoration-none text-muted">
                                    Tentang Kami
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="{{ route('tentang.bcc') }}"
                                   class="text-decoration-none text-muted">
                                    Batulicin Community Center
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="{{ route('galeri') }}"
                                   class="text-decoration-none text-muted">
                                    Galeri
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>

        </div>

        <hr class="my-4">

        <div class="text-center text-muted small">
            © {{ date('Y') }} Yayasan Permata Batulicin.
            All rights reserved.
        </div>

    </div>
</footer>


<script>
// ── Data dari database (di-pass PHP → JS) ──
const photos = [
    @foreach($galleries as $gallery)
    @php
        $agendaLabel = '';
        if ($gallery->agenda) {
            $agendaLabel = $gallery->agenda->nama ?? $gallery->agenda->judul ?? '';
        }
    @endphp
    {
        src:     '{{ Storage::url($gallery->photo) }}',
        caption: '{{ addslashes($gallery->title) }}',
        agenda:  '{{ addslashes($agendaLabel) }}'
    },
    @endforeach
];

let currentIdx = 0;
let viewMode   = 'multi';

const visibleCount = () => window.innerWidth < 580 ? 1 : window.innerWidth < 900 ? 2 : 3;
const maxOffset    = () => Math.max(0, photos.length - visibleCount());

// ── Multi view ──
function applySlide() {
    const track = document.getElementById('sliderTrack');
    if (!track) return;
    const item = track.querySelector('.slide-item');
    if (!item) return;
    const itemW = item.offsetWidth + 18;
    track.style.transform = `translateX(-${currentIdx * itemW}px)`;
}

function slideMove(dir) {
    currentIdx = Math.max(0, Math.min(currentIdx + dir, maxOffset()));
    applySlide();
}

// ── Single view ──
function updateSingleImg() {
    const img = document.getElementById('singleImg');
    const cap = document.getElementById('singleCaption');
    if (!img || !photos.length) return;
    const p = photos[currentIdx];
    img.src = p.src;
    img.alt = p.caption;
    img.onerror = () => {
        img.src = `https://placehold.co/1200x600/0a4a2f/bbf7d0?text=${encodeURIComponent(p.caption)}`;
    };
    cap.textContent = p.agenda ? `${p.caption} — ${p.agenda}` : p.caption;
}

function singleMove(dir) {
    currentIdx = (currentIdx + dir + photos.length) % photos.length;
    updateSingleImg();
}

function openSingle(idx) {
    currentIdx = idx;
    setView('single');
}

// ── View toggle ──
function setView(mode) {
    viewMode = mode;
    const multiView  = document.getElementById('multiView');
    const singleView = document.getElementById('singleView');
    const multiNav   = document.getElementById('multiNavBtns');

    if (mode === 'multi') {
        multiView?.classList.remove('hide');
        singleView?.classList.remove('show');
        if (multiNav) multiNav.style.display = 'flex';
        document.getElementById('btnMulti')?.classList.add('active');
        document.getElementById('btnSingle')?.classList.remove('active');
        applySlide();
    } else {
        multiView?.classList.add('hide');
        singleView?.classList.add('show');
        if (multiNav) multiNav.style.display = 'none';
        document.getElementById('btnSingle')?.classList.add('active');
        document.getElementById('btnMulti')?.classList.remove('active');
        updateSingleImg();
    }
}

// ── Touch/swipe ──
let touchStartX = 0;
['sliderTrack','singleView'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('touchstart', e => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
    el.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].screenX;
        if (Math.abs(diff) < 40) return;
        id === 'singleView' ? singleMove(diff > 0 ? 1 : -1) : slideMove(diff > 0 ? 1 : -1);
    });
});

// ── Keyboard ──
document.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft')  viewMode === 'single' ? singleMove(-1) : slideMove(-1);
    if (e.key === 'ArrowRight') viewMode === 'single' ? singleMove(1)  : slideMove(1);
});

// ── Resize ──
window.addEventListener('resize', applySlide);

// ── Scroll fade-up ──
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

// ── Init ──
applySlide();
</script>

@endsection