@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width: 960px;">
        <div class="card-body p-4 p-md-5">

            {{-- Judul --}}
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="bg-primary text-white rounded-4 d-flex align-items-center justify-content-center fs-1"
                    style="width: 80px; height: 80px;">
                    🏛️
                </div>
                <div>
                    <h1 class="h2 fw-bold mb-1">KoperasiKu</h1>
                    <div class="text-muted">Sistem Informasi Koperasi Simpan Pinjam Berbasis Web</div>
                </div>
            </div>

            <p class="text-secondary">
                Aplikasi dengan fitur inti sesuai standar tata kelola koperasi: manajemen akun dan peran
                berjenjang, data anggota aktif/nonaktif, pencatatan simpanan, pengajuan dan persetujuan
                pinjaman, pencairan dana, serta penjadwalan angsuran otomatis.
            </p>

            <hr class="my-4">

            {{-- Fitur utama --}}
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="d-flex gap-3">
                        <div class="bg-primary-subtle rounded-3 d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                            style="width: 52px; height: 52px;">🔐</div>
                        <div>
                            <div class="fw-bold">1. Login &amp; Peran Pengguna</div>
                            <div class="text-muted small">
                                Pembatasan akses ketat di sisi server untuk Admin, Pengurus, Bendahara, dan Anggota.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex gap-3">
                        <div class="bg-success-subtle rounded-3 d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                            style="width: 52px; height: 52px;">👥</div>
                        <div>
                            <div class="fw-bold">2. Data &amp; Status Anggota</div>
                            <div class="text-muted small">
                                Master data NIK, status keanggotaan aktif/nonaktif, dan integrasi akun profil mandiri.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex gap-3">
                        <div class="bg-info-subtle rounded-3 d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                            style="width: 52px; height: 52px;">💰</div>
                        <div>
                            <div class="fw-bold">3. Pencatatan Simpanan</div>
                            <div class="text-muted small">
                                Simpanan pokok, wajib, dan sukarela dengan rekap saldo dan riwayat transaksi.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex gap-3">
                        <div class="bg-warning-subtle rounded-3 d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                            style="width: 52px; height: 52px;">💳</div>
                        <div>
                            <div class="fw-bold">4. Pinjaman &amp; Jadwal Angsuran</div>
                            <div class="text-muted small">
                                Pengajuan mandiri, persetujuan pengurus, pencairan bendahara, dan hitung sisa kewajiban.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- Tombol menuju dashboard --}}
            <div class="text-center">
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-4">
                    Buka Dashboard Saya ({{ ucfirst(auth()->user()->role) }})
                </a>
            </div>

        </div>
    </div>
</div>
@endsection