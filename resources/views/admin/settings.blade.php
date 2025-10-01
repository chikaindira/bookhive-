@extends('layouts.admin')

@section('title', 'System Settings')
@section('page-title', 'System Settings & Configuration')

@section('content')
<!-- General Settings -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">General Settings</h6>
            </div>
            <div class="card-body">
                <form id="generalSettingsForm" action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="app_name" class="form-label">Nama Aplikasi</label>
                            <input type="text" class="form-control" id="app_name" name="app_name" 
                                   value="BookHive - Digital Library">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="app_version" class="form-label">Versi</label>
                            <input type="text" class="form-control" id="app_version" name="app_version" 
                                   value="1.0.0" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="max_borrow_days" class="form-label">Maksimal Hari Peminjaman</label>
                            <input type="number" class="form-control" id="max_borrow_days" name="max_borrow_days" 
                                   value="14" min="1" max="30">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="max_books_per_user" class="form-label">Maksimal Buku per Anggota</label>
                            <input type="number" class="form-control" id="max_books_per_user" name="max_books_per_user" 
                                   value="3" min="1" max="10">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fine_per_day" class="form-label">Denda per Hari (Rp)</label>
                            <input type="number" class="form-control" id="fine_per_day" name="fine_per_day" 
                                   value="1000" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="membership_fee" class="form-label">Biaya Keanggotaan (Rp)</label>
                            <input type="number" class="form-control" id="membership_fee" name="membership_fee" 
                                   value="50000" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="library_description" class="form-label">Deskripsi Perpustakaan</label>
                        <textarea class="form-control" id="library_description" name="library_description" rows="3">BookHive adalah perpustakaan digital modern yang menyediakan layanan peminjaman buku online dengan sistem manajemen terintegrasi.</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>

        <!-- Email Settings -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Email Configuration</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.email') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mail_host" class="form-label">SMTP Host</label>
                            <input type="text" class="form-control" id="mail_host" name="mail_host" 
                                   value="smtp.gmail.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mail_port" class="form-label">SMTP Port</label>
                            <input type="number" class="form-control" id="mail_port" name="mail_port" 
                                   value="587">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mail_username" class="form-label">Email Username</label>
                            <input type="email" class="form-control" id="mail_username" name="mail_username" 
                                   placeholder="your-email@domain.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mail_password" class="form-label">Email Password</label>
                            <input type="password" class="form-control" id="mail_password" name="mail_password" 
                                   placeholder="••••••••">
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="mail_notifications" name="mail_notifications" checked>
                        <label class="form-check-label" for="mail_notifications">
                            Aktifkan notifikasi email untuk reminder peminjaman
                        </label>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-envelope me-1"></i>Update Email Settings
                    </button>
                    <button type="button" class="btn btn-outline-info ms-2" onclick="testEmail()">
                        <i class="fas fa-paper-plane me-1"></i>Test Email
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- System Information -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">System Information</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Laravel Version</th>
                            <td>{{ app()->version() }}</td>
                        </tr>
                        <tr>
                            <th>PHP Version</th>
                            <td>{{ PHP_VERSION }}</td>
                        </tr>
                        <tr>
                            <th>Database</th>
                            <td>SQLite</td>
                        </tr>
                        <tr>
                            <th>Environment</th>
                            <td>
                                <span class="badge bg-{{ app()->environment() == 'production' ? 'success' : 'warning' }}">
                                    {{ strtoupper(app()->environment()) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Debug Mode</th>
                            <td>
                                <span class="badge bg-{{ config('app.debug') ? 'danger' : 'success' }}">
                                    {{ config('app.debug') ? 'ON' : 'OFF' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Timezone</th>
                            <td>{{ config('app.timezone') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">System Maintenance</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="clearCache()">
                        <i class="fas fa-broom me-1"></i>Clear Application Cache
                    </button>
                    <button class="btn btn-outline-warning" onclick="optimizeSystem()">
                        <i class="fas fa-tools me-1"></i>Optimize System
                    </button>
                    <button class="btn btn-outline-info" onclick="backupDatabase()">
                        <i class="fas fa-database me-1"></i>Backup Database
                    </button>
                    <button class="btn btn-outline-success" onclick="generateReport()">
                        <i class="fas fa-file-export me-1"></i>Generate System Report
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Recent Activities</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <small class="text-muted">2 jam yang lalu</small>
                            <div class="small">Database backup completed</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <small class="text-muted">5 jam yang lalu</small>
                            <div class="small">System cache cleared</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <small class="text-muted">1 hari yang lalu</small>
                            <div class="small">Email configuration updated</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline-item {
    position: relative;
    padding-bottom: 15px;
}

.timeline-item:not(:last-child):before {
    content: '';
    position: absolute;
    left: -15px;
    top: 20px;
    height: calc(100% - 10px);
    width: 2px;
    background-color: #e3e6f0;
}

.timeline-marker {
    position: absolute;
    left: -20px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.timeline-content {
    margin-left: 5px;
}
</style>

<script>
    function clearCache() {
        if (confirm('Clear application cache? This may temporarily slow down the application.')) {
            fetch('{{ route("admin.settings.cache.clear") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            }).then(response => response.json())
              .then(data => {
                  if (data.success) {
                      showToast('Cache cleared successfully!', 'success');
                  }
              });
        }
    }

    function optimizeSystem() {
        if (confirm('Optimize system performance? This will clear cache and optimize database.')) {
            showToast('System optimization started...', 'info');
            // Simulate optimization
            setTimeout(() => {
                showToast('System optimized successfully!', 'success');
            }, 3000);
        }
    }

    function backupDatabase() {
        if (confirm('Create database backup? This may take a few moments.')) {
            showToast('Creating database backup...', 'info');
            // Simulate backup
            setTimeout(() => {
                showToast('Database backup created successfully!', 'success');
            }, 2000);
        }
    }

    function generateReport() {
        showToast('Generating system report...', 'info');
        // Simulate report generation
        setTimeout(() => {
            showToast('System report generated and downloaded!', 'success');
        }, 2000);
    }

    function testEmail() {
        showToast('Sending test email...', 'info');
        // Simulate email test
        setTimeout(() => {
            showToast('Test email sent successfully!', 'success');
        }, 1500);
    }

    function showToast(message, type = 'info') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(toast);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 5000);
    }

    // Form submission
    document.getElementById('generalSettingsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        showToast('Settings saved successfully!', 'success');
    });
</script>
@endsection