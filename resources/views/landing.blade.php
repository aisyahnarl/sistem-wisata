<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiTour - Eksplorasi Sejarah dalam Genggaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #5b21b6;
            --accent: #a78bfa;
            --dark: #0f0f1a;
            --dark2: #1a1a2e;
            --dark3: #16213e;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: var(--dark); color: #fff; font-family: 'Segoe UI', sans-serif; }

        /* Navbar */
        .navbar {
            background: rgba(15,15,26,0.85) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(124,58,237,0.2);
            padding: 15px 0;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(90deg, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-link { color: rgba(255,255,255,0.7) !important; font-weight: 500; }
        .nav-link:hover { color: var(--accent) !important; }
        .btn-nav-login {
            border: 1px solid rgba(167,139,250,0.4);
            color: var(--accent) !important;
            border-radius: 50px;
            padding: 6px 20px;
        }
        .btn-nav-login:hover { background: rgba(124,58,237,0.2); }
        .btn-nav-start {
            background: var(--primary);
            color: #fff !important;
            border-radius: 50px;
            padding: 6px 20px;
            border: none;
        }
        .btn-nav-start:hover { background: var(--primary-dark); }

        /* Hero */
        .hero {
            min-height: 100vh;
            background: var(--dark);
            display: flex;
            align-items: center;
            padding: 100px 0 60px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -200px; right: -200px;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(124,58,237,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .badge-hero {
            background: rgba(124,58,237,0.2);
            border: 1px solid rgba(124,58,237,0.4);
            color: var(--accent);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            display: inline-block;
            margin-bottom: 20px;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
        }
        .hero h1 span { color: var(--accent); }
        .hero p { color: rgba(255,255,255,0.6); font-size: 1.1rem; margin-bottom: 35px; }
        .btn-primary-custom {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover { background: var(--primary-dark); color: #fff; transform: translateY(-2px); }
        .btn-outline-custom {
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-outline-custom:hover { border-color: var(--accent); color: var(--accent); }

        /* Hero Images */
        .hero-img-main {
            width: 100%;
            height: 380px;
            object-fit: cover;
            border-radius: 20px;
            border: 1px solid rgba(124,58,237,0.3);
        }
        .hero-img-small {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 15px;
            border: 1px solid rgba(124,58,237,0.3);
        }

        /* Stats */
        .stat-card {
            background: rgba(124,58,237,0.1);
            border: 1px solid rgba(124,58,237,0.2);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
        }
        .stat-card h3 { color: var(--accent); font-weight: 800; font-size: 1.8rem; }
        .stat-card p { color: rgba(255,255,255,0.5); font-size: 0.85rem; margin: 0; }

        /* About Section */
        .section-about {
            padding: 80px 0;
            background: var(--dark2);
        }
        .section-label {
            color: var(--accent);
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .feature-item {
            background: rgba(124,58,237,0.08);
            border: 1px solid rgba(124,58,237,0.15);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
        }
        .feature-item h6 { color: var(--accent); font-weight: 700; margin-bottom: 5px; }
        .feature-item p { color: rgba(255,255,255,0.5); font-size: 0.9rem; margin: 0; }

        /* Features Section */
        .section-features { padding: 80px 0; background: var(--dark); }
        .feature-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(124,58,237,0.2);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            background: rgba(124,58,237,0.08);
        }
        .icon-wrap {
            width: 65px; height: 65px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
        }

        /* CTA */
        .section-cta {
            padding: 80px 0;
            background: linear-gradient(135deg, rgba(124,58,237,0.15), rgba(91,33,182,0.1));
            border-top: 1px solid rgba(124,58,237,0.2);
            border-bottom: 1px solid rgba(124,58,237,0.2);
        }

        /* Footer */
        footer {
            background: var(--dark);
            border-top: 1px solid rgba(255,255,255,0.05);
            padding: 50px 0 20px;
        }
        .footer-brand {
            font-size: 1.3rem;
            font-weight: 800;
            background: linear-gradient(90deg, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .footer-link { color: rgba(255,255,255,0.5); text-decoration: none; display: block; margin-bottom: 8px; font-size: 0.9rem; }
        .footer-link:hover { color: var(--accent); }
        footer h6 { color: rgba(255,255,255,0.8); font-weight: 700; margin-bottom: 15px; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">DigiTour.</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto gap-3">
                    <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="/login" class="btn btn-nav-login">Masuk</a>
                    <a href="/register" class="btn btn-nav-start">Mulai Sekarang</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="badge-hero">✨ Next-Gen Tour Guide</div>
                    <h1>Eksplorasi Sejarah <span>dalam Genggaman.</span></h1>
                    <p>Platform Digital Tour Guide berbasis video interaktif untuk memberikan pengalaman wisata yang lebih mendalam dan edukatif bagi wisatawan modern.</p>
                    <div class="d-flex gap-3 flex-wrap mb-5">
                        <a href="/register" class="btn-primary-custom">
                            <i class="fas fa-play me-2"></i>Mulai Sekarang
                        </a>
                        <a href="#tentang" class="btn-outline-custom">Pelajari Lebih Lanjut</a>
                    </div>
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="stat-card">
                                <h3>500+</h3>
                                <p>Destinasi</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-card">
                                <h3>10K+</h3>
                                <p>Pengguna</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-card">
                                <h3>4.9★</h3>
                                <p>Rating</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-12">
                            <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?w=800&q=80"
                                alt="Prambanan" class="hero-img-main">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1555400038-63f5ba517a47?w=400&q=80"
                                alt="Borobudur" class="hero-img-small">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400&q=80"
                                alt="Bali" class="hero-img-small">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="tentang" class="section-about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="section-label">Mengenal DigiTour</div>
                    <h2 class="fw-bold mb-4" style="font-size:2.2rem;">Pendamping Wisata Cerdas <span style="color:var(--accent)">Berbasis Digital.</span></h2>
                    <p style="color:rgba(255,255,255,0.6); margin-bottom:30px;">DigiTour mengubah smartphone Anda menjadi pemandu pribadi yang bercerita melalui video interaktif yang menarik saat Anda menjelajah tempat-tempat wisata indah di Indonesia.</p>
                    <div class="feature-item">
                        <h6><i class="fas fa-video me-2"></i>Video Menarik</h6>
                        <p>Dengarkan dan lihat sejarah tanpa harus membaca teks panjang.</p>
                    </div>
                    <div class="feature-item">
                        <h6><i class="fas fa-map-marker-alt me-2"></i>Peta Real-Time</h6>
                        <p>Navigasi lokasi wisata dengan akurasi tinggi.</p>
                    </div>
                    <div class="feature-item">
                        <h6><i class="fas fa-headphones me-2"></i>Audio Guide HD</h6>
                        <p>Panduan audio berkualitas tinggi di setiap destinasi.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=600&q=80"
                        alt="About" style="width:100%; border-radius:20px; border:1px solid rgba(124,58,237,0.3);">
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="fitur" class="section-features">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Fitur Unggulan</div>
                <h2 class="fw-bold" style="font-size:2.2rem;">Mengapa Memilih <span style="color:var(--accent)">DigiTour?</span></h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-wrap"><i class="fas fa-video fa-lg text-white"></i></div>
                        <h5 class="fw-bold mb-3">Video Interaktif</h5>
                        <p style="color:rgba(255,255,255,0.5);">Konten video berkualitas tinggi untuk setiap destinasi wisata di Indonesia.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-wrap"><i class="fas fa-headphones fa-lg text-white"></i></div>
                        <h5 class="fw-bold mb-3">Audio Guide</h5>
                        <p style="color:rgba(255,255,255,0.5);">Panduan suara jernih yang menceritakan sejarah dan budaya setiap tempat.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-wrap"><i class="fas fa-map-marked-alt fa-lg text-white"></i></div>
                        <h5 class="fw-bold mb-3">Peta Interaktif</h5>
                        <p style="color:rgba(255,255,255,0.5);">Navigasi mudah ke setiap spot wisata dengan peta yang selalu diperbarui.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section-cta text-center">
        <div class="container">
            <h2 class="fw-bold mb-3" style="font-size:2.2rem;">Siap Memulai <span style="color:var(--accent)">Petualangan?</span></h2>
            <p style="color:rgba(255,255,255,0.5); margin-bottom:30px;">Daftar sekarang dan nikmati pengalaman wisata digital yang belum pernah kamu rasakan sebelumnya.</p>
            <a href="/register" class="btn-primary-custom">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang — Gratis!
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4">
                    <div class="footer-brand mb-3">DigiTour.</div>
                    <p style="color:rgba(255,255,255,0.4); font-size:0.9rem;">Membawa sejarah lebih dekat dengan teknologi. Nikmati pengalaman wisata edukatif dan menarik.</p>
                </div>
                <div class="col-lg-2 col-6">
                    <h6>Menu Cepat</h6>
                    <a href="#" class="footer-link">Beranda</a>
                    <a href="/login" class="footer-link">Masuk Petualang</a>
                    <a href="/register" class="footer-link">Daftar</a>
                </div>
                <div class="col-lg-2 col-6">
                    <h6>Dukungan</h6>
                    <a href="#" class="footer-link">Pusat Bantuan</a>
                </div>
                <div class="col-lg-4">
                    <h6>Hubungi Kami</h6>
                    <p style="color:rgba(255,255,255,0.4); font-size:0.9rem;">halo@digitour.id</p>
                </div>
            </div>
            <hr style="border-color:rgba(255,255,255,0.05);">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small style="color:rgba(255,255,255,0.3);">© 2026 DigiTour Platform. Dibuat dengan ❤️ di Indonesia.</small>
                <small style="color:rgba(255,255,255,0.3);">Versi 1.0.0-Beta</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>