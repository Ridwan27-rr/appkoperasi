<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpananController extends Controller
{
    /**
     * Query dasar simpanan sesuai role:
     * anggota hanya melihat miliknya, role lain melihat semua.
     */
    private function queryUntuk($user)
    {
        $query = Simpanan::query();

        if ($user->role === 'anggota') {
            $query->whereHas('anggota', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query;
    }

    public function index()
    {
        $user = Auth::user();

        $simpanan = $this->queryUntuk($user)
            ->with(['anggota', 'pembuat', 'verifikator'])
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->get();

        // Ringkasan saldo: hanya simpanan yang sudah diverifikasi, per jenis
        $perJenis = $this->queryUntuk($user)
            ->where('status', 'terverifikasi')
            ->selectRaw('jenis, SUM(nominal) as total')
            ->groupBy('jenis')
            ->orderBy('jenis')
            ->pluck('total', 'jenis');

        $totalSaldo = $perJenis->sum();

        // Dropdown anggota hanya untuk bendahara (yang mencatat simpanan)
        $daftarAnggota = $user->role === 'bendahara'
            ? Anggota::orderBy('nama')->get()
            : collect();

        // Peringatan untuk anggota yang akunnya belum terhubung ke data anggota
        $belumTerhubung = $user->role === 'anggota'
            && ! Anggota::where('user_id', $user->id)->exists();

        return view('simpanan.index', compact(
            'simpanan',
            'perJenis',
            'totalSaldo',
            'daftarAnggota',
            'belumTerhubung'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'anggota_id'        => ['required', 'exists:anggota,id'],
            'jenis'             => ['required', 'string', 'max:50'],
            'nominal'           => ['required', 'numeric', 'min:1'],
            'tanggal_transaksi' => ['required', 'date'],
        ]);

        $simpanan = new Simpanan($data);
        $simpanan->status = 'menunggu';        // sesuaikan dengan nilai status di aplikasimu
        $simpanan->created_by = Auth::id();
        $simpanan->save();

        return redirect()->route('simpanan.index')
            ->with('success', 'Simpanan berhasil dicatat.');
    }

    public function verifikasi(Simpanan $simpanan): RedirectResponse
    {
        if ($simpanan->status === 'terverifikasi') {
            return back()->with('success', 'Simpanan ini sudah diverifikasi sebelumnya.');
        }

        $simpanan->status = 'terverifikasi';   // sesuaikan juga
        $simpanan->diverifikasi_oleh = Auth::id();
        $simpanan->diverifikasi_pada = now();
        $simpanan->save();

        return back()->with('success', 'Simpanan berhasil diverifikasi.');
    }
}
