<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Yayasan Permata Batulicin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(0,0,0,0.35);
            backdrop-filter: blur(6px);
        }

        .navbar-brand {
            font-weight: 700;
            color: #facc15 !important;
        }

        .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            font-size: 14.5px;
            transition: color .3s ease;
        }

        .nav-link:hover {
            color: #facc15 !important;
        }

        .btn-login {
            background: #facc15;
            color: #000000;
            font-weight: 600;
            border-radius: 22px;
            padding: 7px 20px;
            font-size: 14px;
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(250,204,21,.45);
        }

        /* ================= HERO ================= */
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
            
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(0,0,0,0.45),
                rgba(0,0,0,0.7)
            );
            z-index: 2;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            padding-top: 90px;
        }

        .object-fit-cover {
            object-fit: cover;
        }

        

        /* ================= BRAND ================= */
        .text-brand {
            color: #16a34a !important;
        }

        .btn-brand {
            background: #facc15;
            color: #000;
            font-weight: 600;
            border-radius: 22px;
            transition: all .3s ease;
        }

        .btn-brand:hover {
            background: #eab308;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(250,204,21,.45);
        }

        /* ================= FIX LOGIN HOVER & FOCUS HITAM ================= */
.btn-login:hover,
.btn-login:focus,
.btn-login:active,
.btn-login:focus-visible {
    background: #facc15 !important;
    color: #000 !important;
    box-shadow: 0 8px 20px rgba(250,204,21,.45) !important;
    outline: none !important;
}

.btn-login:focus {
    box-shadow: 0 0 0 0.25rem rgba(250,204,21,.4) !important;
}


        /* ================= ALUR PENDAFTARAN ================= */
        .step-item {
            max-width: 160px;
            transition: all .35s ease;
            cursor: pointer;
        }

        .step-item:hover {
            transform: translateY(-8px) scale(1.05);
        }

        .step-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #f0fdf4;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            color: #16a34a;
            transition: all .35s ease;
        }

        .step-item:hover .step-icon {
            background: #16a34a;
            color: #fff;
            box-shadow: 0 0 0 14px rgba(22,163,74,.25);
            transform: rotate(-5deg) scale(1.1);
        }

        .step-line {
            height: 3px;
            background: rgba(22,163,74,0.15);
            position: relative;
            overflow: hidden;
            border-radius: 4px;
        }

        .step-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: -40%;
            width: 40%;
            height: 100%;
            background: linear-gradient(90deg, transparent, #22c55e, transparent);
            animation: stepLineMove 2s linear infinite;
        }

        @keyframes stepLineMove {
            from { left: -40%; }
            to { left: 100%; }
        }

        .step-item.is-active {
            transform: scale(1.08);
        }

        .step-item.is-active .step-icon {
            background: #16a34a;
            color: #fff;
            box-shadow: 0 0 0 14px rgba(22,163,74,.35);
        }

        /* ================= STATISTIK ================= */
        .stats-card {
            background: #ffffff;
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.06);
            transition:0.3s;
            cursor: pointer;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 65px rgba(22,163,74,.25);
        }

        .stats-number {
            font-size: 36px;
            font-weight: 700;
        }

        .stats-label {
            font-size: 14px;
            color: #6b7280;
        }

        /* ================= VALUE CARD ================= */
        .value-item {
            display: flex;
            gap: 16px;
            padding: 18px 20px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 14px 30px rgba(0,0,0,0.05);
            transition: all .35s ease;
            cursor: pointer;
        }

        .value-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 55px rgba(22,163,74,.22);
        }

        .value-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: all .35s ease;
        }

        .value-item:hover .value-icon {
            background: #16a34a;
            color: #fff;
            transform: rotate(-8deg) scale(1.12);
            box-shadow: 0 10px 25px rgba(22,163,74,.35);
        }

        /* ================= IMPACT SECTION (HIJAU) ================= */
        .impact-section {
            position: relative;
            background-size: cover;
            background-position: center;
            padding: 120px 0;
        }

        .impact-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(0,0,0,.55),
                rgba(0,0,0,.75)
            );
            z-index: 1;
        }

        .impact-container {
            position: relative;
            z-index: 2;
        }

        .impact-card {
             position: relative;
             background: linear-gradient(
              to bottom,
             rgba(22,163,74,0.35),
             rgba(22,163,74,0.55),
             rgba(21,128,61,0.75)
    );
    border-radius: 28px;
    padding: 50px 40px;
    box-shadow: 0 35px 80px rgba(0,0,0,.35);
}

.contact-section input,
.contact-section textarea {
    border-radius:12px;
    padding:12px;
}

.contact-section button {
    border-radius:999px;
}

