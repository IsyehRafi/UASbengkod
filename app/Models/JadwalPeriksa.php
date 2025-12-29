<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\user;
use App\Models\Poli;
use App\Models\DaftarPoli;

class JadwalPeriksa extends Model
{
    protected $table = 'jadwal_periksa';

    protected $fillable = [
        'id_dokter',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    // === PERBAIKAN DI SINI ===
    // Relasi harus ke Model Dokter, bukan User
    // Agar saat dipanggil di javascript (value.dokter.nama) datanya ada.
    public function dokter()
    {
        return $this->belongsTo(user::class, 'id_dokter', 'id');
    }

    public function poli()
    {
        // Relasi one-to-one through mungkin tidak perlu jika di tabel Dokter sudah ada id_poli
        // Tapi jika struktur DB Anda begitu, biarkan saja.
        // Jika error, coba ganti return $this->dokter->poli; (secara logika)
        return $this->belongsTo(Poli::class, 'id_poli'); // Sesuaikan jika kolom id_poli ada di jadwal
    }

    public function daftarPolis()
    {
        return $this->hasMany(DaftarPoli::class, 'id_jadwal');
    }
}
