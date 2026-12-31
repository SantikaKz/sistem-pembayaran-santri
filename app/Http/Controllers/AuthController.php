<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Mencari akun berdasarkan username
        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        // Memeriksa username dan password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors([
                    'login' => 'Username atau password salah.'
                ])
                ->onlyInput('username');
        }

        // Memeriksa status santri khusus akun Wali Santri
        if ($user->role === 'wali_santri') {

            $santri = DB::table('santri')
                ->where('id_santri', $user->id_santri)
                ->first();

            if (!$santri || $santri->status !== 'aktif') {
                return back()
                    ->withErrors([
                        'login' => 'Username dan Password Salah!!'
                    ])
                    ->onlyInput('username');
            }
        }

        // Memperbarui session untuk keamanan
        $request->session()->regenerate();

        // Menyimpan data pengguna ke session
        session([
            'id_user' => $user->id_user,
            'nama' => $user->nama,
            'username' => $user->username,
            'role' => $user->role,
        ]);

        return redirect()->route('dashboard');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Menampilkan halaman pendaftaran
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran Wali Santri
    public function register(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'kode_aktivasi' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6|confirmed',
        ]);

        // Mencari data santri yang masih aktif
        $santri = DB::table('santri')
            ->where('nis', $request->nis)
            ->where('kode_aktivasi', $request->kode_aktivasi)
            ->where('status', 'aktif')
            ->first();

        if (!$santri) {
            return back()->withErrors([
                'register' => 'NIS atau kode aktivasi tidak sesuai, atau status santri sudah nonaktif.'
            ])->withInput();
        }

        // Memastikan santri belum memiliki akun wali
        $akunSudahAda = DB::table('users')
            ->where('id_santri', $santri->id_santri)
            ->exists();

        if ($akunSudahAda) {
            return back()->withErrors([
                'register' => 'Santri ini sudah memiliki akun wali.'
            ])->withInput();
        }

        // Menyimpan akun Wali Santri
        DB::table('users')->insert([
            'nama' => $santri->nama_santri,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'wali_santri',
            'id_santri' => $santri->id_santri,
        ]);

        // Mengosongkan kode aktivasi setelah digunakan
        DB::table('santri')
            ->where('id_santri', $santri->id_santri)
            ->update(['kode_aktivasi' => null]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil. Silakan login.');
    }
}
