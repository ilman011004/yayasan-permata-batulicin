@extends('layouts.public')

@section('title','Agenda')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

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
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: successMessage,
                    confirmButtonColor: '#198754',
                    timer: 2500,
                    showConfirmButton: false
                });
            }

            if (errorMessage) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: errorMessage,
                    confirmButtonColor: '#dc3545'
                });
            }

        });
    </script>
@endif


{{-- ================= HERO ================= --}}
<div class="agenda-hero">
    <div class="hero-overlay"></div>

    <div class="hero-bg-decor">
        <span class="decor-circle c1"></span>
        <span class="decor-circle c2"></span>
        <span class="decor-glow"></span>
    </div>

    <div class="container">
        <div class="hero-inner">
            <span class="hero-eyebrow">Program & Kegiatan</span>

            <h1 class="hero-title">
                Agenda <em>Yayasan</em>
            </h1>

            <p class="hero-subtitle">
                Temukan dan ikuti berbagai kegiatan positif yang kami selenggarakan
            </p>
        </div>
    </div>
</div>


<div class="agenda-body">
<div class="container">

    {{-- ================= SEARCH + FILTER ================= --}}
    <form method="GET" class="filter-card">

        <div class="filter-field search-field">
            <div class="field-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </div>
            <input type="text"
                   name="search"
                   placeholder="Cari agenda..."
                   value="{{ request('search') }}">
        </div>

        <div class="filter-field">
            <div class="field-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M7 12h10M10 18h4"/>
                </svg>
            </div>
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <option value="Batulicin Community Center" @selected(request('kategori')=='Batulicin Community Center')>Batulicin Community Center</option>
                <option value="Pendidikan" @selected(request('kategori')=='Pendidikan')>Pendidikan</option>
                <option value="Lingkungan" @selected(request('kategori')=='Lingkungan')>Lingkungan</option>
                <option value="UMKM Komunitas" @selected(request('kategori')=='UMKM Komunitas')>UMKM Komunitas</option>
            </select>
        </div>

        <div class="filter-field">
            <div class="field-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="akan-datang" @selected(request('status')=='akan-datang')>Akan Datang</option>
                <option value="berlangsung" @selected(request('status')=='berlangsung')>Berlangsung</option>
                <option value="selesai" @selected(request('status')=='selesai')>Sudah Lewat</option>
            </select>
        </div>

        <button type="submit" class="filter-btn">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            Filter
        </button>
    </form>


    <div class="agenda-layout">

        {{-- ================= LIST AGENDA ================= --}}
        <div class="agenda-list">

            @forelse($agendas as $agenda)

                @php
                    $today = now()->toDateString();
                    if ($agenda->tanggal_mulai > $today) {
                        $statusLabel = 'Akan Datang';
                        $statusColor = 'warning';
                    } elseif ($agenda->tanggal_selesai < $today) {
                        $statusLabel = 'Sudah Lewat';
                        $statusColor = 'secondary';
                    } else {
                        $statusLabel = 'Berlangsung';
                        $statusColor = 'success';
                    }

                    $kategoriColor = match($agenda->kategori) {
                        'Batulicin Community Center' => 'dark',
                        'Pendidikan' => 'success',
                        'Lingkungan' => 'warning',
                        'UMKM Komunitas' => 'secondary',
                        default => 'secondary'
                    };

                    $isActive = isset($selectedAgenda) && $selectedAgenda?->id === $agenda->id;
                @endphp

                <a href="{{ route('agenda', array_merge(request()->all(), ['detail' => $agenda->id])) }}"
                   class="agenda-card {{ $isActive ? 'is-active' : '' }}">

                    <div class="agenda-card-img">
                        <img src="{{ asset('storage/'.$agenda->foto) }}" alt="{{ $agenda->nama_kegiatan }}" loading="lazy">
                    </div>

                    <div class="agenda-card-body">
                        <div class="agenda-card-badges">
                            <span class="abadge abadge-{{ $kategoriColor }}">{{ $agenda->kategori }}</span>
                            <span class="abadge abadge-{{ $statusColor }}">{{ $statusLabel }}</span>
                        </div>
                        <h6 class="agenda-card-title">{{ $agenda->nama_kegiatan }}</h6>
                        <div class="agenda-card-date">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d M Y') }}
                        </div>
                    </div>

                    @if($isActive)
                    <div class="active-indicator"></div>
                    @endif
                </a>

            @empty
                <div class="list-empty">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <p>Tidak ada agenda ditemukan</p>
                </div>
            @endforelse

        </div>


        {{-- ================= DETAIL AGENDA ================= --}}
        <div class="agenda-detail">

            @if($selectedAgenda)

                @php
                    $today = now()->toDateString();
                    if ($selectedAgenda->tanggal_mulai > $today) {
                        $detailStatus = 'akan-datang';
                    } elseif ($selectedAgenda->tanggal_selesai < $today) {
                        $detailStatus = 'selesai';
                    } else {
                        $detailStatus = 'berlangsung';
                    }

                    $adminWa = env('ADMIN_WHATSAPP', '6285349994825');
                    $pesanWa = urlencode(
                        'Halo Admin Yayasan Permata Batulicin, saya ingin bertanya tentang agenda: '
                        . $selectedAgenda->nama_kegiatan
                    );
                @endphp

                <div class="detail-card">
                    <div class="detail-img-wrap">
                        <img src="{{ asset('storage/'.$selectedAgenda->foto) }}" alt="{{ $selectedAgenda->nama_kegiatan }}">
                        <div class="detail-img-overlay"></div>
                        <div class="detail-img-badge">
                            <span class="abadge abadge-dark">{{ $selectedAgenda->kategori }}</span>
                        </div>
                    </div>

                    <div class="detail-body">
                        <h2 class="detail-title">{{ $selectedAgenda->nama_kegiatan }}</h2>

                        <div class="detail-meta">
                            <div class="meta-item">
                                <div class="meta-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="meta-label">Tanggal</div>
                                    <div class="meta-value">
                                        {{ \Carbon\Carbon::parse($selectedAgenda->tanggal_mulai)->format('d M Y') }}
                                        &ndash;
                                        {{ \Carbon\Carbon::parse($selectedAgenda->tanggal_selesai)->format('d M Y') }}
                                    </div>
                                </div>
                            </div>

                            <div class="meta-item">
                                <div class="meta-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="meta-label">Status</div>
                                    <div class="meta-value">
                                        @if($detailStatus === 'akan-datang')
                                            <span class="status-dot dot-warning"></span> Akan Datang
                                        @elseif($detailStatus === 'berlangsung')
                                            <span class="status-dot dot-success"></span> Sedang Berlangsung
                                        @else
                                            <span class="status-dot dot-secondary"></span> Sudah Selesai
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="detail-divider"></div>

                        <div class="detail-desc-label">Deskripsi Kegiatan</div>
                        <p class="detail-desc">{{ $selectedAgenda->deskripsi }}</p>

                        <div class="detail-actions">

                            @if($detailStatus === 'akan-datang')
                                <a href="{{ route('agenda.daftar', $selectedAgenda->id) }}" class="action-btn btn-primary-solid">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/>
                                    </svg>
                                    Daftar Sekarang
                                </a>
                            @else
                                <button class="action-btn btn-disabled" disabled>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
                                    </svg>
                                    Pendaftaran Ditutup
                                </button>
                            @endif

                            @if(in_array($detailStatus, ['akan-datang','berlangsung']))
                                <a href="https://wa.me/{{ $adminWa }}?text={{ $pesanWa }}"
                                   target="_blank"
                                   class="action-btn btn-outline-wa">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                    </svg>
                                    Chat Sekarang
                                </a>
                            @endif
                        </div>

                    </div>
                </div>

            @else

                <div class="detail-empty">
                    <div class="detail-empty-icon">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <h5>Pilih Agenda</h5>
                    <p>Klik salah satu agenda di sebelah kiri untuk melihat detail kegiatan lengkapnya.</p>
                    <div class="detail-empty-arrow">
                        <svg width="60" height="40" viewBox="0 0 60 40" fill="none">
                            <path d="M50 20 C30 20, 10 30, 5 35" stroke="#ccc" stroke-width="1.5" stroke-dasharray="4 3" fill="none" stroke-linecap="round"/>
                            <path d="M2 32 L5 35 L8 31" stroke="#ccc" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>

            @endif

        </div>

    </div>
