<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class LaporanKeuanganController extends Controller
{
    // Pengurus dan Pengasuh boleh melihat laporan
    private function cekAkses()
    {
        if (
            !session()->has('id_user') ||
            !in_array(session('role'), ['pengurus', 'pengasuh'])
        ) {
            abort(403, 'Anda tidak memiliki akses ke laporan keuangan.');
        }
    }

    public function index(Request $request)
    {
        $this->cekAkses();

        // ==========================================
        // FILTER LAPORAN
        // ==========================================

        $mode = $request->query('mode', 'bulanan');

        if (!in_array($mode, ['bulanan', 'tahunan'])) {
            $mode = 'bulanan';
        }

        $bulan = (int) $request->query('bulan', date('n'));
        $tahun = (int) $request->query('tahun', date('Y'));

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('n');
        }

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        // ==========================================
        // MENENTUKAN PERIODE
        // ==========================================

        if ($mode === 'bulanan') {
            $mulai = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $selesai = $mulai->copy()->endOfMonth();

            $namaBulan = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember',
            ];

            $judulPeriode = $namaBulan[$bulan] . ' ' . $tahun;
        } else {
            $mulai = Carbon::create($tahun, 1, 1)->startOfDay();
            $selesai = Carbon::create($tahun, 12, 31)->endOfDay();

            $judulPeriode = 'Tahun ' . $tahun;
        }

        $tanggalMulai = $mulai->toDateString();
        $tanggalSelesai = $selesai->toDateString();

        // ==========================================
        // SALDO AWAL
        // ==========================================

        $saldoAwal = DB::table('transaksi_keuangan')
            ->whereDate('tanggal_transaksi', '<', $tanggalMulai)
            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN tipe = 'pemasukan' THEN nominal
                            WHEN tipe = 'pengeluaran' THEN -nominal
                            ELSE 0
                        END
                    ), 0
                ) AS saldo
            ")
            ->value('saldo');

        $saldoAwal = (float) $saldoAwal;

        // ==========================================
        // TOTAL PEMASUKAN DAN PENGELUARAN
        // ==========================================

        $ringkasan = DB::table('transaksi_keuangan')
            ->whereBetween('tanggal_transaksi', [
                $tanggalMulai,
                $tanggalSelesai
            ])
            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE WHEN tipe = 'pemasukan'
                        THEN nominal ELSE 0 END
                    ), 0
                ) AS pemasukan,

                COALESCE(
                    SUM(
                        CASE WHEN tipe = 'pengeluaran'
                        THEN nominal ELSE 0 END
                    ), 0
                ) AS pengeluaran
            ")
            ->first();

        $totalPemasukan = (float) $ringkasan->pemasukan;
        $totalPengeluaran = (float) $ringkasan->pengeluaran;

        $saldoAkhir = $saldoAwal
            + $totalPemasukan
            - $totalPengeluaran;

        // ==========================================
        // RINCIAN TRANSAKSI
        // ==========================================

        $transaksi = DB::table('transaksi_keuangan')
            ->leftJoin(
                'kategori_keuangan',
                'transaksi_keuangan.id_kategori',
                '=',
                'kategori_keuangan.id_kategori'
            )
            ->whereBetween('transaksi_keuangan.tanggal_transaksi', [
                $tanggalMulai,
                $tanggalSelesai
            ])
            ->select(
                'transaksi_keuangan.*',
                'kategori_keuangan.nama_kategori'
            )
            ->orderBy('transaksi_keuangan.tanggal_transaksi')
            ->orderBy('transaksi_keuangan.id_transaksi')
            ->get();

        // ==========================================
        // RINCIAN PEMASUKAN PER KATEGORI
        // ==========================================

        $rincianPemasukan = DB::table('transaksi_keuangan')
            ->leftJoin(
                'kategori_keuangan',
                'transaksi_keuangan.id_kategori',
                '=',
                'kategori_keuangan.id_kategori'
            )
            ->where('transaksi_keuangan.tipe', 'pemasukan')
            ->whereBetween('transaksi_keuangan.tanggal_transaksi', [
                $tanggalMulai,
                $tanggalSelesai
            ])
            ->selectRaw("
                COALESCE(
                    kategori_keuangan.nama_kategori,
                    'Tanpa kategori'
                ) AS kategori,
                SUM(transaksi_keuangan.nominal) AS total
            ")
            ->groupBy('kategori_keuangan.nama_kategori')
            ->orderByDesc('total')
            ->get();

        // ==========================================
        // RINCIAN PENGELUARAN PER KATEGORI
        // ==========================================

        $rincianPengeluaran = DB::table('transaksi_keuangan')
            ->leftJoin(
                'kategori_keuangan',
                'transaksi_keuangan.id_kategori',
                '=',
                'kategori_keuangan.id_kategori'
            )
            ->where('transaksi_keuangan.tipe', 'pengeluaran')
            ->whereBetween('transaksi_keuangan.tanggal_transaksi', [
                $tanggalMulai,
                $tanggalSelesai
            ])
            ->selectRaw("
                COALESCE(
                    kategori_keuangan.nama_kategori,
                    'Tanpa kategori'
                ) AS kategori,
                SUM(transaksi_keuangan.nominal) AS total
            ")
            ->groupBy('kategori_keuangan.nama_kategori')
            ->orderByDesc('total')
            ->get();

        // ==========================================
        // RINGKASAN TAGIHAN
        // ==========================================

        $pembayaranPerTagihan = DB::table('detail_tagihan')
            ->select(
                'id_tagihan',
                DB::raw('SUM(COALESCE(jumlah_terbayar, 0)) AS sudah_dibayar')
            )
            ->groupBy('id_tagihan');

        $ringkasanTagihan = DB::table('tagihan')
            ->leftJoinSub(
                $pembayaranPerTagihan,
                'rincian_bayar',
                function ($join) {
                    $join->on(
                        'tagihan.id_tagihan',
                        '=',
                        'rincian_bayar.id_tagihan'
                    );
                }
            )
            ->whereBetween('tagihan.tanggal_dibuat', [
                $tanggalMulai,
                $tanggalSelesai
            ])
            ->selectRaw("
                COALESCE(SUM(tagihan.total_tagihan), 0)
                    AS total_tagihan,

                COALESCE(SUM(rincian_bayar.sudah_dibayar), 0)
                    AS sudah_dibayar,

                COALESCE(
                    SUM(
                        GREATEST(
                            COALESCE(tagihan.total_tagihan, 0) -
                            COALESCE(rincian_bayar.sudah_dibayar, 0),
                            0
                        )
                    ), 0
                ) AS belum_dibayar
            ")
            ->first();

        // ==========================================
        // REKAP TAHUNAN JANUARI - DESEMBER
        // ==========================================

        $rekapBulanan = collect();

        if ($mode === 'tahunan') {

            $dataBulanan = DB::table('transaksi_keuangan')
                ->whereYear('tanggal_transaksi', $tahun)
                ->selectRaw("
                    MONTH(tanggal_transaksi) AS bulan,

                    COALESCE(
                        SUM(
                            CASE WHEN tipe = 'pemasukan'
                            THEN nominal ELSE 0 END
                        ), 0
                    ) AS pemasukan,

                    COALESCE(
                        SUM(
                            CASE WHEN tipe = 'pengeluaran'
                            THEN nominal ELSE 0 END
                        ), 0
                    ) AS pengeluaran
                ")
                ->groupBy(DB::raw('MONTH(tanggal_transaksi)'))
                ->get()
                ->keyBy('bulan');

            $namaBulan = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember',
            ];

            foreach ($namaBulan as $nomor => $nama) {

                $data = $dataBulanan->get($nomor);

                $pemasukan = (float) ($data->pemasukan ?? 0);
                $pengeluaran = (float) ($data->pengeluaran ?? 0);

                $rekapBulanan->push((object) [
                    'bulan' => $nama,
                    'pemasukan' => $pemasukan,
                    'pengeluaran' => $pengeluaran,

                    // Nama saldo ini digunakan oleh Blade kamu
                    'saldo' => $pemasukan - $pengeluaran,
                ]);
            }
        }

        // ==========================================
        // TAMPILKAN HALAMAN
        // ==========================================

        return view('dashboard.laporan-keuangan', compact(
            'mode',
            'bulan',
            'tahun',
            'judulPeriode',
            'saldoAwal',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'transaksi',
            'rincianPemasukan',
            'rincianPengeluaran',
            'ringkasanTagihan',
            'rekapBulanan'
        ));
    }

    // ==========================================
    // EKSPOR LAPORAN CSV
    // ==========================================

    public function export(Request $request)
    {
        $this->cekAkses();

        $mode = $request->query('mode', 'bulanan');

        if (!in_array($mode, ['bulanan', 'tahunan'])) {
            $mode = 'bulanan';
        }

        $bulan = (int) $request->query('bulan', date('n'));
        $tahun = (int) $request->query('tahun', date('Y'));

        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('n');
        }

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $query = DB::table('transaksi_keuangan')
            ->leftJoin(
                'kategori_keuangan',
                'transaksi_keuangan.id_kategori',
                '=',
                'kategori_keuangan.id_kategori'
            )
            ->whereYear(
                'transaksi_keuangan.tanggal_transaksi',
                $tahun
            );

        if ($mode === 'bulanan') {
            $query->whereMonth(
                'transaksi_keuangan.tanggal_transaksi',
                $bulan
            );
        }

        $data = $query
            ->select(
                'transaksi_keuangan.tanggal_transaksi',
                'transaksi_keuangan.tipe',
                'kategori_keuangan.nama_kategori',
                'transaksi_keuangan.sumber',
                'transaksi_keuangan.nominal',
                'transaksi_keuangan.keterangan'
            )
            ->orderBy('transaksi_keuangan.tanggal_transaksi')
            ->get();

        $namaFile = $mode === 'bulanan'
            ? "laporan-keuangan-{$tahun}-{$bulan}.csv"
            : "laporan-keuangan-tahunan-{$tahun}.csv";

        return response()->streamDownload(function () use ($data) {

            $file = fopen('php://output', 'w');

            // Supaya tulisan terbaca dengan benar di Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Tanggal',
                'Tipe',
                'Kategori',
                'Sumber',
                'Nominal',
                'Keterangan'
            ], ';');

            foreach ($data as $row) {
                fputcsv($file, [
                    $row->tanggal_transaksi,
                    $row->tipe,
                    $row->nama_kategori,
                    $row->sumber,
                    $row->nominal,
                    $row->keterangan
                ], ';');
            }

            fclose($file);

        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
