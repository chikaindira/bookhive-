@extends('layouts.petugas')

@section('title', 'Proses Pengembalian')
@section('page-title', 'Proses Pengembalian Buku')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-undo me-2"></i>
                    Daftar Buku yang Sedang Dipinjam
                </h5>
                <span class="badge bg-primary">{{ $activeBorrowings->count() }} Peminjaman Aktif</span>
            </div>
            <div class="card-body">
                @if($activeBorrowings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Anggota</th>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeBorrowings as $borrowing)
                                    <tr class="{{ $borrowing->isOverdue() ? 'table-warning' : '' }}">
                                        <td>
                                            <div>
                                                <strong>{{ $borrowing->user->name }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-envelope me-1"></i>
                                                    {{ $borrowing->user->email }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $borrowing->book->title }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $borrowing->book->author }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $borrowing->borrow_date->format('d M Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $borrowing->isOverdue() ? 'bg-danger' : 'bg-success' }}">
                                                {{ $borrowing->due_date->format('d M Y') }}
                                                @if($borrowing->isOverdue())
                                                    <br><small>({{ $borrowing->due_date->diffInDays(now()) }} hari terlambat)</small>
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            @if($borrowing->isOverdue())
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    Terlambat
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    Aktif
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-success btn-sm" 
                                                    onclick="processReturn({{ $borrowing->id }}, '{{ $borrowing->book->title }}', '{{ $borrowing->user->name }}')">
                                                <i class="fas fa-check me-1"></i>
                                                Kembalikan
                                            </button>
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
                                <h4 class="text-primary">{{ $activeBorrowings->count() }}</h4>
                                <small class="text-muted">Total Aktif</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-success">{{ $activeBorrowings->where('due_date', '>=', now())->count() }}</h4>
                                <small class="text-muted">Dalam Batas</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-warning">{{ $activeBorrowings->where('due_date', '<', now())->count() }}</h4>
                                <small class="text-muted">Terlambat</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-info">{{ \App\Models\Borrowing::whereDate('return_date', today())->count() }}</h4>
                                <small class="text-muted">Dikembalikan Hari Ini</small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-4x text-success mb-4"></i>
                        <h4 class="text-muted">Tidak Ada Peminjaman Aktif</h4>
                        <p class="text-muted">Semua buku sudah dikembalikan atau belum ada peminjaman hari ini</p>
                        <a href="{{ route('petugas.borrowing') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>
                            Proses Peminjaman Baru
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Return Confirmation Modal -->
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-undo me-2"></i>
                    Konfirmasi Pengembalian
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Pastikan buku dalam kondisi baik sebelum memproses pengembalian.
                </div>
                <p>Apakah Anda yakin ingin memproses pengembalian untuk:</p>
                <ul>
                    <li><strong>Anggota:</strong> <span id="returnUserName"></span></li>
                    <li><strong>Buku:</strong> <span id="returnBookTitle"></span></li>
                    <li><strong>Tanggal Kembali:</strong> {{ now()->format('d M Y H:i') }}</li>
                </ul>
                <div id="overdueWarning" class="alert alert-warning" style="display: none;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Buku ini dikembalikan terlambat. Status akan diubah menjadi "terlambat".
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    Batal
                </button>
                <form id="returnForm" method="POST" style="display: inline;">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-1"></i>
                        Konfirmasi Pengembalian
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function processReturn(borrowingId, bookTitle, userName) {
    document.getElementById('returnUserName').textContent = userName;
    document.getElementById('returnBookTitle').textContent = bookTitle;
    
    // Set form action
    document.getElementById('returnForm').action = `/petugas/returning/${borrowingId}`;
    
    // Check if overdue (this would need to be passed from backend in real implementation)
    // For now, we'll show the warning for demonstration
    
    // Show modal
    new bootstrap.Modal(document.getElementById('returnModal')).show();
}

// Auto refresh page every 30 seconds to get latest data
setInterval(function() {
    if (document.visibilityState === 'visible') {
        location.reload();
    }
}, 30000);
</script>
@endpush
@endsection