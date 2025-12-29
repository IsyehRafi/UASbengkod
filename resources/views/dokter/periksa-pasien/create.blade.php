<x-layouts.app title="Periksa Pasien">
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0 fw-bold text-dark">Pemeriksaan Pasien</h1>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                
                {{-- Tampilkan Error Validasi --}}
                @if($errors->any())
                    <div class="alert alert-danger shadow-sm border-0">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('periksa-pasien.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_daftar_poli" value="{{ $daftarPoli->id }}">

                    <div class="row g-4">
                        
                        <div class="col-lg-8">
                            
                            <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white;">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fas fa-user-injured fa-lg"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0 fw-bold">{{ $daftarPoli->pasien->nama }}</h5>
                                            <small class="text-white-50">Pasien Rawat Jalan</small>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <small class="text-white-50 d-block">Keluhan Utama</small>
                                            <span class="fw-medium"><i class="fas fa-notes-medical me-1"></i> {{ $daftarPoli->keluhan }}</span>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <small class="text-white-50 d-block">Tanggal Periksa</small>
                                            <div class="input-group input-group-sm mt-1">
                                                <span class="input-group-text bg-white border-0 text-primary">
                                                    <i class="far fa-calendar-alt"></i>
                                                </span>
                                                <input type="datetime-local" name="tgl_periksa" 
                                                    class="form-control form-control-sm bg-white border-0 text-dark fw-bold" 
                                                    value="{{ date('Y-m-d\TH:i') }}" required>
                                            </div>
                                        </div>
                                        </div>
                                </div>
                            </div>

                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                                    <h6 class="fw-bold text-primary"><i class="fas fa-stethoscope me-2"></i>Catatan & Diagnosa Dokter</h6>
                                </div>
                                <div class="card-body p-4 pt-0">
                                    <div class="form-group">
                                        <textarea name="catatan" class="form-control bg-light border-0" rows="6" placeholder="Tuliskan hasil pemeriksaan, diagnosa, dan catatan medis di sini..." required>{{ old('catatan') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                                    <h6 class="fw-bold text-success"><i class="fas fa-pills me-2"></i>Resep Obat</h6>
                                </div>
                                <div class="card-body p-4 pt-0">
                                    <div class="form-group">
                                        <label class="small text-muted mb-2">Tahan <b>CTRL</b> untuk pilih banyak</label>
                                        <select name="obat[]" class="form-control select2" multiple="multiple" style="height: 200px; width: 100%;" required>
                                            @foreach($obats as $obat)
                                                @php
                                                    $stok = $obat->stok;
                                                    $isDisabled = $stok <= 0 ? 'disabled' : '';
                                                    $textStok = $stok <= 0 ? '(Habis)' : "(Stok: $stok)";
                                                @endphp
                                                <option value="{{ $obat->id }}" {{ $isDisabled }}>
                                                    {{ $obat->nama_obat }} - {{ $obat->kemasan }} (Rp {{ number_format($obat->harga, 0, ',', '.') }}) {{ $textStok }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="card border-0 shadow-sm bg-white">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3">Ringkasan</h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Jasa Dokter</span>
                                        <span class="fw-bold">Rp 150.000</span>
                                    </div>
                                    <hr>
                                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm mb-2">
                                        <i class="fas fa-save me-2"></i> Simpan
                                    </button>
                                    <a href="{{ route('periksa-pasien.index') }}" class="btn btn-outline-secondary w-100 border-0">Kembali</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>

            </div>
        </section>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            if(typeof $.fn.select2 !== 'undefined') {
                $('.select2').select2({
                    theme: 'bootstrap4',
                    placeholder: "Pilih Obat (Bisa lebih dari satu)"
                });
            }
        });
    </script>
    @endpush
</x-layouts.app>