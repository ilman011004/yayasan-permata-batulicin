@extends('layouts.public')

@section('title','Beranda')

@section('content')

{{-- ================= HERO SLIDER ================= --}}
<section class="position-relative hero">

    {{-- SLIDER --}}
    <div id="heroCarousel"
         class="carousel slide carousel-fade position-absolute top-0 start-0 w-100 h-100"
         data-bs-ride="carousel"
         data-bs-interval="6000"
         style="z-index:1;">

        <div class="carousel-inner h-100">

            <div class="carousel-item active h-100">
                <img src="{{ asset('images/Kegiatan1.jpg') }}"
                     class="w-100 h-100 object-fit-cover"
                     alt="Kegiatan 1">
            </div>

            <div class="carousel-item h-100">
                <img src="{{ asset('images/bersama.jpg') }}"
                     class="w-100 h-100 object-fit-cover"
                     alt="Kegiatan 2">
            </div>

        </div>
    </div>

    {{-- OVERLAY --}}
    <div class="hero-overlay"></div>

    {{-- CONTENT --}}
    <div class="container h-100 d-flex align-items-center position-relative hero-content">
        <div class="text-white" style="max-width:720px;">

            <p class="fw-semibold text-uppercase text-warning mb-3" style="letter-spacing:1px;">
                Learning & Community Center
            </p>

            <h1 class="fw-bold mb-4">
                Membangun Generasi<br>
                Berdaya & Berilmu
            </h1>

            <p class="opacity-75 mb-5">
                Yayasan Permata Batulicin berkomitmen menyediakan program pendidikan
                dan pengembangan masyarakat secara berkelanjutan.
            </p>

            <div class="d-flex gap-3 flex-wrap">
                <a href="{{ route('agenda') }}" class="btn btn-warning px-5 py-2 fw-semibold">
                    Daftar Sekarang
                </a>
                <a href="{{ route('agenda') }}" class="btn btn-outline-light px-5 py-2">
                    Lihat Agenda
                </a>
            </div>

        </div>
    </div>
</section>


