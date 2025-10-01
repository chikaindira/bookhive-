<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookHive - Digital Library</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        body {
            background: #f0f4ff;
            overflow-x: hidden;
        }
        
        /* Navbar */
        .navbar-custom {
            background: white;
            padding: 1.2rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: #4169E1 !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .navbar-brand i {
            color: #4169E1;
        }
        
        .nav-link {
            color: #475569 !important;
            font-weight: 500;
            margin: 0 1rem;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: #4169E1 !important;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #E6F0FF 0%, #F0F4FF 100%);
            min-height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        /* Decorative Blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.4;
            animation: float 20s infinite ease-in-out;
        }
        
        .blob-1 {
            width: 400px;
            height: 400px;
            background: #93C5FD;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }
        
        .blob-2 {
            width: 300px;
            height: 300px;
            background: #60A5FA;
            bottom: -50px;
            right: 10%;
            animation-delay: 5s;
        }
        
        .blob-3 {
            width: 250px;
            height: 250px;
            background: #DBEAFE;
            top: 40%;
            right: -50px;
            animation-delay: 10s;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        
        /* Hero Content */
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .hero-title .highlight {
            color: #4169E1;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .btn-primary-custom {
            background: #4169E1;
            color: white;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(65, 105, 225, 0.3);
        }
        
        .btn-primary-custom:hover {
            background: #3451b9;
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(65, 105, 225, 0.4);
        }
        
        .btn-outline-custom {
            background: transparent;
            color: #4169E1;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            border: 2px solid #4169E1;
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            background: #4169E1;
            color: white;
            transform: translateY(-3px);
        }
        
        /* Hero Illustration */
        .hero-illustration {
            position: relative;
            z-index: 2;
        }
        
        .illustration-wrapper {
            position: relative;
            animation: floatUp 6s infinite ease-in-out;
        }
        
        @keyframes floatUp {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .device-mockup {
            width: 100%;
            max-width: 500px;
        }
        
        /* Stats Section */
        .stats-section {
            margin-top: -50px;
            position: relative;
            z-index: 3;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(65, 105, 225, 0.15);
            border-color: #4169E1;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: #4169E1;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #64748b;
            font-weight: 500;
        }
        
        /* Role Cards Section */
        .role-section {
            padding: 5rem 0;
            background: white;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1e293b;
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: #64748b;
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .role-card {
            background: white;
            border-radius: 24px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid #E6F0FF;
            height: 100%;
        }
        
        .role-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(65, 105, 225, 0.2);
            border-color: #4169E1;
        }
        
        .role-icon-wrapper {
            width: 90px;
            height: 90px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #E6F0FF 0%, #DBEAFE 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
        }
        
        .role-card:hover .role-icon-wrapper {
            background: linear-gradient(135deg, #4169E1 0%, #60A5FA 100%);
            transform: scale(1.1) rotate(5deg);
        }
        
        .role-icon {
            font-size: 2.5rem;
            color: #4169E1;
            transition: all 0.4s ease;
        }
        
        .role-card:hover .role-icon {
            color: white;
        }
        
        .role-card h3 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1rem;
        }
        
        .role-description {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
            text-align: left;
        }
        
        .feature-list li {
            color: #475569;
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            padding-left: 2rem;
            position: relative;
        }
        
        .feature-list li i {
            position: absolute;
            left: 0;
            top: 3px;
            color: #4169E1;
            font-size: 1rem;
        }
        
        /* Footer */
        footer {
            background: #1e293b;
            color: white;
            padding: 3rem 0;
            text-align: center;
        }
        
        footer p {
            margin: 0;
            color: #94a3b8;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-book"></i>
                BookHive
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#akses">Akses</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">
                        Sistem Perpustakaan <span class="highlight">Digital Modern</span>
                    </h1>
                    <p class="hero-subtitle">
                        Solusi canggih untuk mengelola kunjungan perpustakaan dengan sistem digital yang efisien, aman, dan mudah digunakan. Transformasi digital untuk pengelolaan perpustakaan yang lebih baik.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#akses" class="btn-primary-custom text-decoration-none">
                            <i class="fas fa-rocket me-2"></i>
                            Mulai Sekarang
                        </a>
                        <a href="#fitur" class="btn-outline-custom text-decoration-none">
                            <i class="fas fa-info-circle me-2"></i>
                            Pelajari Lebih
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 hero-illustration">
                    <div class="illustration-wrapper text-center">
                        <svg class="device-mockup" viewBox="0 0 500 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Desktop -->
                            <rect x="50" y="50" width="300" height="200" rx="8" fill="#1e293b" stroke="#4169E1" stroke-width="3"/>
                            <rect x="60" y="65" width="280" height="150" rx="4" fill="#E6F0FF"/>
                            <circle cx="200" cy="140" r="30" fill="#4169E1" opacity="0.2"/>
                            <rect x="100" y="100" width="80" height="8" rx="4" fill="#4169E1"/>
                            <rect x="100" y="120" width="120" height="6" rx="3" fill="#93C5FD"/>
                            <rect x="100" y="135" width="100" height="6" rx="3" fill="#DBEAFE"/>
                            
                            <!-- Tablet -->
                            <rect x="280" y="120" width="140" height="200" rx="8" fill="#1e293b" stroke="#60A5FA" stroke-width="3"/>
                            <rect x="290" y="135" width="120" height="165" rx="4" fill="#E6F0FF"/>
                            <circle cx="350" cy="155" r="8" fill="#4169E1"/>
                            
                            <!-- Phone -->
                            <rect x="360" y="220" width="90" height="150" rx="8" fill="#1e293b" stroke="#93C5FD" stroke-width="3"/>
                            <rect x="370" y="235" width="70" height="120" rx="4" fill="#E6F0FF"/>
                            
                            <!-- Person -->
                            <circle cx="150" cy="280" r="25" fill="#4169E1"/>
                            <path d="M150 305 L150 360 M130 330 L150 330 L170 330 M130 360 L150 350 M170 360 L150 350" stroke="#4169E1" stroke-width="8" stroke-linecap="round"/>
                            
                            <!-- Floating Elements -->
                            <circle cx="80" cy="180" r="15" fill="#60A5FA" opacity="0.6"/>
                            <circle cx="400" cy="100" r="20" fill="#93C5FD" opacity="0.6"/>
                            <rect x="420" y="250" width="30" height="30" rx="6" fill="#DBEAFE" opacity="0.6"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Digital</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Akses Data</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Aman & Terpercaya</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Role Section -->
    <section class="role-section" id="akses">
        <div class="container">
            <h2 class="section-title">Pilih Role Anda</h2>
            <p class="section-subtitle">Akses sistem sesuai dengan peran Anda</p>
            
            <div class="row g-4">
                <!-- Admin Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="role-card">
                        <div class="role-icon-wrapper">
                            <i class="fas fa-user-shield role-icon"></i>
                        </div>
                        <h3>Admin</h3>
                        <p class="role-description">
                            Mengelola seluruh sistem perpustakaan termasuk buku, user/petugas, dan laporan peminjaman
                        </p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check-circle"></i> Manajemen Buku (CRUD)</li>
                            <li><i class="fas fa-check-circle"></i> Manajemen User & Petugas</li>
                            <li><i class="fas fa-check-circle"></i> Laporan Peminjaman</li>
                            <li><i class="fas fa-check-circle"></i> Dashboard Analytics</li>
                        </ul>
                        <a href="{{ route('login.form', 'admin') }}" class="btn-primary-custom text-decoration-none d-inline-block">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login Admin
                        </a>
                    </div>
                </div>

                <!-- Petugas Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="role-card">
                        <div class="role-icon-wrapper">
                            <i class="fas fa-user-tie role-icon"></i>
                        </div>
                        <h3>Petugas</h3>
                        <p class="role-description">
                            Memproses transaksi peminjaman & pengembalian buku, membuat pengumuman, dan mengecek status anggota
                        </p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check-circle"></i> Proses Peminjaman</li>
                            <li><i class="fas fa-check-circle"></i> Proses Pengembalian</li>
                            <li><i class="fas fa-check-circle"></i> Kelola Pengumuman</li>
                            <li><i class="fas fa-check-circle"></i> Cek Status Anggota</li>
                        </ul>
                        <a href="{{ route('login.form', 'petugas') }}" class="btn-primary-custom text-decoration-none d-inline-block">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login Petugas
                        </a>
                    </div>
                </div>

                <!-- Anggota Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="role-card">
                        <div class="role-icon-wrapper">
                            <i class="fas fa-user role-icon"></i>
                        </div>
                        <h3>Anggota</h3>
                        <p class="role-description">
                            Menjelajahi katalog buku, request peminjaman online, dan melihat riwayat peminjaman pribadi
                        </p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check-circle"></i> Browse Katalog Buku</li>
                            <li><i class="fas fa-check-circle"></i> Request Peminjaman</li>
                            <li><i class="fas fa-check-circle"></i> Riwayat Peminjaman</li>
                            <li><i class="fas fa-check-circle"></i> Perpanjang Peminjaman</li>
                        </ul>
                        <a href="{{ route('login.form', 'anggota') }}" class="btn-primary-custom text-decoration-none d-inline-block mb-2">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login Anggota
                        </a>
                        <br>
                        <a href="{{ route('register.form') }}" class="btn-outline-custom text-decoration-none d-inline-block">
                            <i class="fas fa-user-plus me-2"></i>
                            Daftar Anggota
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>© {{ date('Y') }} BookHive - Digital Library Management System</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>