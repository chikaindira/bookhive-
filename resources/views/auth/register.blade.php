<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Anggota - BookHive</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 2rem;
            margin: 2rem 0;
        }
        .btn-custom {
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
        }
        .btn-anggota {
            background-color: #2ecc71;
            border-color: #2ecc71;
        }
        .btn-anggota:hover {
            background-color: #27ae60;
            border-color: #27ae60;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="register-card">
                    <div class="text-center mb-4">
                        <a href="{{ route('landing') }}" class="text-decoration-none">
                            <i class="fas fa-book-open text-primary fs-1"></i>
                            <h2 class="mt-2 text-dark">BookHive</h2>
                        </a>
                        
                        <i class="fas fa-user-plus fs-1 text-success mt-3"></i>
                        <h3 class="text-success mt-2">Daftar Anggota</h3>
                        <p class="text-muted">Bergabunglah dengan perpustakaan digital kami</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input id="name" type="text" class="form-control" name="name" 
                                       value="{{ old('name') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input id="email" type="email" class="form-control" name="email" 
                                       value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password" type="password" class="form-control" name="password" required>
                            </div>
                            <div class="form-text">Password minimal 8 karakter</div>
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password-confirm" type="password" class="form-control" 
                                       name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom btn-anggota text-white">
                                <i class="fas fa-user-plus me-2"></i>
                                Daftar Anggota
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-2">Sudah memiliki akun?</p>
                        <a href="{{ route('login.form', 'anggota') }}" class="btn btn-outline-success btn-custom">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login Anggota
                        </a>
                        
                        <div class="mt-3">
                            <a href="{{ route('landing') }}" class="text-muted">
                                <i class="fas fa-arrow-left me-1"></i>
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>

                    <!-- Benefits Section -->
                    <div class="mt-4 pt-4 border-top">
                        <h6 class="text-center mb-3">Keuntungan Menjadi Anggota</h6>
                        <div class="row text-center">
                            <div class="col-6">
                                <i class="fas fa-book text-success mb-2"></i>
                                <small class="d-block">Akses Katalog Lengkap</small>
                            </div>
                            <div class="col-6">
                                <i class="fas fa-mobile-alt text-success mb-2"></i>
                                <small class="d-block">Pinjam Online</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>