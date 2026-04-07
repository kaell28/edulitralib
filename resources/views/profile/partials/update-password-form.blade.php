<form method="post" action="{{ route('password.update') }}" novalidate>
    @csrf
    @method('put')

    <div class="mb-3">
        <label for="update_password_current_password" class="form-label fw-600" style="color: #2d3748;">Password Saat Ini</label>
        <input id="update_password_current_password" name="current_password" type="password" class="form-control form-control-lg @error('current_password', 'updatePassword') is-invalid @enderror" placeholder="Masukkan password saat ini">
        @error('current_password', 'updatePassword')
            <div class="invalid-feedback"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="update_password_password" class="form-label fw-600" style="color: #2d3748;">Password Baru</label>
        <input id="update_password_password" name="password" type="password" class="form-control form-control-lg @error('password', 'updatePassword') is-invalid @enderror" placeholder="Minimal 8 karakter">
        @error('password', 'updatePassword')
            <div class="invalid-feedback"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="update_password_password_confirmation" class="form-label fw-600" style="color: #2d3748;">Konfirmasi Password</label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control form-control-lg @error('password_confirmation', 'updatePassword') is-invalid @enderror" placeholder="Ulangi password baru">
        @error('password_confirmation', 'updatePassword')
            <div class="invalid-feedback"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex align-items-center gap-3 mt-4">
        <button type="submit" class="btn btn-primary fw-600">
            <i class="bi bi-check me-2"></i>Perbarui Password
        </button>
        @if (session('status') === 'password-updated')
            <span class="text-success fw-600"><i class="bi bi-check-circle me-1"></i>Tersimpan</span>
        @endif
    </div>
</form>

<style>
    .fw-600 {
        font-weight: 600;
    }
</style>

