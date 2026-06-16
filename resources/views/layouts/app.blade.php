<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Yayasan Permata Batulicin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 280px;
            min-height: 100vh;
            background: #14532d;
            flex-shrink: 0;
        }
        .sidebar a {
            color: #e5e7eb;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #16a34a;
            color: #fff;
        }
        .sidebar .brand {
            font-weight: 700;
            font-size: 16px;
            padding: 20px;
            background: #166534;
            color: #facc15;
        }
        .content {
            padding: 30px;
        }
        .topbar {
            background: #ffffff;
            padding: 15px 25px;
            border-bottom: 1px solid #e5e7eb;
        }
        .badge-notif {
            margin-left: auto;
        }
    </style>
</head>
<body>

@php
    $pendingCount = \App\Models\Participant::where('status','pending')->count();
    $pesanBaru = \App\Models\Contact::where('dibaca', false)->count();
@endphp

<div class="d-flex">

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <div class="brand">
            Admin Panel
        </div>

        {{-- DASHBOARD --}}
        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard
        </a>

        {{-- AGENDA --}}
        <a href="{{ route('admin.agenda.index') }}"
           class="{{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event me-2"></i>
            Agenda
        </a>

        {{-- PESERTA --}}
        <a href="{{ route('admin.participants.index') }}"
           class="{{ request()->routeIs('admin.participants.*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i>
            Peserta
            @if($pendingCount > 0)
                <span class="badge bg-danger badge-notif">{{ $pendingCount }}</span>
            @endif
        </a>

        {{-- BERITA --}}
        <a href="{{ route('admin.news.index') }}"
           class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
            <i class="bi bi-newspaper me-2"></i>
            Berita
        </a>

        {{-- GALERI --}}
        <a href="{{ route('admin.galleries.index') }}"
           class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
            <i class="bi bi-images me-2"></i>
            Galeri
        </a>

        {{-- PESAN MASUK --}}
        <a href="{{ route('admin.pesan') }}"
           class="{{ request()->routeIs('admin.pesan*') ? 'active' : '' }}">
            <i class="bi bi-envelope me-2"></i>
            Pesan Masuk
            @if($pesanBaru > 0)
                <span class="badge bg-danger badge-notif">{{ $pesanBaru }}</span>
            @endif
        </a>

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button class="btn btn-link text-start w-100 px-4 text-danger">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </button>
        </form>
    </div>

    {{-- MAIN --}}
    <div class="flex-grow-1">

        {{-- TOPBAR --}}
        <div class="topbar d-flex justify-content-between align-items-center">
            <strong>@yield('title')</strong>
            <span class="text-muted small">
                Login sebagai: {{ auth()->user()->name }}
            </span>
        </div>

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success m-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- ALERT ERROR --}}
        @if(session('error'))
            <div class="alert alert-danger m-3">
                {{ session('error') }}
            </div>
        @endif

        {{-- CONTENT --}}
        <div class="content">
            @yield('content')
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>