<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h1 class="mb-0"><i class="bi bi-tags me-2"></i>Manajemen Kategori</h1>
                <p class="mb-0 mt-2 opacity-75">Kelola kategori buku</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i><span class="d-none d-sm-inline">Tambah Kategori</span>
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="row g-2">
                <div class="col-12 col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari kategori..." value="{{ request('search') }}">
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i><span class="d-none d-sm-inline">Cari</span>
                    </button>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle me-1"></i><span class="d-none d-sm-inline">Reset</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="d-none d-md-table-cell">Slug</th>
                            <th class="d-none d-sm-table-cell">Buku</th>
                            <th class="d-none d-lg-table-cell">Dibuat</th>
                            <th style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                    <div class="d-md-none small text-muted">{{ $category->slug }}</div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <code class="small">{{ $category->slug }}</code>
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $category->books_count }}</span>
                                </td>
                                <td class="d-none d-lg-table-cell text-muted small">{{ $category->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted mb-3">Tidak ada kategori</p>
                                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($categories->hasPages())
            <div class="card-footer bg-white">
                {{ $categories->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
