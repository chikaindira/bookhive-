@extends('layouts.anggota')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')

@section('content')
<!-- Search Form -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('anggota.catalog') }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Cari judul buku atau nama penulis..." 
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="category">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i>
                                Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Books Grid -->
<div class="row">
    @if($books->count() > 0)
        @foreach($books as $book)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card book-card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-secondary">{{ $book->category->name }}</span>
                                <span class="badge {{ $book->isAvailable() ? 'bg-success' : 'bg-danger' }}">
                                    {{ $book->isAvailable() ? 'Tersedia' : 'Tidak Tersedia' }}
                                </span>
                            </div>
                            <h5 class="card-title">{{ $book->title }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $book->author }}</h6>
                        </div>
                        
                        <div class="flex-grow-1">
                            <p class="card-text">{{ Str::limit($book->description, 100) }}</p>
                        </div>
                        
                        <div class="mt-3">
                            <div class="row align-items-center">
                                <div class="col">
                                    <small class="text-muted">
                                        <i class="fas fa-warehouse me-1"></i>
                                        Stok: {{ $book->stock }}
                                    </small>
                                </div>
                                <div class="col-auto">
                                    @if($book->isAvailable())
                                        <form method="POST" action="{{ route('anggota.borrow') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                                            <button type="submit" class="btn btn-primary btn-sm"
                                                    onclick="return confirm('Yakin ingin meminjam buku ini?')">
                                                <i class="fas fa-plus me-1"></i>
                                                Pinjam
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled>
                                            <i class="fas fa-times me-1"></i>
                                            Tidak Tersedia
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-4"></i>
                <h4 class="text-muted">Tidak ada buku ditemukan</h4>
                <p class="text-muted">Coba ubah kata kunci pencarian atau kategori</p>
                <a href="{{ route('anggota.catalog') }}" class="btn btn-primary">
                    <i class="fas fa-refresh me-2"></i>
                    Lihat Semua Buku
                </a>
            </div>
        </div>
    @endif
</div>

@if($books->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Informasi:</strong> Peminjaman berlaku selama 7 hari. Anda dapat memperpanjang peminjaman dari dashboard.
        </div>
    </div>
</div>
@endif
@endsection