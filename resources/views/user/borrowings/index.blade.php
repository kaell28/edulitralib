<x-user-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-arrow-left-right me-2"></i>Peminjaman Saya</h1>
                <p class="mb-0 mt-2 opacity-75">Lihat dan kelola peminjaman buku Anda</p>
            </div>
            <a href="{{ route('user.borrowings.create') }}" class="btn btn-light">
                <i class="bi bi-plus-lg me-2"></i>Pinjam Buku
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-warning bg-opacity-10 text-warning me-3">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $activeBorrowings }}</h3>
                        <p class="mb-0 text-muted">Peminjaman Aktif</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-danger bg-opacity-10 text-danger me-3">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $overdueBorrowings }}</h3>
                        <p class="mb-0 text-muted">Terlambat</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">Rp{{ number_format($totalFines, 0, ',', '.') }}</h3>
                        <p class="mb-0 text-muted">Total Denda</p>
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

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('user.borrowings.index') }}" class="row g-3">
                <div class="col-12 col-md-8">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Tertunda</option>
                        <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Filter
                    </button>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('user.borrowings.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Borrowings Table -->
    <div class="card">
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $borrowing)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center me-2" style="width: 50px; height: 60px;">
                                            @if($borrowing->book->gambar)
                                                <img src="{{ asset('uploads/' . $borrowing->book->gambar) }}" alt="{{ $borrowing->book->title }}" class="rounded" style="width: 50px; height: 60px; object-fit: cover;">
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
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('user.borrowings.show', $borrowing) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($borrowing->status === 'pending')
                                            <form action="{{ route('user.borrowings.cancel', $borrowing) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan peminjaman ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                    <p class="text-muted mb-0">Tidak ada peminjaman ditemukan</p>
                                    <a href="{{ route('user.borrowings.create') }}" class="btn btn-primary mt-3">
                                        <i class="bi bi-plus-lg me-2"></i>Pinjam Buku Pertama Anda
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($borrowings->hasPages())
            <div class="card-footer bg-white">
                {{ $borrowings->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-user-layout>
