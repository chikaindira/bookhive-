@extends('layouts.petugas')

@section('title', 'Proses Peminjaman')
@section('page-title', 'Proses Peminjaman Buku')

@section('content')
<div class="row">
    <!-- Form Peminjaman -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-2"></i>
                    Form Peminjaman Buku
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('petugas.borrowing.process') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Pilih Anggota</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" 
                                        data-membership="{{ $user->membership ? ($user->membership->isActive() ? 'active' : 'inactive') : 'none' }}">
                                    {{ $user->name }} - {{ $user->email }}
                                    @if($user->membership && $user->membership->isActive())
                                        <span class="text-success">(Aktif)</span>
                                    @else
                                        <span class="text-danger">(Tidak Aktif)</span>
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Pastikan anggota memiliki keanggotaan aktif</div>
                    </div>

                    <div class="mb-3">
                        <label for="book_id" class="form-label">Pilih Buku</label>
                        <select class="form-select" id="book_id" name="book_id" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" data-stock="{{ $book->stock }}">
                                    {{ $book->title }} - {{ $book->author }}
                                    (Stok: {{ $book->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="days" class="form-label">Durasi Peminjaman (Hari)</label>
                        <select class="form-select" id="days" name="days" required>
                            <option value="">-- Pilih Durasi --</option>
                            <option value="3">3 Hari</option>
                            <option value="7" selected>7 Hari (Default)</option>
                            <option value="14">14 Hari</option>
                            <option value="21">21 Hari</option>
                            <option value="30">30 Hari</option>
                        </select>
                    </div>

                    <div id="borrowing-summary" class="alert alert-info" style="display: none;">
                        <h6>Ringkasan Peminjaman:</h6>
                        <ul class="mb-0">
                            <li><strong>Anggota:</strong> <span id="selected-user"></span></li>
                            <li><strong>Buku:</strong> <span id="selected-book"></span></li>
                            <li><strong>Jatuh Tempo:</strong> <span id="due-date"></span></li>
                        </ul>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-2"></i>
                            Proses Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info & Guidelines -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Panduan Peminjaman
                </h6>
            </div>
            <div class="card-body">
                <h6>Syarat Peminjaman:</h6>
                <ul>
                    <li>Anggota harus memiliki keanggotaan aktif</li>
                    <li>Buku harus tersedia (stok > 0)</li>
                    <li>Maksimal durasi peminjaman 30 hari</li>
                    <li>Satu anggota tidak boleh meminjam buku yang sama berulang</li>
                </ul>

                <h6 class="mt-4">Durasi Peminjaman:</h6>
                <ul>
                    <li><strong>3 Hari:</strong> Untuk buku referensi cepat</li>
                    <li><strong>7 Hari:</strong> Durasi standar (recommended)</li>
                    <li><strong>14-21 Hari:</strong> Untuk buku akademik</li>
                    <li><strong>30 Hari:</strong> Maksimal untuk penelitian</li>
                </ul>

                <div class="alert alert-warning mt-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Pastikan data anggota dan buku sudah benar sebelum memproses peminjaman.
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Statistik Hari Ini
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary">{{ \App\Models\Borrowing::whereDate('borrow_date', today())->count() }}</h4>
                        <small class="text-muted">Peminjaman</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ \App\Models\Book::sum('stock') }}</h4>
                        <small class="text-muted">Total Stok</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('user_id');
    const bookSelect = document.getElementById('book_id');
    const daysSelect = document.getElementById('days');
    const summaryDiv = document.getElementById('borrowing-summary');

    function updateSummary() {
        const userId = userSelect.value;
        const bookId = bookSelect.value;
        const days = daysSelect.value;

        if (userId && bookId && days) {
            const userName = userSelect.options[userSelect.selectedIndex].text.split(' - ')[0];
            const bookName = bookSelect.options[bookSelect.selectedIndex].text.split(' (Stok:')[0];
            
            const today = new Date();
            const dueDate = new Date(today.getTime() + (days * 24 * 60 * 60 * 1000));
            
            document.getElementById('selected-user').textContent = userName;
            document.getElementById('selected-book').textContent = bookName;
            document.getElementById('due-date').textContent = dueDate.toLocaleDateString('id-ID');
            
            summaryDiv.style.display = 'block';
        } else {
            summaryDiv.style.display = 'none';
        }
    }

    userSelect.addEventListener('change', updateSummary);
    bookSelect.addEventListener('change', updateSummary);
    daysSelect.addEventListener('change', updateSummary);
});
</script>
@endpush
@endsection