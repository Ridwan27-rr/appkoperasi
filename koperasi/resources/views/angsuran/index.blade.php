@extends('layouts.app')

@section('title', 'Angsuran')

@section('content')
<div class="container py-4">
    @php
        $role = auth()->user()->role;
        $bisaBayar = $role === 'bendahara';
    @endphp

    <h1 class="h3 mb-1">Angsuran</h1>
    <p class="text-muted mb-4">Jadwal dan pembayaran cicilan pinjaman yang sudah dicairkan.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($belumTerhubung)
        <div class="alert alert-warning">
            Akunmu belum terhubung ke data anggota, jadi angsuranmu belum bisa ditampilkan.
            Hubungi pengurus atau admin.
        </div>
    @endif

    @if ($jumlahTerlambat > 0)
        <div class="alert alert-danger">
            Ada <strong>{{ $jumlahTerlambat }}</strong> angsuran yang sudah lewat jatuh tempo dan belum dibayar.
        </div>
    @endif

    @forelse ($pinjaman as $p)
        @php
            $jadwal  = $p->jadwal();
            $dibayar = $p->angsuran->count();
            $persen  = $p->tenor > 0 ? round($dibayar / $p->tenor * 100) : 0;
            $berikutnya = $p->angsuranBerikutnya();
        @endphp

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <strong>{{ $p->anggota->nama ?? '-' }}</strong>
                    <span class="text-muted">
                        &middot; Pinjaman #{{ $p->id }} &middot; Rp {{ number_format($p->jumlah_pinjaman, 0, ',', '.') }}
                        &middot; {{ $p->tenor }} bulan
                    </span>
                </div>
                <span class="badge {{ $p->status === 'lunas' ? 'bg-success' : 'bg-primary' }}">
                    {{ $p->status === 'lunas' ? 'lunas' : 'berjalan' }}
                </span>
            </div>

            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-4 col-12">
                        <div class="text-muted small">Total kewajiban (pokok + bunga)</div>
                        <div class="fw-semibold">Rp {{ number_format($p->totalKewajiban(), 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="text-muted small">Sudah dibayar</div>
                        <div class="fw-semibold text-success">Rp {{ number_format($p->totalTerbayar(), 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="text-muted small">Sisa kewajiban</div>
                        <div class="fw-semibold text-danger">Rp {{ number_format($p->sisaKewajiban(), 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="progress mb-1" style="height: 10px;">
                    <div class="progress-bar bg-success" style="width: {{ $persen }}%"></div>
                </div>
                <div class="small text-muted mb-3">{{ $dibayar }} dari {{ $p->tenor }} angsuran terbayar ({{ $persen }}%)</div>

                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ke</th>
                                <th>Jatuh tempo</th>
                                <th class="text-end">Tagihan</th>
                                <th>Status</th>
                                <th>Dibayar</th>
                                @if ($bisaBayar)
                                    <th></th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jadwal as $j)
                                <tr>
                                    <td>{{ $j['ke'] }}</td>
                                    <td>{{ $j['jatuh_tempo']?->format('d/m/Y') }}</td>
                                    <td class="text-end">Rp {{ number_format($j['tagihan'], 0, ',', '.') }}</td>
                                    <td>
                                        @if ($j['status'] === 'terbayar')
                                            <span class="badge bg-success">terbayar</span>
                                        @elseif ($j['status'] === 'terlambat')
                                            <span class="badge bg-danger">terlambat</span>
                                        @else
                                            <span class="badge bg-secondary">belum bayar</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($j['bayar'])
                                            {{ $j['bayar']->tanggal_bayar?->format('d/m/Y') }}
                                            <small class="text-muted">
                                                &middot; {{ $j['bayar']->pencatat->name ?? '-' }}
                                            </small>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    @if ($bisaBayar)
                                        <td class="text-end">
                                            @if ($p->status === 'disetujui' && $j['ke'] === $berikutnya)
                                                <form method="POST" action="{{ route('angsuran.bayar', $p) }}"
                                                      onsubmit="return confirm('Catat pembayaran angsuran ke-{{ $j['ke'] }} sebesar Rp {{ number_format($j['tagihan'], 0, ',', '.') }}?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">Bayar</button>
                                                </form>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                Belum ada pinjaman yang dicairkan, jadi belum ada jadwal angsuran.
            </div>
        </div>
    @endforelse
</div>
@endsection