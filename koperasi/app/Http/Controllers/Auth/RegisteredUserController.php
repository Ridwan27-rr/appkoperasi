<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan form pendaftaran.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Simpan pendaftaran baru.
     * Akun dibuat NONAKTIF dengan role 'anggota', lalu menunggu persetujuan admin.
     * Pengguna tidak dilogin otomatis.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Role dan status diisi eksplisit di sini, bukan dari input pengguna,
        // supaya tidak ada yang bisa mendaftar langsung sebagai admin / langsung aktif.
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'anggota';
        $user->is_active = false;
        $user->save();

        return redirect()->route('login')
            ->with('status', 'Pendaftaran berhasil. Akunmu akan bisa dipakai setelah disetujui admin.');
    }
}
