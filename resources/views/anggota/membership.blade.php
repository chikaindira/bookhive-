@extends('layouts.anggota')

@section('title', 'Informasi Keanggotaan')
@section('page-title', 'Informasi Keanggotaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-id-card me-2"></i>
                    Kartu Keanggotaan Digital
                </h5>
            </div>
            <div class="card-body">
                @if($membership)
                    <div class="row">
                        <!-- Member Info -->
                        <div class="col-md-8">
                            <div class="mb-4">
                                <h4 class="text-primary">{{ auth()->user()->name }}</h4>
                                <p class="text-muted mb-1">{{ auth()->user()->email }}</p>
                                <p class="text-muted">Member ID: #{{ str_pad(auth()->user()->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Status Keanggotaan</label>
                                        <div>
                                            <span class="badge fs-6 {{ $membership->isActive() ? 'bg-success' : 'bg-danger' }}">
                                                {{ $membership->isActive() ? 'AKTIF' : 'TIDAK AKTIF' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tanggal Bergabung</label>
                                        <p class="mb-0">{{ auth()->user()->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Berlaku Hingga</label>
                                        <p class="mb-0 {{ $membership->valid_until && $membership->valid_until->isPast() ? 'text-danger' : 'text-success' }}">
                                            {{ $membership->valid_until ? $membership->valid_until->format('d M Y') : '-' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Sisa Waktu</label>
                                        <p class="mb-0">
                                            @if($membership->valid_until && $membership->valid_until->isFuture())
                                                {{ $membership->valid_until->diffForHumans() }}
                                            @elseif($membership->valid_until)
                                                <span class="text-danger">Sudah berakhir</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Member Photo/Avatar -->
                        <div class="col-md-4 text-center">
                            <div class="mb-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&size=150&background=007bff&color=fff" 
                                     class="rounded-circle" width="150" height="150">
                            </div>
                            <h6>{{ auth()->user()->name }}</h6>
                            <small class="text-muted">Anggota Perpustakaan</small>
                        </div>
                    </div>

                    <!-- Membership Benefits -->
                    <hr class="my-4">
                    <h6 class="mb-3">
                        <i class="fas fa-star text-warning me-2"></i>
                        Keuntungan Keanggotaan
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Akses ke seluruh katalog buku digital
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Peminjaman buku hingga 30 hari
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Perpanjangan peminjaman otomatis
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Notifikasi pengumuman terbaru
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Riwayat peminjaman lengkap
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Akses 24/7 melalui web
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Expiry Warning -->
                    @if($membership->valid_until && $membership->valid_until->diffInDays(now()) <= 30 && $membership->valid_until->isFuture())
                        <div class="alert alert-warning mt-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Perhatian!</strong> Keanggotaan Anda akan berakhir dalam 
                            <strong>{{ $membership->valid_until->diffInDays(now()) }} hari</strong> 
                            ({{ $membership->valid_until->format('d M Y') }}). 
                            Hubungi petugas untuk memperpanjang keanggotaan.
                        </div>
                    @elseif($membership->valid_until && $membership->valid_until->isPast())
                        <div class="alert alert-danger mt-4">
                            <i class="fas fa-times-circle me-2"></i>
                            <strong>Keanggotaan Berakhir!</strong> Keanggotaan Anda telah berakhir pada 
                            {{ $membership->valid_until->format('d M Y') }}. 
                            Hubungi petugas untuk memperpanjang keanggotaan agar dapat melanjutkan peminjaman buku.
                        </div>
                    @endif

                @else
                    <!-- No Membership -->
                    <div class="text-center py-5">
                        <i class="fas fa-user-slash fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted">Keanggotaan Tidak Ditemukan</h4>
                        <p class="text-muted">Anda belum memiliki keanggotaan aktif di perpustakaan</p>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Silakan hubungi petugas perpustakaan untuk mengaktifkan keanggotaan Anda.
                        </div>
                    </div>
                @endif
            </div>
            <div class="card-footer text-center">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i>
                    Kartu keanggotaan digital ini dilindungi dan hanya berlaku untuk pemilik yang sah
                </small>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-md-4">
                <a href="{{ route('anggota.catalog') }}" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>
                    Jelajahi Katalog
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('anggota.history') }}" class="btn btn-outline-primary w-100">
                    <i class="fas fa-history me-2"></i>
                    Riwayat Peminjaman
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('anggota.dashboard') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection