@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    @php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    @endphp

    @php
    $subjudul = match ($role) {
    'admin' => 'Kelola akun, anggota, dan pantau kondisi koperasi.',
    'pengurus' => 'Periksa dan setujui pengajuan pinjaman anggota.',
    'bendahara' => 'Catat simpanan, pencairan, dan angsuran.',
    default => 'Pantau simpanan, pinjaman, dan angsuranmu di sini.',
    };
    $palet = ['primary', 'success', 'info', 'violet'];
    @endphp

    {{-- Banner sambutan --}}
    <div class="hero-kk mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="small mb-1" style="opacity:.85">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>
                <h1 class="h3 text-white mb-1">Selamat datang, {{ auth()->user()->name }}</h1>
                <div style="opacity:.9">{{ $subjudul }}</div>
            </div>
            <span class="badge bg-white text-primary align-self-start">{{ ucfirst($role) }}</span>
        </div>
    </div>

    @foreach ($peringatan as $p)
    <div class="alert alert-{{ $p['type'] }} d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>{{ $p['teks'] }}</div>
    </div>
    @endforeach

    {{-- Kartu ringkasan (isinya berbeda untuk tiap peran, dibuat di controller) --}}
    @if (count($kartu) > 0)
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-{{ min(count($kartu), 5) }} g-3 mb-4">
        @foreach ($kartu as $k)
        @php
        $warna = $k['warna'] ?? '';
        $aksen = str_contains($warna, 'danger') ? 'danger'
        : (str_contains($warna, 'warning') ? 'warning' : $palet[$loop->index % count($palet)]);
        $teks = str_contains($warna, 'danger') ? 'text-danger'
        : (str_contains($warna, 'warning') ? 'text-amber' : '');
        @endphp
        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body d-flex gap-3 align-items-start">
                    <div class="ikon-bubble {{ $aksen }}">
                        <i class="bi {{ $k['ikon'] ?? 'bi-bar-chart' }}"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-muted small">{{ $k['label'] }}</div>
                        <div class="fs-4 fw-bold lh-sm {{ $teks }}">{{ $k['nilai'] }}</div>
                        @isset($k['sub'])
                        <div class="small text-muted mt-1">{{ $k['sub'] }}</div>
                        @endisset
                    </div>
                </div>
                @isset($k['href'])
                <a href="{{ $k['href'] }}" class="stretched-link" aria-label="{{ $k['label'] }}"></a>
                @endisset
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ===================== ADMIN ===================== --}}
    @if ($role === 'admin')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Pendaftaran Menunggu Persetujuan</span>
            <a href="{{ route('pendaftaran.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Mendaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPendaftaran as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->created_at?->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Tidak ada pendaftaran yang menunggu.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ===================== PENGURUS ===================== --}}
    @if ($role === 'pengurus')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Pengajuan Pinjaman Menunggu Persetujuan</span>
            <a href="{{ route('pinjaman.index') }}" class="btn btn-sm btn-outline-primary">Tinjau</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-center">Tenor</th>
                        <th class="text-end">Angsuran / bln</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan as $p)
                    <tr>
                        <td>{{ $p->tanggal_pinjaman?->format('d/m/Y') }}</td>
                        <td>{{ $p->anggota->nama ?? '-' }}</td>
                        <td class="text-end">{{ $rp($p->jumlah_pinjaman) }}</td>
                        <td class="text-center">{{ $p->tenor }} bln</td>
                        <td class="text-end">{{ $rp(round($p->angsuranPerBulan())) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada pengajuan yang menunggu.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ===================== BENDAHARA ===================== --}}
    @if ($role === 'bendahara')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Pinjaman Menunggu Pencairan</span>
                    <a href="{{ route('pinjaman.index') }}" class="btn btn-sm btn-outline-primary">Cairkan</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Disetujui</th>
                                <th>Anggota</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menungguCair as $p)
                            <tr>
                                <td>{{ $p->diputuskan_pada?->format('d/m/Y') }}</td>
                                <td>{{ $p->anggota->nama ?? '-' }}</td>
                                <td class="text-end">{{ $rp($p->jumlah_pinjaman) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Tidak ada yang menunggu pencairan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Simpanan Menunggu Verifikasi</span>
                    <a href="{{ route('simpanan.index') }}" class="btn btn-sm btn-outline-primary">Verifikasi</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Anggota</th>
                                <th>Jenis</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($simpananMenunggu as $s)
                            <tr>
                                <td>{{ $s->tanggal_transaksi?->format('d/m/Y') }}</td>
                                <td>{{ $s->anggota->nama ?? '-' }}</td>
                                <td>{{ $s->jenis }}</td>
                                <td class="text-end">{{ $rp($s->nominal) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Tidak ada yang menunggu verifikasi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ===================== ANGGOTA ===================== --}}
    @if ($role === 'anggota')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Simpanan Terbaru</span>
                    <a href="{{ route('simpanan.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th class="text-end">Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($simpananTerbaru as $s)
                            <tr>
                                <td>{{ $s->tanggal_transaksi?->format('d/m/Y') }}</td>
                                <td>{{ $s->jenis }}</td>
                                <td class="text-end">{{ $rp($s->nominal) }}</td>
                                <td>
                                    <span class="badge {{ $s->status === 'terverifikasi' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $s->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada simpanan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Pinjaman Aktif Saya</span>
                    <a href="{{ route('angsuran.index') }}" class="btn btn-sm btn-outline-primary">Lihat angsuran</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Dicairkan</th>
                                <th class="text-end">Pokok</th>
                                <th class="text-end">Sisa</th>
                                <th class="text-center">Angsuran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pinjamanSaya as $p)
                            <tr>
                                <td>{{ $p->dicairkan_pada?->format('d/m/Y') }}</td>
                                <td class="text-end">{{ $rp($p->jumlah_pinjaman) }}</td>
                                <td class="text-end">{{ $rp($p->sisaKewajiban()) }}</td>
                                <td class="text-center">{{ $p->angsuran->count() }}/{{ $p->tenor }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Tidak ada pinjaman aktif.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection