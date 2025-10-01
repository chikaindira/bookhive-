@extends('layouts.petugas')

@section('title', 'Status Anggota')
@section('page-title', 'Status Keanggotaan Anggota')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>
                    Daftar Anggota Perpustakaan
                </h5>
                <span class="badge bg-info">{{ $members->count() }} Anggota Terdaftar</span>
            </div>
            <div class="card-body">
                @if($members->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Anggota</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status Keanggotaan</th>
                                    <th>Berlaku Hingga</th>
                                    <th>Peminjaman Aktif</th>
                                    <th>Total Pinjam</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($members as $index => $member)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&size=40&background=007bff&color=fff" 
                                                     class="rounded-circle me-3" width="40" height="40">
                                                <div>
                                                    <strong>{{ $member->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $member->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $member->created_at->format('d M Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($member->membership)
                                                @if($member->membership->isActive())
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        Aktif
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times-circle me-1"></i>
                                                        Tidak Aktif
                                                    </span>
                                                @endif
                                            @else
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-question-circle me-1"></i>
                                                    Belum Ada
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($member->membership)
                                                <div>
                                                    {{ $member->membership->valid_until->format('d M Y') }}
                                                    <br>
                                                    <small class="text-muted">
                                                        @if($member->membership->valid_until->isFuture())
                                                            {{ $member->membership->valid_until->diffForHumans() }}
                                                        @else
                                                            <span class="text-danger">Sudah berakhir</span>
                                                        @endif
                                                    </small>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $activeBorrowings = $member->borrowings->where('status', 'dipinjam');
                                            @endphp
                                            @if($activeBorrowings->count() > 0)
                                                <span class="badge bg-warning">
                                                    {{ $activeBorrowings->count() }} buku
                                                </span>
                                                @if($activeBorrowings->where('due_date', '<', now())->count() > 0)
                                                    <br>
                                                    <small class="text-danger">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        {{ $activeBorrowings->where('due_date', '<', now())->count() }} terlambat
                                                    </small>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $member->borrowings->count() }} kali
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                                        onclick="viewMemberDetail({{ $member->id }})" 
                                                        title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                @if($member->membership && !$member->membership->isActive())
                                                    <button type="button" class="btn btn-sm btn-outline-success" 
                                                            onclick="extendMembership({{ $member->id }})" 
                                                            title="Perpanjang Keanggotaan">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary Statistics -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-primary">{{ $members->count() }}</h4>
                                <small class="text-muted">Total Anggota</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-success">
                                    {{ $members->filter(function($member) { 
                                        return $member->membership && $member->membership->isActive(); 
                                    })->count() }}
                                </h4>
                                <small class="text-muted">Keanggotaan Aktif</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-warning">
                                    {{ $members->sum(function($member) { 
                                        return $member->borrowings->where('status', 'dipinjam')->count(); 
                                    }) }}
                                </h4>
                                <small class="text-muted">Peminjaman Aktif</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-danger">
                                    {{ $members->sum(function($member) { 
                                        return $member->borrowings->where('status', 'dipinjam')
                                            ->where('due_date', '<', now())->count(); 
                                    }) }}
                                </h4>
                                <small class="text-muted">Terlambat</small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted">Belum Ada Anggota Terdaftar</h4>
                        <p class="text-muted">Anggota akan muncul di sini setelah melakukan registrasi</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Member Detail Modal -->
<div class="modal fade" id="memberDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user me-2"></i>
                    Detail Anggota
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="memberDetailContent">
                    <!-- Content will be loaded via JavaScript -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Extend Membership Modal -->
<div class="modal fade" id="extendModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2"></i>
                    Perpanjang Keanggotaan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Fitur ini akan dikembangkan untuk memungkinkan perpanjangan keanggotaan.
                </div>
                <p>Untuk sementara, hubungi administrator untuk memperpanjang keanggotaan anggota.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function viewMemberDetail(memberId) {
    // In a real application, you would fetch member details via AJAX
    document.getElementById('memberDetailContent').innerHTML = `
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Detail lengkap untuk anggota ID: ${memberId} akan ditampilkan di sini.
            Fitur ini dapat dikembangkan lebih lanjut untuk menampilkan riwayat lengkap.
        </div>
    `;
    
    new bootstrap.Modal(document.getElementById('memberDetailModal')).show();
}

function extendMembership(memberId) {
    new bootstrap.Modal(document.getElementById('extendModal')).show();
}

// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add search functionality if needed
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'form-control mb-3';
    searchInput.placeholder = 'Cari nama atau email anggota...';
    
    // Insert search input before table (if you want to add this feature)
});
</script>
@endpush
@endsection