</div>
</div>


<style>

/* ========== BASE ========== */
* { box-sizing: border-box; }

.agenda-hero,
.agenda-body,
.agenda-layout,
.filter-card,
.agenda-card,
.detail-card {
    font-family: 'DM Sans', sans-serif;
}

/* ========== HERO ========== */
.agenda-hero {
    position: relative;
    padding: 140px 0 60px;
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

.decor-glow {
    position: absolute;
    top: -100px;
    right: -100px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(255,255,255,0.15), transparent 70%);
    filter: blur(60px);
}


.decor-line {
    position: absolute;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.07), transparent);
    height: 1px;
    width: 100%;
}
.l1 { top: 35%; } .l2 { top: 68%; opacity: 0.5; }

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

/* ========== BODY ========== */
.agenda-body {
    margin-top: -40px;
    border-radius: 30px 30px 0 0;
    background: #f9fafb;
    padding-top: 30px;
}

/* ========== FILTER CARD ========== */
.filter-card {
    display: flex;
    align-items: center;
    gap: 0;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(22,163,74,0.08);
    border: 1px solid rgba(22,163,74,0.15);
     box-shadow: none;
    overflow: hidden;
    margin-bottom: 32px;
    flex-wrap: wrap;
}

.filter-field {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    border-right: 1px solid #f0f0f0;
    flex: 1;
    min-width: 180px;
}

