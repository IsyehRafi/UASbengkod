<x-layouts.auth title="Login - Poliklinik">

    <div class="auth-header">
        <h3 class="fw-bold mb-0">
            <i class="fas fa-hand-holding-medical me-2"></i> Poliklinik
        </h3>
        <small class="text-white-50">Silakan masuk ke akun Anda</small>
    </div>

    <div class="auth-body">
        <form action="{{ route('login') }}" method="POST">
            @csrf

            {{-- Email Address --}}
            <div class="mb-4">
                <label for="email" class="form-label small text-muted">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="fas fa-envelope text-muted"></i>
                    </span>
                    <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="name@example.com" required>
                </div>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label for="password" class="form-label small text-muted">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="fas fa-lock text-muted"></i>
                    </span>
                    <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Masukkan password" required>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tombol Login --}}
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">
                Masuk (Login)
            </button>

            {{-- Footer Link: INI BAGIAN YANG ANDA MINTA --}}
            <div class="text-center mt-4 small">
                <span class="text-muted">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">
                    Daftar di sini
                </a>
            </div>

        </form>
    </div>

</x-layouts.auth>