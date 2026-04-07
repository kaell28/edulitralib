<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Buat Peminjaman Baru</h1>
                <p class="mb-0 mt-2 opacity-75">Buat peminjaman buku baru</p>
            </div>
            <a href="{{ route('admin.borrowings.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Peminjaman
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.borrowings.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="user_id" class="form-label fw-bold">Pengguna <span class="text-danger">*</span></label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                <option value="">Pilih Pengguna</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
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
                                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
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
                            <label for="book_copy_id" class="form-label fw-bold">No. ISBN Buku <span class="text-danger">*</span></label>
                            <select class="form-select @error('book_copy_id') is-invalid @enderror" id="book_copy_id" name="book_copy_id" required disabled>
                                <option value="">Pilih buku terlebih dahulu</option>
                            </select>
                            @error('book_copy_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="borrow_date" class="form-label fw-bold">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('borrow_date') is-invalid @enderror" id="borrow_date" name="borrow_date" value="{{ old('borrow_date', date('Y-m-d')) }}" required>
                            @error('borrow_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="return_date" class="form-label fw-bold">Tanggal Kembali <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('return_date') is-invalid @enderror" id="return_date" name="return_date" value="{{ old('return_date', date('Y-m-d', strtotime('+7 days'))) }}" required>
                            @error('return_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Default 7 hari dari tanggal pinjam</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Buat Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
    (function() {
        var booksData = [];
        @foreach($books as $book)
        booksData.push({
            id: {{ $book->id }},
            copies: [
                @foreach($book->copies as $copy)
                {id: {{ $copy->id }}, isbn: '{{ $copy->isbn }}'}@if(!$loop->last),@endif
                @endforeach
            ]
        });
        @endforeach

        var bookSelect = document.getElementById('book_id');
        var copySelect = document.getElementById('book_copy_id');

        bookSelect.addEventListener('change', function() {
            var bookId = this.value;
            copySelect.innerHTML = '<option value="">Pilih buku terlebih dahulu</option>';
            
            if (bookId) {
                var book = null;
                for (var i = 0; i < booksData.length; i++) {
                    if (booksData[i].id == bookId) {
                        book = booksData[i];
                        break;
                    }
                }
                if (book && book.copies.length > 0) {
                    copySelect.disabled = false;
                    for (var j = 0; j < book.copies.length; j++) {
                        var option = document.createElement('option');
                        option.value = book.copies[j].id;
                        option.textContent = book.copies[j].isbn;
                        copySelect.appendChild(option);
                    }
                } else {
                    copySelect.innerHTML = '<option value="">Tidak ada buku tersedia</option>';
                }
            } else {
                copySelect.disabled = true;
            }
        });

        document.getElementById('borrow_date').addEventListener('change', function() {
            var borrowDate = new Date(this.value);
            var returnDate = new Date(borrowDate);
            returnDate.setDate(returnDate.getDate() + 7);
            document.getElementById('return_date').value = returnDate.toISOString().split('T')[0];
        });
    })();
    </script>
    @endpush
</x-admin-layout>