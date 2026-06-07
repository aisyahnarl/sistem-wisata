<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DigiTour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #7c3aed; --accent: #a78bfa; --dark: #0f0f1a; }
        body { background: var(--dark); color: #fff; font-family: 'Segoe UI', sans-serif; }
        .navbar {
            background: rgba(15,15,26,0.95) !important;
            border-bottom: 1px solid rgba(124,58,237,0.2);
            backdrop-filter: blur(12px);
        }
        .brand {
            font-size: 1.3rem; font-weight: 800;
            background: linear-gradient(90deg, #fff, var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .btn-logout {
            border: 1px solid rgba(167,139,250,0.4);
            color: var(--accent);
            border-radius: 50px; padding: 6px 20px;
            background: transparent; font-size: 0.9rem;
            transition: all 0.3s;
        }
        .btn-logout:hover { background: rgba(124,58,237,0.2); color: var(--accent); }
        .welcome-card {
            background: linear-gradient(135deg, rgba(124,58,237,0.2), rgba(91,33,182,0.1));
            border: 1px solid rgba(124,58,237,0.3);
            border-radius: 24px; padding: 40px;
            text-align: center; margin: 40px 0;
        }
        .welcome-card h2 { font-size: 2rem; font-weight: 800; }
        .welcome-card p { color: rgba(255,255,255,0.5); }
        .stat-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(124,58,237,0.2);
            border-radius: 16px; padding: 25px;
            text-align: center; transition: all 0.3s;
        }
        .stat-card:hover { border-color: var(--primary); transform: translateY(-3px); }
        .stat-card .icon {
            width: 55px; height: 55px;
            background: linear-gradient(135deg, var(--primary), #5b21b6);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 15px;
        }
        .stat-card h5 { font-weight: 700; margin-bottom: 5px; }
        .stat-card p { color: rgba(255,255,255,0.4); font-size: 0.85rem; margin: 0; }
        .alert-success { background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3); color: #6ee7b7; border-radius: 12px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <span class="brand navbar-brand">DigiTour.</span>
            <div class="d-flex align-items-center gap-3">
                <span style="color:rgba(255,255,255,0.6); font-size:0.9rem;">
                    Halo, <strong style="color:#fff;">{{ Auth::user()->name }}</strong>!
                </span>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="welcome-card">
            <i class="fas fa-headphones-alt fa-3x mb-3" style="color:var(--accent);"></i>
            <h2>Selamat Datang, <span style="color:var(--accent);">{{ Auth::user()->name }}!</span></h2>
            <p class="mt-2">Kamu berhasil masuk ke DigiTour. Siap menjelajahi destinasi wisata Indonesia?</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-map-marked-alt text-white"></i></div>
                    <h5>500+ Destinasi</h5>
                    <p>Tersedia di seluruh Indonesia</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-video text-white"></i></div>
                    <h5>Video Interaktif</h5>
                    <p>Panduan video berkualitas HD</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-headphones text-white"></i></div>
                    <h5>Audio Guide</h5>
                    <p>Cerita sejarah di setiap tempat</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>