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

    {{-- Bootstrap tetap dari Vite, AdminLTE ditumpuk setelahnya --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/css/adminlte.min.css">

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

        /* ---------- Sidebar & header ---------- */
        .app-sidebar {
            background: linear-gradient(180deg, #1e40af 0%, #2563eb 100%) !important;
        }

        .app-sidebar .sidebar-brand {
            border-bottom: 1px solid rgba(255, 255, 255, .15);
        }

        .app-sidebar .brand-link {
            color: #fff;
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: -0.01em;
        }

        .app-sidebar .nav-link {
            color: rgba(255, 255, 255, .82);
            border-radius: .65rem;
            font-weight: 500;
            transition: background .15s, color .15s;
        }

        .app-sidebar .nav-link:hover {
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .app-sidebar .nav-link.active {
            background: rgba(255, 255, 255, .22) !important;
            color: #fff !important;
            font-weight: 600;
            box-shadow: none;
        }

        .app-header {
            box-shadow: 0 1px 3px rgba(15, 23, 42, .06);
        }

        .avatar-kk {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--kk-primary);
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

        .app-footer {
            color: var(--kk-muted);
            background: transparent;
            border: 0;
        }

        @media print {

            .app-sidebar,
            .app-header,
            .app-footer {
                display: none !important;
            }

            .app-main {
                margin: 0 !important;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg">
    @php
    $role = auth()->user()?->role;
    $staf = in_array($role, ['admin', 'pengurus', 'bendahara'], true);
    $menunggu = $role === 'admin'
    ? \App\Models\User::where('role', 'anggota')->where('is_active', false)->count()
    : 0;
    @endphp

    <div class="app-wrapper">

        {{-- ===== Header tipis ===== --}}
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka/tutup sidebar">
                            <i class="bi bi-list fs-4"></i>
                        </a>
                    </li>
                </ul>

                @auth
                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item d-flex align-items-center gap-2">
                        <span class="avatar-kk">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="lh-sm d-none d-sm-block">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <div class="small text-secondary">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
                @endauth
            </div>
        </nav>

        {{-- ===== Sidebar ===== --}}
        <aside class="app-sidebar shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('beranda') }}" class="brand-link">
                    <i class="bi bi-bank2 me-1"></i>
                    <span class="brand-text">KoperasiKu</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" role="menu" data-accordion="false">

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                href="{{ route('dashboard') }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        @if($staf)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}"
                                href="{{ route('anggota.index') }}">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Data Anggota</p>
                            </a>
                        </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('simpanan.*') ? 'active' : '' }}"
                                href="{{ route('simpanan.index') }}">
                                <i class="nav-icon bi bi-piggy-bank"></i>
                                <p>Simpanan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active' : '' }}"
                                href="{{ route('pinjaman.index') }}">
                                <i class="nav-icon bi bi-cash-stack"></i>
                                <p>Pinjaman</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('angsuran.*') ? 'active' : '' }}"
                                href="{{ route('angsuran.index') }}">
                                <i class="nav-icon bi bi-calendar-check"></i>
                                <p>Angsuran</p>
                            </a>
                        </li>

                        @if($staf)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}"
                                href="{{ route('laporan.index') }}">
                                <i class="nav-icon bi bi-bar-chart-line"></i>
                                <p>Laporan</p>
                            </a>
                        </li>
                        @endif

                        @if($role === 'admin')
                        <li class="nav-header">ADMINISTRASI</li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}"
                                href="{{ route('pendaftaran.index') }}">
                                <i class="nav-icon bi bi-person-plus"></i>
                                <p>
                                    Pendaftaran
                                    @if($menunggu > 0)
                                    <span class="badge bg-warning text-dark float-end">{{ $menunggu }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                                href="{{ route('users.index') }}">
                                <i class="nav-icon bi bi-shield-lock"></i>
                                <p>Manajemen User</p>
                            </a>
                        </li>
                        @endif

                    </ul>
                </nav>
            </div>
        </aside>

        {{-- ===== Konten ===== --}}
        <main class="app-main">
            @yield('content')
        </main>

        <footer class="app-footer text-center">
            <small>&copy; {{ date('Y') }} KoperasiKu</small>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc4/dist/js/adminlte.min.js"></script>
</body>

</html>