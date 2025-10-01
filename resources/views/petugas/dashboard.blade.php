@extends('layouts.petugas')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Petugas')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title">Peminjaman Hari Ini</h6>
                        <h3 class="mb-0">{{ $todayBorrowings->count() }}</h3>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-book-open fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title">Pengembalian Hari Ini</h6>
                        <h3 class="mb-0">{{ $todayReturns->count() }}</h3>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-undo fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title">Terlambat</h6>
                        <h3 class="mb-0">{{ $overdueBorrowings->count() }}</h3>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title">Total Pengumuman</h6>
                        <h3 class="mb-0">{{ $announcements->count() }}</h3>
                    </div>
                    <div class="flex-shrink-0">
                        <i class="fas fa-bullhorn fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('petugas.borrowing') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus-circle me-2"></i>
                            Proses Peminjaman
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('petugas.returning') }}" class="btn btn-success w-100">
                            <i class="fas fa-check-circle me-2"></i>
                            Proses Pengembalian
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('petugas.announcements') }}" class="btn btn-info w-100">
                            <i class="fas fa-bullhorn me-2"></i>
                            Kelola Pengumuman
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('petugas.member.status') }}" class="btn btn-warning w-100">
                            <i class="fas fa-users me-2"></i>
                            Cek Status Anggota
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Overdue Borrowings -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Peminjaman Terlambat
                </h5>
                <span class="badge bg-warning">{{ $overdueBorrowings->count() }} items</span>
            </div>
            <div class="card-body">
                @if($overdueBorrowings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Anggota</th>
                                    <th>Buku</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Terlambat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overdueBorrowings as $borrowing)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $borrowing->user->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $borrowing->user->email }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $borrowing->book->title }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $borrowing->book->author }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $borrowing->due_date->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge bg-danger">
                                                {{ $borrowing->due_date->diffInDays(now()) }} hari
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('petugas.returning') }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i>
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h6 class="text-muted">Tidak ada peminjaman yang terlambat</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Announcements -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0">
                    <i class="fas fa-bullhorn me-2"></i>
                    Pengumuman Terbaru
                </h6>
                <a href="{{ route('petugas.announcements') }}" class="btn btn-sm btn-outline-primary">
                    Kelola
                </a>
            </div>
            <div class="card-body">
                @if($announcements->count() > 0)
                    @foreach($announcements as $announcement)
                        <div class="border-bottom pb-2 mb-2">
                            <h6 class="mb-1">{{ Str::limit($announcement->title, 30) }}</h6>
                            <p class="small text-muted mb-1">
                                {{ Str::limit($announcement->content, 60) }}
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $announcement->created_at->format('d M Y') }}
                            </small>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Belum ada pengumuman</p>
                @endif
            </div>
        </div>

        <!-- Today's Activities -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-calendar-day me-2"></i>
                    Aktivitas Hari Ini
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Peminjaman:</strong> {{ $todayBorrowings->count() }} transaksi
                </div>
                <div class="mb-3">
                    <strong>Pengembalian:</strong> {{ $todayReturns->count() }} transaksi
                </div>
                <div class="small text-muted">
                    <i class="fas fa-clock me-1"></i>
                    Terakhir diperbarui: {{ now()->format('H:i') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection