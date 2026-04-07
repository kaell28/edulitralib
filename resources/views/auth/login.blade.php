<x-guest-layout>
    <!-- Header -->
    <div class="auth-header">
        <div class="auth-icon">
            <img src="{{ asset('images/Grey_Simple_Library_Logo-removebg-preview.png') }}" alt="Logo">
        </div>
        <h1 class="auth-title">Masuk Akun</h1>
        <p class="auth-subtitle">Selamat datang kembali di Edulitra</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert-custom">
            <i class="bi bi-check-circle"></i>
            {{ session('status') }}
        </div>
    @endif

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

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
                    autofocus
                    placeholder="nama@email.com"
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
                    placeholder="Masukkan password Anda"
                    autocomplete="current-password"
                >
                <i class="bi bi-lock input-icon"></i>
            </div>
            @error('password')
                <div class="invalid-feedback-custom">
                    <i class="bi bi-exclamation-circle"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check-custom">
            <input 
                class="form-check-input" 
                type="checkbox" 
                id="remember_me" 
                name="remember"
            >
            <label class="form-check-label" for="remember_me">
                Ingat saya di perangkat ini
            </label>
        </div>

        <!-- Forgot Password -->
        @if (Route::has('password.request'))
            <div class="forgot-password">
                <a href="{{ route('password.request') }}">Lupa password?</a>
            </div>
        @endif

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="btn-register"
        >
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </form>

    <!-- Divider -->
    <div class="divider">
        <span>atau</span>
    </div>

    <!-- Register Link -->
    <div class="login-link">
        <p>Belum punya akun?</p>
        <a href="{{ route('register') }}" class="btn-login">
            <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
        </a>
    </div>
</x-guest-layout>
