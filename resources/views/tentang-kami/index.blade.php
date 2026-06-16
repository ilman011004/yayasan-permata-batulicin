@extends('layouts.public')

@section('title','Tentang Kami')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:ital,wght@0,300;0,700;1,300&display=swap');

    :root {
        --green-deep: #0a4a2f;
        --green-mid: #166534;
        --green-bright: #16a34a;
        --green-light: #bbf7d0;
        --green-pale: #f0fdf4;
        --gold: #d97706;
        --cream: #fefce8;
        --text-dark: #0f1a12;
        --text-muted: #4b6b55;
    }

    * { box-sizing: border-box; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-dark);
        overflow-x: hidden;
    }

    /* ── HERO ── */
    .hero-about {
        position: relative;
        min-height: 72vh;
        display: flex;
        align-items: center;
        background: #f8f7f2;
        overflow: hidden;
    }

    .hero-about::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 70% at 90% 50%, rgba(187,247,208,.5) 0%, transparent 60%),
            radial-gradient(ellipse 40% 50% at 5% 90%, rgba(22,163,74,.08) 0%, transparent 55%);
    }

    .hero-mesh {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(22,101,52,.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(22,101,52,.04) 1px, transparent 1px);
        background-size: 48px 48px;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(22,163,74,.1);
        border: 1px solid rgba(22,163,74,.3);
        color: var(--green-mid);
        padding: 6px 16px;
        border-radius: 100px;
        font-size: .78rem;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        margin-bottom: 1.5rem;
    }

    .hero-badge span {
        width: 6px; height: 6px;
        background: var(--green-bright);
        border-radius: 50%;
        animation: pulse-dot 2s ease-in-out infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: .5; transform: scale(.7); }
    }

    .hero-title {
        font-family: 'Fraunces', serif;
        font-weight: 700;
        font-size: clamp(2.6rem, 6vw, 4.5rem);
        line-height: 1.1;
        color: var(--green-deep);
        margin-bottom: 1.5rem;
    }

    .hero-title em {
        font-style: italic;
        font-weight: 300;
        color: var(--green-bright);
    }

    .hero-desc {
        color: var(--text-muted);
        font-size: 1.05rem;
        line-height: 1.85;
        max-width: 480px;
    }

    .hero-logo-wrap {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .hero-logo-ring {
        position: absolute;
        width: 320px; height: 320px;
        border-radius: 50%;
        border: 1px solid rgba(22,163,74,.2);
        animation: ring-spin 18s linear infinite;
    }

    .hero-logo-ring::after {
        content: '';
        position: absolute;
        top: -4px; left: 50%;
        width: 8px; height: 8px;
        background: var(--green-bright);
        border-radius: 50%;
        transform: translateX(-50%);
    }

    @keyframes ring-spin {
        to { transform: rotate(360deg); }
    }

    .hero-logo-img {
        width: 220px;
        filter: drop-shadow(0 20px 60px rgba(0,0,0,.4));
        position: relative;
        z-index: 2;
        animation: float-logo 6s ease-in-out infinite;
    }

    @keyframes float-logo {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    .hero-stat-bar {
        display: flex;
        gap: 2rem;
        margin-top: 2.5rem;
        flex-wrap: wrap;
    }

    .hero-stat {
        display: flex;
        flex-direction: column;
    }

    .hero-stat-num {
        font-family: 'Fraunces', serif;
        font-size: 2rem;
        font-weight: 700;
        color: var(--green-deep);
        line-height: 1;
    }

    .hero-stat-label {
        font-size: .75rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: .07em;
        margin-top: 4px;
    }

    .hero-divider {
        width: 1px;
        height: 40px;
        background: rgba(22,101,52,.15);
        align-self: center;
    }

    /* ── PROFIL SECTION ── */
    .section-profil {
        padding: 7rem 0;
        background: #fff;
        position: relative;
    }

    .section-label {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--green-bright);
        margin-bottom: .6rem;
    }

    .section-title {
        font-family: 'Fraunces', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        color: var(--green-deep);
        line-height: 1.2;
        margin-bottom: 1.5rem;
    }

    .section-title em {
        font-style: italic;
        font-weight: 300;
    }

    .body-text {
        color: var(--text-muted);
        font-size: 1rem;
        line-height: 1.9;
    }

    .profil-accent-block {
        position: relative;
        background: var(--green-deep);
        border-radius: 24px;
        padding: 2.5rem;
        color: #fff;
        overflow: hidden;
    }

    .profil-accent-block::before {
        content: '"';
        position: absolute;
        top: -20px; right: 20px;
        font-family: 'Fraunces', serif;
        font-size: 10rem;
        color: rgba(255,255,255,.06);
        line-height: 1;
    }

    .profil-quote {
        font-family: 'Fraunces', serif;
        font-style: italic;
        font-size: 1.25rem;
        line-height: 1.7;
        color: rgba(255,255,255,.9);
        position: relative;
        z-index: 1;
    }

    .profil-quote-author {
        margin-top: 1rem;
        font-size: .8rem;
        color: var(--green-light);
        font-weight: 600;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    /* ── VISI MISI ── */
    .section-vm {
        padding: 7rem 0;
        background: var(--green-pale);
        position: relative;
        overflow: hidden;
    }

    .section-vm::before {
        content: '';
        position: absolute;
        top: -100px; right: -100px;
        width: 400px; height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(22,163,74,.1) 0%, transparent 70%);
    }

    .vm-card {
        border-radius: 24px;
        padding: 2.5rem;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: transform .3s, box-shadow .3s;
    }

    .vm-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 24px 60px rgba(10,74,47,.18);
    }

    .vm-card.visi {
        background: var(--green-deep);
        color: #fff;
    }

    .vm-card.misi {
        background: #fff;
        border: 1.5px solid var(--green-light);
    }

    .vm-icon-wrap {
        width: 56px; height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .visi .vm-icon-wrap { background: rgba(255,255,255,.12); }
    .misi .vm-icon-wrap { background: var(--green-pale); }

    .vm-card-title {
        font-family: 'Fraunces', serif;
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .visi .vm-card-title { color: var(--green-light); }
    .misi .vm-card-title { color: var(--green-deep); }

    .visi .vm-body { color: rgba(255,255,255,.78); line-height: 1.85; }
    .misi .vm-body { color: var(--text-muted); }

    .misi-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: .85rem;
    }

    .misi-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: .95rem;
        color: var(--text-muted);
        line-height: 1.6;
    }

    .misi-bullet {
        width: 22px; height: 22px;
        background: var(--green-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .misi-bullet svg { width: 12px; height: 12px; color: var(--green-deep); }

    /* decorative number */
    .vm-deco-num {
        position: absolute;
        bottom: -20px; right: 20px;
        font-family: 'Fraunces', serif;
        font-size: 8rem;
        font-weight: 700;
        line-height: 1;
        opacity: .05;
    }

    .visi .vm-deco-num { color: #fff; }
    .misi .vm-deco-num { color: var(--green-deep); }

    /* ── KONTAK ── */
    .section-kontak {
        padding: 7rem 0;
        background: var(--green-deep);
        position: relative;
        overflow: hidden;
    }

    .section-kontak::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 70% at 0% 100%, rgba(22,163,74,.2) 0%, transparent 55%),
            radial-gradient(ellipse 40% 50% at 100% 0%, rgba(217,119,6,.1) 0%, transparent 50%);
    }

    .kontak-label {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--green-light);
        margin-bottom: .6rem;
    }

    .kontak-title {
        font-family: 'Fraunces', serif;
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        color: #fff;
        line-height: 1.2;
        margin-bottom: 2rem;
    }

    .kontak-info-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 1.25rem;
    }

    .kontak-info-icon {
        width: 40px; height: 40px;
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1rem;
        color: var(--green-light);
    }

    .kontak-info-text strong {
        display: block;
        color: rgba(255,255,255,.5);
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: 3px;
    }

    .kontak-info-text span {
        color: rgba(255,255,255,.85);
        font-size: .92rem;
        line-height: 1.5;
    }

    .kontak-map-wrap {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(0,0,0,.4);
        border: 1px solid rgba(255,255,255,.08);
        position: relative;
    }

    .kontak-map-wrap::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 20px;
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.1);
        pointer-events: none;
    }

    .btn-kontak {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--gold);
        color: #fff;
        border: none;
        border-radius: 100px;
        padding: 14px 32px;
        font-weight: 700;
        font-size: .95rem;
        text-decoration: none;
        transition: background .25s, transform .25s, box-shadow .25s;
        margin-top: 1rem;
    }

    .btn-kontak:hover {
        background: #b45309;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(217,119,6,.4);
    }

    /* ── FOOTER ── */
    .site-footer {
        background: #060f08;
        padding: 5rem 0 2.5rem;
        border-top: 1px solid rgba(255,255,255,.06);
    }

    .footer-brand {
        font-family: 'Fraunces', serif;
        font-size: 1.35rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 1rem;
    }

    .footer-desc {
        color: rgba(255,255,255,.45);
        font-size: .85rem;
        line-height: 1.8;
        margin-bottom: 1.25rem;
    }

    .footer-email a {
        color: var(--green-light);
        text-decoration: none;
        font-size: .85rem;
        font-weight: 600;
        transition: color .2s;
    }

    .footer-email a:hover { color: #fff; }

    .footer-heading {
        font-weight: 700;
        color: rgba(255,255,255,.6);
        font-size: .72rem;
        letter-spacing: .12em;
        text-transform: uppercase;
        margin-bottom: 1.25rem;
    }

    .footer-info-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255,255,255,.5);
        font-size: .84rem;
        margin-bottom: .75rem;
    }

    .footer-info-item i { color: var(--green-bright); }

    .footer-links a {
        display: block;
        color: rgba(255,255,255,.5);
        text-decoration: none;
        font-size: .84rem;
        margin-bottom: .6rem;
        transition: color .2s, padding-left .2s;
    }

    .footer-links a:hover {
        color: var(--green-light);
        padding-left: 4px;
    }

    .footer-hr {
        border-color: rgba(255,255,255,.07);
        margin: 3rem 0 1.5rem;
    }

    .footer-copy {
        color: rgba(255,255,255,.3);
        font-size: .8rem;
        text-align: center;
    }

    /* ── ANIMATIONS ── */
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity .7s ease, transform .7s ease;
    }
    .fade-up.visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 768px) {
        .hero-about { min-height: auto; padding: 6rem 0 4rem; }
        .hero-logo-ring { width: 240px; height: 240px; }
        .hero-logo-img { width: 160px; }
        .hero-stat-bar { gap: 1rem; }
        .hero-divider { display: none; }
    }
