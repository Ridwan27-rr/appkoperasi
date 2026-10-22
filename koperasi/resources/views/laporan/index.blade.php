@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<style>
    @media print {

        nav.navbar,
        footer,
        .d-print-none {
            display: none !important;
        }

        body {
            background: #fff !important;
        }

        .card {
            break-inside: avoid;
            box-shadow: none !important;
        }
    }
</style>

<div class="container py-4">
    @php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    @endphp

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Laporan Keuangan</h1>
            <div class="text-muted">
                Periode {{ $dari->format('d/m/Y') }} sampai {{ $sampai->format('d/m/Y') }}
            </div>
        </div>
        <button type="button" class="btn btn-outline-secondary d-print-none" onclick="window.print()">
            Cetak
        </button>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger d-print-none">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Filter periode --}}
    <form method="GET" action="{{ route('laporan.index') }}" class="card mb-4 d-print-none">
        <div class="card-body row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Dari tanggal</label>
                <input type="date" name="dari" class="form-control" value="{{ $dari->toDateString() }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai tanggal</label>
                <input type="date" name="sampai" class="form-control" value="{{ $sampai->toDateString() }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Tampilkan</button>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    {{-- 1. Ringkasan kas --}}
    <h2 class="h5 mb-3">1. Ringkasan Kas Periode Ini</h2>
    <div class="row g-3 mb-2">
        <div class="col-md-3 col-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Simpanan masuk</div>
                    <div class="fs-5 fw-bold text-success">{{ $rp($simpananMasuk) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Angsuran diterima</div>
                    <div class="fs-5 fw-bold text-success">{{ $rp($angsuranDiterima) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Pinjaman dicairkan</div>
                    <div class="fs-5 fw-bold text-danger">{{ $rp($pinjamanDicairkan) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card h-100 border-primary">
                <div class="card-body">
                    <div class="text-muted small">Arus kas bersih</div>
                    <div class="fs-5 fw-bold {{ $arusKasBersih < 0 ? 'text-danger' : 'text-primary' }}">
                        {{ $rp($arusKasBersih) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-text mb-4">
        Simpanan masuk = simpanan yang sudah diverifikasi. Arus kas bersih = simpanan masuk + angsuran diterima &minus; pinjaman dicairkan.
    </div>

    {{-- 2. Rekap simpanan per anggota --}}
    <h2 class="h5 mb-1">2. Saldo Simpanan per Anggota</h2>
    <div class="text-muted small mb-2">Simpanan terverifikasi, kumulatif sampai {{ $sampai->format('d/m/Y') }}.</div>
    <div class="card mb-4">
        <div class="table-responsive">
            <table class="table table-sm table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        @foreach ($jenisList as $jenis)
                        <th class="text-end">{{ ucfirst($jenis) }}</th>
                        @endforeach
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapSimpanan as $r)
                    <tr>
                        <td>{{ $r['nama'] }}</td>
                        @foreach ($jenisList as $jenis)
                        <td class="text-end">{{ $rp($r['perJenis'][$jenis] ?? 0) }}</td>
                        @endforeach
                        <td class="text-end fw-semibold">{{ $rp($r['total']) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $jenisList->count() + 2 }}" class="text-center text-muted py-4">
                            Belum ada simpanan terverifikasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if ($rekapSimpanan->isNotEmpty())
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td>Total</td>
                        @foreach ($jenisList as $jenis)
                        <td class="text-end">{{ $rp($totalPerJenis[$jenis] ?? 0) }}</td>
                        @endforeach
                        <td class="text-end">{{ $rp($totalSemuaSimpanan) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- 3. Pinjaman aktif --}}
    <h2 class="h5 mb-1">3. Pinjaman Aktif</h2>
    <div class="text-muted small mb-2">Pinjaman yang sudah dicairkan dan belum lunas (kondisi hari ini).</div>
    <div class="card mb-4">
        <div class="table-responsive">
            <table class="table table-sm table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Dicairkan</th>
                        <th class="text-end">Pokok</th>
                        <th class="text-center">Tenor</th>
                        <th class="text-end">Total kewajiban</th>
                        <th class="text-end">Terbayar</th>
                        <th class="text-end">Sisa</th>
                        <th class="text-center">Angsuran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pinjamanAktif as $p)
                    <tr>
                        <td>{{ $p->anggota->nama ?? '-' }}</td>
                        <td>{{ $p->dicairkan_pada?->format('d/m/Y') }}</td>
                        <td class="text-end">{{ $rp($p->jumlah_pinjaman) }}</td>
                        <td class="text-center">{{ $p->tenor }} bln</td>
                        <td class="text-end">{{ $rp($p->totalKewajiban()) }}</td>
                        <td class="text-end">{{ $rp($p->totalTerbayar()) }}</td>
                        <td class="text-end fw-semibold">{{ $rp($p->sisaKewajiban()) }}</td>
                        <td class="text-center">{{ $p->angsuran->count() }}/{{ $p->tenor }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada pinjaman aktif.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if ($pinjamanAktif->isNotEmpty())
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="2">Total</td>
                        <td class="text-end">{{ $rp($totalPokokAktif) }}</td>
                        <td colspan="3"></td>
                        <td class="text-end">{{ $rp($totalSisaAktif) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- 4. Angsuran menunggak --}}
    <h2 class="h5 mb-1">4. Angsuran Menunggak</h2>
    <div class="text-muted small mb-2">Cicilan yang sudah lewat jatuh tempo dan belum dibayar (kondisi hari ini).</div>
    @if ($menunggak->isEmpty())
    <div class="alert alert-success">Tidak ada angsuran yang menunggak.</div>
    @else
    <div class="card mb-4">
        <div class="table-responsive">
            <table class="table table-sm table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th class="text-center">Pinjaman</th>
                        <th class="text-center">Angsuran ke</th>
                        <th>Jatuh tempo</th>
                        <th class="text-end">Tagihan</th>
                        <th class="text-center">Terlambat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menunggak as $m)
                    <tr>
                        <td>{{ $m['anggota'] }}</td>
                        <td class="text-center">#{{ $m['pinjaman_id'] }}</td>
                        <td class="text-center">{{ $m['ke'] }}</td>
                        <td>{{ $m['jatuh_tempo']->format('d/m/Y') }}</td>
                        <td class="text-end">{{ $rp($m['tagihan']) }}</td>
                        <td class="text-center"><span class="badge bg-danger">{{ $m['hari'] }} hari</span></td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <td colspan="4">Total tunggakan</td>
                        <td class="text-end">{{ $rp($totalMenunggak) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection