<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Peminjaman</h1>
                <p class="mb-0 mt-2 opacity-75">Perbarui informasi peminjaman</p>
            </div>
            <a href="{{ route('admin.borrowings.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Peminjaman
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil me-2"></i>Edit Detail Peminjaman</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.borrowings.update', $borrowing) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="user_id" class="form-label fw-bold">Pengguna <span class="text-danger">*</span></label>
                                    <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                        <option value="">Pilih Pengguna</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id', $borrowing->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="book_id" class="form-label fw-bold">Buku <span class="text-danger">*</span></label>
                                    <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id" required>
                                        <option value="">Pilih Buku</option>
                                        @foreach($books as $book)
                                            <option value="{{ $book->id }}" {{ old('book_id', $borrowing->book_id) == $book->id ? 'selected' : '' }}>
                                                {{ $book->title }} ({{ $book->stock }} tersedia)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('book_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="borrow_date" class="form-label fw-bold">Tanggal Pinjam <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('borrow_date') is-invalid @enderror" id="borrow_date" name="borrow_date" value="{{ old('borrow_date', $borrowing->borrow_date->format('Y-m-d')) }}" required>
                                    @error('borrow_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="return_date" class="form-label fw-bold">Tanggal Kembali <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('return_date') is-invalid @enderror" id="return_date" name="return_date" value="{{ old('return_date', $borrowing->return_date->format('Y-m-d')) }}" required>
                                    @error('return_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="pending" {{ old('status', $borrowing->status) == 'pending' ? 'selected' : '' }}>Tertunda</option>
                                        <option value="borrowed" {{ old('status', $borrowing->status) == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                                        <option value="returned" {{ old('status', $borrowing->status) == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                                        <option value="overdue" {{ old('status', $borrowing->status) == 'overdue' ? 'selected' : '' }}>Terlambat</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="actual_return_date" class="form-label fw-bold">Tanggal Pengembalian Aktual</label>
                                    <input type="date" class="form-control @error('actual_return_date') is-invalid @enderror" id="actual_return_date" name="actual_return_date" value="{{ old('actual_return_date', $borrowing->actual_return_date ? $borrowing->actual_return_date->format('Y-m-d') : '') }}">
                                    @error('actual_return_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Hanya isi jika buku sudah dikembalikan</small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Perbarui Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>Info Peminjaman Saat Ini</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Pengguna Saat Ini</label>
                        <p class="fw-bold mb-0">{{ $borrowing->user->name }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Buku Saat Ini</label>
                        <p class="fw-bold mb-0">{{ $borrowing->book->title }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Status Saat Ini</label>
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
                    @if($borrowing->fine_amount > 0)
                        <div class="mb-3">
                            <label class="form-label text-muted small">Denda Saat Ini</label>
                            <p class="fw-bold mb-0 text-danger">Rp{{ number_format($borrowing->fine_amount, 0, ',', '.') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-lightbulb me-2"></i>Tips</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Mengubah status ke "Dikembalikan" akan menambah stok buku</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Mengubah status ke "Terlambat" akan menghitung denda</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <small>Tanggal pengembalian aktual opsional kecuali status "Dikembalikan"</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('borrow_date').addEventListener('change', function() {
            const borrowDate = new Date(this.value);
            const returnDate = new Date(borrowDate);
            returnDate.setDate(returnDate.getDate() + 7);
            document.getElementById('return_date').value = returnDate.toISOString().split('T')[0];
        });
    </script>
    @endpush
</x-admin-layout>