</style>

{{-- ================= HERO ================= --}}
<section class="hero-about mt-5">
    <div class="hero-mesh"></div>
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center g-5 py-5">

            <div class="col-lg-6">
                <div class="hero-badge">
                    <span></span> Lembaga Nirlaba Resmi
                </div>

                <h1 class="hero-title">
                    Tentang<br><em>Yayasan Permata</em><br>Batulicin
                </h1>

                <p class="hero-desc">
                    Lembaga sosial yang bergerak di bidang pendidikan, lingkungan,
                    pemberdayaan masyarakat, serta UMKM — hadir untuk memberikan
                    kontribusi nyata bagi Batulicin dan sekitarnya.
                </p>

                <div class="hero-stat-bar">
                    <div class="hero-stat">
                        <span class="hero-stat-num">4+</span>
                        <span class="hero-stat-label">Bidang Kegiatan</span>
                    </div>
                    <div class="hero-divider"></div>
                    <div class="hero-stat">
                        <span class="hero-stat-num">100%</span>
                        <span class="hero-stat-label">Nirlaba</span>
                    </div>
                    <div class="hero-divider"></div>
                    <div class="hero-stat">
                        <span class="hero-stat-num">KalSel</span>
                        <span class="hero-stat-label">Wilayah Dampak</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-logo-wrap py-4">
                    <div class="hero-logo-ring"></div>
                    <img src="{{ asset('images/logoyayasan.png') }}"
                         class="hero-logo-img"
                         alt="Logo Yayasan Permata Batulicin">
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ================= PROFIL YAYASAN ================= --}}
<section class="section-profil">
    <div class="container">

        <div class="row g-5 align-items-center">

            <div class="col-lg-5 fade-up">
                <p class="section-label">Siapa Kami</p>
                <h2 class="section-title">Profil <em>Yayasan</em></h2>

                <div class="profil-accent-block mt-2">
                    <p class="profil-quote">
                        "Bersama kita wujudkan masyarakat Batulicin yang mandiri,
                        berdaya saing, dan peduli akan sesama."
                    </p>
                    <p class="profil-quote-author">— Yayasan Permata Batulicin</p>
                </div>
            </div>

            <div class="col-lg-7 fade-up" style="transition-delay:.15s;">
                <p class="body-text mb-4">
                Yayasan PERMATA (Pemberdayaan Masyarakat Tambang) Batulicin, 
                lembaga nirlaba yang didirikan sebagai wujud komitmen PT Arutmin Indonesia – Tambang Batulicin terhadap pembangunan berkelanjutan. 
                Kami fokus memberdayakan masyarakat melalui program strategis 
                di bidang pendidikan, ekonomi, kesehatan, lingkungan, dan sosial.
                </p>

                <p class="body-text">
                    yayasan ini berkomitmen untuk meningkatkan kualitas hidup masyarakat melalui
                    berbagai program dan kegiatan yang berkelanjutan.
                </p>
            </div>

        </div>

    </div>
