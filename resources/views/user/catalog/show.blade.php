<x-user-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-book me-2"></i>Detail Buku</h1>
                <p class="mb-0 mt-2 opacity-75">Lihat informasi buku dan pinjam</p>
            </div>
            <a href="{{ route('user.catalog.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Katalog
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($book->gambar)
                        <img src="{{ asset('uploads/' . $book->gambar) }}" alt="{{ $book->title }}" class="img-fluid rounded mb-3" style="max-height: 400px;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 400px;">
                            <i class="bi bi-book fs-1 text-muted"></i>
                        </div>
                    @endif

                    <h4 class="fw-bold mb-2">{{ $book->title }}</h4>
                    <p class="text-muted mb-3">{{ $book->author }}</p>

                    @if($book->is_recommended)
                        <span class="badge bg-warning text-dark mb-3">
                            <i class="bi bi-star-fill me-1"></i>Rekomendasi
                        </span>
                    @endif

                    <div class="d-grid gap-2">
                        @if($book->stock > 0)
                            @if($hasBorrowed)
                                <button class="btn btn-secondary" disabled>
                                    <i class="bi bi-check-circle me-2"></i>Sudah Dipinjam
                                </button>
                            @else
                                <a href="{{ route('user.borrowings.create', ['book_id' => $book->id]) }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>Pinjam Buku Ini
                                </a>
                            @endif
                        @else
                            <button class="btn btn-secondary" disabled>
                                <i class="bi bi-x-circle me-2"></i>Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>Informasi Buku</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Judul</label>
                            <p class="fw-bold mb-0">{{ $book->title }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Penulis</label>
                            <p class="fw-bold mb-0">{{ $book->author }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Penerbit</label>
                            <p class="fw-bold mb-0">{{ $book->publisher ?? 'N/A' }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Kategori</label>
                            <p class="fw-bold mb-0">
                                <span class="category-badge">{{ $book->category->name }}</span>
                            </p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Tahun</label>
                            <p class="fw-bold mb-0">{{ $book->year }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">ISBN</label>
                            <p class="fw-bold mb-0">{{ $book->isbn }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Stok</label>
                            <p class="fw-bold mb-0">
                                @if($book->stock > 0)
                                    <span class="badge bg-success">{{ $book->stock }} tersedia</span>
                                @else
                                    <span class="badge bg-danger">Stok habis</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Status</label>
                            <p class="fw-bold mb-0">
                                @if($book->is_recommended)
                                    <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Rekomendasi</span>
                                @else
                                    <span class="badge bg-secondary">Biasa</span>
                                @endif
                            </p>
                        </div>
                        @if($book->description)
                            <div class="col-12 mb-3">
                                <label class="form-label text-muted small">Deskripsi</label>
                                <p class="mb-0">{{ $book->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($relatedBooks->count() > 0)
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-collection me-2"></i>Buku Terkait</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 g-md-4">
                            @foreach($relatedBooks as $relatedBook)
                                <div class="col-6 col-md-6 col-lg-4">
                                    <div class="book-card card h-100">
                                        @if($relatedBook->gambar)
                                            <img src="{{ asset('uploads/' . $relatedBook->gambar) }}" alt="{{ $relatedBook->title }}" class="book-cover">
                                        @else
                                            <div class="book-placeholder">
                                                <i class="bi bi-book text-white fs-1"></i>
                                            </div>
                                        @endif
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold mb-1">{{ Str::limit($relatedBook->title, 30) }}</h6>
                                            <p class="card-text text-muted small mb-2">{{ $relatedBook->author }}</p>
                                        </div>
                                        <div class="card-footer bg-white border-0 pt-0">
                                            <a href="{{ route('user.catalog.show', $relatedBook) }}" class="btn btn-sm btn-primary w-100">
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
        </div>
    </div>
</x-user-layout>
