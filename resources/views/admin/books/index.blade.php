<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-book me-2"></i>Manajemen Buku</h1>
                <p class="mb-0 mt-2 opacity-75">Kelola koleksi buku Anda</p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="btn btn-light">
                <i class="bi bi-plus-lg me-2"></i>Tambah Buku Baru
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.books.index') }}" class="row g-3">
                <div class="col-12 col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan judul, penulis, atau ISBN..." value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-3">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Cari
                    </button>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Books Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Sampul</th>
                            <th>Judul</th>
                            <th class="d-none d-md-table-cell">Penulis</th>
                            <th class="d-none d-lg-table-cell">Kategori</th>
                            <th class="d-none d-lg-table-cell">Tahun</th>
                            <th>Stok</th>
                            <th class="d-none d-md-table-cell">Rekomendasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr>
                                <td>
                                    @if($book->gambar)
                                        <img src="{{ asset('uploads/' . $book->gambar) }}" alt="{{ $book->title }}" class="rounded shadow-sm" style="width: 60px; height: 80px; object-fit: cover;">
                                    @else
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 80px;">
                                            <i class="bi bi-image text-muted fs-4"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $book->title }}</strong>
                                    <br>
                                    <small class="text-muted">ISBN: {{ $book->isbn }}</small>
                                    <div class="d-md-none">
                                        <small class="text-muted">{{ $book->author }}</small>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">{{ $book->author }}</td>
                                <td class="d-none d-lg-table-cell">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $book->category->name }}</span>
                                </td>
                                <td class="d-none d-lg-table-cell">{{ $book->year }}</td>
                                <td>
                                    @if($book->stock > 0)
                                        <span class="badge bg-success">{{ $book->stock }} tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                                <td class="d-none d-md-table-cell">
                                    @if($book->is_recommended)
                                        <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Ya</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.books.show', $book) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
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
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                    <p class="text-muted mb-0">Tidak ada buku ditemukan</p>
                                    <a href="{{ route('admin.books.create') }}" class="btn btn-primary mt-3">
                                        <i class="bi bi-plus-lg me-2"></i>Tambah Buku Pertama Anda
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($books->hasPages())
            <div class="card-footer bg-white">
                {{ $books->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
