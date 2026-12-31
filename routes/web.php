
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\LaporanKeuanganController;

// ==========================================
// HALAMAN LOGIN
// ==========================================

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// ==========================================
// PENDAFTARAN WALI SANTRI
// ==========================================

Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.process');

// ==========================================
// DASHBOARD BERDASARKAN ROLE
// ==========================================

Route::get('/dashboard', function (Request $request) {

    if (!session()->has('id_user')) {
        return redirect()->route('login');
    }

    $role = session('role');

    // --------------------------------------
    // DASHBOARD WALI SANTRI
    // --------------------------------------

    if ($role == 'wali_santri') {

        $user = DB::table('users')
            ->where('id_user', session('id_user'))
            ->where('role', 'wali_santri')
            ->first();

        $santri = collect();

        if ($user && $user->id_santri) {
            $santri = DB::table('santri')
                ->where('id_santri', $user->id_santri)
                ->select(
                    'id_santri',
                    'nis',
                    'nama_santri',
                    'kamar',
                    'status',
                    'tanggal_nonaktif'
                )
                ->get();
        }

        return view('dashboard.walisantri', compact('santri'));
    }

    // --------------------------------------
    // DASHBOARD PENGURUS DAN PENGASUH
    // --------------------------------------

    if (in_array($role, ['pengurus', 'pengasuh'])) {

        // Jumlah santri aktif
        $jumlahSantri = DB::table('santri')
            ->where('status', 'aktif')
            ->count();

        // Pembayaran menunggu verifikasi
        $pembayaranMasuk = DB::table('pembayaran')
            ->where('status', 'menunggu')
            ->count();

        // Total pemasukan
        $totalPemasukan = DB::table('transaksi_keuangan')
            ->where('tipe', 'pemasukan')
            ->sum('nominal');

        // Total pengeluaran
        $totalPengeluaran = DB::table('transaksi_keuangan')
            ->where('tipe', 'pengeluaran')
            ->sum('nominal');

        // Saldo kas
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        // ----------------------------------
        // PILIHAN TAHUN AJARAN
        // ----------------------------------

        $tahunSekarang = (int) date('Y');
        $bulanSekarang = (int) date('n');

        $tahunAwalSekarang = $bulanSekarang >= 5
            ? $tahunSekarang
            : $tahunSekarang - 1;

        $tahunAjaranDefault = $tahunAwalSekarang . '/' . ($tahunAwalSekarang + 1);

        $tahunAjaran = $request->query(
            'tahun_ajaran',
            $tahunAjaranDefault
        );

        if (
            !preg_match('/^\d{4}\/\d{4}$/', $tahunAjaran) ||
            ((int) substr($tahunAjaran, 5, 4)) !==
            ((int) substr($tahunAjaran, 0, 4)) + 1
        ) {
            $tahunAjaran = $tahunAjaranDefault;
        }

        $tahunAwal = (int) substr($tahunAjaran, 0, 4);
        $tahunAkhir = $tahunAwal + 1;

        $tanggalMulai = Carbon::create($tahunAwal, 5, 1)->startOfDay();
        $tanggalSelesai = Carbon::create($tahunAkhir, 4, 30)->endOfDay();

        // ----------------------------------
        // LABEL BULAN MEI - APRIL
        // ----------------------------------

        $namaBulan = [
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember',
            'Januari', 'Februari', 'Maret', 'April'
        ];

        $grafikPemasukan = array_fill(0, 12, 0);
        $grafikPengeluaran = array_fill(0, 12, 0);

        // ----------------------------------
        // DATA GRAFIK TRANSAKSI
        // ----------------------------------

        $transaksiBulanan = DB::table('transaksi_keuangan')
            ->selectRaw('
                MONTH(tanggal_transaksi) AS bulan,
                tipe,
                SUM(nominal) AS total
            ')
            ->whereBetween('tanggal_transaksi', [
                $tanggalMulai->toDateString(),
                $tanggalSelesai->toDateString()
            ])
            ->whereIn('tipe', ['pemasukan', 'pengeluaran'])
            ->groupBy(
                DB::raw('MONTH(tanggal_transaksi)'),
                'tipe'
            )
            ->get();

        foreach ($transaksiBulanan as $transaksi) {

            $bulan = (int) $transaksi->bulan;

            $index = ($bulan >= 5 && $bulan <= 12)
                ? $bulan - 5
                : $bulan + 7;

            if ($transaksi->tipe == 'pemasukan') {
                $grafikPemasukan[$index] = (float) $transaksi->total;
            }

            if ($transaksi->tipe == 'pengeluaran') {
                $grafikPengeluaran[$index] = (float) $transaksi->total;
            }
        }

        // ----------------------------------
        // PILIHAN TAHUN AJARAN
        // ----------------------------------

        $tahunAjaranOptions = [];

        for (
            $tahun = $tahunAwalSekarang - 2;
            $tahun <= $tahunAwalSekarang + 2;
            $tahun++
        ) {
            $tahunAjaranOptions[] = $tahun . '/' . ($tahun + 1);
        }

        if (!in_array($tahunAjaran, $tahunAjaranOptions)) {
            $tahunAjaranOptions[] = $tahunAjaran;
            sort($tahunAjaranOptions);
        }

        // ----------------------------------
        // SISA TANGGUNGAN TAGIHAN
        // ----------------------------------

        $sisaTanggungan = DB::table('detail_tagihan')
            ->join(
                'tagihan',
                'detail_tagihan.id_tagihan',
                '=',
                'tagihan.id_tagihan'
            )
            ->where('tagihan.status', '!=', 'lunas')
            ->sum(DB::raw(
                'GREATEST(detail_tagihan.nominal - COALESCE(detail_tagihan.jumlah_terbayar, 0), 0)'
            ));

        // ----------------------------------
        // PEMBAYARAN TERBARU
        // ----------------------------------

        $pembayaranTerbaru = DB::table('pembayaran')
            ->leftJoin(
                'santri',
                'pembayaran.id_santri',
                '=',
                'santri.id_santri'
            )
            ->select(
                'pembayaran.*',
                'santri.nama_santri',
                'santri.kamar'
            )
            ->orderByDesc('pembayaran.tanggal_pembayaran')
            ->limit(5)
            ->get();

        // ----------------------------------
        // TAGIHAN TERBARU
        // ----------------------------------

        $tagihanTerbaru = DB::table('tagihan')
            ->join(
                'santri',
                'tagihan.id_santri',
                '=',
                'santri.id_santri'
            )
            ->join(
                'jenis_tagihan',
                'tagihan.id_jenis',
                '=',
                'jenis_tagihan.id_jenis'
            )
            ->select(
                'tagihan.*',
                'santri.nama_santri',
                'jenis_tagihan.nama_jenis'
            )
            ->orderByDesc('tagihan.tanggal_dibuat')
            ->limit(5)
            ->get();

        // Pengurus dan Pengasuh menggunakan data yang sama,
        // tetapi masing-masing mempunyai file dashboard sendiri.
        $dataDashboard = compact(
            'jumlahSantri',
            'pembayaranMasuk',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'sisaTanggungan',
            'tagihanTerbaru',
            'pembayaranTerbaru',
            'namaBulan',
            'grafikPemasukan',
            'grafikPengeluaran',
            'tahunAjaran',
            'tahunAjaranOptions'
        );

        if ($role == 'pengurus') {
            return view('dashboard.pengurus', $dataDashboard);
        }

        return view('dashboard.pengasuh', $dataDashboard);
    }

    // --------------------------------------
    // ROLE TIDAK DIKENAL
    // --------------------------------------

    session()->flush();

    return redirect()->route('login');

})->name('dashboard');

// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// TAGIHAN
// ==========================================

Route::get('/generate-tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
Route::post('/generate-tagihan', [TagihanController::class, 'generate'])->name('tagihan.generate');
Route::get('/tagihan-wali', [TagihanController::class, 'waliIndex'])->name('tagihan.wali');

Route::post('/generate-tagihan-rutin', [TagihanController::class, 'generateRutin'])
    ->name('tagihan.generate-rutin');

Route::put('/jenis-tagihan/{id}', [TagihanController::class, 'updateJenis'])
    ->name('tagihan.jenis.update');

Route::post('/jenis-tagihan/{id}/komponen', [TagihanController::class, 'storeKomponen'])
    ->name('tagihan.komponen.store');

Route::put('/komponen-tagihan/{id}', [TagihanController::class, 'updateKomponen'])
    ->name('tagihan.komponen.update');

Route::delete('/komponen-tagihan/{id}', [TagihanController::class, 'destroyKomponen'])
    ->name('tagihan.komponen.destroy');

// ==========================================
// PEMBAYARAN
// ==========================================

Route::get('/metode-pembayaran', [TagihanController::class, 'metodePembayaran'])
    ->name('pembayaran.metode');

Route::post('/konfirmasi-pembayaran', [TagihanController::class, 'konfirmasiPembayaran'])
    ->name('pembayaran.konfirmasi');

Route::post('/pembayaran', [TagihanController::class, 'simpanPembayaran'])
    ->name('pembayaran.simpan');

// ==========================================
// PENGELOLAAN DATA SANTRI
// ==========================================

Route::get('/data-santri', [SantriController::class, 'index'])->name('santri.index');
Route::get('/data-santri/tambah', [SantriController::class, 'create'])->name('santri.create');
Route::post('/data-santri', [SantriController::class, 'store'])->name('santri.store');
Route::get('/data-santri/{id}/edit', [SantriController::class, 'edit'])->name('santri.edit');
Route::put('/data-santri/{id}', [SantriController::class, 'update'])->name('santri.update');
Route::patch('/data-santri/{id}/status', [SantriController::class, 'updateStatus'])->name('santri.status');

// ==========================================
// PEMERIKSAAN PEMBAYARAN PENGURUS
// ==========================================

Route::get('/pembayaran-pengurus', [TagihanController::class, 'pembayaranPengurus'])
    ->name('pembayaran.pengurus');

Route::post('/pembayaran-pengurus/{id}/proses', [TagihanController::class, 'prosesPembayaran'])
    ->name('pembayaran.proses');

// ==========================================
// PENGELOLAAN PENGELUARAN
// ==========================================

Route::get('/pengelolaan-pengeluaran', [PengeluaranController::class, 'index'])
    ->name('pengeluaran.index');

Route::post('/pengelolaan-pengeluaran', [PengeluaranController::class, 'store'])
    ->name('pengeluaran.store');

Route::delete('/pengelolaan-pengeluaran/{id}', [PengeluaranController::class, 'destroy'])
    ->name('pengeluaran.destroy');

// ==========================================
// LAPORAN KEUANGAN
// ==========================================

Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])
    ->name('laporan-keuangan.index');

Route::get('/laporan-keuangan/export', [LaporanKeuanganController::class, 'export'])
    ->name('laporan-keuangan.export');
