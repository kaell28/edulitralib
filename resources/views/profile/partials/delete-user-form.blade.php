<div>
    <p class="text-muted mb-4">
        <i class="bi bi-exclamation-triangle me-2" style="color: #ef4444;"></i>
        Hati-hati! Setelah akun dihapus, semua data Anda akan dihapus secara permanen dan tidak dapat dipulihkan.
    </p>

    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
        <i class="bi bi-trash me-2"></i>Hapus Akun
    </button>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-circle me-2"></i>Konfirmasi Penghapusan Akun
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Perhatian!</strong> Tindakan ini tidak dapat dibatalkan. Semua data, riwayat peminjaman, dan informasi akun Anda akan dihapus secara permanen.
                </div>

                <p class="mb-3">Untuk melanjutkan penghapusan akun, silakan masukkan password Anda:</p>

                <form method="post" action="{{ route('profile.destroy') }}" id="deleteForm">
                    @csrf
                    @method('delete')

                    <div class="mb-3">
                        <label for="delete_password" class="form-label fw-600" style="color: #2d3748;">Password</label>
                        <input id="delete_password" name="password" type="password" class="form-control form-control-lg @error('password', 'userDeletion') is-invalid @enderror" placeholder="Masukkan password Anda" required>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback d-block">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-2"></i>Batal
                </button>
                <button type="submit" form="deleteForm" class="btn btn-danger">
                    <i class="bi bi-trash me-2"></i>Ya, Hapus Akun Saya
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-600 {
        font-weight: 600;
    }
</style>

