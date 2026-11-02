<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Anggota::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('no_anggota', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->when($request->status, fn($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Akun ber-role anggota yang belum punya data keanggotaan
        $akunMenunggu = in_array($request->user()->role, ['admin', 'pengurus'], true)
            ? User::where('role', 'anggota')
                ->where('is_active', true)
                ->whereDoesntHave('anggota')
                ->orderBy('name')
                ->get()
            : collect();

        return view('anggota.index', compact('daftar', 'akunMenunggu'));
    }

    public function create(Request $request)
    {
        $akun = $this->akunTersedia();
        $userDipilih = $request->filled('user_id')
            ? $akun->firstWhere('id', (int) $request->user_id)
            : null;

        return view('anggota.create', compact('akun', 'userDipilih'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Anggota::create($data);

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Request $request, Anggota $anggota)
    {
        $user = $request->user();

        // Anggota biasa hanya boleh melihat profilnya sendiri
        $boleh = in_array($user->role, ['admin', 'pengurus', 'bendahara'], true)
            || $anggota->user_id === $user->id;

        abort_unless($boleh, 403);

        return view('anggota.show', compact('anggota'));
    }

    public function edit(Anggota $anggota)
    {
        $akun = $this->akunTersedia($anggota);

        return view('anggota.edit', compact('anggota', 'akun'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $data = $request->validate($this->rules($anggota));

        $anggota->update($data);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        try {
            $anggota->delete();
        } catch (QueryException $e) {
            return redirect()->route('anggota.index')
                ->with('error', 'Anggota tidak bisa dihapus karena sudah punya data simpanan atau pinjaman. Ubah statusnya menjadi nonaktif saja.');
        }

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    private function rules(?Anggota $anggota = null): array
    {
        return [
            'user_id'           => ['nullable', 'exists:users,id', Rule::unique('anggota', 'user_id')->ignore($anggota?->id)],
            'no_anggota'        => ['required', 'string', 'max:30', Rule::unique(Anggota::class)->ignore($anggota)],
            'nik'               => ['required', 'digits:16', Rule::unique(Anggota::class)->ignore($anggota)],
            'nama'              => ['required', 'string', 'max:150'],
            'jenis_kelamin'     => ['required', 'in:L,P'],
            'tempat_lahir'      => ['nullable', 'string', 'max:100'],
            'tanggal_lahir'     => ['nullable', 'date', 'before:today'],
            'alamat'            => ['required', 'string'],
            'no_hp'             => ['required', 'string', 'max:20'],
            'email'             => ['nullable', 'email', 'max:255', Rule::unique(Anggota::class)->ignore($anggota)],
            'tanggal_bergabung' => ['required', 'date'],
            'status'            => ['required', 'in:aktif,nonaktif'],
        ];
    }

    private function akunTersedia(?Anggota $anggota = null)
    {
        return User::where('role', 'anggota')
            ->where('is_active', true)
            ->where(function ($q) use ($anggota) {
                $q->whereDoesntHave('anggota');
                if ($anggota?->user_id) {
                    $q->orWhere('id', $anggota->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }
}