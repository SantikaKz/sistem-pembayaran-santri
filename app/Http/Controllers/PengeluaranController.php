<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class PengeluaranController extends Controller
{
    public function index()
    {
        $kategori = DB::table('kategori_keuangan')
            ->where('tipe', 'pengeluaran')
            ->orderBy('nama_kategori')
            ->get();

        $pengeluaran = DB::table('transaksi_keuangan')
            ->join(
                'kategori_keuangan',
                'transaksi_keuangan.id_kategori',
                '=',
                'kategori_keuangan.id_kategori'
            )
            ->where('transaksi_keuangan.tipe', 'pengeluaran')
            ->select(
                'transaksi_keuangan.*',
                'kategori_keuangan.nama_kategori'
            )
            ->orderByDesc('transaksi_keuangan.tanggal_transaksi')
            ->orderByDesc('transaksi_keuangan.id_transaksi')
            ->get();

        $totalPengeluaran = $pengeluaran->sum('nominal');

        return view(
            'dashboard.pengelolaan-pengeluaran',
            compact('kategori', 'pengeluaran', 'totalPengeluaran')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'id_kategori' => 'required|integer',
            'kategori_lainnya' => 'nullable|string|max:100',
            'nominal' => 'required|numeric|min:1',
            'keterangan' => 'required|string',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Mengambil ID pengguna yang sedang login
        $idUser = Auth::id()
            ?? Session::get('id_user')
            ?? Session::get('user_id');

        if (!$idUser) {
            $userSession = Session::get('user');

            if (is_array($userSession)) {
                $idUser = $userSession['id_user']
                    ?? $userSession['id']
                    ?? null;
            } elseif (is_object($userSession)) {
                $idUser = $userSession->id_user
                    ?? $userSession->id
                    ?? null;
            }
        }

        if (!$idUser) {
            return back()->withInput()->withErrors([
                'login' => 'ID pengguna tidak ditemukan. Silakan login kembali.'
            ]);
        }

        // Memastikan kategori benar-benar kategori pengeluaran
        $kategori = DB::table('kategori_keuangan')
            ->where('id_kategori', $request->id_kategori)
            ->where('tipe', 'pengeluaran')
            ->first();

        if (!$kategori) {
            return back()->withInput()->withErrors([
                'id_kategori' => 'Kategori pengeluaran tidak valid.'
            ]);
        }

        // Jika memilih kategori Lainnya
        if (strtolower(trim($kategori->nama_kategori)) === 'lainnya') {
            $request->validate([
                'kategori_lainnya' => 'required|string|max:100',
            ]);

            $namaKategori = trim($request->kategori_lainnya);

            $kategoriLain = DB::table('kategori_keuangan')
                ->where('nama_kategori', $namaKategori)
                ->where('tipe', 'pengeluaran')
                ->first();

            if ($kategoriLain) {
                $idKategori = $kategoriLain->id_kategori;
            } else {
                $idKategori = DB::table('kategori_keuangan')
                    ->insertGetId([
                        'nama_kategori' => $namaKategori,
                        'tipe' => 'pengeluaran',
                    ]);
            }
        } else {
            $idKategori = $kategori->id_kategori;
        }

        // Upload bukti transaksi
        $bukti = null;

        if ($request->hasFile('bukti_transaksi')) {
            $bukti = $request->file('bukti_transaksi')
                ->store('bukti-pengeluaran', 'public');
        }

        try {
            DB::table('transaksi_keuangan')->insert([
                'id_kategori' => $idKategori,
                'id_pembayaran' => null,
                'id_user' => $idUser,
                'tipe' => 'pengeluaran',

                // Harus sesuai ENUM database: lainnya
                'sumber' => 'lainnya',

                'nominal' => $request->nominal,
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'keterangan' => $request->keterangan,
                'bukti_transaksi' => $bukti,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            if ($bukti) {
                Storage::disk('public')->delete($bukti);
            }

            throw $e;
        }

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil disimpan.');
    }

    public function destroy($id)
    {
        $transaksi = DB::table('transaksi_keuangan')
            ->where('id_transaksi', $id)
            ->where('tipe', 'pengeluaran')
            ->first();

        if (!$transaksi) {
            return back()->with(
                'error',
                'Data pengeluaran tidak ditemukan.'
            );
        }

        if ($transaksi->bukti_transaksi) {
            Storage::disk('public')->delete(
                $transaksi->bukti_transaksi
            );
        }

        DB::table('transaksi_keuangan')
            ->where('id_transaksi', $id)
            ->where('tipe', 'pengeluaran')
            ->delete();

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