.search-field { flex: 2; }

.field-icon {
    color: #aaa;
    flex-shrink: 0;
    display: flex;
    align-items: center;
}

.filter-field input,
.filter-field select {
    border: none;
    outline: none;
    background: transparent;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    color: #333;
    width: 100%;
    cursor: pointer;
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
.filter-btn:hover { 
    background: #eab308;
}

/* ========== LAYOUT ========== */
.agenda-layout {
    display: grid;
    grid-template-columns: 360px 1fr;
    gap: 20px;
    align-items: start;
}

/* ========== AGENDA LIST ========== */
.agenda-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-height: 78vh;
    overflow-y: auto;
    padding-right: 4px;
    scrollbar-width: thin;
    scrollbar-color: #ddd transparent;
}

.agenda-list::-webkit-scrollbar { width: 4px; }
.agenda-list::-webkit-scrollbar-track { background: transparent; }
.agenda-list::-webkit-scrollbar-thumb { background: #ddd; border-radius: 4px; }

/* ========== AGENDA CARD ========== */
.agenda-card {
    display: flex;
    gap: 12px;
    padding: 10px;
    background: #fff;
    border-radius: 14px;
    border: 1px solid #eef2f7;
    text-decoration: none;
    transition: all .25s ease;
}

.agenda-card:hover {
    transform: translateY(-2px);
    border-color: #22c55e;
    box-shadow: 0 10px 25px rgba(22,163,74,0.12);
}

.agenda-card.is-active {
    border-color: #16a34a;
    background: #f0fdf4;
    box-shadow: 0 12px 30px rgba(22,163,74,0.2);
}

.agenda-card-img {
    width: 90px;
    min-height: 90px;
    flex-shrink: 0;
    background: #f0f0ea;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    align-self: stretch;
}

.agenda-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* FIX */
    padding: 0;
}

.agenda-card-body {
    padding: 12px 14px;
    flex: 1;
    min-width: 0;
    overflow: hidden;
}

.agenda-card-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-bottom: 6px;
}

.agenda-card-title {
    font-size: 13px;
    font-weight: 600;
    color: #1a1a2e;
    margin: 0 0 7px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    word-break: break-word;
}

.agenda-card-date {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: #999;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.active-indicator {
    position: absolute;
    right: 0; top: 0; bottom: 0;
    width: 4px;
    background: linear-gradient(
        to bottom,
        #22c55e,
        #16a34a
    );
    border-radius: 0 4px 4px 0;
}

