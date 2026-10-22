<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();
        $staf = in_array($user->role, ['admin', 'pengurus', 'bendahara'], true);

        // Query dasar simpanan: staf melihat semua, anggota hanya miliknya
        $simpananQuery = Simpanan::query();

        if (! $staf) {
            $simpananQuery->whereHas('anggota', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $totalTerverifikasi = (clone $simpananQuery)
            ->where('status', 'terverifikasi')
            ->sum('nominal');

        $jumlahMenunggu = (clone $simpananQuery)
            ->where('status', 'menunggu')
            ->count();

        $simpananTerbaru = (clone $simpananQuery)
            ->with('anggota')
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->take(5)
            ->get();

        $totalAnggota = $staf ? Anggota::count() : null;

        return view('dashboard', compact(
            'staf',
            'totalTerverifikasi',
            'jumlahMenunggu',
            'simpananTerbaru',
            'totalAnggota'
        ));
    }
}