.impact-card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 28px;
    background: linear-gradient(
        to bottom,
        rgba(255,255,255,0.12),
        transparent 40%
    );
    pointer-events: none;
}


        .impact-item {
            transition:0.3s;
            padding: 10px 20px;
        }
        .impact-item:hover {
         transform:scale(1.05);
        }  

        .impact-value {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .impact-title {
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .impact-desc {
            font-size: 13px;
            opacity: .9;
            line-height: 1.6;
        }

        .impact-divider {
            width: 1px;
            background: rgba(255,255,255,.25);
            height: 100%;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {
            .hero-content { padding-top: 120px; }
            .step-line { display: none; }
            .impact-divider { display: none; }
            .impact-value { font-size: 36px; }
        }
.agenda-modern {
    border-radius: 18px;
    overflow: hidden;
    transition:0.3s;
}

.agenda-modern:hover {
    transform: translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

.agenda-img {
    height: 220px;
    background: #f8f9fa;
    display: flex;
    transition:0.4s;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.agenda-img img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
}

.agenda-modern:hover img {
    transform: scale(1.1);
}
        
    /* ===== NEWS CARD HOMEPAGE ===== */

.news-card {
    border-radius: 14px;
     transition:0.3s;
    overflow: hidden;
}

.news-card:hover {
    transform: translateY(-6px);
    box-shadow:0 12px 30px rgba(0,0,0,0.1);
}

.news-img-wrapper {
    height: 190px;
    overflow: hidden;
}

.news-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}

.news-card:hover .news-img {
    transform: scale(1.08);
}

.news-title {
    min-height: 48px;
    transition:0.4s;
}

/* ACTIVE MENU */
.nav-link.active {
    color: #facc15 !important;
    position: relative;
}

.nav-link.active::after {
    content: "";
    position: absolute;
    bottom: -6px;
    left: 50%;
    transform: translateX(-50%);
    width: 60%;
    height: 2px;
    background: #facc15;
    border-radius: 4px;
}

/* DROPDOWN ITEM */
.dropdown-menu .dropdown-item {
    font-size: 14px;
    padding: 10px 18px;
    transition: all .25s ease;
}

.dropdown-menu .dropdown-item:hover {
    background: rgba(250,204,21,.15);
    color: #facc15 !important;
}

/* ================= DROPDOWN NAVBAR FIX ================= */

/* Pastikan panah dropdown tampil */
.navbar .dropdown-toggle::after {
    margin-left: 6px;
    vertical-align: middle;
    display: inline-block !important;
}

/* Perbaiki warna dropdown toggle saat active */
.nav-item.dropdown .nav-link.active {
    color: #facc15 !important;
}

/* Hover dropdown item lebih premium */
.dropdown-menu {
    border-radius: 14px;
    overflow: hidden;
}

.dropdown-menu .dropdown-item {
    font-size: 14px;
    padding: 10px 18px;
    transition: all .25s ease;
}

.dropdown-menu .dropdown-item:hover {
    background: rgba(250,204,21,.15);
    color: #facc15 !important;
}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg">
    <div class="container">

        <!-- BRAND -->
        <a class="navbar-brand" href="{{ route('beranda') }}">
            Yayasan Permata Batulicin
        </a>

        <!-- TOGGLER MOBILE -->
        <button class="navbar-toggler bg-light" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav gap-4 align-items-lg-center">

                <!-- BERANDA -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                       href="{{ route('beranda') }}">
                        Beranda
                    </a>
                </li>

                <!-- TENTANG KAMI DROPDOWN (VERSI PREMIUM) -->
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center gap-1 {{ request()->routeIs('tentang.*') ? 'active' : '' }}"
                       href="#"
                       id="navbarTentang"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        Tentang Kami
                        <i class="bi bi-chevron-down dropdown-icon"></i>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-dark shadow-lg border-0 mt-3"
                        aria-labelledby="navbarTentang"
                        style="background: rgba(0,0,0,0.92);
                               backdrop-filter: blur(10px);
                               border-radius:16px;
                               min-width:220px;">

                        <li>
                            <a class="dropdown-item text-white"
                               href="{{ route('tentang.kami') }}">
                                <i class="bi bi-building me-2"></i>
                                Profil Yayasan
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item text-white"
                               href="{{ route('tentang.bcc') }}">
                                <i class="bi bi-people me-2"></i>
                                Batulicin Community Center
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- AGENDA -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('agenda') ? 'active' : '' }}"
                       href="{{ route('agenda') }}">
                        Agenda
                    </a>
                </li>

                <!-- BERITA -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('berita') ? 'active' : '' }}"
                       href="{{ route('berita') }}">
                        Berita
                    </a>
                </li>

                <!-- GALERI -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}"
                       href="{{ route('galeri') }}">
                        Galeri
                    </a>
                </li>

            </ul>
        </div>

        <!-- LOGIN / USER DROPDOWN -->
        @guest
            <a href="{{ route('login') }}" class="btn btn-login">
                Login
            </a>
        @else
        <div class="dropdown">
            <a href="#"
               class="btn btn-login dropdown-toggle d-flex align-items-center gap-2"
               data-bs-toggle="dropdown"
               aria-expanded="false">

                <i class="bi bi-person-circle"></i>
                {{ Auth::user()->name }}
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3"
                style="border-radius:16px;">

                <li>
                    <a class="dropdown-item" href="{{ route('profile.user') }}">
                        <i class="bi bi-person me-2"></i>
                        Profile Saya
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </button>
                    </form>
                </li>

            </ul>
        </div>
        @endguest

    </div>
</nav>

<!-- ================= CONTENT ================= -->
@yield('content')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ================= ALUR ANIMASI BERURUTAN ================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const steps = document.querySelectorAll(".step-item");
    let index = 0;

    function animateSteps() {
        steps.forEach(step => step.classList.remove("is-active"));
        steps[index].classList.add("is-active");
        index = (index + 1) % steps.length;
    }

    animateSteps();
    setInterval(animateSteps, 1800);
});
</script>

</body>
</html>

