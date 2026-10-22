<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pinjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PinjamanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Pinjaman::with(['anggota', 'pemutus', 'pencair'])->latest('id');

        // Anggota hanya melihat pinjaman miliknya sendiri
        if ($user->role === 'anggota') {
            $query->whereHas('anggota', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $pinjaman = $query->get();

        return view('pinjaman.index', compact('pinjaman'));
    }

    /**
     * Pengajuan mandiri oleh anggota (route dibatasi role:anggota).
     * Bunga ditetapkan koperasi, bukan dari input.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $anggota = Anggota::where('user_id', $user->id)->first();

        if (! $anggota) {
            return back()
                ->withErrors(['anggota_id' => 'Akunmu belum terhubung ke data anggota. Hubungi pengurus.'])
                ->withInput();
        }

        $data = $request->validate([
            'jumlah_pinjaman'  => ['required', 'numeric', 'min:1'],
            'tenor'            => ['required', 'integer', 'min:1', 'max:120'],
            'tanggal_pinjaman' => ['required', 'date'],
        ]);

        $data['anggota_id'] = $anggota->id;
        $data['bunga'] = Pinjaman::BUNGA_DEFAULT;

        Pinjaman::create($data); // status otomatis 'diajukan' (default di database)

        return redirect()->route('pinjaman.index')
            ->with('success', 'Pengajuan pinjaman berhasil dicatat dan menunggu persetujuan pengurus.');
    }

    public function setujui(Pinjaman $pinjaman): RedirectResponse
    {
        // Update bersyarat: hanya berhasil kalau status masih 'diajukan'
        $berhasil = Pinjaman::whereKey($pinjaman->id)
            ->where('status', 'diajukan')
            ->update([
                'status'          => 'disetujui',
                'diputuskan_oleh' => Auth::id(),
                'diputuskan_pada' => now(),
            ]);

        return $berhasil
            ? back()->with('success', 'Pinjaman disetujui. Menunggu pencairan oleh bendahara.')
            : back()->with('error', 'Pinjaman ini sudah diproses sebelumnya.');
    }

    public function tolak(Pinjaman $pinjaman): RedirectResponse
    {
        $berhasil = Pinjaman::whereKey($pinjaman->id)
            ->where('status', 'diajukan')
            ->update([
                'status'          => 'ditolak',
                'diputuskan_oleh' => Auth::id(),
                'diputuskan_pada' => now(),
            ]);

        return $berhasil
            ? back()->with('success', 'Pengajuan pinjaman ditolak.')
            : back()->with('error', 'Pinjaman ini sudah diproses sebelumnya.');
    }

    public function cairkan(Pinjaman $pinjaman): RedirectResponse
    {
        // Hanya pinjaman yang sudah disetujui dan belum pernah dicairkan
        $berhasil = Pinjaman::whereKey($pinjaman->id)
            ->where('status', 'disetujui')
            ->whereNull('dicairkan_pada')
            ->update([
                'dicairkan_oleh' => Auth::id(),
                'dicairkan_pada' => now(),
            ]);

        // TODO (modul Angsuran): setelah dicairkan, buat jadwal angsuran otomatis di sini.

        return $berhasil
            ? back()->with('success', 'Dana pinjaman berhasil dicairkan.')
            : back()->with('error', 'Pinjaman ini tidak bisa dicairkan (belum disetujui atau sudah dicairkan).');
    }
}
