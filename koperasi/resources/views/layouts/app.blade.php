<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KoperasiKu')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --kk-primary: #2563eb;
            --kk-primary-dark: #1e40af;
            --kk-bg: #f3f6fb;
            --kk-text: #1e293b;
            --kk-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: var(--kk-bg);
            color: var(--kk-text);
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        /* ---------- Navbar ---------- */
        .navbar-kk {
            background: linear-gradient(90deg, #1e40af 0%, #2563eb 55%, #3b82f6 100%);
            box-shadow: 0 4px 16px rgba(37, 99, 235, .25);
            padding-top: .6rem;
            padding-bottom: .6rem;
        }

        .navbar-kk .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.01em;
            font-size: 1.25rem;
        }

        .navbar-kk .nav-link {
            color: rgba(255, 255, 255, .82);
            border-radius: .65rem;
            padding: .45rem .8rem !important;
            font-weight: 500;
            transition: background .15s, color .15s;
        }

        .navbar-kk .nav-link:hover {
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .navbar-kk .nav-link.active {
            background: rgba(255, 255, 255, .22);
            color: #fff;
            font-weight: 600;
        }

        .navbar-kk .nav-link .bi {
            margin-right: .3rem;
        }

        .avatar-kk {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .22);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        /* ---------- Kartu, tabel, form ---------- */
        .card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .06), 0 8px 20px rgba(15, 23, 42, .05);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #eef2f7;
            font-weight: 600;
            padding: 1rem 1.25rem;
            border-radius: 1rem 1rem 0 0 !important;
        }

        .table {
            --bs-table-striped-bg: #f8fafc;
            --bs-table-hover-bg: #f1f5ff;
        }

        .table thead th {
            background: #f8fafc;
            color: var(--kk-muted);
            font-size: .72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .table tfoot td {
            border-top: 1px solid #e2e8f0;
        }

        .btn {
            border-radius: .65rem;
            font-weight: 500;
        }

        .btn-primary {
            background: var(--kk-primary);
            border-color: var(--kk-primary);
        }

        .btn-primary:hover {
            background: var(--kk-primary-dark);
            border-color: var(--kk-primary-dark);
        }

        .form-control,
        .form-select {
            border-radius: .65rem;
            border-color: #d9e1ec;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .15);
        }

        .badge {
            border-radius: 999px;
            font-weight: 600;
            padding: .4em .75em;
        }

        .alert {
            border: 0;
            border-radius: .9rem;
        }

        .progress {
            border-radius: 999px;
        }

        /* ---------- Dashboard ---------- */
        .hero-kk {
            background: linear-gradient(120deg, #1e40af 0%, #2563eb 60%, #38bdf8 100%);
            color: #fff;
            border-radius: 1.25rem;
            padding: 1.75rem 2rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(37, 99, 235, .28);
        }

        .hero-kk::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
        }

        .hero-kk::before {
            content: '';
            position: absolute;
            right: 90px;
            bottom: -80px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
        }

        .hero-kk>* {
            position: relative;
            z-index: 1;
        }

        .stat-card {
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 2px 4px rgba(15, 23, 42, .06), 0 14px 28px rgba(15, 23, 42, .1);
        }

        .ikon-bubble {
            width: 46px;
            height: 46px;
            border-radius: .9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .ikon-bubble.primary {
            background: #e0ebff;
            color: #2563eb;
        }

        .ikon-bubble.success {
            background: #dcfce7;
            color: #16a34a;
        }

        .ikon-bubble.info {
            background: #cffafe;
            color: #0891b2;
        }

        .ikon-bubble.violet {
            background: #ede9fe;
            color: #7c3aed;
        }

        .ikon-bubble.warning {
            background: #fef3c7;
            color: #d97706;
        }

        .ikon-bubble.danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .text-amber {
            color: #d97706;
        }

        footer {
            color: var(--kk-muted);
        }

        @media print {

            .navbar-kk,
            footer {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    @php
    $role = auth()->user()?->role;
    $staf = in_array($role, ['admin', 'pengurus', 'bendahara'], true);
    $menunggu = $role === 'admin'
    ? \App\Models\User::where('role', 'anggota')->where('is_active', false)->count()
    : 0;
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark navbar-kk">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('beranda') }}">
                <i class="bi bi-bank2 me-1"></i> KoperasiKu
            </a>

            <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false"
                aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto gap-lg-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
                    </li>

                    @if($staf)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}"
                            href="{{ route('anggota.index') }}"><i class="bi bi-people"></i>Data Anggota</a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('simpanan.*') ? 'active' : '' }}"
                            href="{{ route('simpanan.index') }}"><i class="bi bi-piggy-bank"></i>Simpanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active' : '' }}"
                            href="{{ route('pinjaman.index') }}"><i class="bi bi-cash-stack"></i>Pinjaman</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('angsuran.*') ? 'active' : '' }}"
                            href="{{ route('angsuran.index') }}"><i class="bi bi-calendar-check"></i>Angsuran</a>
                    </li>

                    @if($staf)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}"
                            href="{{ route('laporan.index') }}"><i class="bi bi-bar-chart-line"></i>Laporan</a>
                    </li>
                    @endif

                    @if($role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}"
                            href="{{ route('pendaftaran.index') }}">
                            <i class="bi bi-person-plus"></i>Pendaftaran
                            @if($menunggu > 0)
                            <span class="badge bg-warning text-dark ms-1">{{ $menunggu }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                            href="{{ route('users.index') }}"><i class="bi bi-shield-lock"></i>Manajemen User</a>
                    </li>
                    @endif
                </ul>

                @auth
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <div class="d-flex align-items-center gap-2 text-white">
                        <span class="avatar-kk">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="lh-sm">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <div class="small" style="opacity:.8">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="text-center py-4">
        <small>&copy; {{ date('Y') }} KoperasiKu</small>
    </footer>
</body>

</html>