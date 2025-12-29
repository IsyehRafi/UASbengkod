<x-layouts.app title="Detail Pemeriksaan">
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="m-0 fw-bold text-dark">Detail Pemeriksaan</h1>
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm border-0">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                @php
                    // 1. Ambil data utama dari variabel Controller
                    $p = $periksa; 
                    
                    // 2. Ambil data Pasien & Dokter (Safety Check)
                    $daftar = $p->daftarPoli ?? null; 
                    $pasien = $daftar->pasien ?? null;
                    $poli   = $daftar->poli ?? null;
                    $dokter = $daftar->dokter ?? null;

                    // 3. AMBIL OBAT (METODE "JALUR TOL" DATABASE)
                    // Kita ambil langsung dari tabel 'detail_periksa' join ke 'obat'
                    // Ini membypass masalah nama relasi di Model yang tidak ketemu.
                    $listObat = [];
                    try {
                        $listObat = \Illuminate\Support\Facades\DB::table('detail_periksa')
                            ->join('obat', 'detail_periksa.id_obat', '=', 'obat.id')
                            ->where('detail_periksa.id_periksa', $p->id)
                            ->select('obat.nama_obat', 'obat.harga', 'obat.kemasan')
                            ->get();
                    } catch (\Exception $e) {
                        // Jika tabel 'detail_periksa' tidak ada, biarkan kosong
                    }

                    // Fallback: Jika cara DB kosong, coba cek cara Model lama (siapa tahu ada)
                    if(count($listObat) == 0) {
                        if(isset($p->detailPeriksa) && count($p->detailPeriksa) > 0) $listObat = $p->detailPeriksa;
                        elseif(isset($p->detail_periksa) && count($p->detail_periksa) > 0) $listObat = $p->detail_periksa;
                    }
                @endphp

                <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white;">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 60px; height: 60px;">
                                        <i class="fas fa-user-check fa-2x"></i>
                                    </div>
                                    <div>
                                        <small class="text-white-50 text-uppercase fw-bold ls-1">Pasien</small>
                                        <h3 class="mb-0 fw-bold">{{ $pasien->nama ?? 'Nama Tidak Ditemukan' }}</h3>
                                        <div class="mt-2">
                                            <span class="badge bg-white text-primary me-2">
                                                <i class="fas fa-ticket-alt me-1"></i> No. Antrian: {{ $daftar->no_antrian ?? '-' }}
                                            </span>
                                            <span class="badge bg-primary border border-white">
                                                {{ $poli->nama_poli ?? 'Poli Umum' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="mb-2">
                                    <small class="text-white-50">Tanggal Periksa</small><br>
                                    <span class="fw-medium fs-5">
                                        <i class="far fa-calendar-alt me-1"></i> {{ date('d M Y, H:i', strtotime($p->tgl_periksa)) }}
                                    </span>
                                </div>
                                <div>
                                    <small class="text-white-50">Dokter Pemeriksa</small><br>
                                    <span class="fw-bold"><i class="fas fa-user-md me-1"></i> {{ $dokter->nama ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                                <h6 class="fw-bold text-primary"><i class="fas fa-stethoscope me-2"></i>Laporan Medis</h6>
                            </div>
                            <div class="card-body px-4 pb-4 pt-0">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="small text-muted text-uppercase fw-bold">Keluhan Awal</label>
                                        <div class="p-3 bg-light rounded text-dark">
                                            {{ $daftar->keluhan ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="small text-muted text-uppercase fw-bold">Catatan Dokter</label>
                                        <div class="p-3 bg-white border border-light shadow-sm rounded text-dark border-start border-4 border-primary">
                                            {{ $p->catatan ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                                <h6 class="fw-bold text-success"><i class="fas fa-pills me-2"></i>Resep Obat</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4 py-3 text-muted">#</th>
                                                <th class="px-4 py-3 text-muted">Nama Obat</th>
                                                <th class="px-4 py-3 text-end text-muted">Harga</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $totalObat = 0; @endphp
                                            
                                            @if(count($listObat) > 0)
                                                @foreach($listObat as $index => $item)
                                                    @php 
                                                        // NORMALISASI DATA
                                                        // Cek apakah data datang dari DB Query ($item->nama_obat) 
                                                        // atau dari Model Relation ($item->obat->nama_obat)
                                                        $namaObat = $item->nama_obat ?? ($item->obat->nama_obat ?? '-');
                                                        $hargaObat = $item->harga ?? ($item->obat->harga ?? 0);
                                                    @endphp
                                                    <tr>
                                                        <td class="px-4">{{ $index + 1 }}</td>
                                                        <td class="px-4 fw-bold text-dark">{{ $namaObat }}</td>
                                                        <td class="px-4 text-end">
                                                            Rp {{ number_format($hargaObat, 0, ',', '.') }}
                                                        </td>
                                                    </tr>
                                                    @php $totalObat += $hargaObat; @endphp
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="3" class="text-center py-4 text-muted">
                                                        <i class="fas fa-prescription-bottle-alt fa-2x mb-2 d-block opacity-25"></i>
                                                        Tidak ada obat diresepkan
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm bg-white">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4 text-center">Rincian Biaya</h5>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Jasa Dokter</span>
                                    <span class="fw-medium">Rp 150.000</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Total Obat</span>
                                    <span class="fw-medium">Rp {{ number_format($totalObat, 0, ',', '.') }}</span>
                                </div>
                                <hr class="my-4 border-secondary opacity-10">
                                <div class="text-center">
                                    <small class="text-muted text-uppercase fw-bold">Total Bayar</small>
                                    <h2 class="fw-bold text-primary mt-1">
                                        {{-- Gunakan Total dari DB agar akurat --}}
                                        Rp {{ number_format($p->biaya_periksa, 0, ',', '.') }}
                                    </h2>
                                </div>
                                <div class="d-grid gap-2 mt-4">
                                    <button onclick="window.print()" class="btn btn-outline-dark btn-sm">
                                        <i class="fas fa-print me-2"></i> Cetak Invoice
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
</x-layouts.app>