</section>


{{-- ================= VISI MISI ================= --}}
<section class="section-vm">
    <div class="container position-relative" style="z-index:1;">

        <div class="text-center mb-5 fade-up">
            <p class="section-label">Arah & Tujuan</p>
            <h2 class="section-title">Visi <em>&</em> Misi</h2>
        </div>

        <div class="row g-4">

            {{-- VISI --}}
            <div class="col-lg-5 fade-up">
                <div class="vm-card visi">
                    <div class="vm-icon-wrap">⭐</div>
                    <p class="vm-card-title">Visi</p>
                    <p class="vm-body">
                        Menjadi yayasan yang mampu menciptakan masyarakat
                        yang mandiri, berdaya saing, dan peduli terhadap
                        lingkungan serta pendidikan di Kalimantan Selatan.
                    </p>
                    <div class="vm-deco-num">V</div>
                </div>
            </div>

            {{-- MISI --}}
            <div class="col-lg-7 fade-up" style="transition-delay:.12s;">
                <div class="vm-card misi">
                    <div class="vm-icon-wrap">🎯</div>
                    <p class="vm-card-title">Misi</p>
                    <ul class="misi-list">
                        <li>
                            <span class="misi-bullet">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            Meningkatkan akses pendidikan yang merata untuk anak-anak.
                        </li>
                        <li>
                            <span class="misi-bullet">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            Mendorong pelestarian lingkungan hidup yang berkelanjutan.
                        </li>
                        <li>
                            <span class="misi-bullet">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            Mengembangkan potensi UMKM lokal agar berdaya saing.
                        </li>
                        <li>
                            <span class="misi-bullet">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            Memberikan dukungan sosial kepada masyarakat yang membutuhkan.
                        </li>
                    </ul>
                    <div class="vm-deco-num">M</div>
                </div>
            </div>

        </div>

    </div>
