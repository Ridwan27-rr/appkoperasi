@extends('layouts.app')

@section('title', 'Simpanan')

@section('content')
<div class="container py-4">
    @php
        $role = auth()->user()->role;
        $bolehKelola = $role === 'bendahara';
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Simpanan</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($belumTerhubung)
        <div class="alert alert-warning">
            Akunmu belum terhubung ke data anggota, jadi simpananmu belum bisa ditampilkan.
            Hubungi pengurus atau admin.
        </div>
    @endif

    {{-- Ringkasan saldo (hanya simpanan yang sudah diverifikasi) --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card h-100 border-primary">
                <div class="card-body">
                    <div class="text-muted small">
                        {{ $role === 'anggota' ? 'Total Saldo Saya' : 'Total Simpanan Terverifikasi' }}
                    </div>
                    <div class="fs-4 fw-bold">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        @foreach ($perJenis as $jenis => $total)
            <div class="col-md-3 col-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Simpanan {{ ucfirst($jenis) }}</div>
                        <div class="fs-5 fw-semibold">Rp {{ number_format($total, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Form catat simpanan baru (bendahara) --}}
    @if ($bolehKelola)
        <div class="card mb-4">
            <div class="card-header">Catat Simpanan Baru</div>
            <div class="card-body">
                <form method="POST" action="{{ route('simpanan.store') }}" class="row g-3">
                    @csrf

                    <div class="col-md-3">
                        <label class="form-label">Anggota</label>
                        <select name="anggota_id" class="form-select" required>
                            <option value="">-- pilih --</option>
                            @foreach ($daftarAnggota as $a)
                                <option value="{{ $a->id }}" @selected(old('anggota_id') == $a->id)>
                                    {{ $a->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jenis</label>
                        <input type="text" name="jenis" class="form-control"
                               value="{{ old('jenis') }}" placeholder="pokok / wajib / sukarela" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Nominal</label>
                        <input type="number" name="nominal" class="form-control"
                               value="{{ old('nominal') }}" min="1" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal_transaksi" class="form-control"
                               value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Daftar simpanan --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th class="text-end">Nominal</th>
                        <th>Status</th>
                        <th>Diverifikasi oleh</th>
                        @if ($bolehKelola)
                            <th></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($simpanan as $s)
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
                            <td>
                                {{ $s->verifikator->name ?? '-' }}
                                @if ($s->diverifikasi_pada)
                                    <br>
                                    <small class="text-muted">{{ $s->diverifikasi_pada->format('d/m/Y H:i') }}</small>
                                @endif
                            </td>
                            @if ($bolehKelola)
                                <td>
                                    @if ($s->status !== 'terverifikasi')
                                        <form method="POST" action="{{ route('simpanan.verifikasi', $s) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">Verifikasi</button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $bolehKelola ? 7 : 6 }}" class="text-center text-muted py-4">
                                Belum ada data simpanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection