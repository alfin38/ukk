<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Akademik')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #0a4d68;
            --brand-secondary: #088395;
            --brand-bg: #f2f7fb;
        }

        body {
            background: linear-gradient(160deg, #f7fbff 0%, #e9f3f9 40%, #fefcf8 100%);
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
        }

        .template-container {
            max-width: 1024px;
        }

        .topbar-custom {
            background: linear-gradient(90deg, var(--brand-primary), var(--brand-secondary));
            box-shadow: 0 10px 20px rgba(0, 45, 75, 0.15);
        }

        .menu-desktop {
            background: #ffffff;
            border-bottom: 1px solid #dbe7ef;
            box-shadow: 0 4px 14px rgba(0, 45, 75, 0.08);
        }

        .menu-desktop .nav-link {
            color: #13425a;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 12px;
        }

        .menu-desktop .nav-link.active {
            background: #d8edf7;
            color: #0d3850;
            font-weight: 700;
        }

        .menu-toggle {
            border-color: rgba(255, 255, 255, 0.45);
            background: rgba(255, 255, 255, 0.12);
        }

        .menu-icon {
            color: #fff;
            font-size: 1.2rem;
            line-height: 1;
        }

        .brand-logo {
            width: 30px;
            height: 38px;
            object-fit: contain;
        }

        .brand-logo-wrap {
            border-radius: 0;
        }

        .logo-shine {
            position: relative;
            overflow: hidden;
            display: inline-block;
            line-height: 0;
        }

        .logo-shine img {
            display: block;
        }

        .logo-shine::after {
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(110deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0));
            transform: skewX(-25deg);
            animation: logoShine 4s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes logoShine {
            0%, 62% {
                left: -60%;
                opacity: 0;
            }
            66% {
                opacity: 0.8;
            }
            82% {
                left: 120%;
                opacity: 0.55;
            }
            100% {
                left: 120%;
                opacity: 0;
            }
        }

        .offcanvas-custom {
            background: #f7fbff;
            border-right: 1px solid #dbe7ef;
        }

        .offcanvas-custom .nav-link {
            color: #164157;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 4px;
        }

        .offcanvas-custom .nav-link:hover {
            background: #e3f1f8;
        }

        .offcanvas-custom .nav-link.active {
            background: #cfe9f4;
            font-weight: 700;
        }

        .app-main {
            flex: 1;
            width: 100%;
            padding-top: 20px;
        }

        .content-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #dbe7ef;
            box-shadow: 0 12px 24px rgba(5, 43, 66, 0.06);
        }

        .table > :not(caption) > * > * {
            vertical-align: middle;
        }

        .table thead th,
        .table tbody td {
            text-align: center;
        }

        .footer-custom {
            background: #0f354b;
            color: #e3f3fb;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        .mobile-stack {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .mobile-stack .d-inline {
            display: block !important;
        }

        .mobile-stack .btn {
            min-width: 90px;
        }

        @media (max-width: 768px) {
            .mobile-stack .btn {
                min-width: 110px;
            }
        }
    </style>
</head>
<body>
<header class="navbar topbar-custom">
    <div class="container template-container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <button class="navbar-toggler menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <span class="menu-icon" aria-hidden="true">&#9776;</span>
            </button>
            <span class="logo-shine brand-logo-wrap">
                <img src="{{ asset('images/Logo_Polnes.png') }}" alt="Logo Polnes" class="brand-logo">
            </span>
            <a class="navbar-brand text-white fw-semibold mb-0" href="{{ route('dashboard') }}">Aplikasi Akademik</a>
        </div>
        <div class="text-white small">
            Halo, <strong>{{ session('auth_nama') }}</strong>
        </div>
    </div>
</header>

<nav class="menu-desktop d-none d-lg-block">
    <div class="container template-container py-2 d-flex align-items-center justify-content-between">
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('jurusan.*') ? 'active' : '' }}" href="{{ route('jurusan.index') }}">Jurusan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('prodi.*') ? 'active' : '' }}" href="{{ route('prodi.index') }}">Prodi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user-login.*') ? 'active' : '' }}" href="{{ route('user-login.index') }}">User Login</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('password.*') ? 'active' : '' }}" href="{{ route('password.edit') }}">Ubah Password</a>
            </li>
        </ul>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="offcanvas offcanvas-start offcanvas-custom" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="sidebarMenuLabel">Menu Navigasi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <ul class="navbar-nav mb-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('jurusan.*') ? 'active' : '' }}" href="{{ route('jurusan.index') }}">Jurusan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('prodi.*') ? 'active' : '' }}" href="{{ route('prodi.index') }}">Prodi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user-login.*') ? 'active' : '' }}" href="{{ route('user-login.index') }}">User Login</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('password.*') ? 'active' : '' }}" href="{{ route('password.edit') }}">Ubah Password</a>
            </li>
        </ul>
        <div class="mt-auto">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger w-100" type="submit">Logout</button>
            </form>
        </div>
    </div>
</div>

<main class="container template-container app-main pb-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer-custom py-3">
    <div class="container template-container text-center small">
        Aplikasi Akademik Mahasiswa - UKK 2026
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
