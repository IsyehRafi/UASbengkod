<x-layouts.app title="Dokter Dashboard">
    @php
        // === LOGIKA BARU: AMBIL NAMA POLI DARI USER LOGIN ===
        $dokter = auth()->user();
        $namaPoli = $dokter->poli->nama_poli ?? 'Poli Belum Disetting'; // Ambil nama poli (contoh: Poli Dalam)

        $dokterId = $dokter->id;

        // Hitung Data (Code Lama Tetap Ada)
        $jadwalCount = \App\Models\JadwalPeriksa::where('id_dokter', $dokterId)->count();
        $pasienCount = \App\Models\User::where('role','pasien')->count();

        // Ambil Jadwal Terbaru
        $recentJadwals = \App\Models\JadwalPeriksa::where('id_dokter', $dokterId)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->take(5)
            ->get();

        // Ambil Jadwal Berikutnya
        $nextJadwal = \App\Models\JadwalPeriksa::where('id_dokter', $dokterId)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->first();

        $today = \Carbon\Carbon::now()->locale(app()->getLocale())->isoFormat('dddd');
    @endphp

    <div class="container-fluid">

        {{-- Header Selamat Datang --}}
        <div class="alert alert-light border-start border-5 border-primary shadow-sm mb-4">
            <h4 class="alert-heading fw-bold"><i class="fas fa-user-md me-2"></i>Halo, Dr. {{ $dokter->nama }}</h4>
            <p class="mb-0 text-muted">Selamat bertugas di <strong>{{ $namaPoli }}</strong>.</p>
        </div>

        <div class="row">
            {{-- BOX 1: TOTAL JADWAL --}}
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="info-box bg-primary">
                    <span class="info-box-icon"><i class="fas fa-calendar-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Jadwal</span>
                        <span class="info-box-number">{{ $jadwalCount }}</span>
                        <a href="{{ route('jadwal-periksa.index') }}" class="small-box-footer text-white">
                            Kelola Jadwal <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- BOX 2: TOTAL PASIEN --}}
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="info-box bg-success">
                    <span class="info-box-icon"><i class="fas fa-user-injured"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Pasien</span>
                        <span class="info-box-number">{{ $pasienCount }}</span>
                        {{-- Pastikan route riwayat-pasien ada, jika error kembalikan ke pasien.index --}}
                        <a href="{{ route('dokter.riwayat-pasien.index') }}" class="small-box-footer text-white">
                            Lihat Pasien <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- BOX 3: JADWAL BERIKUTNYA (YANG DIEDIT) --}}
            <div class="col-md-4 col-sm-12 mb-3">
                <div class="info-box bg-warning">
                    <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text fw-bold">Jadwal Berikutnya</span>
                        @if($nextJadwal)
                            {{-- Tampilkan Hari & Jam --}}
                            <span class="info-box-number">
                                {{ $nextJadwal->hari }} |
                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $nextJadwal->jam_mulai)->format('H:i') }}
                            </span>

                            {{-- TAMPILKAN NAMA POLI DI SINI --}}
                            <p class="mb-0 text-dark" style="font-size: 0.9rem;">
                                <i class="fas fa-hospital-alt me-1"></i> {{ $namaPoli }}
                            </p>
                        @else
                            <span class="info-box-number">-</span>
                            <p class="mb-0">Belum ada jadwal</p>
                        @endif
                        <a href="{{ route('jadwal-periksa.index') }}" class="small-box-footer text-white mt-1">
                            Kelola Jadwal <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- LIST JADWAL TERBARU --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h3 class="card-title fw-bold text-primary">
                    <i class="fas fa-list-ul me-2"></i>Jadwal Praktik Anda
                </h3>
            </div>
            <div class="card-body p-0">
                @if($recentJadwals->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-calendar-times fa-2x mb-2"></i>
                        <div>Belum ada jadwal. <a href="{{ route('jadwal-periksa.create') }}">Tambahkan jadwal</a></div>
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($recentJadwals as $j)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    {{-- Format: SENIN - 08:00 s/d 12:00 --}}
                                    <h5 class="mb-1 fw-bold text-dark">
                                        {{ $j->hari }}
                                        <span class="fw-normal text-muted mx-1">|</span>
                                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $j->jam_mulai)->format('H:i') }} -
                                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $j->jam_selesai)->format('H:i') }}
                                    </h5>

                                    {{-- NAMA POLI MUNCUL DI SINI JUGA --}}
                                    <div class="text-primary small fw-bold">
                                        <i class="fas fa-hospital me-1"></i> {{ $namaPoli }}
                                    </div>
                                </div>

                                <div>
                                    <a href="{{ route('jadwal-periksa.edit', $j->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
