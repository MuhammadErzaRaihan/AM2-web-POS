<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AM2 Vapestore & Relaxing Place POS</title>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts (Inter) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        :root {
            --am2-bg-dark: #0f0f11;
            --am2-bg-card: #18181b;
            --am2-gold: #e5a93c;
            --am2-gold-hover: #f3b955;
            --am2-gold-glow: rgba(229, 169, 60, 0.25);
            --am2-text-light: #f5f5f7;
            --am2-text-sub: #d1d5db; /* Teks terang untuk sub-header & label */
            --am2-border: #27272a;
        }

        body.login-page {
            background: radial-gradient(circle at center, #1a1a1e 0%, #0c0c0e 100%) !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            color: var(--am2-text-light);
            margin: 0;
            padding: 20px 10px;
        }

        /* Override khusus teks muted/sub-text agar selalu terang dan mudah dibaca */
        .text-muted, .text-subtext {
            color: var(--am2-text-sub) !important;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
            margin: auto;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .brand-logo-icon {
            width: 72px;
            height: 72px;
            background: rgba(229, 169, 60, 0.1);
            border: 2px solid var(--am2-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px auto;
            box-shadow: 0 0 20px var(--am2-gold-glow);
            color: var(--am2-gold);
            font-size: 28px;
        }

        .login-card-body {
            background-color: var(--am2-bg-card) !important;
            border: 1px solid var(--am2-border);
            border-top: 4px solid var(--am2-gold) !important;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
        }

        .form-control, .input-group-text {
            border-color: var(--am2-border) !important;
        }

        .form-control:focus {
            background-color: #000 !important;
            color: #fff !important;
            border-color: var(--am2-gold) !important;
            box-shadow: 0 0 0 0.25rem var(--am2-gold-glow) !important;
        }

        .btn-gold {
            background-color: var(--am2-gold);
            color: #000;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            background-color: var(--am2-gold-hover);
            color: #000;
            box-shadow: 0 4px 15px var(--am2-gold-glow);
        }

        .toggle-password {
            cursor: pointer;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--am2-gold) !important;
        }
    </style>
</head>
<body class="login-page">

    <div class="login-box">
        
        <!-- Brand Header Logo -->
        <div class="brand-header">
            <div class="brand-logo-icon">
                <i class="fas fa-smoking"></i>
            </div>
            <h4 class="fw-bold text-warning mb-0" style="letter-spacing: 1.5px;">AM2 VAPESTORE</h4>
            <small class="text-light opacity-75 text-uppercase" style="font-size: 0.72rem; letter-spacing: 2px;">& Relaxing Place POS</small>
        </div>

        <!-- Login Card -->
        <div class="card login-card-body p-4">
            <div class="text-center mb-4">
                <h5 class="text-light fw-bold mb-1">Masuk ke Sistem</h5>
                <p class="text-light opacity-75 small mb-0">Masukkan username & password akun Anda</p>
            </div>

            <!-- Flash Alert Notifikasi Flashdata CodeIgniter 4 -->
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-light alert-dismissible fade show mb-3 py-2 px-3 small" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="btn-close btn-close-white small p-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success border-0 bg-success bg-opacity-25 text-light alert-dismissible fade show mb-3 py-2 px-3 small" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="btn-close btn-close-white small p-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login/auth'); ?>" method="post">
                <?= csrf_field(); ?>

                <!-- Username / Email Input -->
                <div class="mb-3">
                    <label for="username" class="form-label text-light opacity-90 small mb-1">Username / Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-black text-warning border-secondary">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="username" id="username" class="form-control bg-black text-light border-secondary" placeholder="Masukkan username" value="<?= old('username'); ?>" required autofocus>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="mb-3">
                    <label for="password" class="form-label text-light opacity-90 small mb-1">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-black text-warning border-secondary">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" class="form-control bg-black text-light border-secondary" placeholder="Masukkan password" required>
                        <span class="input-group-text bg-black text-light opacity-75 border-secondary toggle-password" onclick="togglePasswordVisibility()" title="Lihat/Sembunyikan Password">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>

                <!-- Remember Me & Extra Link -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input bg-black border-secondary" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-light opacity-75 small" for="remember">
                            Ingat Saya
                        </label>
                    </div>
                    <a href="#" class="text-warning small text-decoration-none" onclick="alert('Silakan hubungi Administrator/Owner AM2 Vapestore untuk reset password.');">Lupa Password?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-gold w-100 py-2 font-weight-bold shadow">
                    <i class="fas fa-sign-in-alt me-2"></i> MASUK SEKARANG
                </button>
            </form>
        </div>

        <!-- Footer Copyright -->
        <div class="text-center mt-4">
            <small class="text-light opacity-75">&copy; <?= date('Y'); ?> AM2 Vapestore POS System v1.0</small>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/bootstrap.bundle.min.js"></script>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>