@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
@php($bisaKelola = in_array(auth()->user()->role, ['admin', 'pengurus'], true))

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="mb-1">Data Anggota</h2>
        <p class="text-muted mb-0">Kelola data dan status keanggotaan koperasi.</p>
    </div>
    @if($bisaKelola)
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(isset($akunMenunggu) && $akunMenunggu->isNotEmpty())
<div class="alert alert-warning">
    <strong>{{ $akunMenunggu->count() }} akun anggota menunggu data keanggotaan:</strong>
    <ul class="mb-0 mt-2">
        @foreach($akunMenunggu as $u)
        <li class="mb-1">
            {{ $u->name }} ({{ $u->email }})
            <a href="{{ route('anggota.create', ['user_id' => $u->id]) }}"
                class="btn btn-sm btn-primary ms-2">Buat data anggota</a>
        </li>
        @endforeach
    </ul>
</div>
@endif

<div class="card p-4">
    <form method="GET" action="{{ route('anggota.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control"
                placeholder="Cari nama, no. anggota, atau NIK"
                value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status')==='aktif' )>Aktif</option>
                <option value="nonaktif" @selected(request('status')==='nonaktif' )>Nonaktif</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Cari</button>
            <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Anggota</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <th style="min-width: 190px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftar as $item)
                <tr>
                    <td>{{ $daftar->firstItem() + $loop->index }}</td>
                    <td>{{ $item->no_anggota }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>
                        @if($item->status === 'aktif')
                        <span class="badge text-bg-success">Aktif</span>
                        @else
                        <span class="badge text-bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            <a href="{{ route('anggota.show', $item) }}"
                                class="btn btn-sm btn-info text-white">Detail</a>
                            @if($bisaKelola)
                            <a href="{{ route('anggota.edit', $item) }}"
                                class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('anggota.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">Belum ada data anggota.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $daftar->links() }}
</div>
@endsection