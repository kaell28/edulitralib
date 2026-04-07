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
                Verifikasi Email Anda
            </p>
        </div>

        <!-- Verification Message -->
        <div class="mb-4 text-sm text-gray-600">
            Terima kasih telah mendaftar! Sebelum memulai, harap verifikasi alamat email Anda dengan mengklik link yang baru saja kami kirimkan. Jika Anda tidak menerima email tersebut, kami akan dengan senang hati mengirimkan yang lain.
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <span>Link verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="mt-4 flex items-center justify-between">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div>
                    <button 
                        type="submit" 
                        class="btn btn-lg w-100 fw-600" 
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; min-height: 48px;"
                    >
                        <i class="bi bi-envelope me-2"></i>Kirim Ulang Email Verifikasi
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button 
                    type="submit" 
                    class="btn btn-outline-secondary"
                    style="min-height: 44px;"
                >
                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                </button>
            </form>
        </div>
    </div>

    <style>
        .login-container {
            width: 100%;
            overflow: visible;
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