</section>


{{-- ================= HUBUNGI KAMI ================= --}}
<section class="section-kontak">
    <div class="container position-relative" style="z-index:1;">

        <div class="row g-5 align-items-center">

            {{-- MAP --}}
            <div class="col-lg-6 order-lg-2 fade-up">
                <div class="kontak-map-wrap">
                    <iframe
                        src="https://www.google.com/maps?q=Batulicin%20Community%20Center&output=embed"
                        width="100%"
                        height="380"
                        style="border:0; display:block;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                </div>
            </div>

            {{-- INFO --}}
            <div class="col-lg-6 order-lg-1 fade-up" style="transition-delay:.1s;">
                <p class="kontak-label">Lokasi Kami</p>
                <h2 class="kontak-title">Hubungi <em style="font-style:italic;font-weight:300;color:var(--green-light);">Kami</em></h2>

                <div class="kontak-info-item">
                    <div class="kontak-info-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div class="kontak-info-text">
                        <strong>Alamat</strong>
                        <span>
                            Batulicin Community Center (BCC)<br>
                            J257+P5H, Gn. Besar, Kec. Simpang Empat,<br>
                            Kabupaten Tanah Bumbu, Kalimantan Selatan
                        </span>
                    </div>
                </div>

                <div class="kontak-info-item">
                    <div class="kontak-info-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div class="kontak-info-text">
                        <strong>Telepon</strong>
                        <span>+62 851 6172 4229</span>
                    </div>
                </div>

                <div class="kontak-info-item">
                    <div class="kontak-info-icon">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <div class="kontak-info-text">
                        <strong>Jam Operasional</strong>
                        <span>
                            Senin – Jumat: 08.00 – 20.00<br>
                            Sabtu – Minggu: 09.00 – 18.00
                        </span>
                    </div>
                </div>

                <a href="{{ route('agenda') }}" class="btn-kontak">
                    <i class="bi bi-envelope-fill"></i>
                    Hubungi Kami Sekarang
                </a>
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
    // Scroll fade-up observer
    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>

@endsection