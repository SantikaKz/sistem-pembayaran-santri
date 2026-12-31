<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TagihanController extends Controller
{
    // =========================================
    // HALAMAN PENGELOLAAN TAGIHAN
    // =========================================

    public function index()
    {
        // Tidak ada generate otomatis saat halaman dibuka.
        $jumlahOtomatis = session('jumlah_tagihan_dibuat', 0);

        $jenisTagihan = DB::table('jenis_tagihan')
            ->leftJoin('komponen_tagihan', 'jenis_tagihan.id_jenis', '=', 'komponen_tagihan.id_jenis')
            ->select(
                'jenis_tagihan.id_jenis',
                'jenis_tagihan.nama_jenis',
                'jenis_tagihan.keterangan',
                DB::raw('COALESCE(SUM(komponen_tagihan.nominal), 0) as total_nominal')
            )
            ->groupBy(
                'jenis_tagihan.id_jenis',
                'jenis_tagihan.nama_jenis',
                'jenis_tagihan.keterangan'
            )
            ->orderBy('jenis_tagihan.id_jenis')
            ->get();

        foreach ($jenisTagihan as $jenis) {
            $jenis->komponen = DB::table('komponen_tagihan')
                ->where('id_jenis', $jenis->id_jenis)
                ->orderBy('id_komponen')
                ->get();
        }

        return view('dashboard.generate-tagihan', compact(
            'jenisTagihan',
            'jumlahOtomatis'
        ));
    }

    // =========================================
    // GENERATE TAGIHAN RUTIN SECARA MANUAL
    // =========================================

    public function generateRutin()
    {
        if (!session()->has('id_user') || session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        $sekarang = Carbon::now('Asia/Jakarta');

        $tahunAjaran = (int) $sekarang->format('Y');

        if ((int) $sekarang->format('n') < 5) {
            $tahunAjaran--;
        }

        $santri = DB::table('santri')
            ->where('status', 'aktif')
            ->get();

        if ($santri->isEmpty()) {
            return back()->with('error', 'Belum ada santri aktif.');
        }

        $jumlah = 0;

        DB::transaction(function () use ($santri, $tahunAjaran, $sekarang, &$jumlah) {

            // Syahriah: Mei sampai April.
            $syahriah = DB::table('jenis_tagihan')
                ->whereRaw('LOWER(nama_jenis) = ?', ['syahriah'])
                ->first();

            if ($syahriah) {
                $komponen = DB::table('komponen_tagihan')
                    ->where('id_jenis', $syahriah->id_jenis)
                    ->get();

                if ($komponen->isNotEmpty()) {
                    $bulanIndonesia = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                        4 => 'April', 5 => 'Mei', 6 => 'Juni',
                        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                    ];

                    $awal = Carbon::create($tahunAjaran, 5, 1, 0, 0, 0, 'Asia/Jakarta');

                    for ($i = 0; $i < 12; $i++) {
                        $tanggal = $awal->copy()->addMonthsNoOverflow($i);
                        $periode = $bulanIndonesia[(int) $tanggal->format('n')];
                        $tahun = (int) $tanggal->format('Y');

                        $jumlah += $this->buatTagihanUntukSantri(
                            $santri,
                            $syahriah->id_jenis,
                            $periode,
                            $tahun,
                            $komponen
                        );
                    }
                }
            }

            // Semester 1 dimulai Mei.
            if ($sekarang->greaterThanOrEqualTo(
                Carbon::create($tahunAjaran, 5, 1, 0, 0, 0, 'Asia/Jakarta')
            )) {
                $semester1 = DB::table('jenis_tagihan')
                    ->whereRaw('LOWER(nama_jenis) = ?', ['semester 1'])
                    ->first();

                if ($semester1) {
                    $jumlah += $this->generateSemester(
                        $santri,
                        $semester1->id_jenis,
                        'Ganjil',
                        $tahunAjaran
                    );
                }
            }

            // Semester 2 dimulai November.
            if ($sekarang->greaterThanOrEqualTo(
                Carbon::create($tahunAjaran, 11, 1, 0, 0, 0, 'Asia/Jakarta')
            )) {
                $semester2 = DB::table('jenis_tagihan')
                    ->whereRaw('LOWER(nama_jenis) = ?', ['semester 2'])
                    ->first();

                if ($semester2) {
                    $jumlah += $this->generateSemester(
                        $santri,
                        $semester2->id_jenis,
                        'Genap',
                        $tahunAjaran
                    );
                }
            }
        });

        return redirect()->route('tagihan.index')
            ->with('success', $jumlah . ' tagihan rutin berhasil dibuat.')
            ->with('jumlah_tagihan_dibuat', $jumlah);
    }

    private function generateSemester($santri, $idJenis, $periode, $tahun)
    {
        $komponen = DB::table('komponen_tagihan')
            ->where('id_jenis', $idJenis)
            ->get();

        if ($komponen->isEmpty()) {
            return 0;
        }

        return $this->buatTagihanUntukSantri(
            $santri,
            $idJenis,
            $periode,
            $tahun,
            $komponen
        );
    }

    // =========================================
    // MEMBUAT TAGIHAN DAN SALINAN KOMPONEN
    // =========================================

    private function buatTagihanUntukSantri(
        $santri,
        $idJenis,
        $periode,
        $tahun,
        $komponen,
        $tanggalDibuat = null
    ) {
        $berhasil = 0;
        $total = $komponen->sum('nominal');

        foreach ($santri as $s) {
            $sudahAda = DB::table('tagihan')
                ->where('id_santri', $s->id_santri)
                ->where('id_jenis', $idJenis)
                ->where('periode', $periode)
                ->where('tahun', $tahun)
                ->exists();

            if ($sudahAda) {
                continue;
            }

            $idTagihan = DB::table('tagihan')->insertGetId([
                'id_santri' => $s->id_santri,
                'id_jenis' => $idJenis,
                'periode' => $periode,
                'tahun' => $tahun,
                'total_tagihan' => $total,
                'status' => 'belum_lunas',
                'tanggal_dibuat' => $tanggalDibuat ?: now('Asia/Jakarta')->toDateString(),
            ]);

            foreach ($komponen as $k) {
                DB::table('detail_tagihan')->insert([
                    'id_tagihan' => $idTagihan,
                    'id_komponen' => $k->id_komponen,
                    'nama_komponen' => $k->nama_komponen,
                    'nominal' => $k->nominal,
                    'jumlah_terbayar' => 0,
                    'status' => 'belum_bayar',
                ]);
            }

            $berhasil++;
        }

        return $berhasil;
    }

    // =========================================
    // EDIT NAMA DAN KETERANGAN JENIS TAGIHAN
    // =========================================

    public function updateJenis(Request $request, $id)
    {
        if (session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_jenis' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Nama jenis yang sudah memiliki tagihan tidak diubah,
        // agar riwayat tagihan lama tetap konsisten.
        $sudahTerbit = DB::table('tagihan')
            ->where('id_jenis', $id)
            ->exists();

        $jenis = DB::table('jenis_tagihan')
            ->where('id_jenis', $id)
            ->first();

        if (!$jenis) {
            return back()->with('error', 'Jenis tagihan tidak ditemukan.');
        }

        if ($sudahTerbit && $request->nama_jenis !== $jenis->nama_jenis) {
            return back()->with(
                'error',
                'Nama jenis tidak dapat diubah karena sudah pernah diterbitkan. Keterangan masih bisa diedit.'
            );
        }

        DB::table('jenis_tagihan')
            ->where('id_jenis', $id)
            ->update([
                'nama_jenis' => $request->nama_jenis,
                'keterangan' => $request->keterangan,
            ]);

        return back()->with('success', 'Data jenis tagihan berhasil diperbarui.');
    }

    // =========================================
    // TAMBAH KOMPONEN MASTER
    // =========================================

    public function storeKomponen(Request $request, $id)
    {
        if (session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_komponen' => 'required|string|max:150',
            'nominal' => 'required|numeric|min:0',
        ]);

        $jenis = DB::table('jenis_tagihan')->where('id_jenis', $id)->first();

        if (!$jenis) {
            return back()->with('error', 'Jenis tagihan tidak ditemukan.');
        }

        DB::table('komponen_tagihan')->insert([
            'id_jenis' => $id,
            'nama_komponen' => $request->nama_komponen,
            'nominal' => $request->nominal,
        ]);

        return back()->with('success', 'Komponen baru berhasil ditambahkan.');
    }

    // =========================================
    // EDIT KOMPONEN MASTER
    // =========================================

    public function updateKomponen(Request $request, $id)
    {
        if (session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_komponen' => 'required|string|max:150',
            'nominal' => 'required|numeric|min:0',
        ]);

        $komponen = DB::table('komponen_tagihan')
            ->where('id_komponen', $id)
            ->first();

        if (!$komponen) {
            return back()->with('error', 'Komponen tidak ditemukan.');
        }

        // Hanya master yang berubah. Salinan nama dan nominal di
        // detail_tagihan lama tidak ikut berubah.
        DB::table('komponen_tagihan')
            ->where('id_komponen', $id)
            ->update([
                'nama_komponen' => $request->nama_komponen,
                'nominal' => $request->nominal,
            ]);

        return back()->with('success', 'Komponen berhasil diperbarui.');
    }

    // =========================================
    // HAPUS KOMPONEN MASTER
    // =========================================

    public function destroyKomponen($id)
    {
        if (session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        $dipakai = DB::table('detail_tagihan')
            ->where('id_komponen', $id)
            ->exists();

        if ($dipakai) {
            return back()->with(
                'error',
                'Komponen tidak dapat dihapus karena sudah digunakan pada tagihan. Ubah nominal atau namanya saja.'
            );
        }

        DB::table('komponen_tagihan')
            ->where('id_komponen', $id)
            ->delete();

        return back()->with('success', 'Komponen berhasil dihapus.');
    }

    // =========================================
    // TAGIHAN WALI SANTRI
    // =========================================

    public function waliIndex()
    {
        $idUser = session('id_user');

        $wali = DB::table('users')
            ->where('id_user', $idUser)
            ->first();

        if (!$wali || !$wali->id_santri) {
            return back()->with('error', 'Akun wali belum terhubung dengan data santri.');
        }

        $tagihan = DB::table('tagihan')
            ->join('jenis_tagihan', 'tagihan.id_jenis', '=', 'jenis_tagihan.id_jenis')
            ->where('tagihan.id_santri', $wali->id_santri)
            ->select('tagihan.*', 'jenis_tagihan.nama_jenis')
            ->orderBy('tagihan.tahun', 'desc')
            ->get();

        $bulanIndonesia = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3,
            'April' => 4, 'Mei' => 5, 'Juni' => 6,
            'Juli' => 7, 'Agustus' => 8, 'September' => 9,
            'Oktober' => 10, 'November' => 11, 'Desember' => 12,
        ];

        $bulanSekarang = (int) now('Asia/Jakarta')->format('n');
        $tahunSekarang = (int) now('Asia/Jakarta')->format('Y');

        $tagihan = $tagihan->filter(function ($item) use (
            $bulanIndonesia, $bulanSekarang, $tahunSekarang
        ) {
            if (strtolower(trim($item->nama_jenis)) !== 'syahriah') {
                return true;
            }

            $bulanTagihan = $bulanIndonesia[$item->periode] ?? null;

            if (!$bulanTagihan) {
                return true;
            }

            $tahunTagihan = (int) $item->tahun;

            if ($tahunTagihan > $tahunSekarang) {
                return false;
            }

            if ($tahunTagihan === $tahunSekarang && $bulanTagihan > $bulanSekarang) {
                return false;
            }

            return true;
        })->values();

        foreach ($tagihan as $item) {
            $item->detail = DB::table('detail_tagihan')
                ->where('detail_tagihan.id_tagihan', $item->id_tagihan)
                ->leftJoin(
                    'komponen_tagihan',
                    'detail_tagihan.id_komponen',
                    '=',
                    'komponen_tagihan.id_komponen'
                )
                ->select(
                    'detail_tagihan.*',
                    DB::raw('COALESCE(detail_tagihan.nama_komponen, komponen_tagihan.nama_komponen) as nama_komponen')
                )
                ->get();
        }

        return view('dashboard.tagihan-wali', compact('wali', 'tagihan'));
    }

    // =========================================
    // KONFIRMASI PILIHAN PEMBAYARAN WALI
    // =========================================

    public function konfirmasiPembayaran(Request $request)
    {
        if (!session()->has('id_user') || session('role') !== 'wali_santri') {
            return redirect()->route('login');
        }

        $request->validate([
            'detail_tagihan' => 'required|array|min:1',
            'detail_tagihan.*' => 'required|integer|distinct|exists:detail_tagihan,id_detail_tagihan',
        ]);

        $wali = DB::table('users')->where('id_user', session('id_user'))->first();

        if (!$wali || !$wali->id_santri) {
            return redirect()->route('tagihan.wali')->with('error', 'Data wali tidak ditemukan.');
        }

        $pilihan = DB::table('detail_tagihan')
            ->join('tagihan', 'detail_tagihan.id_tagihan', '=', 'tagihan.id_tagihan')
            ->where('tagihan.id_santri', $wali->id_santri)
            ->whereIn('detail_tagihan.id_detail_tagihan', $request->detail_tagihan)
            ->whereColumn('detail_tagihan.jumlah_terbayar', '<', 'detail_tagihan.nominal')
            ->select('detail_tagihan.id_detail_tagihan')
            ->get();

        if ($pilihan->count() !== count($request->detail_tagihan)) {
            return redirect()->route('tagihan.wali')
                ->with('error', 'Pilihan tagihan tidak valid atau sudah lunas.');
        }

        $sudahMenunggu = DB::table('detail_pembayaran')
            ->join('pembayaran', 'detail_pembayaran.id_pembayaran', '=', 'pembayaran.id_pembayaran')
            ->whereIn('detail_pembayaran.id_detail_tagihan', $request->detail_tagihan)
            ->where('pembayaran.status', 'menunggu')
            ->exists();

        if ($sudahMenunggu) {
            return redirect()->route('tagihan.wali')
                ->with('error', 'Ada tagihan yang masih menunggu proses pembayaran.');
        }

        session([
            'pilihan_pembayaran' => $pilihan->pluck('id_detail_tagihan')->toArray()
        ]);

        return redirect()->route('pembayaran.metode');
    }

    // =========================================
    // HALAMAN METODE PEMBAYARAN
    // =========================================

    public function metodePembayaran()
    {
        if (!session()->has('id_user') || session('role') !== 'wali_santri') {
            return redirect()->route('login');
        }

        $idPilihan = session('pilihan_pembayaran');

        if (empty($idPilihan)) {
            return redirect()->route('tagihan.wali')
                ->with('error', 'Silakan pilih tagihan terlebih dahulu.');
        }

        $wali = DB::table('users')->where('id_user', session('id_user'))->first();

        if (!$wali || !$wali->id_santri) {
            return redirect()->route('tagihan.wali');
        }

        $detail = DB::table('detail_tagihan')
            ->join('tagihan', 'detail_tagihan.id_tagihan', '=', 'tagihan.id_tagihan')
            ->leftJoin('komponen_tagihan', 'detail_tagihan.id_komponen', '=', 'komponen_tagihan.id_komponen')
            ->where('tagihan.id_santri', $wali->id_santri)
            ->whereIn('detail_tagihan.id_detail_tagihan', $idPilihan)
            ->select(
                'detail_tagihan.*',
                DB::raw('COALESCE(detail_tagihan.nama_komponen, komponen_tagihan.nama_komponen) as nama_komponen'),
                'tagihan.periode',
                'tagihan.tahun'
            )
            ->get();

        $total = 0;

        foreach ($detail as $item) {
            $item->sisa = max(0, $item->nominal - $item->jumlah_terbayar);
            $total += $item->sisa;
        }

        if ($detail->isEmpty() || $total <= 0) {
            session()->forget('pilihan_pembayaran');

            return redirect()->route('tagihan.wali')
                ->with('error', 'Tagihan yang dipilih sudah tidak tersedia.');
        }

        return view('dashboard.metode-pembayaran', compact('detail', 'total'));
    }

    // =========================================
    // SIMPAN PENGAJUAN PEMBAYARAN
    // =========================================

    public function simpanPembayaran(Request $request)
    {
        if (!session()->has('id_user') || session('role') !== 'wali_santri') {
            return redirect()->route('login');
        }

        $request->validate([
            'metode' => 'required|in:transfer,tunai',
            'bukti_pembayaran' => 'required_if:metode,transfer|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'metode.required' => 'Silakan pilih metode pembayaran.',
            'bukti_pembayaran.required_if' => 'Bukti transfer wajib diunggah.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);

        $idPilihan = session('pilihan_pembayaran');

        if (empty($idPilihan)) {
            return redirect()->route('tagihan.wali')
                ->with('error', 'Pilihan tagihan tidak ditemukan.');
        }

        $wali = DB::table('users')->where('id_user', session('id_user'))->first();

        if (!$wali || !$wali->id_santri) {
            return redirect()->route('tagihan.wali');
        }

        $bukti = null;

        if ($request->metode === 'transfer') {
            $bukti = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        }

        try {
            DB::transaction(function () use ($idPilihan, $wali, $request, $bukti) {
                $detail = DB::table('detail_tagihan')
                    ->join('tagihan', 'detail_tagihan.id_tagihan', '=', 'tagihan.id_tagihan')
                    ->where('tagihan.id_santri', $wali->id_santri)
                    ->whereIn('detail_tagihan.id_detail_tagihan', $idPilihan)
                    ->select('detail_tagihan.*')
                    ->lockForUpdate()
                    ->get();

                if ($detail->count() !== count($idPilihan)) {
                    throw new \Exception('Pilihan tagihan tidak valid.');
                }

                $sudahMenunggu = DB::table('detail_pembayaran')
                    ->join('pembayaran', 'detail_pembayaran.id_pembayaran', '=', 'pembayaran.id_pembayaran')
                    ->whereIn('detail_pembayaran.id_detail_tagihan', $idPilihan)
                    ->where('pembayaran.status', 'menunggu')
                    ->exists();

                if ($sudahMenunggu) {
                    throw new \Exception('Ada tagihan yang masih menunggu proses pembayaran.');
                }

                $total = 0;

                foreach ($detail as $item) {
                    $sisa = max(0, $item->nominal - $item->jumlah_terbayar);

                    if ($sisa <= 0) {
                        throw new \Exception('Ada tagihan yang sudah lunas.');
                    }

                    $total += $sisa;
                }

                $idPembayaran = DB::table('pembayaran')->insertGetId([
                    'id_santri' => $wali->id_santri,
                    'id_user' => session('id_user'),
                    'metode' => $request->metode,
                    'total_bayar' => $total,
                    'bukti_pembayaran' => $bukti,
                    'tanggal_pembayaran' => now(),
                    'status' => 'menunggu',
                ]);

                foreach ($detail as $item) {
                    $sisa = max(0, $item->nominal - $item->jumlah_terbayar);

                    DB::table('detail_pembayaran')->insert([
                        'id_pembayaran' => $idPembayaran,
                        'id_detail_tagihan' => $item->id_detail_tagihan,
                        'nominal_bayar' => $sisa,
                    ]);
                }
            });
        } catch (\Exception $e) {
            return redirect()->route('tagihan.wali')->with('error', $e->getMessage());
        }

        session()->forget('pilihan_pembayaran');

        return redirect()->route('tagihan.wali')
            ->with('success', 'Pengajuan pembayaran berhasil disimpan.');
    }

    // =========================================
    // GENERATE TAGIHAN MANUAL
    // Bisa memilih master lama atau membuat jenis baru.
    // =========================================

    public function generate(Request $request)
    {
        if (!session()->has('id_user') || session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        $request->validate([
            'id_jenis' => 'nullable|exists:jenis_tagihan,id_jenis',
            'nama_jenis_baru' => 'nullable|string|max:100',
            'keterangan_baru' => 'nullable|string|max:255',
            'periode' => 'required|string|max:30',
            'tahun' => 'required|digits:4',
            'tanggal_dibuat' => 'required|date',
            'komponen_baru' => 'nullable|array',
            'komponen_baru.*.nama' => 'required_with:komponen_baru|string|max:150',
            'komponen_baru.*.nominal' => 'required_with:komponen_baru|numeric|min:0',
        ]);

        $buatJenisBaru = !empty(trim((string) $request->nama_jenis_baru));

        if (!$buatJenisBaru && !$request->id_jenis) {
            return back()->withInput()->with('error', 'Pilih jenis tagihan atau isi nama jenis baru.');
        }

        $santri = DB::table('santri')->where('status', 'aktif')->get();

        if ($santri->isEmpty()) {
            return back()->withInput()->with('error', 'Belum ada santri aktif.');
        }

        try {
            $berhasil = DB::transaction(function () use ($request, $buatJenisBaru, $santri) {

                if ($buatJenisBaru) {
                    $daftarKomponen = $request->input('komponen_baru', []);

                    if (empty($daftarKomponen)) {
                        throw new \Exception('Isi minimal satu komponen untuk jenis tagihan baru.');
                    }

                    $idJenis = DB::table('jenis_tagihan')->insertGetId([
                        'nama_jenis' => trim($request->nama_jenis_baru),
                        'keterangan' => $request->keterangan_baru,
                    ]);

                    foreach ($daftarKomponen as $komponen) {
                        DB::table('komponen_tagihan')->insert([
                            'id_jenis' => $idJenis,
                            'nama_komponen' => $komponen['nama'],
                            'nominal' => $komponen['nominal'],
                        ]);
                    }
                } else {
                    $idJenis = $request->id_jenis;
                }

                $komponen = DB::table('komponen_tagihan')
                    ->where('id_jenis', $idJenis)
                    ->get();

                if ($komponen->isEmpty()) {
                    throw new \Exception('Komponen tagihan belum tersedia.');
                }

                return $this->buatTagihanUntukSantri(
                    $santri,
                    $idJenis,
                    $request->periode,
                    $request->tahun,
                    $komponen,
                    $request->tanggal_dibuat
                );
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('tagihan.index')
            ->with('success', $berhasil . ' tagihan berhasil diterbitkan.');
    }

    // =========================================
    // DAFTAR PEMBAYARAN UNTUK PENGURUS
    // =========================================

    public function pembayaranPengurus()
    {
        if (!session()->has('id_user') || session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        $pembayaran = DB::table('pembayaran')
            ->join('santri', 'pembayaran.id_santri', '=', 'santri.id_santri')
            ->join('users', 'pembayaran.id_user', '=', 'users.id_user')
            ->select(
                'pembayaran.*',
                'santri.nama_santri',
                'santri.nis',
                'santri.kamar',
                'users.nama as nama_wali'
            )
            ->orderBy('pembayaran.tanggal_pembayaran', 'desc')
            ->get();

        foreach ($pembayaran as $item) {
            $item->rincian = DB::table('detail_pembayaran')
                ->join('detail_tagihan', 'detail_pembayaran.id_detail_tagihan', '=', 'detail_tagihan.id_detail_tagihan')
                ->leftJoin('komponen_tagihan', 'detail_tagihan.id_komponen', '=', 'komponen_tagihan.id_komponen')
                ->join('tagihan', 'detail_tagihan.id_tagihan', '=', 'tagihan.id_tagihan')
                ->where('detail_pembayaran.id_pembayaran', $item->id_pembayaran)
                ->select(
                    DB::raw('COALESCE(detail_tagihan.nama_komponen, komponen_tagihan.nama_komponen) as nama_komponen'),
                    'tagihan.periode',
                    'tagihan.tahun',
                    'detail_pembayaran.nominal_bayar'
                )
                ->get();
        }

        return view('dashboard.pembayaran-pengurus', compact('pembayaran'));
    }

    // =========================================
    // KONFIRMASI ATAU TOLAK PEMBAYARAN
    // =========================================

    public function prosesPembayaran(Request $request, $id)
    {
        if (!session()->has('id_user') || session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        $request->validate([
            'aksi' => 'required|in:konfirmasi,tolak',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {

                $pembayaran = DB::table('pembayaran')
                    ->where('id_pembayaran', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$pembayaran) {
                    throw new \Exception('Data pembayaran tidak ditemukan.');
                }

                if ($pembayaran->status !== 'menunggu') {
                    throw new \Exception('Pembayaran ini sudah pernah diproses.');
                }

                if ($request->aksi === 'tolak') {
                    DB::table('pembayaran')
                        ->where('id_pembayaran', $id)
                        ->update(['status' => 'ditolak']);

                    return;
                }

                $rincian = DB::table('detail_pembayaran')
                    ->where('id_pembayaran', $id)
                    ->get();

                if ($rincian->isEmpty()) {
                    throw new \Exception('Rincian pembayaran tidak ditemukan.');
                }

                $daftarTagihan = [];

                foreach ($rincian as $item) {
                    $detailTagihan = DB::table('detail_tagihan')
                        ->where('id_detail_tagihan', $item->id_detail_tagihan)
                        ->lockForUpdate()
                        ->first();

                    if (!$detailTagihan) {
                        throw new \Exception('Detail tagihan tidak ditemukan.');
                    }

                    $jumlahTerbayar = $detailTagihan->jumlah_terbayar + $item->nominal_bayar;

                    if ($jumlahTerbayar > $detailTagihan->nominal) {
                        throw new \Exception('Nominal pembayaran melebihi sisa tagihan.');
                    }

                    $statusDetail = $jumlahTerbayar >= $detailTagihan->nominal
                        ? 'lunas'
                        : 'belum_bayar';

                    DB::table('detail_tagihan')
                        ->where('id_detail_tagihan', $item->id_detail_tagihan)
                        ->update([
                            'jumlah_terbayar' => $jumlahTerbayar,
                            'status' => $statusDetail,
                        ]);

                    $daftarTagihan[] = $detailTagihan->id_tagihan;
                }

                foreach (array_unique($daftarTagihan) as $idTagihan) {
                    $detailSemua = DB::table('detail_tagihan')
                        ->where('id_tagihan', $idTagihan)
                        ->get();

                    $adaYangLunas = $detailSemua->contains(function ($detail) {
                        return $detail->jumlah_terbayar > 0;
                    });

                    $masihAdaTunggakan = $detailSemua->contains(function ($detail) {
                        return $detail->jumlah_terbayar < $detail->nominal;
                    });

                    if (!$masihAdaTunggakan) {
                        $statusTagihan = 'lunas';
                    } elseif ($adaYangLunas) {
                        $statusTagihan = 'sebagian';
                    } else {
                        $statusTagihan = 'belum_lunas';
                    }

                    DB::table('tagihan')
                        ->where('id_tagihan', $idTagihan)
                        ->update(['status' => $statusTagihan]);
                }

                DB::table('pembayaran')
                    ->where('id_pembayaran', $id)
                    ->update(['status' => 'lunas']);

                // Catat pemasukan hanya setelah pembayaran dikonfirmasi.
                $sudahTercatat = DB::table('transaksi_keuangan')
                    ->where('id_pembayaran', $id)
                    ->exists();

                if (!$sudahTercatat) {
                    $jenis = DB::table('detail_pembayaran')
                        ->join('detail_tagihan', 'detail_pembayaran.id_detail_tagihan', '=', 'detail_tagihan.id_detail_tagihan')
                        ->join('tagihan', 'detail_tagihan.id_tagihan', '=', 'tagihan.id_tagihan')
                        ->join('jenis_tagihan', 'tagihan.id_jenis', '=', 'jenis_tagihan.id_jenis')
                        ->where('detail_pembayaran.id_pembayaran', $id)
                        ->distinct()
                        ->pluck('jenis_tagihan.nama_jenis')
                        ->map(function ($nama) {
                            return strtolower(trim($nama));
                        })
                        ->unique()
                        ->values();

                    if ($jenis->count() === 1 && $jenis[0] === 'syahriah') {
                        $namaKategori = 'Pembayaran Syahriah';
                    } elseif ($jenis->count() === 1 && str_contains($jenis[0], 'semester')) {
                        $namaKategori = 'Pembayaran Semester';
                    } else {
                        $namaKategori = 'Pemasukan Lainnya';
                    }

                    $kategori = DB::table('kategori_keuangan')
                        ->where('nama_kategori', $namaKategori)
                        ->where('tipe', 'pemasukan')
                        ->first();

                    if (!$kategori) {
                        throw new \Exception('Kategori keuangan ' . $namaKategori . ' tidak ditemukan.');
                    }

                    $santri = DB::table('santri')
                        ->where('id_santri', $pembayaran->id_santri)
                        ->first();

                    DB::table('transaksi_keuangan')->insert([
                        'id_kategori' => $kategori->id_kategori,
                        'id_pembayaran' => $id,
                        'id_user' => session('id_user'),
                        'tipe' => 'pemasukan',
                        'sumber' => 'pembayaran_santri',
                        'nominal' => $pembayaran->total_bayar,
                        'tanggal_transaksi' => now('Asia/Jakarta')->toDateString(),
                        'keterangan' => 'Pembayaran santri - ' .
                            ($santri->nama_santri ?? 'Santri') .
                            ' (' . $jenis->implode(', ') . ')',
                        'bukti_transaksi' => $pembayaran->bukti_pembayaran,
                    ]);
                }
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        $pesan = $request->aksi === 'konfirmasi'
            ? 'Pembayaran berhasil dikonfirmasi dan pemasukan berhasil dicatat.'
            : 'Pembayaran berhasil ditolak.';

        return redirect()->route('pembayaran.pengurus')
            ->with('success', $pesan);
    }
}
