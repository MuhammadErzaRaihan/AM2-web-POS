<!-- FontAwesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Google Fonts (Inter) -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">

<!-- Framework Stylesheet (Bootstrap 5 / AdminLTE) -->
<link rel="stylesheet" href="<?= base_url('css/adminlte.min.css'); ?>">

<!-- AM2 Vapestore Custom Theme -->
<link rel="stylesheet" href="<?= base_url('css/am2-theme.css'); ?>">

<style>
    body.login-page {
        background: radial-gradient(circle at center, #1e1e24 0%, #111111 100%) !important;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-box {
        width: 100%;
        max-width: 420px;
        padding: 15px;
    }

    .login-card-body {
        background-color: var(--am2-bg-card, #1C1C1E) !important;
        border: 1px solid var(--am2-border, #2C2C2E);
        border-top: 4px solid var(--am2-gold, #E5A93C) !important;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
    }

    .brand-logo-icon {
        width: 70px;
        height: 70px;
        background: rgba(229, 169, 60, 0.1);
        border: 2px solid var(--am2-gold, #E5A93C);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px auto;
        box-shadow: 0 0 15px rgba(229, 169, 60, 0.2);
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(229, 169, 60, 0.25) !important;
    }

    .toggle-password {
        cursor: pointer;
    }
</style>


<div class="card login-card-body p-4">
    <div class="text-center mb-4">
        <h5 class="text-light font-weight-bold">Masuk ke Sistem</h5>
        <p class="text-muted small">Masukkan username & password akun Anda</p>
    </div>

    <!-- Flash Alert Notifikasi Flashdata CodeIgniter 4 -->
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-light alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error'); ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 bg-success bg-opacity-25 text-light alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>

    <!-- Form Login -->
    <form action="<?= base_url('auth/loginProcess'); ?>" method="post">
        <?= csrf_field(); ?>

        <!-- Username / Email Input -->
        <div class="mb-3">
            <label for="username" class="form-label text-muted small">Username / Email</label>
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary text-gold">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" name="username" id="username" class="form-control bg-dark border-secondary text-light" placeholder="Masukkan username" value="<?= old('username'); ?>" required autofocus>
            </div>
        </div>

        <!-- Password Input -->
        <div class="mb-3">
            <label for="password" class="form-label text-muted small">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary text-gold">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" name="password" id="password" class="form-control bg-dark border-secondary text-light" placeholder="Masukkan password" required>
                <span class="input-group-text bg-dark border-secondary text-muted toggle-password" onclick="togglePasswordVisibility()">
                    <i class="fas fa-eye" id="toggleIcon"></i>
                </span>
            </div>
        </div>

        <!-- Remember Me & Extra Link -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input bg-dark border-secondary" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted small" for="remember">
                    Ingat Saya
                </label>
            </div>
            <a href="#" class="text-gold small text-decoration-none" onclick="alert('Silakan hubungi Administrator/Owner untuk reset akun.');">Lupa Password?</a>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-gold w-100 py-2 font-weight-bold shadow">
            <i class="fas fa-sign-in-alt me-2"></i> MASUK SEKARANG
        </button>
    </form>
</div>

<!-- Footer Copyright -->
<div class="text-center mt-4">
    <small class="text-muted">&copy; <?= date('Y'); ?> AM2 Vapestore POS System v1.0</small>
</div>
