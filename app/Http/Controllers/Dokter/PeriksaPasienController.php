<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DaftarPoli;
use App\Models\Periksa;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeriksaPasienController extends Controller
{
public function index()
    {
        // Pastikan menggunakan Facade Auth
        $dokter = Auth::user();

        // UBAH NAMA VARIABEL DI SINI: dari $daftarPasien menjadi $daftarPoli
        $daftarPoli = DaftarPoli::with(['pasien', 'jadwalPeriksa'])
            ->whereHas('jadwalPeriksa', function($query) use ($dokter) {
                if ($dokter) {
                    $query->where('id_dokter', $dokter->id);
                }
            })
            ->orderBy('no_antrian', 'asc')
            ->get();

        // Kirim variabel $daftarPoli ke view agar sesuai dengan error yang muncul
        return view('dokter.periksa-pasien.index', compact('daftarPoli'));
    }
    public function create($id)
    {
        $daftarPoli = DaftarPoli::with('pasien')->findOrFail($id);
        $obats = Obat::all(); // Ambil semua data obat untuk dropdown

        return view('dokter.periksa-pasien.create', compact('daftarPoli', 'obats'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'tgl_periksa' => 'required|date',
            'catatan' => 'required|string',
            'obat' => 'required|array', // Wajib pilih minimal 1 obat
        ]);

        // 2. Cek Stok Obat (Validasi Awal)
        // Kita loop dulu untuk memastikan semua obat yang dipilih stoknya ada
        foreach ($request->obat as $id_obat) {
            $obatCheck = Obat::find($id_obat);
            if (!$obatCheck || $obatCheck->stok < 1) {
                return back()->withInput()->withErrors([
                    'msg' => "Gagal! Stok obat '{$obatCheck->nama_obat}' habis. Silakan pilih obat lain."
                ]);
            }
        }

        // 3. Proses Penyimpanan Data
        // Hitung Total Biaya (Jasa Dokter 150k + Harga Obat)
        $biayaJasaDokter = 150000;
        $biayaObat = 0;

        // Ambil harga obat
        foreach ($request->obat as $id_obat) {
            $obat = Obat::find($id_obat);
            $biayaObat += $obat->harga;
        }

        $totalBiaya = $biayaJasaDokter + $biayaObat;

        // Simpan ke Tabel Periksa
        $periksa = Periksa::create([
            'id_daftar_poli' => $request->id_daftar_poli,
            'tgl_periksa' => $request->tgl_periksa,
            'catatan' => $request->catatan,
            'biaya_periksa' => $totalBiaya,
        ]);

        // Array untuk menampung pesan peringatan stok menipis
        $pesanPeringatan = [];

        // 4. Simpan Detail Periksa & KURANGI STOK
        foreach ($request->obat as $id_obat) {
            // Insert ke detail_periksa
            DetailPeriksa::create([
                'id_periksa' => $periksa->id,
                'id_obat' => $id_obat,
            ]);

            // === LOGIKA PENGURANGAN STOK ===
            $obatUpdate = Obat::find($id_obat);
            $obatUpdate->decrement('stok'); // Kurangi 1 stok

            // === CEK STOK MENIPIS (Setelah dikurangi) ===
            // Jika stok tersisa 1 atau kurang, catat namanya
            if ($obatUpdate->stok <= 1) {
                $pesanPeringatan[] = "{$obatUpdate->nama_obat} (Sisa: {$obatUpdate->stok})";
            }
        }

        // Update status di daftar_poli menjadi 'sudah diperiksa' (jika ada kolom status)
        // $daftarPoli = DaftarPoli::find($request->id_daftar_poli);
        // $daftarPoli->status = 'sudah';
        // $daftarPoli->save();

        // 5. Susun Pesan Notifikasi
        $pesanSukses = "Pemeriksaan berhasil disimpan.";

        if (!empty($pesanPeringatan)) {
            // Gabungkan pesan sukses dengan peringatan stok
            $listObatMenipis = implode(', ', $pesanPeringatan);
            $pesanSukses .= " PERINGATAN: Stok obat berikut menipis: {$listObatMenipis}. Segera hubungi Admin.";
        }

        return redirect()->route('periksa-pasien.index')->with('success', $pesanSukses);
    }
}
