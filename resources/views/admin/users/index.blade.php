<x-admin-layout>
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div class="mb-3 mb-md-0">
                <h1 class="mb-0"><i class="bi bi-people me-2"></i>Manajemen Pengguna</h1>
                <p class="mb-0 mt-2 opacity-75">Kelola pengguna terdaftar</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
                <div class="col-12 col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama, email, atau NIK..." value="{{ request('search') }}">
                </div>
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Cari
                    </button>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th class="d-none d-md-table-cell">Email</th>
                            <th class="d-none d-lg-table-cell">NIK</th>
                            <th class="d-none d-lg-table-cell">Telepon</th>
                            <th>Status</th>
                            <th class="d-none d-md-table-cell">Peminjaman</th>
                            <th class="d-none d-lg-table-cell">Aktif</th>
                            <th class="d-none d-lg-table-cell">Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $user->name }}</strong>
                                            <br>
                                            <small class="text-muted">Bergabung {{ $user->created_at->format('d M Y') }}</small>
                                            <div class="d-md-none">
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">{{ $user->email }}</td>
                                <td class="d-none d-lg-table-cell">{{ $user->nik ?? '-' }}</td>
                                <td class="d-none d-lg-table-cell">{{ $user->phone ?? '-' }}</td>
                                <td>
                                    @if($user->ban_status)
                                        <span class="badge bg-danger">Diblokir</span>
                                    @else
                                        <span class="badge bg-success">Aktif</span>
                                    @endif
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span class="badge bg-primary">{{ $user->borrowings_count }}</span>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <span class="badge bg-warning text-dark">{{ $user->active_borrowings_count }}</span>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    @if($user->total_fines > 0)
                                        <span class="text-danger fw-bold">Rp{{ number_format($user->total_fines, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($user->ban_status)
                                            <form action="{{ route('admin.users.unban', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membuka blokir pengguna ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Buka Blokir">
                                                    <i class="bi bi-unlock"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-warning" title="Blokir" data-bs-toggle="modal" data-bs-target="#banModal{{ $user->id }}">
                                                <i class="bi bi-ban"></i>
                                            </button>
                                        @endif
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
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
                                    <p class="text-muted mb-0">Tidak ada pengguna ditemukan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
    </div>

    <!-- Ban Modals -->
    @foreach($users as $user)
        @if(!$user->ban_status)
            <div class="modal fade" id="banModal{{ $user->id }}" tabindex="-1" aria-labelledby="banModalLabel{{ $user->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="banModalLabel{{ $user->id }}">Blokir Pengguna: {{ $user->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <form action="{{ route('admin.users.ban', $user) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="ban_reason{{ $user->id }}" class="form-label">Alasan pemblokiran (opsional)</label>
                                    <textarea class="form-control" id="ban_reason{{ $user->id }}" name="ban_reason" rows="3" placeholder="Masukkan alasan pemblokiran pengguna ini..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">Blokir Pengguna</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</x-admin-layout>