{{-- ================= ALUR PENDAFTARAN ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Alur Pendaftaran Program</h2>
            <p class="text-muted">
                Ikuti tahapan berikut untuk bergabung bersama kami
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-10">

                <div class="d-flex flex-column flex-md-row
                            align-items-center justify-content-between
                            text-center gap-4">

                    @php
                        $steps = [
                            ['icon'=>'person-plus','title'=>'Daftar Akun','desc'=>'Membuat akun pengguna'],
                            ['icon'=>'file-earmark-text','title'=>'Lengkapi Data','desc'=>'Isi data dan dokumen'],
                            ['icon'=>'calendar-check','title'=>'Pilih Program','desc'=>'Tentukan agenda'],
                            ['icon'=>'check-circle','title'=>'Konfirmasi','desc'=>'Menunggu persetujuan'],
                        ];
                    @endphp

                    @foreach($steps as $index => $step)
                        <div class="step-item">
                            <div class="step-icon mb-2">
                                <i class="bi bi-{{ $step['icon'] }} fs-3"></i>
                            </div>
                            <h6 class="fw-semibold">{{ $step['title'] }}</h6>
                            <p class="small text-muted">{{ $step['desc'] }}</p>
                        </div>

                        @if($index < count($steps)-1)
                            <div class="d-none d-md-block flex-fill step-line"></div>
                        @endif
                    @endforeach

                </div>

            </div>
        </div>
    </div>
</section>


{{-- ================= TENTANG YAYASAN ================= --}}
<section class="py-5">
    <div class="container">

        <div class="row align-items-center g-5">

            {{-- FOTO --}}
            <div class="col-lg-6">
                <div class="d-flex gap-4">
                    <img src="{{ asset('images/peresmianSalut.jpg') }}"
                         class="img-fluid rounded-4 shadow-sm w-50"
                         alt="Kegiatan Yayasan">

                    <img src="{{ asset('images/salut.jpg') }}"
                         class="img-fluid rounded-4 shadow-sm w-50 mt-5"
                         alt="Kegiatan Yayasan">
                </div>
            </div>

            {{-- TEKS --}}
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4 text-success">
                    Memberdayakan Hari Ini,<br>
                    Membangun Masa Depan Mandiri
                </h2>

                <p class="text-muted" style="line-height:1.9;">
                    Yayasan <strong>PERMATA (Pemberdayaan Masyarakat Tambang)</strong>
                    Batulicin adalah lembaga nirlaba sebagai komitmen
                    PT Arutmin Indonesia – Tambang Batulicin.
                </p>

                <p class="text-muted" style="line-height:1.9;">
                    Fokus pada pendidikan, ekonomi, kesehatan, lingkungan,
                    dan sosial untuk membangun kemandirian berkelanjutan.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- ================= KENAPA YAYASAN PERMATA ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <div class="row align-items-center g-5">

            {{-- KIRI : VALUE --}}
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">
                    Kenapa Harus
                    <span class="text-brand">Yayasan Permata</span>
                    <span class="text-warning">Batulicin?</span>
                </h2>

                <p class="text-muted mb-4" style="line-height:1.8">
                    Yayasan Permata Batulicin membantu masyarakat dan generasi muda
                    berkembang lebih cepat melalui program pendidikan, pelatihan,
                    dan pemberdayaan yang terarah dan berkelanjutan.
                </p>

                <div class="d-flex flex-column gap-3">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-1">Jaringan Program Berkualitas</h6>
                            <p class="small text-muted mb-0">
                                Program disusun bersama mitra strategis sesuai kebutuhan nyata masyarakat.
                            </p>
                        </div>
                    </div>

                    <div class="value-item">
                        <div class="value-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-1">Pengembangan Terarah</h6>
                            <p class="small text-muted mb-0">
                                Peserta mendapatkan pendampingan dan pelatihan relevan.
                            </p>
                        </div>
                    </div>

                    <div class="value-item">
                        <div class="value-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h6 class="fw-semibold mb-1">Dampak Nyata & Berkelanjutan</h6>
                            <p class="small text-muted mb-0">
                                Program dirancang memberi manfaat jangka panjang.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

{{-- KANAN : STATISTIK --}}
<div class="col-lg-6">
    <div class="stats-card text-center p-4 shadow-lg rounded-4 bg-white position-relative">

        <h5 class="fw-bold mb-4">
            Statistik Pendaftar Program
        </h5>

        {{-- ANGKA RINGKAS --}}
        <div class="row mb-4">
            <div class="col">
                <h4 class="fw-bold text-primary mb-0">{{ $laki }}</h4>
                <small class="text-muted">Laki-laki</small>
            </div>
            <div class="col">
                <h4 class="fw-bold text-danger mb-0">{{ $perempuan }}</h4>
                <small class="text-muted">Perempuan</small>
            </div>
        </div>

        {{-- DONUT CHART --}}
        <div class="position-relative mx-auto" style="max-width:300px;">
            <canvas id="chartPendaftar"></canvas>

            {{-- TOTAL DI TENGAH --}}
            <div id="chartTotal"
                 class="position-absolute top-50 start-50 translate-middle text-center">
                <h3 class="fw-bold mb-0 text-success">
                    {{ $totalPendaftar }}
                </h3>
                <small class="text-muted">Total</small>
            </div>
        </div>

        <div class="mt-4 text-muted small">
            Data diperbarui otomatis melalui sistem admin
        </div>

    </div>
</div>

                </div>
            </div>

        </div>

    </div>
</section>

{{-- ================= AGENDA ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Agenda Program</h2>
            <p class="text-muted">
                Agenda kegiatan yang sedang dan akan dilaksanakan
            </p>
        </div>

        <div class="row g-4">

            @forelse($agendas as $agenda)

                @php
                    $today = now()->toDateString();

                    // STATUS (SAMA PERSIS DENGAN HALAMAN AGENDA)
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

                    // KATEGORI (SAMA PERSIS DENGAN HALAMAN AGENDA)
                    $kategoriColor = match($agenda->kategori) {
                        'Batulicin Community Center' => 'dark',
                        'Pendidikan' => 'success',
                        'Lingkungan' => 'warning',
                        'UMKM Komunitas' => 'secondary',
                        default => 'secondary'
                    };

                    $start = \Carbon\Carbon::parse($agenda->tanggal_mulai);
                @endphp

                <div class="col-lg-4 col-md-6">
                    <div class="card agenda-modern border-0 shadow-sm h-100">

                        {{-- FOTO --}}
                        <div class="agenda-img">
                            <img src="{{ asset('storage/'.$agenda->foto) }}"
                                 alt="{{ $agenda->nama_kegiatan }}">
                        </div>

                        <div class="card-body d-flex flex-column">

                            {{-- BADGE --}}
                            <div class="d-flex gap-2 mb-2 flex-wrap">
                                <span class="badge bg-{{ $kategoriColor }}">
                                    {{ $agenda->kategori }}
                                </span>

                                <span class="badge bg-{{ $statusColor }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            {{-- JUDUL --}}
                            <h5 class="fw-bold mb-2">
                                {{ $agenda->nama_kegiatan }}
                            </h5>

                            {{-- DESKRIPSI --}}
                            <p class="text-muted small mb-3">
                                {{ \Illuminate\Support\Str::limit($agenda->deskripsi, 110) }}
                            </p>

                            {{-- TANGGAL --}}
                            <p class="text-muted small mt-auto mb-3">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $start->format('d M Y') }}
                            </p>

                            {{-- BUTTON --}}
                            <a href="{{ route('agenda', array_merge(request()->all(), ['detail' => $agenda->id])) }}"
                               class="btn btn-outline-success w-100 rounded-3">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada agenda tersedia.</p>
                </div>

            @endforelse

        </div>

        {{-- LIHAT SEMUA --}}
        <div class="text-center mt-5">
            <a href="{{ route('agenda') }}"
               class="btn btn-warning px-4 py-2 rounded-pill fw-semibold shadow-sm">
                Lihat Semua Agenda
            </a>
        </div>

    </div>
</section>

{{-- ================= DAMPAK & AKTIVITAS YAYASAN ================= --}}
@php $bgImg = asset('images/fotoDepan.png'); @endphp
<section class="impact-section"
         style="background-image:url('{{ $bgImg }}')">

    <div class="impact-overlay"></div>

    <div class="container impact-container">

        <div class="text-center text-white mb-5">
            <h2 class="fw-bold mb-2">
                Membangun Dampak Nyata & Berkelanjutan
            </h2>
            <p class="opacity-90 mb-0">
                Data aktivitas yayasan yang diperbarui otomatis melalui sistem admin
            </p>
        </div>

        <div class="impact-card">

            <div class="row text-center text-white align-items-center">

                {{-- KUNJUNGAN WEBSITE --}}
                <div class="col-md-4 impact-item">
                    <div class="impact-value">{{ $totalVisit ?? 0 }}</div>
                    <div class="impact-title">KUNJUNGAN WEBSITE</div>
                    <div class="impact-desc">
                        Jumlah kunjungan pengguna ke website Yayasan Permata Batulicin.
                    </div>
                </div>

                <div class="col-md-1 d-none d-md-block impact-divider"></div>

                {{-- AGENDA AKTIF --}}
                <div class="col-md-3 impact-item">
                    <div class="impact-value">{{ $totalAgenda ?? 0 }}</div>
                    <div class="impact-title">AGENDA AKTIF</div>
                    <div class="impact-desc">
                        Program dan kegiatan yang sedang berlangsung saat ini.
                    </div>
                </div>

                <div class="col-md-1 d-none d-md-block impact-divider"></div>

                {{-- PROGRAM TERSELENGGARA --}}
                <div class="col-md-3 impact-item">
                    <div class="impact-value">{{ $totalProgram ?? 0 }}</div>
                    <div class="impact-title">PROGRAM TERSELENGGARA</div>
                    <div class="impact-desc">
                        Total program yang telah berhasil diselenggarakan yayasan.
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>



{{-- ================= BERITA TERBARU ================= --}}
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Berita Terbaru</h2>
            <p class="text-muted">
                Informasi dan update terbaru dari Yayasan Permata Batulicin
            </p>
        </div>

        <div class="row g-4">

            @forelse($news as $item)

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm news-card">

                    {{-- FOTO --}}
                    <div class="news-img-wrapper">
                        <img src="{{ $item->photo 
                            ? asset('storage/'.$item->photo) 
                            : asset('images/default-news.jpg') }}"
                             alt="{{ $item->title }}"
                             class="news-img">
                    </div>

                    <div class="card-body d-flex flex-column">

                        {{-- TANGGAL --}}
                        <small class="text-muted mb-2">
                            {{ \Carbon\Carbon::parse($item->publish_date ?? $item->created_at)->format('d M Y') }}
                        </small>

                        {{-- JUDUL --}}
                        <h6 class="fw-bold mb-2 news-title">
                            {{ \Illuminate\Support\Str::limit($item->title, 70) }}
                        </h6>

                        {{-- DESKRIPSI --}}
                        <p class="text-muted small mb-3">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->description ?? $item->content), 100) }}
                        </p>

                        {{-- BUTTON --}}
                        <a href="{{ route('berita.detail',$item->id) }}"
                           class="btn btn-outline-success btn-sm mt-auto">
                            Baca Selengkapnya
                        </a>

                    </div>
                </div>
            </div>

            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada berita tersedia.</p>
                </div>
            @endforelse

        </div>

    </div>
