@extends('layouts.app')

@section('title', 'Pendaftaran Baru')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Pendaftaran Baru</h1>
    <p class="text-muted mb-4">Akun anggota yang menunggu persetujuan admin.</p>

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

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Mendaftar</th>
                        <th style="min-width: 260px;">Hubungkan ke data anggota</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftar as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->created_at?->format('d/m/Y H:i') }}</td>

                        {{-- Form setujui: pilih data anggota (opsional) lalu aktifkan --}}
                        <td>
                            <form method="POST" action="{{ route('pendaftaran.setujui', $u) }}"
                                id="setujui-{{ $u->id }}">
                                @csrf
                                @method('PATCH')
                                <select name="anggota_id" class="form-select form-select-sm">
                                    <option value="">-- belum dihubungkan --</option>
                                    @foreach ($anggotaTersedia as $a)
                                    <option value="{{ $a->id }}">{{ $a->nama }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>

                        <td class="text-nowrap">
                            <button type="submit" form="setujui-{{ $u->id }}" class="btn btn-sm btn-success">
                                Setujui
                            </button>

                            <form method="POST" action="{{ route('pendaftaran.tolak', $u) }}" class="d-inline"
                                onsubmit="return confirm('Tolak pendaftaran ini? Akun akan dihapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Tidak ada pendaftaran yang menunggu persetujuan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="form-text mt-2">
        Menghubungkan akun ke data anggota diperlukan supaya anggota bisa melihat simpanan dan pinjamannya sendiri.
        Kalau datanya belum ada, buat dulu di menu Data Anggota, atau hubungkan nanti.
    </div>
</div>
@endsection