<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-plus-lg me-2"></i>Tambah Buku Baru</h1>
                <p class="mb-0 mt-2 opacity-75">Tambahkan buku baru ke koleksi</p>
            </div>
            <a href="{{ route('admin.books.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Buku
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Judul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="author" class="form-label fw-bold">Penulis <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('author') is-invalid @enderror" id="author" name="author" value="{{ old('author') }}" required>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="publisher" class="form-label fw-bold">Penerbit</label>
                                    <input type="text" class="form-control @error('publisher') is-invalid @enderror" id="publisher" name="publisher" value="{{ old('publisher') }}">
                                    @error('publisher')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-4">
                                <div class="mb-3">
                                    <label for="year" class="form-label fw-bold">Tahun <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year', date('Y')) }}" min="1900" max="{{ date('Y') + 1 }}" required>
                                    @error('year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="mb-3">
                                    <label for="isbn" class="form-label fw-bold">ISBN <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('isbn') is-invalid @enderror" id="isbn" name="isbn" value="{{ old('isbn') }}" placeholder="978xxxxxxxxxx" required>
                                        <button type="button" class="btn btn-outline-secondary" onclick="generateISBN()" title="Generate ISBN Otomatis">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">ISBN dasar untuk buku ini</small>
                                    @error('isbn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="mb-3">
                                    <label for="stock" class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" required>
                                    <small class="text-muted">Contoh ISBN salinan: 978xxx-001, 978xxx-002</small>
                                    @error('stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_recommended" name="is_recommended" value="1" {{ old('is_recommended') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="is_recommended">
                                    <i class="bi bi-star-fill text-warning me-1"></i>Tandai sebagai Rekomendasi
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="mb-3">
                            <label for="gambar" class="form-label fw-bold">Gambar Sampul</label>
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/jpeg,image/png,image/jpg">
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Maks 2MB. Format: JPG, JPEG, PNG</small>
                        </div>

                        <div class="mb-3">
                            <div class="border rounded p-3 text-center bg-light shadow-sm">
                                <img id="gambar-preview" src="#" alt="Preview Sampul" class="img-fluid rounded d-none shadow-sm" style="max-height: 300px; width: 225px; height: 300px; object-fit: cover;">
                                <div id="gambar-placeholder">
                                    <i class="bi bi-image fs-1 text-muted"></i>
                                    <p class="text-muted mb-0 mt-2">Tidak ada gambar dipilih</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('gambar-preview').src = e.target.result;
                    document.getElementById('gambar-preview').classList.remove('d-none');
                    document.getElementById('gambar-placeholder').classList.add('d-none');
                }
                reader.readAsDataURL(file);
            }
        });

        function generateISBN() {
            const prefix = '978';
            const random = Math.floor(Math.random() * 10000000000).toString().padStart(10, '0');
            document.getElementById('isbn').value = prefix + random;
        }

        // Auto-generate ISBN when title is entered
        document.getElementById('title').addEventListener('input', function() {
            const isbnInput = document.getElementById('isbn');
            if (!isbnInput.value) {
                generateISBN();
            }
        });
    </script>
    @endpush
</x-admin-layout>
