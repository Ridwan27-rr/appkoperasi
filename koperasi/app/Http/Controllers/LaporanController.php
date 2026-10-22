<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        // Default periode: awal bulan ini sampai hari ini
        $dari = ($request->date('dari') ?? now()->startOfMonth())->startOfDay();
        $sampai = ($request->date('sampai') ?? now())->startOfDay();

        // Kalau tertukar, balik urutannya
        if ($sampai->lt($dari)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $d = $dari->toDateString();
        $s = $sampai->toDateString();

        // ---- 1. Ringkasan kas dalam periode ----
        $simpananMasuk = (float) Simpanan::where('status', 'terverifikasi')
            ->whereDate('tanggal_transaksi', '>=', $d)
            ->whereDate('tanggal_transaksi', '<=', $s)
            ->sum('nominal');

        $angsuranDiterima = (float) Angsuran::whereDate('tanggal_bayar', '>=', $d)
            ->whereDate('tanggal_bayar', '<=', $s)
            ->sum('jumlah_bayar');

        $pinjamanDicairkan = (float) Pinjaman::whereNotNull('dicairkan_pada')
            ->whereDate('dicairkan_pada', '>=', $d)
            ->whereDate('dicairkan_pada', '<=', $s)
            ->sum('jumlah_pinjaman');

        $arusKasBersih = $simpananMasuk + $angsuranDiterima - $pinjamanDicairkan;

        // ---- 2. Rekap saldo simpanan per anggota (kumulatif sampai tanggal akhir) ----
        $baris = Simpanan::where('status', 'terverifikasi')
            ->whereDate('tanggal_transaksi', '<=', $s)
            ->selectRaw('anggota_id, jenis, SUM(nominal) as total')
            ->groupBy('anggota_id', 'jenis')
            ->get();

        $jenisList = $baris->pluck('jenis')->unique()->sort()->values();

        $namaAnggota = Anggota::whereIn('id', $baris->pluck('anggota_id')->unique())
            ->pluck('nama', 'id');

        $rekapSimpanan = $baris->groupBy('anggota_id')
            ->map(function ($items, $anggotaId) use ($namaAnggota) {
                $perJenis = $items->pluck('total', 'jenis');

                return [
                    'nama'     => $namaAnggota[$anggotaId] ?? '-',
                    'perJenis' => $perJenis,
                    'total'    => (float) $perJenis->sum(),
                ];
            })
            ->sortBy('nama')
            ->values();

        $totalPerJenis = $jenisList->mapWithKeys(
            fn($j) => [$j => (float) $baris->where('jenis', $j)->sum('total')]
        );
        $totalSemuaSimpanan = (float) $totalPerJenis->sum();

        // ---- 3. Pinjaman aktif (kondisi saat ini) ----
        $pinjamanAktif = Pinjaman::with(['anggota', 'angsuran'])
            ->where('status', 'disetujui')
            ->whereNotNull('dicairkan_pada')
            ->orderBy('dicairkan_pada')
            ->get();

        $totalPokokAktif = (float) $pinjamanAktif->sum('jumlah_pinjaman');
        $totalSisaAktif = (float) $pinjamanAktif->sum(fn($p) => $p->sisaKewajiban());

        // ---- 4. Angsuran menunggak (kondisi saat ini) ----
        $hariIni = now()->startOfDay();
        $menunggak = collect();

        foreach ($pinjamanAktif as $p) {
            foreach ($p->jadwal()->where('status', 'terlambat') as $j) {
                $menunggak->push([
                    'anggota'     => $p->anggota->nama ?? '-',
                    'pinjaman_id' => $p->id,
                    'ke'          => $j['ke'],
                    'jatuh_tempo' => $j['jatuh_tempo'],
                    'tagihan'     => $j['tagihan'],
                    'hari'        => (int) $j['jatuh_tempo']->diffInDays($hariIni),
                ]);
            }
        }

        $menunggak = $menunggak->sortByDesc('hari')->values();
        $totalMenunggak = (float) $menunggak->sum('tagihan');

        return view('laporan.index', compact(
            'dari',
            'sampai',
            'simpananMasuk',
            'angsuranDiterima',
            'pinjamanDicairkan',
            'arusKasBersih',
            'jenisList',
            'rekapSimpanan',
            'totalPerJenis',
            'totalSemuaSimpanan',
            'pinjamanAktif',
            'totalPokokAktif',
            'totalSisaAktif',
            'menunggak',
            'totalMenunggak'
        ));
    }
}
