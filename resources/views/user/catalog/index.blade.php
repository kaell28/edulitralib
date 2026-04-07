<x-user-layout>
    <div class="page-header">
        <h1 class="mb-0"><i class="bi bi-collection me-2"></i>Katalog Buku</h1>
        <p class="mb-0 mt-2 opacity-75">Jelajahi koleksi buku kami</p>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('user.catalog.index') }}" class="row g-3">
                <div class="col-12 col-md-4">
                    <div class="search-box">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-0" placeholder="Cari buku..." value="{{ request('search') }}">
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->books_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" id="recommended" name="recommended" value="1" {{ request('recommended') ? 'checked' : '' }}>
                        <label class="form-check-label" for="recommended">Hanya Rekomendasi</label>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Recommended Books -->
    @if($recommendedBooks->count() > 0 && !request('search') && !request('category'))
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-star-fill text-warning me-2"></i>Buku Rekomendasi</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 g-md-4">
                    @foreach($recommendedBooks as $book)
                        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                            <div class="book-card card h-100">
                                @if($book->gambar && $book->gambar !== '')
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
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- All Books -->
    <div class="card">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                @if(request('search') || request('category'))
                    <i class="bi bi-search me-2"></i>Hasil Pencarian
                @else
                    <i class="bi bi-collection me-2"></i>Semua Buku
                @endif
                <span class="badge bg-primary ms-2">{{ $books->total() }} buku</span>
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3 g-md-4">
                @forelse($books as $book)
                    <div class="col-12 col-sm-6 col-md-6 col-lg-4">
                        <div class="book-card card h-100">
                            @if($book->gambar)
                                <img src="{{ asset('uploads/' . $book->gambar) }}" alt="{{ $book->title }}" class="book-cover">
                            @else
                                <div class="book-placeholder">
                                    <i class="bi bi-book text-white fs-1"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="category-badge">{{ $book->category->name }}</span>
                                    @if($book->is_recommended)
                                        <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i></span>
                                    @endif
                                </div>
                                <h6 class="card-title fw-bold mb-1">{{ Str::limit($book->title, 40) }}</h6>
                                <p class="card-text text-muted small mb-2">{{ $book->author }}</p>
                                <p class="card-text text-muted small mb-0">
                                    <i class="bi bi-calendar me-1"></i>{{ $book->year }}
                                </p>
                            </div>
                            <div class="card-footer bg-white border-0 pt-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">
                                        @if($book->stock > 0)
                                            <span class="text-success"><i class="bi bi-check-circle me-1"></i>{{ $book->stock }} tersedia</span>
                                        @else
                                            <span class="text-danger"><i class="bi bi-x-circle me-1"></i>Habis</span>
                                        @endif
                                    </small>
                                </div>
                                <a href="{{ route('user.catalog.show', $book) }}" class="btn btn-sm btn-primary w-100">
                                    <i class="bi bi-eye me-1"></i>Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                        <p class="text-muted mb-0">Tidak ada buku ditemukan</p>
                        <a href="{{ route('user.catalog.index') }}" class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-left me-2"></i>Lihat Semua Buku
                        </a>
                    </div>
                @endforelse
            </div>

            @if($books->hasPages())
                <div class="mt-4">
                    {{ $books->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-user-layout>
