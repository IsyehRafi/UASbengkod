<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log; // Tambahan untuk debug jika perlu

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role == 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role == 'dokter') {
                return redirect()->route('dokter.dashboard');
            } else {
                return redirect()->route('pasien.dashboard');
            }
        }
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 1. Validasi Input
        // Perhatikan 'nama' (bukan name) sesuai dengan form blade dan database
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_ktp' => 'required|numeric|digits_between:10,20', // Validasi angka & panjang
            'no_hp' => 'required|numeric|digits_between:8,15',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // 2. Generate No RM (Rekam Medis)
        try {
            $tahun_bulan = date('Ym');

            // Cek pasien terakhir (role pasien)
            $lastPasien = User::where('role', 'pasien')->latest()->first();

            if ($lastPasien && $lastPasien->no_rm) {
                // Ambil nomor urut dari 3 digit terakhir
                $last_number = intval(substr($lastPasien->no_rm, -3));
                $new_number = $last_number + 1;
            } else {
                $new_number = 1;
            }

            // Format: YYYYMM-XXX (misal: 202512-001)
            $no_rm_baru = $tahun_bulan . '-' . str_pad($new_number, 3, '0', STR_PAD_LEFT);

            // 3. Simpan ke Database
            User::create([
                'nama' => $request->nama,       // Pastikan ini 'nama'
                'alamat' => $request->alamat,
                'no_ktp' => $request->no_ktp,
                'no_hp' => $request->no_hp,
                'no_rm' => $no_rm_baru,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'pasien',
            ]);

            // 4. Redirect ke Login dengan pesan sukses
            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');

        } catch (\Exception $e) {
            // Jika error, kembalikan ke form register dengan pesan error
            return back()->withInput()->withErrors(['error' => 'Gagal mendaftar: ' . $e->getMessage()]);
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
