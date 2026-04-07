<x-guest-layout>
    <div class="login-container">
        <!-- Header -->
        <div class="text-center mb-5">
            <div style="font-size: 3rem; color: #667eea; margin-bottom: 1rem; line-height: 1; display: inline-block;">
                <i class="bi bi-book-half"></i>
            </div>
            <h2 style="color: #2d3748; font-weight: 700; font-size: clamp(1.5rem, 5vw, 2rem);">
                Edulitra
            </h2>
            <p style="color: #718096; margin-bottom: 0; font-size: clamp(0.9rem, 2vw, 1rem);">
                Lupa password Anda? Tidak masalah. Beri tahu kami alamat email Anda dan kami akan mengirimkan link reset password.
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <span>{{ session('status') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Forgot Password Form -->
        <form method="POST" action="{{ route('password.email') }}" class="login-form">
            @csrf

            <!-- Email Field -->
            <div class="mb-4">
                <label for="email" class="form-label fw-600" style="color: #2d3748;">
                    <i class="bi bi-envelope me-2"></i>Email
                </label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    class="form-control form-control-lg @error('email') is-invalid @enderror" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                    placeholder="nama@email.com"
                >
                @error('email')
                    <div class="invalid-feedback d-block" role="alert">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="btn btn-lg w-100 fw-600" 
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; min-height: 48px;"
            >
                <i class="bi bi-envelope me-2"></i>Kirim Link Reset Password
            </button>
        </form>

        <!-- Divider -->
        <div class="my-4" style="position: relative;">
            <hr style="border-color: #e2e8f0;">
        </div>

        <!-- Back to Login Link -->
        <div class="text-center">
            <a 
                href="{{ route('login') }}" 
                class="btn btn-outline-primary w-100"
                style="border-color: #667eea; color: #667eea; font-weight: 600; min-height: 44px;"
            >
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Login
            </a>
        </div>
    </div>

    <style>
        .login-container {
            width: 100%;
            overflow: visible;
        }

        .login-form .form-control,
        .login-form .form-control:focus {
            border-radius: 0.5rem;
            font-size: 1rem;
            min-height: 48px;
        }

        .login-form .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-label {
            font-size: clamp(0.9rem, 1vw, 1rem);
        }

        @media (max-width: 576px) {
            .login-container {
                overflow: visible;
            }
        }
    </style>
</x-guest-layout>
