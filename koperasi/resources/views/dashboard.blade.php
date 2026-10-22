@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Dashboard</h1>
    <p class="text-muted mb-4">
        Selamat datang, {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
    </p>

    {{-- Kartu ringkasan --}}
    <div class="row g-3 mb-4">
        @if ($staf)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Anggota</div>
                    <div class="fs-3 fw-bold">{{ number_format($totalAnggota, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        @endif

        <div class="col-md-{{ $staf ? 4 : 6 }}">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">
                        {{ $staf ? 'Total Simpanan Terverifikasi' : 'Total Simpanan Saya' }}
                    </div>
                    <div class="fs-3 fw-bold">Rp {{ number_format($totalTerverifikasi, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-{{ $staf ? 4 : 6 }}">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Menunggu Verifikasi</div>
                    <div class="fs-3 fw-bold">{{ number_format($jumlahMenunggu, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Simpanan terbaru --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Simpanan Terbaru</span>
            <a href="{{ route('simpanan.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th class="text-end">Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($simpananTerbaru as $s)
                    <tr>
                        <td>{{ $s->tanggal_transaksi?->format('d/m/Y') }}</td>
                        <td>{{ $s->anggota->nama ?? '-' }}</td>
                        <td>{{ $s->jenis }}</td>
                        <td class="text-end">Rp {{ number_format($s->nominal, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $s->status === 'terverifikasi' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $s->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data simpanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection