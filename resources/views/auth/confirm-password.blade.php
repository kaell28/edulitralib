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
                Konfirmasi Password Anda
            </p>
        </div>

        <!-- Confirmation Message -->
        <div class="mb-4 text-sm text-gray-600">
            Ini adalah area aman dari aplikasi. Harap konfirmasi password Anda sebelum melanjutkan.
        </div>

        <!-- Confirm Password Form -->
        <form method="POST" action="{{ route('password.confirm') }}" class="login-form">
            @csrf

            <!-- Password Field -->
            <div class="mb-4">
                <label for="password" class="form-label fw-600" style="color: #2d3748;">
                    <i class="bi bi-lock me-2"></i>Password
                </label>
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    class="form-control form-control-lg @error('password') is-invalid @enderror" 
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password Anda"
                >
                @error('password')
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
                <i class="bi bi-check-circle me-2"></i>Konfirmasi
            </button>
        </form>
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
