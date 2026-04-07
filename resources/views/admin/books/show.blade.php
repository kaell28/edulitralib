<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-book me-2"></i>Detail Buku</h1>
                <p class="mb-0 mt-2 opacity-75">Lihat informasi buku dan riwayat peminjaman</p>
            </div>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-light">
                    <i class="bi bi-pencil me-2"></i>Edit
                </a>
                <a href="{{ route('admin.books.index') }}" class="btn btn-light">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Buku
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($book->gambar)
                        <img src="{{ asset('uploads/' . $book->gambar) }}" alt="{{ $book->title }}" class="img-fluid rounded mb-3" style="max-height: 300px;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 300px;">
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
                        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-primary">
                            <i class="bi bi-pencil me-2"></i>Edit Buku
                        </a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-trash me-2"></i>Hapus Buku
                            </button>
                        </form>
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
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $book->category->name }}</span>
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
                                    <span class="badge bg-danger">Habis</span>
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

            <!-- Daftar ISBN Buku -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-upc me-2"></i>Daftar Kode ISBN Buku</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Kode ISBN</th>
                                    <th class="text-center">Status</th>
                                    <th>Peminjam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($book->copies as $index => $copy)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td><code>{{ $copy->isbn }}</code></td>
                                        <td class="text-center">
                                            @if($copy->status === 'available')
                                                <span class="badge bg-success">Tersedia</span>
                                            @elseif($copy->status === 'borrowed')
                                                <span class="badge bg-warning text-dark">Dipinjam</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $copy->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($copy->status === 'borrowed' && $copy->borrowings->first())
                                                {{ $copy->borrowings->first()->user->name }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                            Belum ada salinan buku
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Pengguna</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($book->borrowings as $borrowing)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                                {{ $borrowing->user->name }}
                                            </div>
                                        </td>
                                        <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                        <td>{{ $borrowing->return_date->format('d M Y') }}</td>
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
                                        <td>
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
</x-admin-layout>
