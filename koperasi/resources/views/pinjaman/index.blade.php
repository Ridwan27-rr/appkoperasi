@extends('layouts.app')

@section('title', 'Pinjaman')

@section('content')
<div class="container py-4">
    @php
    $role = auth()->user()->role;
    $bisaMengajukan = $role === 'anggota';
    $pilihAnggota = false;
    $bisaPutuskan = $role === 'pengurus';
    $bisaCairkan = $role === 'bendahara';
    $adaKolomAksi = $bisaPutuskan || $bisaCairkan;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Pinjaman</h1>
    </div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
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

    {{-- Form pengajuan pinjaman --}}
    @if ($bisaMengajukan)
    <div class="card mb-4">
        <div class="card-header">Ajukan Pinjaman</div>
        <div class="card-body">
            <form method="POST" action="{{ route('pinjaman.store') }}" class="row g-3">
                @csrf

                @if ($pilihAnggota)
                <div class="col-md-3">
                    <label class="form-label">Anggota</label>
                    <select name="anggota_id" class="form-select" required>
                        <option value="">-- pilih --</option>
                        @foreach ($daftarAnggota as $a)
                        <option value="{{ $a->id }}" @selected(old('anggota_id')==$a->id)>
                            {{ $a->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="col-md-3">
                    <label class="form-label">Jumlah Pinjaman</label>
                    <input type="number" name="jumlah_pinjaman" class="form-control"
                        value="{{ old('jumlah_pinjaman') }}" min="1" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Tenor (bulan)</label>
                    <input type="number" name="tenor" class="form-control"
                        value="{{ old('tenor', 12) }}" min="1" max="120" required>
                </div>

                @if ($pilihAnggota)
                <div class="col-md-2">
                    <label class="form-label">Bunga (% / bulan)</label>
                    <input type="number" step="0.01" name="bunga" class="form-control"
                        value="{{ old('bunga', \App\Models\Pinjaman::BUNGA_DEFAULT) }}" min="0" max="100" required>
                </div>
                @endif

                <div class="col-md-2">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal_pinjaman" class="form-control"
                        value="{{ old('tanggal_pinjaman', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-{{ $pilihAnggota ? 12 : 2 }} d-flex align-items-end">
                    <button type="submit" class="btn btn-primary {{ $pilihAnggota ? '' : 'w-100' }}">Ajukan</button>
                </div>
            </form>

            @unless ($pilihAnggota)
            <div class="form-text mt-2">
                Bunga ditetapkan koperasi: {{ \App\Models\Pinjaman::BUNGA_DEFAULT }}% per bulan (flat).
            </div>
            @endunless
        </div>
    </div>
    @endif

    {{-- Daftar pinjaman --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-center">Bunga</th>
                        <th class="text-center">Tenor</th>
                        <th class="text-end">Angsuran / bln</th>
                        <th>Status</th>
                        <th>Keputusan</th>
                        <th>Pencairan</th>
                        @if ($adaKolomAksi)
                        <th></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pinjaman as $p)
                    @php
                    $kelas = match (true) {
                    $p->status === 'diajukan' => 'bg-warning text-dark',
                    $p->status === 'ditolak' => 'bg-danger',
                    $p->status === 'lunas' => 'bg-success',
                    $p->dicairkan_pada !== null => 'bg-primary',
                    default => 'bg-info text-dark',
                    };
                    $label = $p->status === 'disetujui'
                    ? ($p->dicairkan_pada ? 'dicairkan' : 'disetujui, menunggu pencairan')
                    : $p->status;
                    @endphp
                    <tr>
                        <td>{{ $p->tanggal_pinjaman?->format('d/m/Y') }}</td>
                        <td>{{ $p->anggota->nama ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($p->jumlah_pinjaman, 0, ',', '.') }}</td>
                        <td class="text-center">{{ number_format($p->bunga, 2, ',', '.') }}%</td>
                        <td class="text-center">{{ $p->tenor }} bln</td>
                        <td class="text-end">Rp {{ number_format(round($p->angsuranPerBulan()), 0, ',', '.') }}</td>
                        <td><span class="badge {{ $kelas }}">{{ $label }}</span></td>
                        <td>
                            @if ($p->diputuskan_pada)
                            {{ $p->pemutus->name ?? '-' }}<br>
                            <small class="text-muted">{{ $p->diputuskan_pada->format('d/m/Y H:i') }}</small>
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            @if ($p->dicairkan_pada)
                            {{ $p->pencair->name ?? '-' }}<br>
                            <small class="text-muted">{{ $p->dicairkan_pada->format('d/m/Y H:i') }}</small>
                            @else
                            -
                            @endif
                        </td>

                        @if ($adaKolomAksi)
                        <td class="text-nowrap">
                            @if ($bisaPutuskan && $p->status === 'diajukan')
                            <form method="POST" action="{{ route('pinjaman.setujui', $p) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('pinjaman.tolak', $p) }}" class="d-inline"
                                onsubmit="return confirm('Tolak pengajuan ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                            </form>
                            @endif

                            @if ($bisaCairkan && $p->status === 'disetujui' && ! $p->dicairkan_pada)
                            <form method="POST" action="{{ route('pinjaman.cairkan', $p) }}" class="d-inline"
                                onsubmit="return confirm('Cairkan dana pinjaman ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-primary">Cairkan</button>
                            </form>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $adaKolomAksi ? 10 : 9 }}" class="text-center text-muted py-4">
                            Belum ada data pinjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection