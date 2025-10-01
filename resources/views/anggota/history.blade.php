@extends('layouts.anggota')

@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>
                    Riwayat Peminjaman Buku
                </h5>
            </div>
            <div class="card-body">
                @if($borrowings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($borrowings as $index => $borrowing)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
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
                                                <span class="badge {{ $borrowing->due_date->isPast() && $borrowing->status == 'dipinjam' ? 'bg-danger' : 'bg-info' }}">
                                                    {{ $borrowing->due_date->format('d M Y') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $borrowing->return_date ? $borrowing->return_date->format('d M Y') : '-' }}
                                        </td>
                                        <td>
                                            @switch($borrowing->status)
                                                @case('dipinjam')
                                                    @if($borrowing->isOverdue())
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            Terlambat
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-book-open me-1"></i>
                                                            Dipinjam
                                                        </span>
                                                    @endif
                                                    @break
                                                @case('dikembalikan')
                                                    <span class="badge bg-primary">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        Dikembalikan
                                                    </span>
                                                    @break
                                                @case('terlambat')
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-clock me-1"></i>
                                                        Terlambat Dikembalikan
                                                    </span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary Stats -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-primary">{{ $borrowings->count() }}</h4>
                                <small class="text-muted">Total Peminjaman</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-success">{{ $borrowings->where('status', 'dikembalikan')->count() }}</h4>
                                <small class="text-muted">Selesai</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-warning">{{ $borrowings->where('status', 'dipinjam')->count() }}</h4>
                                <small class="text-muted">Sedang Dipinjam</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-danger">{{ $borrowings->where('status', 'terlambat')->count() }}</h4>
                                <small class="text-muted">Pernah Terlambat</small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted">Belum Ada Riwayat Peminjaman</h4>
                        <p class="text-muted">Mulai jelajahi katalog buku dan lakukan peminjaman pertama Anda</p>
                        <a href="{{ route('anggota.catalog') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>
                            Jelajahi Katalog Buku
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection