@extends('layouts.public')

@section('title','Profile Saya')

@section('content')

<div class="profile-container">
    <div class="profile-wrapper">

        <div class="row g-4">

            {{-- ================= SIDEBAR ================= --}}
            <div class="col-lg-4">
                <div class="profile-card text-center">

                    {{-- Foto --}}
                    @if($user->photo)
                        <img src="{{ asset('storage/'.$user->photo) }}"
                             class="profile-img"
                             alt="Profile Photo">
                    @else
                        <div class="profile-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif

                    <h4 class="profile-name">
                        {{ $user->name }}
                    </h4>

                    <p class="profile-email">
                        {{ $user->email }}
                    </p>

                    <hr class="my-4">

                    {{-- Join Date --}}
                    <div class="profile-meta">
                        <div class="meta-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>

                        <div>
                            <small>Bergabung Sejak</small>
                            <h6 class="mb-0 fw-bold">
                                {{ $user->created_at->format('d M Y') }}
                            </h6>
                        </div>
                    </div>

                    {{-- Total Agenda --}}
                    <div class="profile-count">
                        <div class="count-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>

                        <div>
                            <small>Total Agenda</small>
                            <h5 class="mb-0 fw-bold">
                                {{ $pendaftaran->count() }}
                            </h5>
                        </div>
                    </div>

                    {{-- Button --}}
                    <button class="btn btn-edit w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#editModal">
                        <i class="fas fa-edit me-2"></i>
                        Edit Profile
                    </button>

                </div>
            </div>

            {{-- ================= CONTENT ================= --}}
            <div class="col-lg-8">

                {{-- Header --}}
                <div class="profile-header">
                    <div>
                        <h3 class="fw-bold mb-1">
                            <i class="fas fa-list me-2"></i>
                            Agenda yang Diikuti
                        </h3>

                        <p class="mb-0 text-muted">
                            Daftar agenda yang telah Anda ikuti
                        </p>
                    </div>

                    <div class="agenda-total">
                        {{ $pendaftaran->count() }} Agenda
                    </div>
                </div>

                {{-- Agenda List --}}
                @forelse($pendaftaran as $item)

                    @if($item->agenda)

                    <div class="agenda-card">

                        <div class="agenda-content">

                            {{-- Kategori --}}
                            @if($item->agenda->kategori)
                                <span class="agenda-category">
                                    {{ $item->agenda->kategori }}
                                </span>
                            @endif

                            {{-- Nama --}}
                            <h5 class="agenda-title">
                                {{ $item->agenda->nama_kegiatan }}
                            </h5>

                            {{-- Tanggal --}}
                            <div class="agenda-date">
                                <i class="fas fa-calendar-alt"></i>

                                <span>
                                    {{ \Carbon\Carbon::parse($item->agenda->tanggal_mulai)->translatedFormat('d F Y') }}

                                    @if($item->agenda->tanggal_selesai && $item->agenda->tanggal_selesai != $item->agenda->tanggal_mulai)
                                        - {{ \Carbon\Carbon::parse($item->agenda->tanggal_selesai)->translatedFormat('d F Y') }}
                                    @endif
                                </span>
                            </div>

                            {{-- Deskripsi --}}
                            @if($item->agenda->deskripsi)
                                <p class="agenda-description">
                                    {{ Str::limit(strip_tags($item->agenda->deskripsi), 140) }}
                                </p>
                            @endif

                            {{-- Badges --}}
                            <div class="agenda-badges">

                                <span class="badge-custom">
                                    <i class="fas fa-user-tag"></i>
                                    {{ $item->kategori_peserta }}
                                </span>

                                <span class="badge-custom badge-date">
                                    <i class="fas fa-clock"></i>
                                    Daftar {{ $item->created_at->format('d M Y') }}
                                </span>

                            </div>

                        </div>

                        {{-- Right --}}
                        <div class="agenda-right">

                            <div class="agenda-id">
                                #{{ $item->id }}
                            </div>

                            {{-- Status --}}
                            @if($item->status == 'pending')

                                <span class="status status-warning">
                                    <i class="fas fa-clock"></i>
                                    Menunggu
                                </span>

                            @elseif($item->status == 'approved')

                                <span class="status status-success">
                                    <i class="fas fa-check-circle"></i>
                                    Terdaftar
                                </span>

                            @else

                                <span class="status status-danger">
                                    <i class="fas fa-times-circle"></i>
                                    Ditolak
                                </span>

                            @endif

                            {{-- Info --}}
                            <div class="participant-info">

                                @if($item->asal)
                                    <div class="info-item">
                                        <i class="fas fa-building"></i>
                                        {{ $item->asal }}
                                    </div>
                                @endif

                                @if($item->jenis_kelamin)
                                    <div class="info-item">
                                        <i class="fas fa-venus-mars"></i>
                                        {{ $item->jenis_kelamin }}
                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>

                    @endif

                @empty

                    <div class="empty-state">

                        <div class="empty-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>

                        <h5 class="fw-bold mt-4">
                            Belum Ada Agenda
                        </h5>

                        <p class="text-muted mb-0">
                            Anda belum mengikuti agenda apapun.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>
