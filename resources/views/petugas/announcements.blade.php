@extends('layouts.petugas')

@section('title', 'Kelola Pengumuman')
@section('page-title', 'Kelola Pengumuman')

@section('content')
<div class="row">
    <!-- Form Tambah Pengumuman -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Pengumuman Baru
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('petugas.announcements.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Pengumuman</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               placeholder="Masukkan judul pengumuman..." required>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Isi Pengumuman</label>
                        <textarea class="form-control" id="content" name="content" rows="6" 
                                  placeholder="Tulis isi pengumuman di sini..." required></textarea>
                        <div class="form-text">Gunakan bahasa yang jelas dan mudah dipahami</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>
                            Publikasikan Pengumuman
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Tips -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-lightbulb me-2"></i>
                    Tips Pengumuman Efektif
                </h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Gunakan judul yang menarik dan informatif
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Sertakan tanggal dan waktu jika diperlukan
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Berikan informasi yang jelas dan lengkap
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-check text-success me-2"></i>
                        Gunakan bahasa yang sopan dan mudah dipahami
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Daftar Pengumuman -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bullhorn me-2"></i>
                    Daftar Pengumuman
                </h5>
                <span class="badge bg-info">{{ $announcements->count() }} Pengumuman</span>
            </div>
            <div class="card-body">
                @if($announcements->count() > 0)
                    <div class="row">
                        @foreach($announcements as $announcement)
                            <div class="col-12 mb-4">
                                <div class="card border-left-primary">
                                    <div class="card-header bg-light">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="card-title mb-1">{{ $announcement->title }}</h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    {{ $announcement->created_at->format('d M Y H:i') }}
                                                    <span class="ms-3">
                                                        <i class="fas fa-clock me-1"></i>
                                                        {{ $announcement->created_at->diffForHumans() }}
                                                    </span>
                                                </small>
                                            </div>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                                        onclick="editAnnouncement({{ $announcement->id }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="deleteAnnouncement({{ $announcement->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text">{{ $announcement->content }}</p>
                                        
                                        <!-- Status Badge -->
                                        @if($announcement->created_at->isToday())
                                            <span class="badge bg-success">
                                                <i class="fas fa-star me-1"></i>
                                                Baru
                                            </span>
                                        @elseif($announcement->created_at->isCurrentWeek())
                                            <span class="badge bg-info">
                                                <i class="fas fa-clock me-1"></i>
                                                Minggu ini
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination would go here if needed -->
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-bullhorn fa-4x text-muted mb-4"></i>
                        <h5 class="text-muted">Belum Ada Pengumuman</h5>
                        <p class="text-muted">Buat pengumuman pertama Anda menggunakan form di samping</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>
                    Edit Pengumuman
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Judul Pengumuman</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_content" class="form-label">Isi Pengumuman</label>
                        <textarea class="form-control" id="edit_content" name="content" rows="6" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-trash me-2"></i>
                    Hapus Pengumuman
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian!</strong> Tindakan ini tidak dapat dibatalkan.
                </div>
                <p>Apakah Anda yakin ingin menghapus pengumuman ini?</p>
                <div class="bg-light p-3 rounded">
                    <strong id="deleteTitle"></strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    Batal
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function editAnnouncement(id) {
    // In a real application, you would fetch the announcement data via AJAX
    // For now, we'll show the modal (implementation would be completed with backend)
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function deleteAnnouncement(id) {
    // Set delete form action
    document.getElementById('deleteForm').action = `/petugas/announcements/${id}`;
    
    // Show modal
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Auto-resize textarea
document.addEventListener('DOMContentLoaded', function() {
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(function(textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });
});
</script>
@endpush
@endsection