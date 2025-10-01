@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')

@section('content')
<!-- Monthly Statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Peminjaman Bulan Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $monthlyBorrowings->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Dikembalikan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $monthlyBorrowings->whereIn('status', ['dikembalikan', 'terlambat'])->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Masih Dipinjam</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $monthlyBorrowings->where('status', 'dipinjam')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book-open fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Terlambat</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $monthlyBorrowings->where('status', 'terlambat')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Monthly Borrowings Report -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Laporan Peminjaman Bulanan</h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                        aria-labelledby="dropdownMenuLink">
                        <div class="dropdown-header">Export Options:</div>
                        <a class="dropdown-item" href="#">Export to PDF</a>
                        <a class="dropdown-item" href="#">Export to Excel</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($monthlyBorrowings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Anggota</th>
                                    <th>Buku</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthlyBorrowings->take(10) as $borrowing)
                                    <tr>
                                        <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                        <td>{{ $borrowing->user->name }}</td>
                                        <td>{{ $borrowing->book->title }}</td>
                                        <td>{{ $borrowing->due_date->format('d M Y') }}</td>
                                        <td>
                                            @switch($borrowing->status)
                                                @case('dipinjam')
                                                    <span class="badge bg-warning">Dipinjam</span>
                                                    @break
                                                @case('dikembalikan')
                                                    <span class="badge bg-success">Dikembalikan</span>
                                                    @break
                                                @case('terlambat')
                                                    <span class="badge bg-danger">Terlambat</span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($monthlyBorrowings->count() > 10)
                        <div class="text-center mt-3">
                            <small class="text-muted">Menampilkan 10 dari {{ $monthlyBorrowings->count() }} data peminjaman</small>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada data peminjaman bulan ini</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Popular Books -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Buku Paling Populer</h6>
            </div>
            <div class="card-body">
                @if($popularBooks->count() > 0)
                    @foreach($popularBooks as $index => $book)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary rounded-pill">{{ $index + 1 }}</span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="small fw-bold">{{ $book->title }}</div>
                                <div class="small text-muted">{{ $book->author }}</div>
                                <div class="progress mt-1" style="height: 4px;">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: {{ $book->borrowings_count > 0 ? ($book->borrowings_count / $popularBooks->first()->borrowings_count) * 100 : 0 }}%">
                                    </div>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="badge bg-success">{{ $book->borrowings_count }}</span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada data</h6>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <div class="h4 text-primary">{{ \App\Models\Book::count() }}</div>
                        <div class="small text-muted">Total Buku</div>
                    </div>
                    <div class="col-6">
                        <div class="h4 text-success">{{ \App\Models\User::where('role', 'anggota')->count() }}</div>
                        <div class="small text-muted">Anggota</div>
                    </div>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <div class="h4 text-warning">{{ \App\Models\Borrowing::where('status', 'dipinjam')->count() }}</div>
                        <div class="small text-muted">Dipinjam</div>
                    </div>
                    <div class="col-6">
                        <div class="h4 text-info">{{ \App\Models\Category::count() }}</div>
                        <div class="small text-muted">Kategori</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Charts Section -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Analisis Tren Peminjaman</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Fitur Pengembangan:</strong> Area ini dapat dikembangkan untuk menampilkan grafik tren peminjaman, 
                    analisis kategori buku favorit, dan laporan statistik lainnya menggunakan Chart.js atau library grafik lainnya.
                </div>
                
                <!-- Sample Chart Placeholder -->
                <div class="text-center py-5 bg-light rounded">
                    <i class="fas fa-chart-area fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Grafik Tren Peminjaman</h5>
                    <p class="text-muted">Visualisasi data peminjaman akan ditampilkan di sini</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection