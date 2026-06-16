@extends('layouts.public')

@section('title','Pendaftaran Agenda')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- ================= HERO ================= --}}
<div class="daftar-hero">
    <div class="hero-bg">
        <div class="hero-orb orb-1"></div>
        <div class="hero-orb orb-2"></div>
        <div class="hero-grid"></div>
    </div>
    <div class="container">
        <div class="hero-inner">
            <div class="hero-breadcrumb">
                <a href="{{ route('agenda') }}">Agenda</a>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                <span>Pendaftaran</span>
            </div>
            <h1 class="hero-title">Formulir <em>Pendaftaran</em></h1>
        </div>
    </div>
</div>


<div class="daftar-body">
<div class="container">
<div class="page-layout">

    {{-- ================= SIDEBAR: INFO AGENDA ================= --}}
    <div class="sidebar">

        {{-- AGENDA CONFIRMATION CARD --}}
        <div class="agenda-confirm-card">
            <div class="confirm-header">
                <div class="confirm-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <span>Anda mendaftar untuk</span>
            </div>

            <div class="confirm-img">
                <img src="{{ asset('storage/'.$agenda->foto) }}" alt="{{ $agenda->nama_kegiatan }}">
                <div class="confirm-img-overlay"></div>
            </div>

            <div class="confirm-body">
                <div class="confirm-badge">{{ $agenda->kategori }}</div>
                <h3 class="confirm-title">{{ $agenda->nama_kegiatan }}</h3>

                <div class="confirm-meta">
                    <div class="cm-row">
                        <div class="cm-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                        <div>
                            <div class="cm-label">Tanggal Mulai</div>
                            <div class="cm-val">{{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                    <div class="cm-row">
                        <div class="cm-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                        <div>
                            <div class="cm-label">Tanggal Selesai</div>
                            <div class="cm-val">{{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                </div>

                <div class="confirm-desc">
                    <div class="cm-label" style="margin-bottom:6px;">Deskripsi Singkat</div>
                    <p>{{ Str::limit($agenda->deskripsi, 160) }}</p>
                </div>

                <div class="confirm-notice">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Pastikan Anda mendaftar untuk agenda yang tepat sebelum mengirim formulir.
                </div>
            </div>
        </div>

        {{-- STEP INDICATOR --}}
        <div class="steps-card">
            <div class="steps-title">Langkah Pendaftaran</div>
            <div class="step-item done">
                <div class="step-dot"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
                <div class="step-text">Pilih Agenda</div>
            </div>
            <div class="step-line"></div>
            <div class="step-item active">
                <div class="step-dot">2</div>
                <div class="step-text">Isi Formulir</div>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
                <div class="step-dot">3</div>
                <div class="step-text">Menunggu Konfirmasi</div>
            </div>
        </div>

    </div>


    {{-- ================= MAIN: FORM ================= --}}
    <div class="main-form">

        {{-- ERROR VALIDATION --}}
        @if ($errors->any())
        <div class="error-box">
            <div class="error-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div>
                <div class="error-title">Periksa kembali isian Anda</div>
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif


        <form method="POST"
              action="{{ route('agenda.daftar.store', $agenda->id) }}"
              enctype="multipart/form-data"
              class="daftar-form">
            @csrf

            {{-- ===== SECTION 01: DATA DIRI ===== --}}
            <div class="form-section">
                <div class="section-header">
                    <div class="section-pill">01</div>
                    <div>
                        <div class="section-title">Data Diri</div>
                        <div class="section-sub">Informasi identitas peserta</div>
                    </div>
                </div>

                <div class="fields-grid">

                    <div class="field-group">
                        <label class="field-label">Nama Lengkap <span class="req">*</span></label>
                        <div class="field-wrap">
                            <svg class="fi" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <input type="text" name="nama_lengkap"
                                   value="{{ old('nama_lengkap') }}"
                                   placeholder="Masukkan nama lengkap"
                                   class="field-input {{ $errors->has('nama_lengkap') ? 'is-error' : '' }}" required>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Asal Sekolah / Daerah <span class="req">*</span></label>
                        <div class="field-wrap">
                            <svg class="fi" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <input type="text" name="asal"
                                   value="{{ old('asal') }}"
                                   placeholder="Contoh: SMA Negeri 1 Batulicin"
                                   class="field-input {{ $errors->has('asal') ? 'is-error' : '' }}" required>
                        </div>
                    </div>

                    <div class="field-group col-full">
                        <label class="field-label">Alamat Lengkap <span class="req">*</span></label>
                        <div class="field-wrap">
                            <svg class="fi fi-top" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <textarea name="alamat" rows="3"
                                      placeholder="Jl. Contoh No. 123, Kecamatan, Kota"
                                      class="field-input field-textarea {{ $errors->has('alamat') ? 'is-error' : '' }}" required>{{ old('alamat') }}</textarea>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Kategori Peserta <span class="req">*</span></label>
                        <div class="field-wrap field-sel">
                            <svg class="fi" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <select name="kategori_peserta"
                                    class="field-input field-select {{ $errors->has('kategori_peserta') ? 'is-error' : '' }}" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="SMP"             @selected(old('kategori_peserta')=='SMP')>SMP</option>
                                <option value="SMA"             @selected(old('kategori_peserta')=='SMA')>SMA</option>
                                <option value="Masyarakat Umum" @selected(old('kategori_peserta')=='Masyarakat Umum')>Masyarakat Umum</option>
                            </select>
                            <svg class="sel-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Jenis Kelamin <span class="req">*</span></label>
                        <div class="field-wrap field-sel">
                            <svg class="fi" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            <select name="jenis_kelamin"
                                    class="field-input field-select {{ $errors->has('jenis_kelamin') ? 'is-error' : '' }}" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" @selected(old('jenis_kelamin')=='L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin')=='P')>Perempuan</option>
                            </select>
                            <svg class="sel-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>

                </div>
            </div>

            <div class="section-divider"></div>

            {{-- ===== SECTION 02: MOTIVASI ===== --}}
            <div class="form-section">
                <div class="section-header">
                    <div class="section-pill">02</div>
                    <div>
                        <div class="section-title">Motivasi</div>
                        <div class="section-sub">Ceritakan latar belakang Anda</div>
                    </div>
                </div>

                <div class="fields-grid">

                    <div class="field-group col-full">
                        <label class="field-label">Alasan Mengikuti Program <span class="req">*</span></label>
                        <div class="field-wrap">
                            <svg class="fi fi-top" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            <textarea name="alasan" rows="4"
                                      placeholder="Ceritakan alasan Anda mengikuti program ini dan apa yang ingin Anda capai..."
                                      class="field-input field-textarea {{ $errors->has('alasan') ? 'is-error' : '' }}" required>{{ old('alasan') }}</textarea>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Pernah Mengikuti Pelatihan? <span class="req">*</span></label>
                        <div class="field-wrap field-sel">
                            <svg class="fi" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            <select name="pernah_latihan"
                                    class="field-input field-select {{ $errors->has('pernah_latihan') ? 'is-error' : '' }}" required>
                                <option value="">-- Pilih --</option>
                                <option value="pernah" @selected(old('pernah_latihan')=='pernah')>Pernah</option>
                                <option value="belum"  @selected(old('pernah_latihan')=='belum')>Belum Pernah</option>
                            </select>
                            <svg class="sel-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Memiliki Laptop? <span class="req">*</span></label>
                        <div class="field-wrap field-sel">
                            <svg class="fi" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                            <select name="punya_laptop"
                                    class="field-input field-select {{ $errors->has('punya_laptop') ? 'is-error' : '' }}" required>
                                <option value="">-- Pilih --</option>
                                <option value="ya"    @selected(old('punya_laptop')=='ya')>Ya</option>
                                <option value="tidak" @selected(old('punya_laptop')=='tidak')>Tidak</option>
                            </select>
                            <svg class="sel-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>

                </div>
            </div>

            <div class="section-divider"></div>

            {{-- ===== SECTION 03: DOKUMEN ===== --}}
            <div class="form-section">
                <div class="section-header">
                    <div class="section-pill">03</div>
                    <div>
                        <div class="section-title">Dokumen</div>
                        <div class="section-sub">Upload berkas pendukung</div>
                    </div>
                </div>

                <div class="fields-grid">
                    <div class="field-group col-full">
                        <label class="field-label">Foto KTP <span class="req">*</span></label>
                        <label class="upload-area" id="upload-label">
                            <input type="file" name="ktp" id="ktp-input"
                                   class="upload-input" accept=".jpg,.jpeg,.png" required>
                            <div class="upload-placeholder" id="upload-placeholder">
                                <div class="upload-icon-wrap">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                </div>
                                <div class="upload-text">Klik atau seret file KTP ke sini</div>
                                <div class="upload-hint">Format JPG / PNG &bull; Maks. 2MB</div>
                            </div>
                            <div class="upload-chosen" id="upload-chosen" style="display:none;">
                                <div class="upload-check">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                                <div>
                                    <div class="upload-chosen-label">File dipilih</div>
                                    <div id="upload-filename" class="upload-chosen-name">—</div>
                                </div>
                                <span class="upload-change">Ganti</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ===== SUBMIT ===== --}}
            <div class="form-footer">
                <a href="{{ route('agenda', ['detail' => $agenda->id]) }}" class="back-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Kembali ke Agenda
                </a>
                <button type="submit" class="submit-btn" id="submit-btn">
                    <span class="submit-text">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Kirim Pendaftaran
                    </span>
                    <span class="submit-loading" style="display:none;">
                        <svg class="spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" stroke-opacity="0.25"/><path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/></svg>
                        Mengirim...
                    </span>
                </button>
            </div>

        </form>
    </div>

</div>
</div>
</div>


<script>
/* Upload preview */
const input    = document.getElementById('ktp-input');
const holder   = document.getElementById('upload-placeholder');
const chosen   = document.getElementById('upload-chosen');
const filename = document.getElementById('upload-filename');

input.addEventListener('change', function () {
    if (this.files && this.files[0]) {
        filename.textContent = this.files[0].name;
        holder.style.display = 'none';
        chosen.style.display = 'flex';
    }
});

/* Submit loader */
document.querySelector('.daftar-form').addEventListener('submit', function () {
    document.querySelector('.submit-text').style.display    = 'none';
    document.querySelector('.submit-loading').style.display = 'inline-flex';
    document.getElementById('submit-btn').disabled = true;
});
</script>


<style>
/* ========== BASE ========== */
*, *::before, *::after { box-sizing: border-box; }

:root {
    --green-deep:   #0d4a2a;
    --green-mid:    #166534;
    --green-base:   #16a34a;
    --green-light:  #dcfce7;
    --green-pale:   #f0fdf4;
    --gold:         #d4a853;
    --gold-light:   #fef3c7;
    --ink:          #111827;
    --ink-mid:      #374151;
    --ink-soft:     #6b7280;
    --ink-faint:    #9ca3af;
    --border:       #e5e7eb;
    --border-light: #f3f4f6;
    --surface:      #ffffff;
    --bg:           #f8faf9;
    --radius-sm:    8px;
    --radius-md:    14px;
    --radius-lg:    20px;
    --shadow-sm:    0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    --shadow-md:    0 4px 16px rgba(0,0,0,0.07), 0 1px 4px rgba(0,0,0,0.04);
    --shadow-lg:    0 12px 40px rgba(0,0,0,0.09), 0 2px 8px rgba(0,0,0,0.04);
    --font-display: 'Cormorant Garamond', Georgia, serif;
    --font-body:    'Outfit', sans-serif;
}

.daftar-hero, .daftar-body { font-family: var(--font-body); }

/* ========== HERO ========== */
.daftar-hero {
    position: relative;
    padding: 140px 0 60px;
    overflow: hidden;
    background:
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.08), transparent 40%),
        linear-gradient(135deg, #14532d 0%, #16a34a 55%, #22c55e 100%);
}

.hero-bg { position: absolute; inset: 0; pointer-events: none; }

.hero-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.25;
}
.orb-1 {
    width: 520px;
    height: 520px;
    top: -220px;
    right: -180px;
}
.orb-2 {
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


.hero-inner {
    position: relative;
    z-index: 2;
    max-width: 620px;
}


.hero-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: rgba(255,255,255,0.45);
    margin-bottom: 20px;
    letter-spacing: 0.3px;
}
.hero-breadcrumb a {
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    transition: color 0.2s;
}
.hero-breadcrumb a:hover { color: var(--gold); }
.hero-breadcrumb span { color: var(--gold); }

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

