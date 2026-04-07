<form id="send-verification" method="post" action="{{ route('verification.send') }}"></form>

<form method="post" action="{{ route('profile.update') }}" novalidate enctype="multipart/form-data">
    @csrf
    @method('patch')

    <!-- Profile Photo -->
    <div class="mb-4">
        <label for="photo" class="form-label fw-600" style="color: #2d3748;">Foto Profil</label>
        
        <div class="mb-3">
            @if($user->photo)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #667eea;">
                </div>
            @else
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px; color: #667eea;">
                    <i class="bi bi-person-fill" style="font-size: 3rem;"></i>
                </div>
            @endif
        </div>
        
        <div class="input-group">
            <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*">
            <label class="input-group-text" for="photo" style="cursor: pointer;">
                <i class="bi bi-cloud-upload me-2"></i>Pilih Foto
            </label>
        </div>
        @error('photo')
            <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
        <small class="text-muted d-block mt-2"><i class="bi bi-info-circle me-1"></i>Format: JPG, PNG, GIF (Max: 2MB)</small>
    </div>

    <div class="mb-3">
        <label for="name" class="form-label fw-600" style="color: #2d3748;">Nama Lengkap</label>
        <input id="name" name="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus>
        @error('name')
            <div class="invalid-feedback"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label fw-600" style="color: #2d3748;">Email</label>
        <input id="email" name="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
        @error('email')
            <div class="invalid-feedback"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
            <div class="alert alert-warning mt-3">
                <small><i class="bi bi-exclamation-triangle me-1"></i>Email Anda belum diverifikasi.</small>
                <button form="send-verification" class="btn btn-link btn-sm p-0 ms-2">Kirim ulang email verifikasi</button>
            </div>

            @if (session('status') === 'verification-link-sent')
                <div class="alert alert-success mt-2">
                    <small><i class="bi bi-check-circle me-1"></i>Link verifikasi telah dikirim ke email Anda.</small>
                </div>
            @endif
        @endif
    </div>

    <div class="mb-3">
        <label for="nik" class="form-label fw-600" style="color: #2d3748;">NIK <span class="text-danger">*</span></label>
        <input id="nik" name="nik" type="text" class="form-control form-control-lg @error('nik') is-invalid @enderror" value="{{ old('nik', $user->nik) }}" placeholder="16 digit NIK" maxlength="16">
        @error('nik')
            <div class="invalid-feedback"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
        <small class="text-muted d-block mt-2"><i class="bi bi-info-circle me-1"></i>Wajib diisi sebelum meminjam buku</small>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label fw-600" style="color: #2d3748;">Nomor Telepon <span class="text-danger">*</span></label>
        <input id="phone" name="phone" type="text" class="form-control form-control-lg @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="081234567890">
        @error('phone')
            <div class="invalid-feedback"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
        <small class="text-muted d-block mt-2"><i class="bi bi-info-circle me-1"></i>Wajib diisi sebelum meminjam buku</small>
    </div>

    <div class="mb-3">
        <label for="address" class="form-label fw-600" style="color: #2d3748;">Alamat <span class="text-danger">*</span></label>
        <textarea id="address" name="address" class="form-control form-control-lg @error('address') is-invalid @enderror" rows="3" placeholder="Jl. Contoh No. 123">{{ old('address', $user->address) }}</textarea>
        @error('address')
            <div class="invalid-feedback"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
        <small class="text-muted d-block mt-2"><i class="bi bi-info-circle me-1"></i>Wajib diisi sebelum meminjam buku</small>
    </div>

    <div class="d-flex align-items-center gap-3 mt-4">
        <button type="submit" class="btn btn-primary fw-600">
            <i class="bi bi-check me-2"></i>Simpan Perubahan
        </button>
        @if (session('status') === 'profile-updated')
            <span class="text-success fw-600"><i class="bi bi-check-circle me-1"></i>Tersimpan</span>
        @endif
    </div>
</form>

<style>
    .fw-600 {
        font-weight: 600;
    }
</style>

