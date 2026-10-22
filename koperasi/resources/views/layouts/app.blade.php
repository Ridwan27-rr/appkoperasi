<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KoperasiKu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">
    @php
    $role = auth()->user()?->role;
    $staf = in_array($role, ['admin', 'pengurus', 'bendahara'], true);
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">KoperasiKu</a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false"
                aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}"
                            href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    @if($staf)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('anggota.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('anggota.index') }}">Data Anggota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('pinjaman.index') }}">Pinjaman</a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('simpanan.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('simpanan.index') }}">Simpanan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('pinjaman.index') }}">Pinjaman</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('angsuran.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('angsuran.index') }}">Angsuran</a>
                    </li>

                    @if($staf)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('laporan.index') }}">Laporan</a>
                    </li>
                    @endif

                    @if($role === 'admin')
                    @php
                    $menunggu = \App\Models\User::where('role', 'anggota')->where('is_active', false)->count();
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('pendaftaran.index') }}">
                            Pendaftaran
                            @if($menunggu > 0)
                            <span class="badge bg-warning text-dark">{{ $menunggu }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('users.index') }}">Manajemen User</a>
                    </li>
                    @endif
                </ul>

                @auth
                <span class="navbar-text text-white me-3">
                    {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="text-center text-muted py-4">
        <small>&copy; {{ date('Y') }} KoperasiKu</small>
    </footer>
</body>

</html>