/* ========== BODY ========== */
.daftar-body {
    background: var(--bg);
    padding: 0 0 80px;
}

/* ========== LAYOUT ========== */
.page-layout {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 28px;
    align-items: start;
    padding-top: 32px;
}

/* ========== SIDEBAR ========== */
.sidebar {
    display: flex;
    flex-direction: column;
    gap: 16px;
    position: sticky;
    top: 24px;
}

/* ===== AGENDA CONFIRM CARD ===== */
.agenda-confirm-card {
    background: var(--surface);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}

.confirm-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    background: var(--green-pale);
    border-bottom: 1px solid #d1fae5;
    font-size: 12px;
    font-weight: 600;
    color: var(--green-mid);
    letter-spacing: 0.2px;
}
.confirm-icon {
    width: 28px; height: 28px;
    background: var(--green-base);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    flex-shrink: 0;
}

.confirm-img {
    position: relative;
    height: 160px;
    overflow: hidden;
}
.confirm-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.agenda-confirm-card:hover .confirm-img img {
    transform: scale(1.03);
}
.confirm-img-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to bottom, transparent 40%, rgba(13,74,42,0.6) 100%);
}

.confirm-body { padding: 18px; }

.confirm-badge {
    display: inline-block;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 3px 10px;
    border-radius: 20px;
    background: var(--green-light);
    color: var(--green-mid);
    margin-bottom: 10px;
}

