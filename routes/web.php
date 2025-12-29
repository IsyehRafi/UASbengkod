<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Models\JadwalPeriksa;
use App\Models\User;

// === CONTROLLER ADMIN ===
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\ObatController;

// === CONTROLLER DOKTER ===
use App\Http\Controllers\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;

// === CONTROLLER PASIEN (Alias agar tidak bentrok) ===
use App\Http\Controllers\Pasien\PoliController as PasienPoliController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// === AUTHENTICATION ROUTES ===
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// === GROUP AUTH (Hanya bisa diakses jika sudah login) ===
Route::middleware(['auth'])->group(function () {

    // 1. ROUTE AJAX JADWAL (Wajib ada di sini agar bisa diakses Pasien)
    Route::get('/get-jadwal/{id_poli}', [PasienPoliController::class, 'getJadwal']);


    // 2. ROLE ADMIN
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');

        Route::resource('polis', PoliController::class);
        Route::resource('dokter', DokterController::class);
        Route::resource('pasien', PasienController::class);
        Route::resource('obat', ObatController::class);
    });


    // 3. ROLE DOKTER
Route::middleware(['role:dokter'])->prefix('dokter')->group(function () {

    // UBAH BAGIAN INI (Dashboard Dokter)
    Route::get('/dashboard', function () {
        $dokter = Auth::user(); // Ambil data dokter yang login

        // Ambil jadwal milik dokter ini
        $jadwals = JadwalPeriksa::where('id_dokter', $dokter->id)->get();

        return view('dokter.dashboard', compact('dokter', 'jadwals'));
    })->name('dokter.dashboard');

        // CRUD Jadwal Periksa
        Route::resource('jadwal-periksa', JadwalPeriksaController::class);

        // === MENU PERIKSA PASIEN (BAGIAN PENTING) ===
        Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])->name('periksa-pasien.index');

        // Perhatikan bagian {id_daftar_poli}, ini kunci agar tombol periksa berfungsi
        Route::get('/periksa-pasien/create/{id_daftar_poli}', [PeriksaPasienController::class, 'create'])->name('periksa-pasien.create');

        Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])->name('periksa-pasien.store');
        // ============================================

        // Riwayat Pasien
        Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])->name('dokter.riwayat-pasien.index');
        Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])->name('dokter.riwayat-pasien.show');
    });


    // 4. ROLE PASIEN
    Route::middleware(['role:pasien'])->prefix('pasien')->group(function () {
        Route::get('/dashboard', function () { return view('pasien.dashboard'); })->name('pasien.dashboard');

        // Pendaftaran Poli
        Route::get('/daftar', [PasienPoliController::class, 'index'])->name('pasien.daftar');
        Route::post('/daftar', [PasienPoliController::class, 'store'])->name('pasien.daftar.store');
    });

});
