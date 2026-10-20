@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2>{{ $anggota->nama }}</h2>
        <p class="text-muted mb-0">No. Anggota: {{ $anggota->no_anggota }}</p>
    </div>
    <div>
        <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card p-4">
    <dl class="row mb-0">
        <dt class="col-sm-3">NIK</dt>
        <dd class="col-sm-9">{{ $anggota->nik }}</dd>

        <dt class="col-sm-3">Jenis Kelamin</dt>
        <dd class="col-sm-9">{{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>

        <dt class="col-sm-3">Tempat, Tgl. Lahir</dt>
        <dd class="col-sm-9">
            {{ $anggota->tempat_lahir ?? '-' }}{{ $anggota->tanggal_lahir ? ', ' . $anggota->tanggal_lahir->format('d-m-Y') : '' }}
        </dd>

        <dt class="col-sm-3">Alamat</dt>
        <dd class="col-sm-9">{{ $anggota->alamat }}</dd>

        <dt class="col-sm-3">No. HP</dt>
        <dd class="col-sm-9">{{ $anggota->no_hp }}</dd>

        <dt class="col-sm-3">Email</dt>
        <dd class="col-sm-9">{{ $anggota->email ?? '-' }}</dd>

        <dt class="col-sm-3">Tanggal Bergabung</dt>
        <dd class="col-sm-9">{{ $anggota->tanggal_bergabung->format('d-m-Y') }}</dd>

        <dt class="col-sm-3">Status</dt>
        <dd class="col-sm-9">
            @if ($anggota->status === 'aktif')
            <span class="badge text-bg-success">Aktif</span>
            @else
            <span class="badge text-bg-secondary">Nonaktif</span>
            @endif
        </dd>
    </dl>
</div>
@endsection