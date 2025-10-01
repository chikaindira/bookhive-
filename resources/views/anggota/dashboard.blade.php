@extends('layouts.anggota')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Welcome Section -->
    <div class="col-12 mb-4">
        <div class="row">
            <!-- Active Borrowings -->
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-1">Buku Dipinjam</h6>
                                <h3 class="mb-0">{{ $activeBorrowings->count() }}</h3>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-book-open fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Membership Status -->
            <div class="col-md-4 mb-3">
                <div class="card text-white {{ $membershipStatus && $membershipStatus->isActive() ? 'bg-success' : 'bg-warning' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-1">Status Keanggotaan</h6>
                                <h6 class="mb-0">
                                    {{ $membershipStatus && $membershipStatus->isActive() ? 'Aktif' : 'Tidak Aktif' }}
                                </h6>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-id-card fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Action -->
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-1">Katalog Buku</h6>
                                <a href="{{ route('anggota.catalog') }}" class="btn btn-light btn-sm">
                                    <i class="fas fa-search me-1"></i> Jelajahi
                                </a>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-books fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Active Borrowings -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-book-reader me-2"></i>
                    Buku yang Sedang Dipinjam
                </h5>
                <a href="{{ route('anggota.history') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-history me-1"></i>
                    Lihat Riwayat
                </a>
            </div>
            <div class="card-body">
                @if($activeBorrowings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeBorrowings as $borrowing)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $borrowing->book->title }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $borrowing->book->author }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : '-' }}</td>
                                        <td>
                                            @if($borrowing->due_date)
                                                <span class="badge {{ $borrowing->due_date->isPast() ? 'bg-danger' : 'bg-success' }}">
                                                    {{ $borrowing->due_date->format('d M Y') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($borrowing->isOverdue())
                                                <span class="badge bg-danger">Terlambat</span>
                                            @else
                                                <span class="badge bg-success">Aktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$borrowing->isOverdue())
                                                <form method="POST" action="{{ route('anggota.extend', $borrowing) }}" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-outline-primary" 
                                                            onclick="return confirm('Perpanjang peminjaman 7 hari?')">
                                                        <i class="fas fa-plus-circle me-1"></i>
                                                        Perpanjang
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada buku yang dipinjam</h6>
                        <a href="{{ route('anggota.catalog') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>
                            Jelajahi Katalog Buku
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Announcements & Membership -->
    <div class="col-lg-4">
        <!-- Recent Announcements -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-bullhorn me-2"></i>
                    Pengumuman Terbaru
                </h6>
            </div>
            <div class="card-body">
                @if($recentAnnouncements->count() > 0)
                    @foreach($recentAnnouncements as $announcement)
                        <div class="border-bottom pb-2 mb-2">
                            <h6 class="mb-1">{{ $announcement->title }}</h6>
                            <p class="small text-muted mb-1">
                                {{ Str::limit($announcement->content, 100) }}
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $announcement->created_at ? $announcement->created_at->format('d M Y') : '-' }}
                            </small>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Belum ada pengumuman</p>
                @endif
            </div>
        </div>

        <!-- Membership Info -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-id-card me-2"></i>
                    Informasi Keanggotaan
                </h6>
            </div>
            <div class="card-body">
                @if($membershipStatus)
                    <div class="mb-2">
                        <strong>Status:</strong> 
                        <span class="badge {{ $membershipStatus->isActive() ? 'bg-success' : 'bg-danger' }}">
                            {{ $membershipStatus->status }}
                        </span>
                    </div>
                    <div class="mb-2">
                        <strong>Berlaku Hingga:</strong><br>
                        {{ $membershipStatus->valid_until ? $membershipStatus->valid_until->format('d M Y') : '-' }}
                    </div>
                    @if($membershipStatus->valid_until && $membershipStatus->valid_until->diffInDays(now()) <= 30)
                        <div class="alert alert-warning alert-sm">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Keanggotaan akan berakhir dalam {{ $membershipStatus->valid_until->diffInDays(now()) }} hari
                        </div>
                    @endif
                @else
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        Anda belum memiliki keanggotaan aktif
                    </div>
                @endif
                <a href="{{ route('anggota.membership') }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="fas fa-info-circle me-1"></i>
                    Detail Keanggotaan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection