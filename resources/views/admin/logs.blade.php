@extends('layouts.admin')

@section('title', 'Logs & Activity')
@section('page-title', 'System Logs & Activity')

@section('content')
<!-- Filter & Search -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Logs</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.logs') }}" class="row g-3">
            <div class="col-md-3">
                <label for="date_from" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <label for="activity_type" class="form-label">Jenis Aktivitas</label>
                <select class="form-select" id="activity_type" name="activity_type">
                    <option value="">Semua Aktivitas</option>
                    <option value="login" {{ request('activity_type') == 'login' ? 'selected' : '' }}>Login</option>
                    <option value="logout" {{ request('activity_type') == 'logout' ? 'selected' : '' }}>Logout</option>
                    <option value="borrow" {{ request('activity_type') == 'borrow' ? 'selected' : '' }}>Peminjaman</option>
                    <option value="return" {{ request('activity_type') == 'return' ? 'selected' : '' }}>Pengembalian</option>
                    <option value="register" {{ request('activity_type') == 'register' ? 'selected' : '' }}>Registrasi</option>
                    <option value="book_added" {{ request('activity_type') == 'book_added' ? 'selected' : '' }}>Tambah Buku</option>
                    <option value="user_created" {{ request('activity_type') == 'user_created' ? 'selected' : '' }}>User Baru</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
                <a href="{{ route('admin.logs') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Activity Logs -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Aktivitas Sistem</h6>
        <div class="dropdown no-arrow">
            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                aria-labelledby="dropdownMenuLink">
                <div class="dropdown-header">Export Options:</div>
                <a class="dropdown-item" href="#" onclick="exportLogs('pdf')">
                    <i class="fas fa-file-pdf fa-sm fa-fw me-2 text-danger"></i>
                    Export to PDF
                </a>
                <a class="dropdown-item" href="#" onclick="exportLogs('excel')">
                    <i class="fas fa-file-excel fa-sm fa-fw me-2 text-success"></i>
                    Export to Excel
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="#" onclick="confirmClearLogs()">
                    <i class="fas fa-trash fa-sm fa-fw me-2"></i>
                    Clear Old Logs
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($logs->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered" id="logsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="15%">Waktu</th>
                            <th width="20%">User</th>
                            <th width="15%">Aktivitas</th>
                            <th width="35%">Deskripsi</th>
                            <th width="15%">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('d M Y H:i:s') }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($log->user)
                                            <div class="avatar-sm me-2">
                                                <div class="avatar-title rounded-circle bg-primary text-white">
                                                    {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $log->user->name }}</div>
                                                <small class="text-muted">{{ $log->user->email }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">System</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @switch($log->activity_type)
                                        @case('login')
                                            <span class="badge bg-success">
                                                <i class="fas fa-sign-in-alt me-1"></i>Login
                                            </span>
                                            @break
                                        @case('logout')
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                                            </span>
                                            @break
                                        @case('borrow')
                                            <span class="badge bg-info">
                                                <i class="fas fa-book me-1"></i>Pinjam
                                            </span>
                                            @break
                                        @case('return')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-undo me-1"></i>Kembali
                                            </span>
                                            @break
                                        @case('register')
                                            <span class="badge bg-primary">
                                                <i class="fas fa-user-plus me-1"></i>Daftar
                                            </span>
                                            @break
                                        @case('book_added')
                                            <span class="badge bg-success">
                                                <i class="fas fa-plus me-1"></i>Tambah Buku
                                            </span>
                                            @break
                                        @case('user_created')
                                            <span class="badge bg-primary">
                                                <i class="fas fa-user me-1"></i>User Baru
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-light text-dark">{{ $log->activity_type }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <div class="activity-description">
                                        {{ $log->description }}
                                        @if($log->details)
                                            <button class="btn btn-sm btn-outline-info ms-2" 
                                                    onclick="showLogDetails({{ $log->id }})" 
                                                    data-details="{{ $log->details }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="font-monospace small">{{ $log->ip_address ?? 'N/A' }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <small class="text-muted">
                        Menampilkan {{ $logs->firstItem() }} sampai {{ $logs->lastItem() }} 
                        dari {{ $logs->total() }} logs
                    </small>
                </div>
                <div>
                    {{ $logs->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-history fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">Tidak ada log aktivitas</h5>
                <p class="text-muted">Log aktivitas akan muncul setelah ada aktivitas pengguna</p>
            </div>
        @endif
    </div>
</div>

<!-- Log Details Modal -->
<div class="modal fade" id="logDetailsModal" tabindex="-1" aria-labelledby="logDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logDetailsModalLabel">Detail Log Aktivitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="logDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Clear Logs Confirmation Modal -->
<div class="modal fade" id="clearLogsModal" tabindex="-1" aria-labelledby="clearLogsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="clearLogsModalLabel">Hapus Log Lama</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Peringatan!</strong> Tindakan ini akan menghapus semua log yang lebih dari 30 hari. 
                    Tindakan ini tidak dapat dibatalkan.
                </div>
                <p>Apakah Anda yakin ingin melanjutkan?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('admin.logs.clear') }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Log Lama</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function showLogDetails(logId) {
        const button = event.target.closest('button');
        const details = button.getAttribute('data-details');
        
        let content = '<div class="alert alert-info">Detail lengkap aktivitas:</div>';
        
        if (details) {
            try {
                const parsedDetails = JSON.parse(details);
                content += '<div class="table-responsive">';
                content += '<table class="table table-sm">';
                for (const [key, value] of Object.entries(parsedDetails)) {
                    content += `<tr><th class="text-capitalize">${key.replace('_', ' ')}</th><td>${value}</td></tr>`;
                }
                content += '</table></div>';
            } catch (e) {
                content += `<pre class="bg-light p-3 rounded">${details}</pre>`;
            }
        } else {
            content += '<p class="text-muted">Tidak ada detail tambahan untuk log ini.</p>';
        }
        
        document.getElementById('logDetailsContent').innerHTML = content;
        
        const modal = new bootstrap.Modal(document.getElementById('logDetailsModal'));
        modal.show();
    }

    function confirmClearLogs() {
        const modal = new bootstrap.Modal(document.getElementById('clearLogsModal'));
        modal.show();
    }

    function exportLogs(format) {
        const params = new URLSearchParams(window.location.search);
        params.set('export', format);
        
        const url = `{{ route('admin.logs') }}?${params.toString()}`;
        window.open(url, '_blank');
    }

    // Auto-refresh logs every 30 seconds
    let autoRefresh = setInterval(function() {
        if (!document.querySelector('.modal.show')) {
            location.reload();
        }
    }, 30000);

    // Stop auto-refresh when modal is open
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('shown.bs.modal', () => clearInterval(autoRefresh));
        modal.addEventListener('hidden.bs.modal', () => {
            autoRefresh = setInterval(() => location.reload(), 30000);
        });
    });
</script>
@endsection