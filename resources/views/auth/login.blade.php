<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login {{ ucfirst($role) }} - BookHive</title>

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
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 2rem;
            margin: 2rem 0;
        }
        .role-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .admin-color { color: #e74c3c; }
        .petugas-color { color: #3498db; }
        .anggota-color { color: #2ecc71; }
        
        .btn-custom {
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
        }
        .btn-admin {
            background-color: #e74c3c;
            border-color: #e74c3c;
        }
        .btn-admin:hover {
            background-color: #c0392b;
            border-color: #c0392b;
        }
        .btn-petugas {
            background-color: #3498db;
            border-color: #3498db;
        }
        .btn-petugas:hover {
            background-color: #2980b9;
            border-color: #2980b9;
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
            <div class="col-md-6 col-lg-4">
                <div class="login-card">
                    <div class="text-center mb-4">
                        <a href="{{ route('landing') }}" class="text-decoration-none">
                            <i class="fas fa-book-open text-primary fs-1"></i>
                            <h2 class="mt-2 text-dark">BookHive</h2>
                        </a>
                        
                        @if($role === 'admin')
                            <i class="fas fa-user-shield role-icon admin-color"></i>
                            <h3 class="admin-color">Admin Login</h3>
                        @elseif($role === 'petugas')
                            <i class="fas fa-user-tie role-icon petugas-color"></i>
                            <h3 class="petugas-color">Petugas Login</h3>
                        @else
                            <i class="fas fa-user role-icon anggota-color"></i>
                            <h3 class="anggota-color">Anggota Login</h3>
                        @endif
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

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <input type="hidden" name="role" value="{{ $role }}">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input id="email" type="email" class="form-control" name="email" 
                                       value="{{ old('email') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password" type="password" class="form-control" name="password" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom text-white
                                @if($role === 'admin') btn-admin
                                @elseif($role === 'petugas') btn-petugas
                                @else btn-anggota
                                @endif">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Login as {{ ucfirst($role) }}
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        @if($role === 'anggota')
                            <p class="mb-2">Belum memiliki akun?</p>
                            <a href="{{ route('register.form') }}" class="btn btn-outline-success btn-custom">
                                <i class="fas fa-user-plus me-2"></i>
                                Daftar Anggota
                            </a>
                        @endif
                        
                        <div class="mt-3">
                            <a href="{{ route('landing') }}" class="text-muted">
                                <i class="fas fa-arrow-left me-1"></i>
                                Kembali ke Beranda
                            </a>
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