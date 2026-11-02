@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
<div class="mb-4">
    <h2>Edit Anggota</h2>
    <p class="text-muted">{{ $anggota->no_anggota }} - {{ $anggota->nama }}</p>
</div>

<form action="{{ route('anggota.update', $anggota) }}" method="POST" class="card p-4">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">No. Anggota *</label>
            <input type="text" name="no_anggota" value="{{ old('no_anggota', $anggota->no_anggota) }}"
                class="form-control @error('no_anggota') is-invalid @enderror">
            @error('no_anggota') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">NIK *</label>
            <input type="text" name="nik" value="{{ old('nik', $anggota->nik) }}" maxlength="16"
                class="form-control @error('nik') is-invalid @enderror">
            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama *</label>
        <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}"
            class="form-control @error('nama') is-invalid @enderror">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Jenis Kelamin *</label>
        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
            <option value="L" @selected(old('jenis_kelamin', $anggota->jenis_kelamin) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $anggota->jenis_kelamin) === 'P')>Perempuan</option>
        </select>
        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}"
                class="form-control @error('tempat_lahir') is-invalid @enderror">
            @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir"
                value="{{ old('tanggal_lahir', $anggota->tanggal_lahir?->format('Y-m-d')) }}"
                class="form-control @error('tanggal_lahir') is-invalid @enderror">
            @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat *</label>
        <textarea name="alamat" rows="3"
            class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $anggota->alamat) }}</textarea>
        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">No. HP *</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $anggota->no_hp) }}"
                class="form-control @error('no_hp') is-invalid @enderror">
            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $anggota->email) }}"
                class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tanggal Bergabung *</label>
            <input type="date" name="tanggal_bergabung"
                value="{{ old('tanggal_bergabung', $anggota->tanggal_bergabung?->format('Y-m-d')) }}"
                class="form-control @error('tanggal_bergabung') is-invalid @enderror">
            @error('tanggal_bergabung') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Status *</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                <option value="aktif" @selected(old('status', $anggota->status) === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $anggota->status) === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Akun Login (opsional)</label>
        <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">-- Tanpa akun login --</option>
            @foreach($akun as $u)
            <option value="{{ $u->id }}"
                @selected((string) old('user_id', $anggota->user_id) === (string) $u->id)>
                {{ $u->name }} ({{ $u->email }})
            </option>
            @endforeach
        </select>
        <div class="form-text">Hanya akun ber-role Anggota yang belum terhubung ke data anggota.</div>
        @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection