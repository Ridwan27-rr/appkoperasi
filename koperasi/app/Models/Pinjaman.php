<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Pinjaman extends Model
{
    protected $table = 'pinjaman';

    /**
     * Bunga standar koperasi (% per bulan, flat).
     * Dipakai untuk pengajuan oleh anggota.
     */
    public const BUNGA_DEFAULT = 1.0;

    // status, diputuskan_*, dan dicairkan_* sengaja tidak masuk fillable:
    // diisi eksplisit oleh controller, bukan dari input pengguna.
    protected $fillable = [
        'anggota_id',
        'tanggal_pinjaman',
        'jumlah_pinjaman',
        'bunga',
        'tenor',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjaman' => 'date',
            'jumlah_pinjaman'  => 'decimal:2',
            'bunga'            => 'decimal:2',
            'diputuskan_pada'  => 'datetime',
            'dicairkan_pada'   => 'datetime',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function pemutus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diputuskan_oleh');
    }

    public function pencair(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicairkan_oleh');
    }

    public function angsuran(): HasMany
    {
        return $this->hasMany(Angsuran::class)->orderBy('angsuran_ke');
    }

    /** Total bunga selama tenor (flat): pokok x bunga% x tenor bulan. */
    public function totalBunga(): float
    {
        return (float) $this->jumlah_pinjaman * ((float) $this->bunga / 100) * $this->tenor;
    }

    /** Total yang harus dibayar anggota (pokok + bunga). */
    public function totalKewajiban(): float
    {
        return (float) $this->jumlah_pinjaman + $this->totalBunga();
    }

    /** Estimasi angsuran per bulan. */
    public function angsuranPerBulan(): float
    {
        return $this->tenor > 0 ? $this->totalKewajiban() / $this->tenor : 0;
    }

    /**
     * Nominal tagihan angsuran ke-N (dibulatkan ke rupiah).
     * Angsuran terakhir menyerap selisih pembulatan supaya totalnya pas.
     */
    public function nominalAngsuran(int $ke): float
    {
        $total = $this->totalKewajiban();
        $biasa = round($total / max($this->tenor, 1));

        return $ke >= $this->tenor
            ? round($total - $biasa * ($this->tenor - 1))
            : $biasa;
    }

    /** Jatuh tempo angsuran ke-N: tanggal pencairan + N bulan. */
    public function jatuhTempo(int $ke): ?Carbon
    {
        if (! $this->dicairkan_pada) {
            return null;
        }

        return $this->dicairkan_pada->copy()->startOfDay()->addMonthsNoOverflow($ke);
    }

    /**
     * Jadwal angsuran lengkap beserta status tiap cicilan:
     * 'terbayar', 'terlambat' (lewat jatuh tempo), atau 'belum'.
     * Memakai relasi `angsuran` (sebaiknya di-eager-load).
     */
    public function jadwal(): Collection
    {
        $terbayar = $this->angsuran->keyBy('angsuran_ke');
        $hariIni = now()->startOfDay();
        $baris = collect();

        for ($ke = 1; $ke <= $this->tenor; $ke++) {
            $bayar = $terbayar->get($ke);
            $tempo = $this->jatuhTempo($ke);

            $status = $bayar
                ? 'terbayar'
                : (($tempo && $tempo->lt($hariIni)) ? 'terlambat' : 'belum');

            $baris->push([
                'ke'          => $ke,
                'jatuh_tempo' => $tempo,
                'tagihan'     => $this->nominalAngsuran($ke),
                'status'      => $status,
                'bayar'       => $bayar,
            ]);
        }

        return $baris;
    }

    public function totalTerbayar(): float
    {
        return (float) $this->angsuran->sum('jumlah_bayar');
    }

    public function sisaKewajiban(): float
    {
        return max(0, $this->totalKewajiban() - $this->totalTerbayar());
    }

    /** Nomor angsuran yang harus dibayar berikutnya (null jika sudah semua). */
    public function angsuranBerikutnya(): ?int
    {
        $berikutnya = $this->angsuran->count() + 1;

        return $berikutnya <= $this->tenor ? $berikutnya : null;
    }
}
