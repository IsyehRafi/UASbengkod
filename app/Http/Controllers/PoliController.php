<?php

namespace App\Http\Controllers\Pasien; // <--- Perhatikan Namespace ini harus ada 'Pasien'

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Poli;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    // === FUNGSI UTAMA (INDEX) YANG HILANG SEBELUMNYA ===
    public function index()
    {
        $user = Auth::user();

        // Ambil data Poli untuk dropdown
        $polis = Poli::all();

        // Cek apakah user punya no_rm
        $no_rm = $user->no_rm;

        return view('pasien.daftar', compact('user', 'polis', 'no_rm'));
    }

    // === FUNGSI AJAX UNTUK MENGAMBIL JADWAL ===
    public function getJadwal($id_poli)
    {
        // Ambil jadwal dokter yang ada di poli tersebut
        // Pastikan relasi 'dokter' ada di model JadwalPeriksa
        $jadwals = JadwalPeriksa::with('dokter')
            ->whereHas('dokter', function($query) use ($id_poli) {
                $query->where('id_poli', $id_poli);
            })
            ->get();

        return response()->json($jadwals);
    }

    // === FUNGSI MENYIMPAN DATA (STORE) ===
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'id_poli' => 'required', // Tambahkan validasi poli
            'id_jadwal' => 'required',
            'keluhan' => 'required',
        ]);

        $user = Auth::user();

        // 2. Cek Logika Antrian
        // Cari antrian terakhir di jadwal yang sama
        $checkAntrian = DaftarPoli::where('id_jadwal', $request->id_jadwal)
                        ->orderBy('no_antrian', 'desc')
                        ->first();

        $nomorAntrian = $checkAntrian ? ($checkAntrian->no_antrian + 1) : 1;

        // 3. Simpan ke Database
        $daftar = new DaftarPoli();
        $daftar->id_pasien = $user->id;
        $daftar->id_jadwal = $request->id_jadwal;
        $daftar->keluhan = $request->keluhan;
        $daftar->no_antrian = $nomorAntrian;
        $daftar->save();

        return redirect()->route('pasien.daftar')->with('success', 'Berhasil Mendaftar! Nomor Antrian: ' . $nomorAntrian);
    }
}
