<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-eye me-2"></i>Detail Peminjaman</h1>
                <p class="mb-0 mt-2 opacity-75">Lihat informasi peminjaman</p>
            </div>
            <a href="{{ route('admin.borrowings.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Peminjaman
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($borrowing->book->gambar)
                        <img src="{{ asset('uploads/' . $borrowing->book->gambar) }}" alt="{{ $borrowing->book->title }}" class="img-fluid rounded mb-3" style="max-height: 250px;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 250px;">
                            <i class="bi bi-book fs-1 text-muted"></i>
                        </div>
                    @endif

                    <h4 class="fw-bold mb-2">{{ $borrowing->book->title }}</h4>
                    <p class="text-muted mb-3">{{ $borrowing->book->author }}</p>

                    @switch($borrowing->status)
                        @case('pending')
                            <span class="badge bg-warning text-dark fs-6 mb-3">Tertunda</span>
                            @break
                        @case('borrowed')
                            <span class="badge bg-primary fs-6 mb-3">Dipinjam</span>
                            @break
                        @case('returned')
                            <span class="badge bg-success fs-6 mb-3">Dikembalikan</span>
                            @break
                        @case('overdue')
                            <span class="badge bg-danger fs-6 mb-3">Terlambat</span>
                            @break
                    @endswitch

                    <div class="d-grid gap-2">
                        @if($borrowing->status === 'pending')
                            <form action="{{ route('admin.borrowings.approve', $borrowing) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-2"></i>Setujui Peminjaman
                                </button>
                            </form>
                        @endif
                        @if(in_array($borrowing->status, ['borrowed', 'overdue']))
                            <form action="{{ route('admin.borrowings.return', $borrowing) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-info w-100">
                                    <i class="bi bi-arrow-return-left me-2"></i>Tandai Dikembalikan
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('admin.borrowings.edit', $borrowing) }}" class="btn btn-primary">
                            <i class="bi bi-pencil me-2"></i>Edit Peminjaman
                        </a>
                        <form action="{{ route('admin.borrowings.destroy', $borrowing) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peminjaman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-trash me-2"></i>Hapus Peminjaman
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person me-2"></i>Informasi Pengguna</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Nama</label>
                            <p class="fw-bold mb-0">{{ $borrowing->user->name }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Email</label>
                            <p class="fw-bold mb-0">{{ $borrowing->user->email }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">NIK</label>
                            <p class="fw-bold mb-0">{{ $borrowing->user->nik ?? 'Tidak ada' }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Telepon</label>
                            <p class="fw-bold mb-0">{{ $borrowing->user->phone ?? 'Tidak ada' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-book me-2"></i>Informasi Buku</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Judul</label>
                            <p class="fw-bold mb-0">{{ $borrowing->book->title }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Penulis</label>
                            <p class="fw-bold mb-0">{{ $borrowing->book->author }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">ISBN</label>
                            <p class="fw-bold mb-0">{{ $borrowing->book->isbn }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Kategori</label>
                            <p class="fw-bold mb-0">
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $borrowing->book->category->name }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-calendar me-2"></i>Detail Peminjaman</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Tanggal Pinjam</label>
                            <p class="fw-bold mb-0">{{ $borrowing->borrow_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Tanggal Kembali</label>
                            <p class="fw-bold mb-0">{{ $borrowing->return_date->format('d M Y') }}</p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Tanggal Pengembalian Aktual</label>
                            <p class="fw-bold mb-0">
                                @if($borrowing->actual_return_date)
                                    {{ $borrowing->actual_return_date->format('d M Y') }}
                                @else
                                    <span class="text-muted">Belum dikembalikan</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Status</label>
                            <p class="fw-bold mb-0">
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
                            </p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Jumlah Denda</label>
                            <p class="fw-bold mb-0">
                                @if($borrowing->fine_amount > 0)
                                    <span class="text-danger">Rp{{ number_format($borrowing->fine_amount, 0, ',', '.') }}</span>
                                    <br>
                                    <small class="text-muted">
                                        @php
                                            $daysOverdue = \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($borrowing->return_date));
                                        @endphp
                                        {{ $daysOverdue }} hari terlambat × Rp7.000/hari
                                    </small>
                                @else
                                    <span class="text-success">Tidak ada denda</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label text-muted small">Dibuat Pada</label>
                            <p class="fw-bold mb-0">{{ $borrowing->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
