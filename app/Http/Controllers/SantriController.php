<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SantriController extends Controller
{
    private function cekPengurus()
    {
        if (!session()->has('id_user') || session('role') !== 'pengurus') {
            return redirect()->route('login');
        }

        return null;
    }

    private function pastikanKolomNamaWali(): void
    {
        if (!Schema::hasTable('santri')) {
            return;
        }

        if (!Schema::hasColumn('santri', 'nama_wali')) {
            Schema::table('santri', function ($table) {
                $table->string('nama_wali', 120)->nullable();
            });
        }
    }

    private function selesaikanPayloadWali(?string $namaWali): array
    {
        $this->pastikanKolomNamaWali();

        $namaBersih = trim((string) $namaWali);
        $payload = [];

        if (Schema::hasColumn('santri', 'nama_wali')) {
            $payload['nama_wali'] = $namaBersih !== '' ? $namaBersih : null;
        } elseif (Schema::hasColumn('santri', 'wali_santri')) {
            $payload['wali_santri'] = $namaBersih !== '' ? $namaBersih : null;
        }

        if (Schema::hasColumn('santri', 'id_wali')) {
            if ($namaBersih === '') {
                $payload['id_wali'] = null;
            } elseif (Schema::hasTable('wali_santri') && Schema::hasTable('users')) {
                $idWaliCocok = DB::table('wali_santri')
                    ->join('users', 'wali_santri.id_user', '=', 'users.id_user')
                    ->whereRaw('LOWER(users.nama) = ?', [mb_strtolower($namaBersih)])
                    ->value('wali_santri.id_wali');

                $payload['id_wali'] = $idWaliCocok ?: null;
            }
        }

        return $payload;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->cekPengurus()) {
            return $redirect;
        }

        $this->pastikanKolomNamaWali();

        $cari = $request->cari;

        $query = DB::table('santri')
            ->leftJoin('wali_santri', 'santri.id_wali', '=', 'wali_santri.id_wali')
            ->leftJoin('users', 'wali_santri.id_user', '=', 'users.id_user');

        if (Schema::hasColumn('santri', 'nama_wali')) {
            $query->select(
                'santri.*',
                'wali_santri.no_hp',
                DB::raw("COALESCE(NULLIF(TRIM(santri.nama_wali), ''), users.nama) as nama_wali")
            );
        } elseif (Schema::hasColumn('santri', 'wali_santri')) {
            $query->select(
                'santri.*',
                'wali_santri.no_hp',
                DB::raw("COALESCE(NULLIF(TRIM(santri.wali_santri), ''), users.nama) as nama_wali")
            );
        } else {
            $query->select(
                'santri.*',
                'wali_santri.no_hp',
                'users.nama as nama_wali'
            );
        }

        $santri = $query
            ->when($cari, function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('santri.nama_santri', 'like', "%$cari%")
                        ->orWhere('santri.nis', 'like', "%$cari%");
                });
            })
            ->orderBy('santri.nama_santri')
            ->get();

        return view('dashboard.data-santri', compact('santri', 'cari'));
    }

    public function create()
    {
        if ($redirect = $this->cekPengurus()) {
            return $redirect;
        }

        $this->pastikanKolomNamaWali();

        return view('dashboard.form-santri', [
            'data' => null
        ]);
    }

    public function store(Request $request)
    {
        if ($redirect = $this->cekPengurus()) {
            return $redirect;
        }

        $request->validate([
            'nis' => 'nullable|string|max:30',
            'nama_santri' => 'required|string|max:100',
            'kamar' => 'nullable|string|max:50',
            'nama_wali' => 'nullable|string|max:120',
            'wali_santri' => 'nullable|string|max:120',
        ]);

        $inputWali = $request->input('nama_wali', $request->input('wali_santri'));

        $dataInsert = array_merge([
            'nis' => $request->nis,
            'nama_santri' => $request->nama_santri,
            'kamar' => $request->kamar,
            'status' => 'aktif',
        ], $this->selesaikanPayloadWali($inputWali));

        DB::table('santri')->insert($dataInsert);

        return redirect()->route('santri.index')
            ->with('success', 'Data santri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if ($redirect = $this->cekPengurus()) {
            return $redirect;
        }

        $this->pastikanKolomNamaWali();

        $data = DB::table('santri')
            ->leftJoin('wali_santri', 'santri.id_wali', '=', 'wali_santri.id_wali')
            ->leftJoin('users', 'wali_santri.id_user', '=', 'users.id_user')
            ->where('santri.id_santri', $id)
            ->select(
                'santri.*',
                DB::raw("COALESCE(NULLIF(TRIM(santri.nama_wali), ''), users.nama) as nama_wali")
            )
            ->first();

        abort_if(!$data, 404);

        return view('dashboard.form-santri', compact('data'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->cekPengurus()) {
            return $redirect;
        }

        $exists = DB::table('santri')->where('id_santri', $id)->exists();
        abort_if(!$exists, 404);

        $request->validate([
            'nis' => 'nullable|string|max:30',
            'nama_santri' => 'required|string|max:100',
            'kamar' => 'nullable|string|max:50',
            'nama_wali' => 'nullable|string|max:120',
            'wali_santri' => 'nullable|string|max:120',
        ]);

        $inputWali = $request->input('nama_wali', $request->input('wali_santri'));

        $dataUpdate = array_merge([
            'nis' => $request->nis,
            'nama_santri' => $request->nama_santri,
            'kamar' => $request->kamar,
        ], $this->selesaikanPayloadWali($inputWali));

        DB::table('santri')
            ->where('id_santri', $id)
            ->update($dataUpdate);

        return redirect()->route('santri.index')
            ->with('success', 'Data santri berhasil diperbarui.');
    }

    public function updateStatus(Request $request, $id)
    {
        if ($redirect = $this->cekPengurus()) {
            return $redirect;
        }

        $santri = DB::table('santri')->where('id_santri', $id)->first();
        abort_if(!$santri, 404);

        $statusBaru = $request->filled('status')
            ? strtolower($request->status)
            : (strtolower($santri->status ?? 'aktif') === 'aktif' ? 'nonaktif' : 'aktif');

        if (!in_array($statusBaru, ['aktif', 'nonaktif'], true)) {
            $statusBaru = 'aktif';
        }

        $updateData = ['status' => $statusBaru];

        if (Schema::hasColumn('santri', 'tanggal_nonaktif')) {
            $updateData['tanggal_nonaktif'] = $statusBaru === 'nonaktif'
                ? now()->toDateString()
                : null;
        }

        DB::table('santri')
            ->where('id_santri', $id)
            ->update($updateData);

        return redirect()->route('santri.index')
            ->with('success', 'Status santri berhasil diperbarui.');
    }
}