</div>

{{-- ================= SUCCESS ALERT ================= --}}
@if(session('success'))
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999">

    <div class="toast show align-items-center text-white bg-success border-0 rounded-4 shadow">

        <div class="d-flex">

            <div class="toast-body">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>

        </div>

    </div>

</div>
@endif

{{-- ================= MODAL ================= --}}
<div class="modal fade" id="editModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="modal-header border-0">

                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-user-edit me-2"></i>
                        Edit Profile
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    {{-- Preview --}}
                    @if($user->photo)
                    <div class="text-center mb-4">

                        <img src="{{ asset('storage/'.$user->photo) }}"
                             class="modal-profile-img"
                             alt="Current Photo">

                        <small class="d-block text-muted mt-2">
                            Foto Saat Ini
                        </small>

                    </div>
                    @endif

                    {{-- Nama --}}
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Foto --}}
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Foto Profile
                        </label>

                        <input type="file"
                               name="photo"
                               class="form-control @error('photo') is-invalid @enderror"
                               accept="image/jpg,image/jpeg,image/png">

                        @error('photo')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <small class="text-muted">
                            Maksimal 2MB (JPG, PNG)
                        </small>

                    </div>

                </div>

                <div class="modal-footer border-0">

                    <button type="button"
                            class="btn btn-light rounded-4"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-register px-4">

                        <i class="fas fa-save me-2"></i>
                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

{{-- ================= AUTO OPEN MODAL ================= --}}
@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    let modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
});
</script>
@endif

<style>

:root{
    --primary:#198754;
    --primary-dark:#146c43;
    --bg:#f4f7f6;
    --card:#ffffff;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
    --shadow:0 10px 30px rgba(0,0,0,0.06);
    --radius:24px;
}

/* ================= GLOBAL ================= */

body{
    background:var(--bg);
}

.profile-container{
    min-height:100vh;
    padding:50px 20px;
}

.profile-wrapper{
    max-width:1400px;
    margin:auto;
}

/* ================= PROFILE CARD ================= */

.profile-card{
    background:var(--card);
    border-radius:var(--radius);
    padding:2.5rem 2rem;
    box-shadow:var(--shadow);
    border:1px solid var(--border);
    position:sticky;
    top:30px;
}

.profile-img,
.profile-avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    margin:auto;
    border:5px solid rgba(25,135,84,.08);
}

.profile-avatar{
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:2.7rem;
    color:white;
}

.profile-name{
    font-size:1.5rem;
    font-weight:700;
    margin-top:1.5rem;
    margin-bottom:.4rem;
}

.profile-email{
    color:var(--muted);
    margin-bottom:0;
}

.profile-meta,
.profile-count{
    display:flex;
    align-items:center;
    gap:1rem;
    padding:1rem;
    border-radius:18px;
    margin-bottom:1rem;
}

.profile-meta{
    background:#f9fafb;
    border:1px solid var(--border);
}

.profile-count{
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    color:white;
}

.meta-icon,
.count-icon{
    width:50px;
    height:50px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.2rem;
}

.meta-icon{
    background:rgba(25,135,84,.1);
    color:var(--primary);
}

.count-icon{
    background:rgba(255,255,255,.2);
}

/* ================= BUTTON ================= */

.btn-edit{
    border:2px solid var(--primary);
    color:var(--primary);
    border-radius:16px;
    padding:.9rem 1.2rem;
    font-weight:600;
    transition:.3s ease;
}

.btn-edit:hover{
    background:var(--primary);
    color:white;
}

.btn-register{
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    color:white;
    border:none;
    border-radius:16px;
    padding:.8rem 1.4rem;
    font-weight:600;
}

.btn-register:hover{
    color:white;
}

/* ================= HEADER ================= */

