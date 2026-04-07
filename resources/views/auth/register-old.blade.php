<x-guest-layout>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <div style="font-size: 3rem; color: #667eea; margin-bottom: 1rem;">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <h2 style="color: #2d3748; font-weight: 700;">Edulitra</h2>
                        <p style="color: #718096; margin-bottom: 0;">Daftarkan akun Anda sekarang</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" novalidate>
                        @csrf

                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label" style="font-weight: 600; color: #2d3748;">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap Anda">
                                @error('name')
                                    <div class="invalid-feedback d-block">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- NIK -->
                            <div class="col-md-6 mb-3">
                                <label for="nik" class="form-label" style="font-weight: 600; color: #2d3748;">NIK (16 digit)</label>
                                <input type="text" class="form-control form-control-lg @error('nik') is-invalid @enderror" id="nik" name="nik" value="{{ old('nik') }}" required placeholder="Masukkan NIK 16 digit" maxlength="16" inputmode="numeric">
                                @error('nik')
                                    <div class="invalid-feedback d-block">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label" style="font-weight: 600; color: #2d3748;">Email</label>
                            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="contoh@email.com">
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label" style="font-weight: 600; color: #2d3748;">Password</label>
                                <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Minimal 8 karakter">
                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label" style="font-weight: 600; color: #2d3748;">Konfirmasi Password</label>
                                <input type="password" class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password">
                                @error('password_confirmation')
                                    <div class="invalid-feedback d-block">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Agree Terms -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                            <label class="form-check-label" for="agreeTerms" style="color: #718096;">
                                Saya setuju dengan <a href="#" style="color: #667eea; text-decoration: none;">syarat dan ketentuan</a>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-lg w-100 mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; border: none;\">
                            <i class="bi bi-person-plus me-2"></i>Daftar Sekarang\n                        </button>

                        <!-- Login Link -->
                        <div class="text-center\">
                            <p style="color: #718096; margin-bottom: 0;\">\n                                Sudah punya akun? \n                                <a href="{{ route('login') }}" style="color: #667eea; text-decoration: none; font-weight: 600;\">\n                                    Masuk di sini\n                                </a>\n                            </p>\n                        </div>\n                    </form>\n                </div>\n            </div>\n        </div>\n    </div>\n</x-guest-layout>
