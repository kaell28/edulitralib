<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-arrow-left-right me-2"></i>Manajemen Peminjaman</h1>
                <p class="mb-0 mt-2 opacity-75">Kelola peminjaman dan pengembalian buku</p>
            </div>
            <a href="{{ route('admin.borrowings.create') }}" class="btn btn-light">
                <i class="bi bi-plus-lg me-2"></i>Peminjaman Baru
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.borrowings.index') }}" class="row g-3">
                <div class="col-12 col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan pengguna atau buku..." value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Tertunda</option>
                        <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Cari
                    </button>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary w-100">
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
                            <th>Pengguna</th>
                            <th>Buku</th>
                            <th class="d-none d-sm-table-cell">ISBN</th>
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
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $borrowing->user->name }}</strong>
                                            <br>
                                            <small class="text-muted d-md-none">{{ $borrowing->borrow_date->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                </td>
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
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    <small class="text-muted">{{ $borrowing->bookCopy->isbn ?? '-' }}</small>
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
                                        <a href="{{ route('admin.borrowings.show', $borrowing) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($borrowing->status === 'pending')
                                            <form action="{{ route('admin.borrowings.approve', $borrowing) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Setujui">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if(in_array($borrowing->status, ['borrowed', 'overdue']))
                                            <form action="{{ route('admin.borrowings.return', $borrowing) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-info" title="Kembalikan">
                                                    <i class="bi bi-arrow-return-left"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.borrowings.destroy', $borrowing) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peminjaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                    <p class="text-muted mb-0">Tidak ada peminjaman ditemukan</p>
                                    <a href="{{ route('admin.borrowings.create') }}" class="btn btn-primary mt-3">
                                        <i class="bi bi-plus-lg me-2"></i>Buat Peminjaman Pertama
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
</x-admin-layout>
