<x-guest-layout>
    <!-- Header -->
    <div class="auth-header">
        <div class="auth-icon">
            <img src="{{ asset('images/Grey_Simple_Library_Logo-removebg-preview.png') }}" alt="Logo">
        </div>
        <h1 class="auth-title">Daftar Akun</h1>
        <p class="auth-subtitle">Buat akun untuk mengakses perpustakaan digital</p>
    </div>

    <!-- Registration Form -->
    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <!-- Nama Lengkap -->
        <div class="form-group">
            <label for="name" class="form-label-custom">Nama Lengkap</label>
            <div class="input-group-custom">
                <input 
                    type="text" 
                    id="name"
                    name="name" 
                    class="form-control-custom @error('name') is-invalid @enderror" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus
                    placeholder="Masukkan nama lengkap Anda"
                    autocomplete="name"
                >
                <i class="bi bi-person input-icon"></i>
            </div>
            @error('name')
                <div class="invalid-feedback-custom">
                    <i class="bi bi-exclamation-circle"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- NIK -->
        <div class="form-group">
            <label for="nik" class="form-label-custom">NIK (Nomor Induk Kependudukan) <span class="text-danger">*</span></label>
            <div class="input-group-custom">
                <input 
                    type="text" 
                    id="nik"
                    name="nik" 
                    class="form-control-custom @error('nik') is-invalid @enderror" 
                    value="{{ old('nik') }}" 
                    required
                    placeholder="Masukkan 16 digit NIK"
                    maxlength="16"
                    inputmode="numeric"
                    autocomplete="off"
                >
                <i class="bi bi-credit-card-2-front input-icon"></i>
            </div>
            @error('nik')
                <div class="invalid-feedback-custom">
                    <i class="bi bi-exclamation-circle"></i>{{ $message }}
                </div>
            @enderror
            <div class="form-helper">
                <i class="bi bi-info-circle"></i>
                Wajib diisi untuk peminjaman buku
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label-custom">Alamat Email</label>
            <div class="input-group-custom">
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    class="form-control-custom @error('email') is-invalid @enderror" 
                    value="{{ old('email') }}" 
                    required
                    placeholder="contoh@email.com"
                    autocomplete="email"
                >
                <i class="bi bi-envelope input-icon"></i>
            </div>
            @error('email')
                <div class="invalid-feedback-custom">
                    <i class="bi bi-exclamation-circle"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label-custom">Password</label>
            <div class="input-group-custom">
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    class="form-control-custom @error('password') is-invalid @enderror" 
                    required
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                >
                <i class="bi bi-lock input-icon"></i>
            </div>
            @error('password')
                <div class="invalid-feedback-custom">
                    <i class="bi bi-exclamation-circle"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label-custom">Konfirmasi Password</label>
            <div class="input-group-custom">
                <input 
                    type="password" 
                    id="password_confirmation"
                    name="password_confirmation" 
                    class="form-control-custom @error('password_confirmation') is-invalid @enderror" 
                    required
                    placeholder="Ulangi password Anda"
                    autocomplete="new-password"
                >
                <i class="bi bi-lock-check input-icon"></i>
            </div>
            @error('password_confirmation')
                <div class="invalid-feedback-custom">
                    <i class="bi bi-exclamation-circle"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Syarat & Ketentuan -->
        <div class="form-check-custom">
            <input 
                class="form-check-input" 
                type="checkbox" 
                id="agreeTerms" 
                required
            >
            <label class="form-check-label" for="agreeTerms">
                Saya setuju dengan <a href="#">Syarat dan Ketentuan</a> serta <a href="#">Kebijakan Privasi</a>
            </label>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="btn-register"
        >
            <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
        </button>
    </form>

    <!-- Divider -->
    <div class="divider">
        <span>atau</span>
    </div>

    <!-- Login Link -->
    <div class="login-link">
        <p>Sudah punya akun?</p>
        <a href="{{ route('login') }}" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk di Sini
        </a>
    </div>
</x-guest-layout>
