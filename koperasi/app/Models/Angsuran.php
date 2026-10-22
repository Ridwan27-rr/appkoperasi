<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu baris = satu pembayaran angsuran yang sudah dicatat bendahara.
 * Jadwal (jatuh tempo & nominal) tidak disimpan, tapi dihitung dari data pinjaman
 * (lihat Pinjaman::jadwal()).
 */
class Angsuran extends Model
{
    protected $table = 'angsuran';

    // Diisi eksplisit oleh controller, bukan dari input pengguna.
    protected $fillable = [];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'jumlah_bayar'  => 'decimal:2',
        ];
    }

    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
