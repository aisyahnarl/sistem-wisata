<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - DigiTour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #7c3aed; --accent: #a78bfa; --dark: #0f0f1a; }
        body {
            background: var(--dark);
            min-height: 100vh;
            display: flex; align-items: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 30px 0;
        }
        body::before {
            content: '';
            position: fixed; bottom: -200px; left: -200px;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(124,58,237,0.12) 0%, transparent 70%);
            border-radius: 50%; pointer-events: none;
        }
        .brand {
            font-size: 1.5rem; font-weight: 800;
            background: linear-gradient(90deg, #fff, var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(124,58,237,0.25);
            border-radius: 24px;
            backdrop-filter: blur(10px);
        }
        .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff; border-radius: 10px; padding: 12px 15px;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.08);
            border-color: var(--primary); color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(124,58,237,0.25);
        }
        .form-control::placeholder { color: rgba(255,255,255,0.3); }
        .input-group-text {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.4);
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .form-label { color: rgba(255,255,255,0.7); font-weight: 500; font-size: 0.9rem; }
        .btn-register {
            background: var(--primary); border: none; color: #fff;
            padding: 13px; border-radius: 50px;
            font-weight: 600; font-size: 1rem; transition: all 0.3s;
        }
        .btn-register:hover { background: #5b21b6; color: #fff; transform: translateY(-1px); }
        .divider { border-color: rgba(255,255,255,0.08); }
        h4 { color: #fff; }
        .text-muted { color: rgba(255,255,255,0.4) !important; }
        a.text-accent { color: var(--accent); text-decoration: none; font-weight: 600; }
        a.text-accent:hover { text-decoration: underline; }
        .back-link { color: rgba(255,255,255,0.4); text-decoration: none; font-size: 0.9rem; }
        .back-link:hover { color: var(--accent); }
        .alert-danger { background: rgba(220,38,38,0.15); border: 1px solid rgba(220,38,38,0.3); color: #fca5a5; border-radius: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <a href="/" class="brand">DigiTour.</a>
                    <p class="text-muted mt-2" style="font-size:0.9rem;">Bergabung dan mulai petualanganmu!</p>
                </div>
                <div class="card p-4 p-md-5">
                    <h4 class="fw-bold text-center mb-1">Buat Akun Baru</h4>
                    <p class="text-muted text-center mb-4" style="font-size:0.9rem;">Daftar gratis dan eksplorasi Indonesia!</p>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="/register">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="name" class="form-control"
                                    placeholder="Nama lengkap kamu" value="{{ old('name') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control"
                                    placeholder="email@contoh.com" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Minimal 6 karakter" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Ulangi password" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-register w-100">
                            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                        </button>
                    </form>

                    <hr class="divider my-4">
                    <p class="text-center text-muted mb-0" style="font-size:0.9rem;">
                        Sudah punya akun? <a href="/login" class="text-accent">Masuk di sini</a>
                    </p>
                </div>
                <p class="text-center mt-3">
                    <a href="/" class="back-link"><i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>