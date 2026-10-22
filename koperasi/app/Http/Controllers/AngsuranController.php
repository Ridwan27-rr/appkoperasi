<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AngsuranController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Hanya pinjaman yang sudah dicairkan yang punya jadwal angsuran
        $query = Pinjaman::with(['anggota', 'angsuran.pencatat'])
            ->whereNotNull('dicairkan_pada')
            ->whereIn('status', ['disetujui', 'lunas'])
            ->latest('dicairkan_pada');

        // Anggota hanya melihat angsuran miliknya sendiri
        if ($user->role === 'anggota') {
            $query->whereHas('anggota', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $pinjaman = $query->get();

        $jumlahTerlambat = $pinjaman->sum(
            fn($p) => $p->jadwal()->where('status', 'terlambat')->count()
        );

        $belumTerhubung = $user->role === 'anggota'
            && ! Anggota::where('user_id', $user->id)->exists();

        return view('angsuran.index', compact('pinjaman', 'jumlahTerlambat', 'belumTerhubung'));
    }

    /**
     * Bendahara mencatat pembayaran angsuran berikutnya untuk sebuah pinjaman.
     * Angsuran harus dibayar berurutan; nominalnya mengikuti jadwal.
     */
    public function bayar(Pinjaman $pinjaman): RedirectResponse
    {
        [$jenis, $pesan] = DB::transaction(function () use ($pinjaman) {
            // Kunci baris pinjaman supaya dua klik bersamaan tidak mencatat ganda
            $p = Pinjaman::whereKey($pinjaman->id)->lockForUpdate()->first();

            if ($p->status !== 'disetujui' || $p->dicairkan_pada === null) {
                return ['error', 'Pinjaman ini belum dicairkan atau sudah lunas.'];
            }

            $ke = $p->angsuran()->count() + 1;

            if ($ke > $p->tenor) {
                return ['error', 'Semua angsuran pinjaman ini sudah tercatat.'];
            }

            $angsuran = new Angsuran();
            $angsuran->pinjaman_id   = $p->id;
            $angsuran->angsuran_ke   = $ke;
            $angsuran->tanggal_bayar = now()->toDateString();
            $angsuran->jumlah_bayar  = $p->nominalAngsuran($ke);
            $angsuran->dicatat_oleh  = Auth::id();
            $angsuran->save();

            if ($ke >= $p->tenor) {
                $p->status = 'lunas';
                $p->save();

                return ['success', "Angsuran ke-{$ke} tercatat. Pinjaman ini sekarang LUNAS."];
            }

            return ['success', "Angsuran ke-{$ke} berhasil dicatat."];
        });

        return back()->with($jenis, $pesan);
    }
}
