<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - LMS Kampus</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -300px;
            left: -300px;
            animation: float 25s infinite ease-in-out;
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -250px;
            right: -250px;
            animation: float 20s infinite ease-in-out reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 20px 0;
            position: relative;
            z-index: 100;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
        }

        .navbar-brand i {
            font-size: 2rem;
            margin-right: 10px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            padding: 100px 0;
            position: relative;
            z-index: 1;
        }

        .hero-content {
            text-align: center;
            color: white;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 4px 10px rgba(0, 0, 0, 0.2);
            line-height: 1.2;
        }

        .hero-title .highlight {
            background: linear-gradient(to right, #ffd89b, #19547b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            font-weight: 400;
            margin-bottom: 40px;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }

        .btn-hero {
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-hero-primary {
            background: white;
            color: #667eea;
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.4);
            background: #f8f9fa;
        }

        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            backdrop-filter: blur(10px);
        }

        .btn-hero-secondary:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.2);
        }

        .btn-hero-dashboard {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(240, 147, 251, 0.4);
        }

        .btn-hero-dashboard:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(240, 147, 251, 0.5);
        }

        /* Stats Section */
        .stats-section {
            display: flex;
            justify-content: center;
            gap: 60px;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .stat-item {
            text-align: center;
            color: white;
            animation: fadeIn 1.2s ease-out;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            position: relative;
            z-index: 1;
        }

        .section-title {
            text-align: center;
            color: white;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-title p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.4s ease;
            border: 2px solid transparent;
            height: 100%;
            animation: fadeInUp 0.8s ease-out;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            border-color: #667eea;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2.5rem;
            color: white;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .feature-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
        }

        .feature-description {
            color: #718096;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Additional Features */
        .additional-features {
            padding: 60px 0;
            position: relative;
            z-index: 1;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .feature-list-item {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 15px;
            color: white;
            display: flex;
            align-items: start;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .feature-list-item:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(10px);
        }

        .feature-list-item i {
            font-size: 1.8rem;
            color: #ffd89b;
        }

        .feature-list-content h5 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .feature-list-content p {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 0;
        }

        /* Footer */
        .footer {
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            padding: 30px 0;
            color: white;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .footer p {
            margin: 0;
            opacity: 0.9;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-hero {
                width: 100%;
                max-width: 300px;
            }

            .stats-section {
                gap: 30px;
            }

            .stat-number {
                font-size: 2rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .feature-card {
                margin-bottom: 20px;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-mortarboard-fill"></i>
                LMS Kampus
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    style="background: white; border: none;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Sistem Pembelajaran <br>
                    <span class="highlight">Modern & Interaktif</span>
                </h1>
                <p class="hero-subtitle">
                    Platform Learning Management System dengan Analytics Canggih<br>
                    untuk Pengalaman Belajar yang Lebih Efektif
                </p>

                <div class="hero-buttons">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-hero btn-hero-primary">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Masuk Sekarang
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-hero btn-hero-secondary">
                            <i class="bi bi-person-plus"></i>
                            Daftar Gratis
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-hero btn-hero-dashboard">
                            <i class="bi bi-speedometer2"></i>
                            Buka Dashboard
                        </a>
                    @endguest
                </div>

                <!-- Stats -->
                <div class="stats-section">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Mahasiswa Aktif</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Dosen Pengajar</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">100+</span>
                        <span class="stat-label">Mata Kuliah</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Fitur Unggulan</h2>
                <p>Solusi lengkap untuk kebutuhan pembelajaran digital Anda</p>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-book-fill"></i>
                        </div>
                        <h4 class="feature-title">Course Management</h4>
                        <p class="feature-description">
                            Kelola mata kuliah dengan mudah. Upload materi, buat assignment, dan monitor progress mahasiswa dalam satu platform.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h4 class="feature-title">Real-time Analytics</h4>
                        <p class="feature-description">
                            Dashboard analytics lengkap untuk memantau performa belajar mahasiswa secara real-time dengan visualisasi data.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-chat-dots-fill"></i>
                        </div>
                        <h4 class="feature-title">Discussion Forum</h4>
                        <p class="feature-description">
                            Forum diskusi interaktif untuk kolaborasi belajar. Tanya jawab dengan dosen dan sesama mahasiswa kapan saja.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-clipboard-check-fill"></i>
                        </div>
                        <h4 class="feature-title">Online Assessment</h4>
                        <p class="feature-description">
                            Sistem ujian dan kuis online dengan berbagai tipe soal. Auto-grading untuk hasil instan dan efisien.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-calendar-event-fill"></i>
                        </div>
                        <h4 class="feature-title">Schedule Management</h4>
                        <p class="feature-description">
                            Manajemen jadwal kuliah terintegrasi. Notifikasi otomatis untuk reminder kelas dan deadline tugas.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check-fill"></i>
                        </div>
                        <h4 class="feature-title">Secure & Reliable</h4>
                        <p class="feature-description">
                            Keamanan data terjamin dengan enkripsi end-to-end. Backup otomatis untuk perlindungan maksimal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Features -->
    <section class="additional-features" id="about">
        <div class="container">
            <div class="section-title">
                <h2>Kenapa Memilih LMS Kampus?</h2>
                <p>Platform yang dirancang khusus untuk kebutuhan pendidikan tinggi</p>
            </div>

            <div class="feature-list">
                <div class="feature-list-item">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <div class="feature-list-content">
                        <h5>Performa Cepat</h5>
                        <p>Loading cepat dan responsif di semua perangkat</p>
                    </div>
                </div>

                <div class="feature-list-item">
                    <i class="bi bi-phone-fill"></i>
                    <div class="feature-list-content">
                        <h5>Mobile Friendly</h5>
                        <p>Akses dari smartphone, tablet, atau desktop</p>
                    </div>
                </div>

                <div class="feature-list-item">
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                    <div class="feature-list-content">
                        <h5>Cloud Based</h5>
                        <p>Data tersimpan aman di cloud storage</p>
                    </div>
                </div>

                <div class="feature-list-item">
                    <i class="bi bi-bell-fill"></i>
                    <div class="feature-list-content">
                        <h5>Smart Notifications</h5>
                        <p>Notifikasi real-time untuk update penting</p>
                    </div>
                </div>

                <div class="feature-list-item">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    <div class="feature-list-content">
                        <h5>Multi Format Support</h5>
                        <p>Support berbagai format file pembelajaran</p>
                    </div>
                </div>

                <div class="feature-list-item">
                    <i class="bi bi-headset"></i>
                    <div class="feature-list-content">
                        <h5>24/7 Support</h5>
                        <p>Tim support siap membantu kapan saja</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 LMS Kampus. Platform Pembelajaran Digital Modern.</p>
            <p class="mt-2">
                <i class="bi bi-envelope-fill me-2"></i>
                info@lmskampus.ac.id | 
                <i class="bi bi-telephone-fill ms-3 me-2"></i>
                (021) 1234-5678
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>