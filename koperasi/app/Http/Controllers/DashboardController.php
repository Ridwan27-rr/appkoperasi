<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();
        $role = $user->role;

        // Semua variabel diberi nilai awal supaya view tidak error di role mana pun
        $kartu = [];
        $peringatan = [];
        $daftarPendaftaran = collect();
        $pengajuan = collect();
        $menungguCair = collect();
        $simpananMenunggu = collect();
        $simpananTerbaru = collect();
        $pinjamanSaya = collect();

        if ($role === 'admin') {
            $aktif = $this->pinjamanAktif();
            $stat = $this->statistikAngsuran($aktif);

            $queryPendaftar = User::where('role', 'anggota')->where('is_active', false);
            $jumlahPendaftar = (clone $queryPendaftar)->count();
            $daftarPendaftaran = (clone $queryPendaftar)->latest()->take(5)->get();

            $kartu = [
                [
                    'label' => 'Pendaftaran menunggu',
                    'ikon'  => 'bi-person-plus',
                    'nilai' => (string) $jumlahPendaftar,
                    'warna' => $jumlahPendaftar > 0 ? 'text-warning' : '',
                    'href'  => route('pendaftaran.index'),
                ],
                [
                    'label' => 'Total anggota',
                    'ikon'  => 'bi-people',
                    'nilai' => (string) Anggota::count(),
                    'href'  => route('anggota.index'),
                ],
                [
                    'label' => 'Simpanan terverifikasi',
                    'ikon'  => 'bi-piggy-bank',
                    'nilai' => $this->rp(Simpanan::where('status', 'terverifikasi')->sum('nominal')),
                    'href'  => route('laporan.index'),
                ],
                [
                    'label' => 'Pinjaman aktif',
                    'ikon'  => 'bi-cash-stack',
                    'nilai' => (string) $aktif->count(),
                    'sub'   => 'Sisa ' . $this->rp($aktif->sum(fn ($p) => $p->sisaKewajiban())),
                    'href'  => route('pinjaman.index'),
                ],
                [
                    'label' => 'Angsuran terlambat',
                    'ikon'  => 'bi-exclamation-triangle',
                    'nilai' => (string) $stat['terlambat'],
                    'warna' => $stat['terlambat'] > 0 ? 'text-danger' : '',
                    'href'  => route('laporan.index'),
                ],
            ];

            $peringatan = $this->peringatanTunggakan($stat);
        } elseif ($role === 'pengurus') {
            $aktif = $this->pinjamanAktif();
            $stat = $this->statistikAngsuran($aktif);

            $jumlahPengajuan = Pinjaman::where('status', 'diajukan')->count();
            $pengajuan = Pinjaman::with('anggota')
                ->where('status', 'diajukan')
                ->oldest('id')
                ->take(5)
                ->get();

            $kartu = [
                [
                    'label' => 'Pengajuan menunggu persetujuan',
                    'ikon'  => 'bi-hourglass-split',
                    'nilai' => (string) $jumlahPengajuan,
                    'warna' => $jumlahPengajuan > 0 ? 'text-warning' : '',
                    'href'  => route('pinjaman.index'),
                ],
                [
                    'label' => 'Pinjaman aktif',
                    'ikon'  => 'bi-cash-stack',
                    'nilai' => (string) $aktif->count(),
                    'sub'   => 'Sisa ' . $this->rp($aktif->sum(fn ($p) => $p->sisaKewajiban())),
                    'href'  => route('pinjaman.index'),
                ],
                [
                    'label' => 'Total anggota',
                    'ikon'  => 'bi-people',
                    'nilai' => (string) Anggota::count(),
                    'href'  => route('anggota.index'),
                ],
                [
                    'label' => 'Angsuran terlambat',
                    'ikon'  => 'bi-exclamation-triangle',
                    'nilai' => (string) $stat['terlambat'],
                    'warna' => $stat['terlambat'] > 0 ? 'text-danger' : '',
                    'href'  => route('laporan.index'),
                ],
            ];

            $peringatan = $this->peringatanTunggakan($stat);
        } elseif ($role === 'bendahara') {
            $aktif = $this->pinjamanAktif();
            $stat = $this->statistikAngsuran($aktif);

            $jumlahSimpananMenunggu = Simpanan::where('status', 'menunggu')->count();
            $jumlahMenungguCair = Pinjaman::where('status', 'disetujui')->whereNull('dicairkan_pada')->count();

            $simpananMenunggu = Simpanan::with('anggota')
                ->where('status', 'menunggu')
                ->oldest('tanggal_transaksi')
                ->take(5)
                ->get();

            $menungguCair = Pinjaman::with('anggota')
                ->where('status', 'disetujui')
                ->whereNull('dicairkan_pada')
                ->oldest('diputuskan_pada')
                ->take(5)
                ->get();

            // Kas masuk bulan ini = simpanan terverifikasi + angsuran yang diterima
            $awalBulan = now()->startOfMonth()->toDateString();
            $hariIni = now()->toDateString();

            $kasMasuk = Simpanan::where('status', 'terverifikasi')
                    ->whereDate('tanggal_transaksi', '>=', $awalBulan)
                    ->whereDate('tanggal_transaksi', '<=', $hariIni)
                    ->sum('nominal')
                + Angsuran::whereDate('tanggal_bayar', '>=', $awalBulan)
                    ->whereDate('tanggal_bayar', '<=', $hariIni)
                    ->sum('jumlah_bayar');

            $kartu = [
                [
                    'label' => 'Simpanan menunggu verifikasi',
                    'ikon'  => 'bi-patch-check',
                    'nilai' => (string) $jumlahSimpananMenunggu,
                    'warna' => $jumlahSimpananMenunggu > 0 ? 'text-warning' : '',
                    'href'  => route('simpanan.index'),
                ],
                [
                    'label' => 'Pinjaman menunggu pencairan',
                    'ikon'  => 'bi-wallet2',
                    'nilai' => (string) $jumlahMenungguCair,
                    'warna' => $jumlahMenungguCair > 0 ? 'text-warning' : '',
                    'href'  => route('pinjaman.index'),
                ],
                [
                    'label' => 'Jatuh tempo 7 hari ke depan',
                    'ikon'  => 'bi-calendar-event',
                    'nilai' => (string) $stat['segera'],
                    'href'  => route('angsuran.index'),
                ],
                [
                    'label' => 'Angsuran terlambat',
                    'ikon'  => 'bi-exclamation-triangle',
                    'nilai' => (string) $stat['terlambat'],
                    'warna' => $stat['terlambat'] > 0 ? 'text-danger' : '',
                    'href'  => route('angsuran.index'),
                ],
                [
                    'label' => 'Kas masuk bulan ini',
                    'ikon'  => 'bi-graph-up-arrow',
                    'nilai' => $this->rp($kasMasuk),
                    'href'  => route('laporan.index'),
                ],
            ];

            $peringatan = $this->peringatanTunggakan($stat);
        } else {
            // Anggota: hanya data miliknya sendiri
            $anggota = Anggota::where('user_id', $user->id)->first();

            if (! $anggota) {
                $peringatan[] = [
                    'type' => 'warning',
                    'teks' => 'Akunmu belum terhubung ke data anggota. Hubungi pengurus atau admin.',
                ];
            } else {
                $saldo = Simpanan::where('anggota_id', $anggota->id)
                    ->where('status', 'terverifikasi')
                    ->sum('nominal');

                $pinjamanSaya = Pinjaman::with('angsuran')
                    ->where('anggota_id', $anggota->id)
                    ->where('status', 'disetujui')
                    ->whereNotNull('dicairkan_pada')
                    ->get();

                $stat = $this->statistikAngsuran($pinjamanSaya);

                $diproses = Pinjaman::where('anggota_id', $anggota->id)
                    ->where('status', 'diajukan')
                    ->count();

                $simpananTerbaru = Simpanan::where('anggota_id', $anggota->id)
                    ->latest('tanggal_transaksi')
                    ->latest('id')
                    ->take(5)
                    ->get();

                // Cicilan terdekat yang belum dibayar (dari semua pinjaman aktif)
                $berikutnya = null;
                foreach ($pinjamanSaya as $p) {
                    foreach ($p->jadwal() as $j) {
                        if ($j['status'] !== 'terbayar') {
                            if (! $berikutnya || $j['jatuh_tempo']->lt($berikutnya['jatuh_tempo'])) {
                                $berikutnya = $j;
                            }
                            break;
                        }
                    }
                }

                $kartu = [
                    [
                        'label' => 'Saldo simpanan saya',
                    'ikon'  => 'bi-piggy-bank',
                        'nilai' => $this->rp($saldo),
                        'href'  => route('simpanan.index'),
                    ],
                    [
                        'label' => 'Sisa kewajiban pinjaman',
                    'ikon'  => 'bi-receipt',
                        'nilai' => $this->rp($pinjamanSaya->sum(fn ($p) => $p->sisaKewajiban())),
                        'sub'   => $pinjamanSaya->count() . ' pinjaman aktif',
                        'href'  => route('angsuran.index'),
                    ],
                    [
                        'label' => 'Angsuran berikutnya',
                    'ikon'  => 'bi-calendar-check',
                        'nilai' => $berikutnya ? $this->rp($berikutnya['tagihan']) : '-',
                        'sub'   => $berikutnya ? 'Jatuh tempo ' . $berikutnya['jatuh_tempo']->format('d/m/Y') : 'Tidak ada tagihan',
                        'href'  => route('angsuran.index'),
                    ],
                    [
                        'label' => 'Pengajuan diproses',
                    'ikon'  => 'bi-hourglass-split',
                        'nilai' => (string) $diproses,
                        'href'  => route('pinjaman.index'),
                    ],
                ];

                if ($stat['terlambat'] > 0) {
                    $peringatan[] = [
                        'type' => 'danger',
                        'teks' => "Kamu punya {$stat['terlambat']} angsuran yang sudah lewat jatuh tempo "
                            . '(total ' . $this->rp($stat['nominalTerlambat']) . '). Segera hubungi bendahara.',
                    ];
                }
            }
        }

        return view('dashboard', compact(
            'role',
            'kartu',
            'peringatan',
            'daftarPendaftaran',
            'pengajuan',
            'menungguCair',
            'simpananMenunggu',
            'simpananTerbaru',
            'pinjamanSaya'
        ));
    }

    /** Pinjaman yang sudah dicairkan dan belum lunas. */
    private function pinjamanAktif()
    {
        return Pinjaman::with(['anggota', 'angsuran'])
            ->where('status', 'disetujui')
            ->whereNotNull('dicairkan_pada')
            ->get();
    }

    /** Hitung angsuran terlambat dan yang jatuh tempo dalam 7 hari ke depan. */
    private function statistikAngsuran($pinjamanAktif): array
    {
        $terlambat = 0;
        $nominalTerlambat = 0;
        $segera = 0;
        $batas = now()->startOfDay()->addDays(7);

        foreach ($pinjamanAktif as $p) {
            foreach ($p->jadwal() as $j) {
                if ($j['status'] === 'terlambat') {
                    $terlambat++;
                    $nominalTerlambat += $j['tagihan'];
                } elseif ($j['status'] === 'belum' && $j['jatuh_tempo']->lte($batas)) {
                    $segera++;
                }
            }
        }

        return compact('terlambat', 'nominalTerlambat', 'segera');
    }

    private function peringatanTunggakan(array $stat): array
    {
        if ($stat['terlambat'] === 0) {
            return [];
        }

        return [[
            'type' => 'danger',
            'teks' => "Ada {$stat['terlambat']} angsuran menunggak dengan total "
                . $this->rp($stat['nominalTerlambat']) . '.',
        ]];
    }

    private function rp($nilai): string
    {
        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }
}