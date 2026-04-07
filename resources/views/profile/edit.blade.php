<x-app-layout>
    <div class="container-lg py-5">
        <!-- Page Header -->
        <div class="mb-5">
            <div class="d-flex align-items-center mb-3">
                @if(Auth::user()->photo)
                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}" class="rounded-circle me-3" style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #667eea;">
                @else
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 80px; height: 80px; color: #667eea; font-size: 2.5rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
                <div>
                    <h1 class="display-5 fw-bold" style="color: #2d3748; margin: 0;">
                        Profil Saya
                    </h1>
                    <p class="text-muted mb-0">Kelola informasi akun dan preferensi Anda</p>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <strong>Berhasil!</strong> Profil Anda telah diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <strong>Berhasil!</strong> Password Anda telah diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-3 g-md-4">
            <!-- Profile Information Form -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center">
                            <div style="font-size: 1.5rem; color: #667eea;" class="me-3">
                                <i class="bi bi-person"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0" style="color: #2d3748;">Informasi Profil</h5>
                                <small class="text-muted">Perbarui data akun Anda</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Other Forms Column -->
            <div class="col-12 col-lg-6">
                <!-- Update Password Form -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center">
                            <div style="font-size: 1.5rem; color: #764ba2;" class="me-3">
                                <i class="bi bi-lock"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0" style="color: #2d3748;">Ubah Password</h5>
                                <small class="text-muted">Perbarui password akun Anda</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <!-- Delete Account Form -->
                <div class="card border-0 shadow-sm border-danger">
                    <div class="card-header bg-white border-bottom" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center">
                            <div style="font-size: 1.5rem; color: #ef4444;" class="me-3">
                                <i class="bi bi-trash"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0" style="color: #ef4444;">Hapus Akun</h5>
                                <small class="text-muted">Tindakan ini tidak dapat dibatalkan</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 1rem !important;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .card-header {
            background: #f8fafc !important;
            border-radius: 1rem 1rem 0 0 !important;
        }

        .form-control, .form-select {
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #663a8a 100%);
        }
    </style>
</x-app-layout>

