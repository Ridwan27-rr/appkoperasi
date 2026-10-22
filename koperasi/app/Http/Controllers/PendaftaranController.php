<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftar = User::where('role', 'anggota')
            ->where('is_active', false)
            ->latest()
            ->get();

        // Data anggota yang belum terhubung ke akun mana pun
        $anggotaTersedia = Anggota::whereNull('user_id')
            ->orderBy('nama')
            ->get();

        return view('pendaftaran.index', compact('pendaftar', 'anggotaTersedia'));
    }

    public function setujui(Request $request, User $user): RedirectResponse
    {
        if ($user->role !== 'anggota' || $user->is_active) {
            return back()->with('error', 'Akun ini tidak sedang menunggu persetujuan.');
        }

        $data = $request->validate([
            'anggota_id' => ['nullable', 'exists:anggota,id'],
        ]);

        $tertaut = false;

        DB::transaction(function () use ($user, $data, &$tertaut) {
            $user->is_active = true;
            $user->save();

            // Hubungkan akun ke data anggota (hanya jika data itu belum punya akun)
            if (! empty($data['anggota_id'])) {
                $tertaut = Anggota::whereKey($data['anggota_id'])
                    ->whereNull('user_id')
                    ->update(['user_id' => $user->id]) > 0;
            }
        });

        $pesan = "Akun {$user->name} berhasil diaktifkan.";

        if (! empty($data['anggota_id']) && ! $tertaut) {
            $pesan .= ' Data anggota yang dipilih ternyata sudah terhubung ke akun lain, jadi tidak ditautkan.';
        } elseif (empty($data['anggota_id'])) {
            $pesan .= ' Akun ini belum dihubungkan ke data anggota.';
        }

        return back()->with('success', $pesan);
    }

    public function tolak(User $user): RedirectResponse
    {
        // Hanya akun anggota nonaktif yang belum terhubung ke data anggota yang boleh dihapus
        if (
            $user->role !== 'anggota'
            || $user->is_active
            || Anggota::where('user_id', $user->id)->exists()
        ) {
            return back()->with('error', 'Akun ini tidak bisa ditolak dari halaman ini.');
        }

        $user->delete();

        return back()->with('success', 'Pendaftaran ditolak dan akun dihapus.');
    }
    
}