.confirm-title {
    font-family: var(--font-display);
    font-size: 20px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.25;
    margin: 0 0 16px;
}

.confirm-meta {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 14px;
    background: var(--border-light);
    border-radius: var(--radius-sm);
    margin-bottom: 14px;
}

.cm-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}
.cm-icon {
    width: 28px; height: 28px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    color: var(--green-base);
    flex-shrink: 0;
}
.cm-label {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--ink-faint);
    margin-bottom: 2px;
}
.cm-val {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink-mid);
}

.confirm-desc {
    margin-bottom: 14px;
}
.confirm-desc p {
    font-size: 13px;
    color: var(--ink-soft);
    line-height: 1.65;
    margin: 0;
    font-weight: 300;
}

.confirm-notice {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding: 12px 14px;
    background: var(--gold-light);
    border: 1px solid #fde68a;
    border-radius: var(--radius-sm);
    font-size: 12px;
    color: #92400e;
    line-height: 1.55;
    font-weight: 400;
}
.confirm-notice svg { flex-shrink: 0; margin-top: 1px; }

/* ===== STEPS CARD ===== */
.steps-card {
    background: var(--surface);
    border-radius: var(--radius-md);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    padding: 18px 20px;
}

.steps-title {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--ink-faint);
    margin-bottom: 16px;
}

