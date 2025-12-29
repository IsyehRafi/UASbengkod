<x-layouts.auth title="Daftar - Poliklinik">

    <div class="auth-header bg-success">
        <h3 class="fw-bold mb-0"><i class="fas fa-user-plus me-2"></i> Daftar Pasien</h3>
        <small class="text-white-50">Buat akun untuk mulai berobat</small>
    </div>

    <div class="auth-body">
        <form action="{{ route('register') }}" method="POST">
            @csrf

            {{-- Nama Lengkap (PENTING: name="nama" harus sesuai database) --}}
            <div class="mb-3">
                <label class="form-label small text-muted">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       placeholder="Masukkan nama Anda" value="{{ old('nama') }}" required>
                @error('nama') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- Alamat --}}
            <div class="mb-3">
                <label class="form-label small text-muted">Alamat</label>
                <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                       placeholder="Alamat lengkap" value="{{ old('alamat') }}" required>
                @error('alamat') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- No KTP --}}
            <div class="mb-3">
                <label class="form-label small text-muted">No KTP</label>
                <input type="number" name="no_ktp" class="form-control @error('no_ktp') is-invalid @enderror"
                       placeholder="Nomor KTP" value="{{ old('no_ktp') }}" required>
                @error('no_ktp') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- No HP --}}
            <div class="mb-3">
                <label class="form-label small text-muted">No HP</label>
                <input type="number" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                       placeholder="Nomor Handphone" value="{{ old('no_hp') }}" required>
                @error('no_hp') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label small text-muted">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       placeholder="name@example.com" value="{{ old('email') }}" required>
                @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label class="form-label small text-muted">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       placeholder="Buat password aman" required>
                @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="mb-4">
                <label class="form-label small text-muted">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control"
                       placeholder="Ulangi password" required>
            </div>

            {{-- Button --}}
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-success btn-block">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="auth-footer">
            <p class="text-muted mb-0">Sudah punya akun?</p>
            <a href="{{ route('login') }}" class="text-success">Masuk disini</a>
        </div>
    </div>

</x-layouts.auth>
