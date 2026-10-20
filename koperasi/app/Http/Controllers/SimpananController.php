<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpananController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Simpanan::with(['anggota', 'pembuat', 'verifikator'])
            ->latest('tanggal_transaksi')
            ->latest('id');

        // Anggota biasa hanya boleh melihat simpanan miliknya sendiri
        if ($user->role === 'anggota') {
            $query->whereHas('anggota', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $simpanan = $query->get();

        // Daftar anggota untuk dropdown form (hanya dipakai admin & bendahara)
        $daftarAnggota = in_array($user->role, ['admin', 'bendahara'], true)
            ? Anggota::orderBy('nama')->get()
            : collect();

        return view('simpanan.index', compact('simpanan', 'daftarAnggota'));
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