/* ========== BADGES ========== */
.abadge {
    display: inline-block;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.2px;
    padding: 2px 7px;
    border-radius: 20px;
    white-space: nowrap;
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.abadge-dark     { background: #111827; color: #fff; }
.abadge-success  { background: #dcfce7; color: #166534; }
.abadge-warning  { background: #fef9ce; color: #92400e; }
.abadge-secondary{ background: #e9ecef; color: #6c757d; }

/* ========== DETAIL CARD ========== */
.detail-card {
    border-radius: 18px;
    border: 1px solid rgba(22,163,74,0.1);
    box-shadow: 0 15px 40px rgba(0,0,0,0.05);
}

.detail-img-wrap {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.detail-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: contain;

}
.detail-img-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, transparent 40%, rgba(26,26,46,0.5) 100%);
}

.detail-img-badge {
    position: absolute;
    bottom: 18px;
    left: 20px;
    z-index: 2;
}

.detail-body {
    padding: 24px;
}

.detail-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(20px, 2.5vw, 26px);
    font-weight: 700;
    color: #1a1a2e;
    line-height: 1.3;
    margin: 0 0 22px;
}

/* ========== DETAIL META ========== */
.detail-meta {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.meta-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.meta-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: #f5f5f0;
    border: 1px solid #ebebeb;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #555;
    flex-shrink: 0;
    margin-top: 2px;
}

.meta-label {
    font-size: 11px;
    color: #aaa;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-weight: 500;
    margin-bottom: 3px;
}

.meta-value {
    font-size: 14px;
    font-weight: 500;
    color: #333;
    display: flex;
    align-items: center;
    gap: 6px;
}

.status-dot {
    display: inline-block;
    width: 7px; height: 7px;
    border-radius: 50%;
    flex-shrink: 0;
}
.dot-success  { background: #198754; box-shadow: 0 0 0 2px rgba(25,135,84,0.2); }
.dot-warning  { background: #ffc107; box-shadow: 0 0 0 2px rgba(255,193,7,0.2); }
.dot-secondary{ background: #adb5bd; }

.detail-divider {
    height: 1px;
    background: #f0f0f0;
    margin: 22px 0;
}

.detail-desc-label {
    font-size: 11px;
    color: #aaa;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-weight: 500;
    margin-bottom: 12px;
}

.detail-desc {
    font-size: 14.5px;
    color: #555;
    line-height: 1.8;
    margin: 0 0 28px;
    font-weight: 300;
}

/* ========== ACTION BUTTONS ========== */
.detail-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all 0.25s ease;
}

.btn-primary-solid {
    background: #16a34a;
    color: #fff;
}
.btn-primary-solid:hover {
    background: #15803d;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(26,26,46,0.2);
}

.btn-disabled {
    background: #f0f0f0;
    color: #aaa;
    cursor: not-allowed;
}

.btn-outline-wa {
     border: 1.5px solid #22c55e;
     color: #16a34a;
    background: transparent;
}
.btn-outline-wa:hover {
    background: #25d366;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37,211,102,0.25);
}

/* ========== EMPTY STATES ========== */
.list-empty {
    text-align: center;
    padding: 50px 20px;
    color: #bbb;
    background: #fff;
    border-radius: 14px;
    border: 1px solid #f0f0f0;
}
.list-empty svg { margin-bottom: 12px; }
.list-empty p { font-size: 14px; margin: 0; }

.detail-empty {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #ebebeb;
    padding: 70px 40px;
    text-align: center;
    color: #bbb;
}

.detail-empty-icon {
    width: 80px; height: 80px;
    border-radius: 20px;
    background: #f5f5f0;
    border: 1px solid #ebebeb;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 22px;
    color: #ccc;
}

.detail-empty h5 {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    color: #444;
    margin: 0 0 10px;
    font-weight: 600;
}

.detail-empty p {
    font-size: 14px;
    color: #aaa;
    font-weight: 300;
    line-height: 1.7;
    margin: 0;
}

.detail-empty-arrow {
    margin-top: 20px;
    transform: scaleX(-1);
    opacity: 0.4;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 900px) {
    .agenda-layout {
        grid-template-columns: 1fr;
    }

    .agenda-list {
        max-height: 40vh;
    }

    .detail-card {
        position: static;
    }
}

@media (max-width: 640px) {
    .filter-card {
        flex-direction: column;
        border-radius: 14px;
    }

    .filter-field {
        width: 100%;
        border-right: none;
        border-bottom: 1px solid #f0f0f0;
    }

    .filter-btn {
        width: 100%;
        justify-content: center;
        border-radius: 0 0 14px 14px;
    }

    .detail-meta {
        flex-direction: column;
        gap: 16px;
    }
}
/* ========== CONTACT FORM ========== */
.contact-box {
    margin-top: 30px;
    padding: 22px;
    border-radius: 14px;
    border: 1px solid #eee;
    background: #fafaf7;
}

.contact-header h5 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #1a1a2e;
}

.contact-header p {
    margin: 4px 0 16px;
    font-size: 12px;
    color: #999;
}

.contact-row {
    display: flex;
    gap: 10px;
}

.contact-group {
    margin-bottom: 12px;
    flex: 1;
}

.contact-group input,
.contact-group textarea {
    width: 100%;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: all 0.2s ease;
    background: #fff;
}

.contact-group input:focus,
.contact-group textarea:focus {
    border-color: #198754;
    box-shadow: 0 0 0 2px rgba(25,135,84,0.1);
}

.contact-btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: #198754;
    color: #fff;
    font-weight: 500;
    font-size: 14px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: 0.25s;
}

.contact-btn:hover {
    background: #157347;
    transform: translateY(-1px);
}

/* RESPONSIVE */
@media (max-width: 640px) {
    .contact-row {
        flex-direction: column;
    }
}

</style>

@endsection