.step-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.step-dot {
    width: 28px; height: 28px;
    border-radius: 50%;
    border: 2px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    font-weight: 700;
    color: var(--ink-faint);
    background: var(--surface);
    flex-shrink: 0;
    transition: all 0.2s;
}

.step-item.done .step-dot {
    background: var(--green-base);
    border-color: var(--green-base);
    color: #fff;
}

.step-item.active .step-dot {
    background: var(--ink);
    border-color: var(--ink);
    color: #fff;
    box-shadow: 0 0 0 3px rgba(17,24,39,0.12);
}

.step-text {
    font-size: 13px;
    font-weight: 500;
    color: var(--ink-soft);
}
.step-item.done .step-text  { color: var(--green-mid); font-weight: 600; }
.step-item.active .step-text { color: var(--ink);       font-weight: 600; }

.step-line {
    width: 2px; height: 16px;
    background: var(--border);
    margin: 4px 0 4px 13px;
}

/* ========== MAIN FORM ========== */
.main-form { min-width: 0; }

/* ERROR BOX */
.error-box {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: #fff5f5;
    border: 1.5px solid #fecaca;
    border-radius: var(--radius-md);
    padding: 18px 20px;
    margin-bottom: 20px;
}
.error-icon { color: #dc2626; flex-shrink: 0; margin-top: 2px; }
.error-title {
    font-size: 13px;
    font-weight: 600;
    color: #dc2626;
    margin-bottom: 4px;
}
.error-list {
    list-style: none;
    padding: 0; margin: 0;
    font-size: 13px;
    color: #dc2626;
    line-height: 1.8;
}

/* FORM CARD */
.daftar-form {
    background: var(--surface);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border);
    overflow: hidden;
}

/* SECTION */
.form-section { padding: 32px 36px; }

.section-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 26px;
}

.section-pill {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: var(--ink);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-family: var(--font-display);
    font-size: 15px;
    font-weight: 700;
    flex-shrink: 0;
}

.section-title {
    font-size: 15px;
    font-weight: 600;
    color: var(--ink);
    line-height: 1.2;
}
.section-sub {
    font-size: 12px;
    color: var(--ink-faint);
    margin-top: 2px;
    font-weight: 400;
}

.section-divider {
    height: 1px;
    background: var(--border-light);
    margin: 0 36px;
}

