<x-admin-layout>
    <div class="page-header">
        <h1 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
        <p class="mb-0 mt-2 opacity-75">Selamat datang kembali, {{ Auth::user()->name }}!</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="bi bi-book"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $totalBooks }}</h3>
                        <p class="mb-0 text-muted">Total Buku</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $totalUsers }}</h3>
                        <p class="mb-0 text-muted">Total Pengguna</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-warning bg-opacity-10 text-warning me-3">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $activeBorrowings }}</h3>
                        <p class="mb-0 text-muted">Peminjaman Aktif</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-danger bg-opacity-10 text-danger me-3">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $overdueBorrowings }}</h3>
                        <p class="mb-0 text-muted">Terlambat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-info bg-opacity-10 text-info me-3">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $pendingBorrowings }}</h3>
                        <p class="mb-0 text-muted">Permintaan Tertunda</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-secondary bg-opacity-10 text-secondary me-3">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $totalCategories }}</h3>
                        <p class="mb-0 text-muted">Kategori</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">Rp{{ number_format($totalFines, 0, ',', '.') }}</h3>
                        <p class="mb-0 text-muted">Total Denda</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card bg-white shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold">{{ $totalBorrowings }}</h3>
                        <p class="mb-0 text-muted">Total Peminjaman</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Book Borrowings Chart --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-graph-up me-2"></i>Peminjaman Buku Bulanan (Real-time)</h5>
                    <small class="text-muted">Pembaruan otomatis setiap 30 detik</small>
                </div>
                <div class="card-body p-4">
                    <div style="position: relative; height: 400px;">
                        <canvas id="monthlyBorrowingsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-md-4">
        <!-- Recent Borrowings -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Peminjaman Terbaru</h5>
                    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Pengguna</th>
                                    <th>Buku</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBorrowings as $borrowing)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                                {{ $borrowing->user->name }}
                                            </div>
                                        </td>
                                        <td>{{ $borrowing->book->title }}</td>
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
                                        <td>{{ $borrowing->created_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Tidak ada peminjaman terbaru</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommended Books -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-star me-2"></i>Buku Rekomendasi</h5>
                    <a href="{{ route('admin.books.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @forelse($recommendedBooks as $book)
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                            <div class="rounded bg-light d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            @if($book->gambar)
                                <img src="{{ asset('uploads/' . $book->gambar) }}" alt="{{ $book->title }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                    <i class="bi bi-book text-muted"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold">{{ Str::limit($book->title, 30) }}</h6>
                                <small class="text-muted">{{ $book->author }}</small>
                            </div>
                            <a href="{{ route('admin.books.show', $book) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    @empty
                        <p class="text-center text-muted py-3">Tidak ada buku rekomendasi</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('monthlyBorrowingsChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let borrowingChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Peminjaman Buku',
                data: [],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1
                    }
                },
                x: {
                    ticks: {
                        maxRotation: 45
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    function updateChart() {
        fetch('{{ route("admin.dashboard.borrowings.chart") }}')
            .then(response => response.json())
            .then(data => {
                borrowingChart.data.labels = data.labels;
                borrowingChart.data.datasets[0].data = data.data;
                borrowingChart.update('none');
            })
            .catch(error => console.error('Error updating chart:', error));
    }

    // Load initial data
    updateChart();

    // Real-time updates every 30 seconds
    setInterval(updateChart, 30000);
});
</script>

</x-admin-layout>
