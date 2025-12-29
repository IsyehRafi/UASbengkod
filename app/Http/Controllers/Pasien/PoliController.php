<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Poli;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    // === 1. MENAMPILKAN HALAMAN PENDAFTARAN ===
    public function index()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $no_rm = $user->no_rm;

        return view('pasien.daftar', compact('user', 'polis', 'no_rm'));
    }

    // === 2. MENGAMBIL JADWAL DOKTER (AJAX) ===
    public function getJadwal($id_poli)
    {
        // Cari jadwal dimana dokternya memiliki id_poli yang sesuai
        $jadwals = JadwalPeriksa::with('dokter')
            ->whereHas('dokter', function($query) use ($id_poli) {
                $query->where('id_poli', $id_poli);
            })
            // ->where('status', 'aktif') // Uncomment jika kolom status sudah ada di DB
            ->get();

        return response()->json($jadwals);
    }

    // === 3. MENYIMPAN DATA PENDAFTARAN ===
    public function store(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required',
            'keluhan' => 'required',
        ]);

        $user = Auth::user();

        // Logika Nomor Antrian
        // Cek antrian terakhir HARI INI atau DI JADWAL INI
        // Disini kita cek berdasarkan id_jadwal saja (sederhana)
        $checkAntrian = DaftarPoli::where('id_jadwal', $request->id_jadwal)
                        ->orderBy('created_at', 'desc') // Ambil yang paling baru dibuat
                        ->first();

        $nomorAntrian = $checkAntrian ? ($checkAntrian->no_antrian + 1) : 1;

        // Simpan
        $daftar = new DaftarPoli();
        $daftar->id_pasien = $user->id;
        $daftar->id_jadwal = $request->id_jadwal;
        $daftar->keluhan = $request->keluhan;
        $daftar->no_antrian = $nomorAntrian;
        $daftar->save();

        return redirect()->route('pasien.daftar')->with('success', 'Berhasil Mendaftar! Nomor Antrian Anda: ' . $nomorAntrian);
    }
}