/* GRID */
.fields-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}
.col-full { grid-column: 1 / -1; }

/* FIELD */
.field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.field-label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--ink-mid);
    letter-spacing: 0.1px;
}
.req { color: #ef4444; margin-left: 2px; }

.field-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.fi {
    position: absolute;
    left: 13px;
    color: var(--ink-faint);
    pointer-events: none;
    flex-shrink: 0;
    z-index: 1;
}
.fi-top { top: 13px; align-self: flex-start; }

.field-input {
    width: 100%;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 11px 13px 11px 38px;
    font-family: var(--font-body);
    font-size: 14px;
    color: var(--ink);
    background: #fafafa;
    outline: none;
    transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    appearance: none;
    -webkit-appearance: none;
}
.field-input::placeholder { color: var(--ink-faint); font-size: 13px; }
.field-input:focus {
    border-color: var(--green-base);
    background: var(--surface);
    box-shadow: 0 0 0 3px rgba(22,163,74,0.12);
}
.field-input.is-error { border-color: #ef4444; }
.field-input.is-error:focus { box-shadow: 0 0 0 3px rgba(239,68,68,0.12); }

.field-textarea {
    resize: vertical;
    min-height: 88px;
    padding-top: 11px;
    line-height: 1.6;
}

.field-sel { position: relative; }
.field-select { cursor: pointer; padding-right: 34px; }
.sel-arrow {
    position: absolute; right: 11px;
    color: var(--ink-faint);
    pointer-events: none;
}

/* ========== UPLOAD ========== */
.upload-area {
    display: block;
    border: 2px dashed var(--border);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
    background: #fafafa;
    overflow: hidden;
}
.upload-area:hover {
    border-color: var(--green-base);
    background: var(--green-pale);
}
.upload-input { display: none; }

.upload-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 36px 24px;
    gap: 8px;
}
.upload-icon-wrap {
    width: 52px; height: 52px;
    border-radius: 14px;
    background: var(--border-light);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--ink-faint);
    margin-bottom: 4px;
    transition: all 0.2s;
}
.upload-area:hover .upload-icon-wrap {
    background: var(--green-light);
    border-color: #86efac;
    color: var(--green-mid);
}
.upload-text { font-size: 14px; font-weight: 500; color: var(--ink-mid); }
.upload-hint { font-size: 12px; color: var(--ink-faint); font-weight: 300; }

.upload-chosen {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
}
.upload-check {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: var(--green-light);
    border: 1px solid #86efac;
    display: flex; align-items: center; justify-content: center;
    color: var(--green-mid);
    flex-shrink: 0;
}
.upload-chosen-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--green-mid);
    margin-bottom: 2px;
}
.upload-chosen-name {
    font-size: 13px;
    color: var(--ink-mid);
    font-weight: 500;
}
.upload-change {
    margin-left: auto;
    font-size: 12px;
    color: var(--ink-faint);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 4px 10px;
    transition: all 0.2s;
}
.upload-area:hover .upload-change {
    border-color: var(--green-base);
    color: var(--green-mid);
}

/* ========== FOOTER ========== */
.form-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px 36px;
    background: var(--border-light);
    border-top: 1px solid var(--border);
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 13px;
    color: var(--ink-soft);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
    padding: 10px 0;
}
.back-link:hover { color: var(--ink); }

.submit-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: var(--green-mid);
    color: #fff;
    border: none;
    padding: 13px 30px;
    border-radius: var(--radius-sm);
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.22s ease;
    letter-spacing: 0.2px;
}
.submit-btn:hover:not(:disabled) {
    background: var(--green-deep);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(22,101,52,0.3);
}
.submit-btn:disabled { opacity: 0.7; cursor: not-allowed; }

.submit-loading {
    display: inline-flex;
    align-items: center;
    gap: 9px;
}
.spin {
    animation: spin 0.9s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ========== RESPONSIVE ========== */
@media (max-width: 960px) {
    .page-layout { grid-template-columns: 1fr; }
    .sidebar { position: static; }
}

@media (max-width: 640px) {
    .form-section { padding: 24px 20px; }
    .section-divider { margin: 0 20px; }
    .form-footer { padding: 20px; flex-direction: column-reverse; gap: 12px; }
    .submit-btn { width: 100%; justify-content: center; }
    .back-link { align-self: center; }
    .fields-grid { grid-template-columns: 1fr; }
    .col-full { grid-column: 1; }
    .hero-title { font-size: 32px; }
}
</style>

@endsection