.profile-header{
    background:white;
    border-radius:var(--radius);
    padding:1.7rem 2rem;
    border:1px solid var(--border);
    box-shadow:var(--shadow);
    margin-bottom:1.5rem;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.agenda-total{
    background:rgba(25,135,84,.08);
    color:var(--primary);
    padding:.7rem 1rem;
    border-radius:14px;
    font-weight:600;
}

/* ================= AGENDA CARD ================= */

.agenda-card{
    background:white;
    border-radius:var(--radius);
    padding:1.7rem;
    border:1px solid var(--border);
    box-shadow:var(--shadow);
    display:flex;
    justify-content:space-between;
    gap:1.5rem;
    margin-bottom:1.5rem;
    transition:.3s ease;
}

.agenda-card:hover{
    transform:translateY(-4px);
}

.agenda-content{
    flex:1;
}

.agenda-category{
    background:#f3f4f6;
    color:#374151;
    padding:.45rem .9rem;
    border-radius:30px;
    font-size:.8rem;
    font-weight:600;
    display:inline-block;
    margin-bottom:1rem;
}

.agenda-title{
    font-size:1.2rem;
    font-weight:700;
    margin-bottom:.8rem;
}

.agenda-date{
    display:flex;
    align-items:center;
    gap:.6rem;
    color:var(--muted);
    margin-bottom:1rem;
}

.agenda-description{
    color:var(--muted);
    line-height:1.7;
    margin-bottom:1.2rem;
}

.agenda-badges{
    display:flex;
    flex-wrap:wrap;
    gap:.7rem;
}

.badge-custom{
    background:#f3f4f6;
    padding:.45rem .9rem;
    border-radius:30px;
    font-size:.8rem;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:.5rem;
}

.badge-date{
    background:rgba(13,110,253,.08);
    color:#0d6efd;
}

/* ================= RIGHT ================= */

.agenda-right{
    min-width:150px;
    text-align:right;
}

.agenda-id{
    color:var(--muted);
    margin-bottom:1rem;
    font-size:.85rem;
}

/* ================= STATUS ================= */

.status{
    display:inline-flex;
    align-items:center;
    gap:.5rem;
    padding:.55rem 1rem;
    border-radius:30px;
    font-size:.82rem;
    font-weight:700;
}

.status-success{
    background:rgba(25,135,84,.1);
    color:var(--primary);
}

.status-warning{
    background:rgba(245,158,11,.1);
    color:#d97706;
}

.status-danger{
    background:rgba(239,68,68,.1);
    color:#dc2626;
}

/* ================= PARTICIPANT ================= */

.participant-info{
    margin-top:1rem;
    color:var(--muted);
    font-size:.82rem;
}

.info-item{
    margin-bottom:.4rem;
}

/* ================= EMPTY ================= */

.empty-state{
    background:white;
    border-radius:var(--radius);
    padding:4rem 2rem;
    text-align:center;
    border:1px dashed #cbd5e1;
    box-shadow:var(--shadow);
}

.empty-icon{
    width:90px;
    height:90px;
    border-radius:24px;
    background:rgba(25,135,84,.08);
    color:var(--primary);
    font-size:2.5rem;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
}

/* ================= MODAL ================= */

.modal-content{
    border:none;
    border-radius:28px;
}

.modal-profile-img{
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid rgba(25,135,84,.15);
}

.form-control{
    border-radius:14px;
    padding:.85rem 1rem;
    border:1px solid #d1d5db;
}

.form-control:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 .2rem rgba(25,135,84,.15);
}

/* ================= ANIMATION ================= */

.agenda-card,
.profile-card,
.profile-header{
    animation:fadeUp .5s ease;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(15px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* ================= RESPONSIVE ================= */

@media(max-width:992px){

    .profile-card{
        position:relative;
        top:0;
    }

    .agenda-card{
        flex-direction:column;
    }

    .agenda-right{
        width:100%;
        text-align:left;
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:1rem;
    }
}

@media(max-width:576px){

    .profile-container{
        padding:25px 12px;
    }

    .profile-card,
    .profile-header,
    .agenda-card{
        border-radius:18px;
    }

    .profile-header{
        flex-direction:column;
        align-items:flex-start;
        gap:1rem;
    }

    .profile-card{
        padding:2rem 1.4rem;
    }

    .agenda-card{
        padding:1.3rem;
    }

    .profile-name{
        font-size:1.3rem;
    }
}

</style>

@endsection