</section>

{{-- ================= FAQ ================= --}}
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Pertanyaan yang Sering Ditanyakan</h2>
            <p class="text-muted">
                Beberapa pertanyaan umum seputar program yayasan
            </p>
        </div>

        <div class="accordion accordion-flush" id="faqAccordion">

            <div class="accordion-item mb-3 border rounded-3 shadow-sm">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-semibold" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq1">
                        Siapa saja yang bisa mendaftar program?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show"
                     data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted">
                        Program terbuka untuk masyarakat dan generasi muda
                        sesuai dengan kriteria masing-masing agenda.
                    </div>
                </div>
            </div>

            <div class="accordion-item mb-3 border rounded-3 shadow-sm">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold"
                            type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq2">
                        Apakah program berbayar?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted">
                        Sebagian besar program bersifat gratis atau disubsidi,
                        tergantung kebijakan agenda.
                    </div>
                </div>
            </div>

            <div class="accordion-item mb-3 border rounded-3 shadow-sm">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold"
                            type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq3">
                        Bagaimana cara mendaftar?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted">
                        Pendaftaran dilakukan melalui website dan akan dipandu
                        sesuai alur pendaftaran program.
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<section class="contact-section py-5 bg-light" id="kontak">
    <div class="container">
        <h2 class="text-center mb-4">Hubungi Kami</h2>

        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('kontak.kirim') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                </div>

                <div class="col-md-6 mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email Anda" required>
                </div>
            </div>

            <div class="mb-3">
                <textarea name="pesan" class="form-control" rows="5" placeholder="Pesan Anda..." required></textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-warning px-4">
                    Kirim Pesan
                </button>
            </div>
        </form>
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

{{-- Variabel PHP ke JS --}}
<script>
    var dataLaki = {{ $laki ?? 0 }};
    var dataPerempuan = {{ $perempuan ?? 0 }};
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    var ctx = document.getElementById('chartPendaftar');

    if (!ctx) {
        console.log("Canvas tidak ditemukan");
        return;
    }

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [dataLaki, dataPerempuan],  // ← ganti ini
                backgroundColor: [
                    '#3B82F6',
                    '#EF4444'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

});
</script>
@endsection
