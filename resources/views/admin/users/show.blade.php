<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-person me-2"></i>Detail Pengguna</h1>
                <p class="mb-0 mt-2 opacity-75">Lihat informasi pengguna dan riwayat peminjaman</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Pengguna
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-person-fill fs-1"></i>
                    </div>

                    <h4 class="fw-bold mb-2">{{ $user->name }}</h4>
                    <p class="text-muted mb-3">{{ $user->email }}</p>

                    @if($user->ban_status)
                        <div class="alert alert-danger mb-3">
                            <i class="bi bi-ban me-2"></i>
                            <strong>Diblokir</strong>
                            @if($user->ban_reason)
                                <br><small>{{ $user->ban_reason }}</small>
                            @endif
                            @if($user->banned_at)
                                <br><small class="text-muted">Diblokir pada {{ $user->banned_at->format('d M Y H:i') }}</small>
                            @endif
                        </div>
                    @endif

                    <div class="d-grid gap-2">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="bg-light rounded p-3">
                                    <h5 class="fw-bold mb-0">{{ $user->borrowings->count() }}</h5>
                                    <small class="text-muted">Total Peminjaman</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded p-3">
                                    <h5 class="fw-bold mb-0">{{ $activeBorrowings->count() }}</h5>
                                    <small class="text-muted">Aktif</small>
                                </div>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="bg-light rounded p-3">
                                    <h5 class="fw-bold mb-0">{{ $returnedBorrowings->count() }}</h5>
                                    <small class="text-muted">Dikembalikan</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded p-3">
                                    <h5 class="fw-bold mb-0">{{ $overdueBorrowings->count() }}</h5>
                                    <small class="text-muted">Terlambat</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-vcard me-2"></i>Informasi Pribadi</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Nama Lengkap</label>
                        <p class="fw-bold mb-0">{{ $user->name }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Email</label>
                        <p class="fw-bold mb-0">{{ $user->email }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">NIK</label>
                        <p class="fw-bold mb-0">{{ $user->nik ?? 'Tidak ada' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Telepon</label>
                        <p class="fw-bold mb-0">{{ $user->phone ?? 'Tidak ada' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Alamat</label>
                        <p class="fw-bold mb-0">{{ $user->address ?? 'Tidak ada' }}</p>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small">Anggota Sejak</label>
                        <p class="fw-bold mb-0">{{ $user->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            @if($user->ban_status)
                <div class="card mb-4 border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-ban me-2"></i>Informasi Pemblokiran</h5>
                    </div>
                    <div class="card-body">
                        @if($user->ban_reason)
                            <div class="mb-3">
                                <label class="form-label text-muted small">Alasan</label>
                                <p class="fw-bold mb-0">{{ $user->ban_reason }}</p>
                            </div>
                        @endif
                        @if($user->banned_at)
                            <div class="mb-3">
                                <label class="form-label text-muted small">Diblokir Pada</label>
                                <p class="fw-bold mb-0">{{ $user->banned_at->format('d M Y H:i') }}</p>
                            </div>
                        @endif
                        <form action="{{ route('admin.users.unban', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membuka blokir pengguna ini?')">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-unlock me-2"></i>Buka Blokir Pengguna
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-shield-check me-2"></i>Aksi Akun</h5>
                    </div>
                    <div class="card-body">
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#banModal">
                            <i class="bi bi-ban me-2"></i>Blokir Pengguna
                        </button>
                    </div>
                </div>
            @endif

            @if($totalFines > 0)
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Total Denda</h5>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="fw-bold text-danger mb-0">Rp{{ number_format($totalFines, 0, ',', '.') }}</h3>
                        <small class="text-muted">Dari {{ $overdueBorrowings->count() }} peminjaman terlambat</small>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th class="d-none d-md-table-cell">Tanggal Pinjam</th>
                                    <th class="d-none d-md-table-cell">Tanggal Kembali</th>
                                    <th>Status</th>
                                    <th class="d-none d-lg-table-cell">Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($user->borrowings as $borrowing)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 50px;">
                                                    @if($borrowing->book->gambar)
                                                        <img src="{{ asset('uploads/' . $borrowing->book->gambar) }}" alt="{{ $borrowing->book->title }}" class="rounded" style="width: 40px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <i class="bi bi-book text-muted"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <strong>{{ Str::limit($borrowing->book->title, 30) }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $borrowing->book->author }}</small>
                                                    <div class="d-md-none">
                                                        <small class="text-muted">{{ $borrowing->borrow_date->format('d M Y') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell">{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                        <td class="d-none d-md-table-cell">{{ $borrowing->return_date->format('d M Y') }}</td>
                                        <td>
                                            @switch($borrowing->status)
                                                @case('pending')
                                                    <span class="badge bg-warning text-dark">Tertunda</span>
                                                    @break
                                                @case('borrowed')
                                                    <span class="badge bg-primary">Dipinjam</span>
                                                    @break
                                                @case('returned')
                                                    <span class="badge bg-success">Dikembalikan</span>
                                                    @break
                                                @case('overdue')
                                                    <span class="badge bg-danger">Terlambat</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td class="d-none d-lg-table-cell">
                                            @if($borrowing->fine_amount > 0)
                                                <span class="text-danger fw-bold">Rp{{ number_format($borrowing->fine_amount, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Tidak ada riwayat peminjaman</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ban Modal -->
    <div class="modal fade" id="banModal" tabindex="-1" aria-labelledby="banModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="banModalLabel">Blokir Pengguna: {{ $user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('admin.users.ban', $user) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="ban_reason" class="form-label">Alasan pemblokiran (opsional)</label>
                            <textarea class="form-control" id="ban_reason" name="ban_reason" rows="3" placeholder="Masukkan alasan pemblokiran pengguna ini..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Blokir Pengguna</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
