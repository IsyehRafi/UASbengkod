<x-layouts.app title="Daftar Poli">
    {{-- Load jQuery (Wajib ada) --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <div class="container-fluid px-4 mt-4">
        <div class="row">
            <div class="col-lg-12">

                {{-- Alert Sukses --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Alert Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <div class="card">
                                    <h5 class="card-header bg-primary text-white">Daftar Poli</h5>
                                    <div class="card-body">

                                        {{-- FORM START --}}
                                        <form action="{{ route('pasien.daftar.store') }}" method="POST">
                                            @csrf

                                            {{-- No RM --}}
                                            <div class="mb-3">
                                                <label for="no_rm" class="form-label">Nomor Rekam Medis</label>
                                                <input type="text" class="form-control" id="no_rm"
                                                    value="{{ $user->no_rm }}" disabled>
                                            </div>

                                            {{-- Pilih Poli --}}
                                            <div class="mb-3">
                                                <label for="id_poli" class="form-label">Pilih Poli</label>
                                                <select name="id_poli" id="id_poli" class="form-control" required>
                                                    <option value="">-- Silahkan Pilih Poli --</option>
                                                    @foreach ($polis as $poli)
                                                        <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- Pilih Jadwal --}}
                                            <div class="mb-3">
                                                <label for="id_jadwal" class="form-label">Pilih Jadwal Periksa</label>
                                                <select name="id_jadwal" id="id_jadwal" class="form-control" required>
                                                    <option value="">-- Pilih Poli Terlebih Dahulu --</option>
                                                </select>
                                            </div>

                                            {{-- Keluhan --}}
                                            <div class="mb-3">
                                                <label for="keluhan" class="form-label">Keluhan</label>
                                                <textarea name="keluhan" id="keluhan" rows="3" class="form-control" required placeholder="Tuliskan keluhan anda..."></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-primary w-100">Daftar</button>
                                        </form>
                                        {{-- FORM END --}}

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT / JQUERY --}}
    <script>
        $(document).ready(function() {
            // Ketika pilihan Poli berubah
            $('#id_poli').on('change', function() {
                var idPoli = $(this).val();

                // Reset dropdown
                $('#id_jadwal').empty();
                $('#id_jadwal').append('<option value="">-- Sedang Memuat Jadwal... --</option>');

                if (idPoli) {
                    $.ajax({
                        url: '/get-jadwal/' + idPoli,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            console.log("Data diterima:", data); // Cek Console (F12) jika error

                            $('#id_jadwal').empty(); // Hapus loading

                            if (data.length === 0) {
                                $('#id_jadwal').append('<option value="">-- Tidak ada jadwal dokter di poli ini --</option>');
                            } else {
                                $('#id_jadwal').append('<option value="">-- Pilih Jadwal Dokter --</option>');

                                $.each(data, function(key, value) {
                                    // PENTING: Cek apakah relasi dokter ada
                                    var namaDokter = 'Dokter tidak ditemukan';
                                    if(value.dokter && value.dokter.nama){
                                        namaDokter = value.dokter.nama;
                                    } else if (value.dokter && value.dokter.nama_dokter) {
                                         // jaga-jaga kalau nama kolomnya nama_dokter
                                        namaDokter = value.dokter.nama_dokter;
                                    }

                                    $('#id_jadwal').append(
                                        '<option value="'+ value.id +'">' +
                                        namaDokter + ' | ' + value.hari + ' (' + value.jam_mulai + ' - ' + value.jam_selesai + ')' +
                                        '</option>'
                                    );
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Error AJAX:", error); // Cek Console (F12)
                            $('#id_jadwal').empty();
                            $('#id_jadwal').append('<option value="">-- Gagal mengambil data --</option>');
                        }
                    });
                } else {
                    $('#id_jadwal').empty();
                    $('#id_jadwal').append('<option value="">-- Pilih Poli Terlebih Dahulu --</option>');
                }
            });
        });
    </script>
</x-layouts.app>
