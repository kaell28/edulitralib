<x-user-layout>
    <div class="page-header">
        <h1 class="mb-0"><i class="bi bi-house me-2"></i>Dashboard</h1>
        <p class="mb-0 mt-2 opacity-75">Selamat datang kembali, {{ Auth::user()->name }}!</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="bi bi-book"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $totalBorrowed }}</h3>
                        <p class="mb-0 text-muted">Total Dipinjam</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-warning bg-opacity-10 text-warning me-3">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $activeCount }}</h3>
                        <p class="mb-0 text-muted">Aktif</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $returnedCount }}</h3>
                        <p class="mb-0 text-muted">Dikembalikan</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-danger bg-opacity-10 text-danger me-3">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $overdueCount }}</h3>
                        <p class="mb-0 text-muted">Terlambat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($totalFines > 0)
        <div class="alert alert-danger mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">Denda Tertunggak</h5>
                    <p class="mb-0">Anda memiliki <strong>Rp{{ number_format($totalFines, 0, ',', '.') }}</strong> denda dari buku yang terlambat. Silakan kembalikan sesegera mungkin.</p>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3 g-md-4">
        <!-- Active Borrowings -->
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Peminjaman Aktif</h5>
                    <a href="{{ route('user.borrowings.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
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
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activeBorrowings as $borrowing)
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
                                                    <strong>{{ Str::limit($borrowing->book->title, 25) }}</strong>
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
                                                @case('overdue')
                                                    <span class="badge bg-danger">Terlambat</span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Tidak ada peminjaman aktif</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-12 col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-lightning me-2"></i>Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('user.catalog.index') }}" class="btn btn-primary">
                            <i class="bi bi-collection me-2"></i>Jelajahi Katalog
                        </a>
                        <a href="{{ route('user.borrowings.create') }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-2"></i>Pinjam Buku
                        </a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-person me-2"></i>Edit Profil
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-star me-2"></i>Buku Rekomendasi</h5>
                </div>
                <div class="card-body">
                    @forelse($recommendedBooks as $book)
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                            <div class="rounded bg-light d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 60px;">
                                @if($book->gambar)
                                    <img src="{{ asset('uploads/' . $book->gambar) }}" alt="{{ $book->title }}" class="rounded" style="width: 50px; height: 60px; object-fit: cover;">
                                @else
                                    <i class="bi bi-book text-muted"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold">{{ Str::limit($book->title, 25) }}</h6>
                                <small class="text-muted">{{ $book->author }}</small>
                            </div>
                            <a href="{{ route('user.catalog.show', $book) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    @empty
                        <p class="text-center text-muted py-3">Tidak ada buku rekomendasi</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Books -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock me-2"></i>Buku Terbaru</h5>
                    <a href="{{ route('user.catalog.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="row g-3 g-md-4">
                        @forelse($latestBooks as $book)
                            <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                                <div class="book-card card h-100">
                                    @if($book->gambar)
                                        <img src="{{ asset('uploads/' . $book->gambar) }}" alt="{{ $book->title }}" class="book-cover">
                                    @else
                                        <div class="book-placeholder">
                                            <i class="bi bi-book text-white fs-1"></i>
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <h6 class="card-title fw-bold mb-1">{{ Str::limit($book->title, 30) }}</h6>
                                        <p class="card-text text-muted small mb-2">{{ $book->author }}</p>
                                        <span class="category-badge">{{ $book->category->name }}</span>
                                    </div>
                                    <div class="card-footer bg-white border-0 pt-0">
                                        <a href="{{ route('user.catalog.show', $book) }}" class="btn btn-sm btn-primary w-100">
                                            <i class="bi bi-eye me-1"></i>Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                <p class="text-muted mb-0">Tidak ada buku tersedia</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-user-layout>
