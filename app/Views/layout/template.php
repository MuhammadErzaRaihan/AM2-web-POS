<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'AM2 Vapestore POS'; ?></title>

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- AM2 Custom Theme -->
    <link rel="stylesheet" href="<?= base_url('css/am2-theme.css'); ?>">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <?= $this->renderSection('head') ?>
</head>
<body>

<div class="wrapper d-flex">
    <!-- Sidebar: Dipanggil hanya satu kali di sini -->
    <?= $this->include('layout/sidebar') ?>

    <div class="main-content flex-grow-1" style="min-height: 100vh;">
        <!-- Topbar Sederhana -->
        <nav class="navbar navbar-expand navbar-dark bg-dark px-4 py-3 border-bottom border-secondary">
            <span class="navbar-brand text-gold fw-bold"><i class="fas fa-store me-2"></i>AM2 VAPESTORE</span>
            <div class="ms-auto">
                <a href="<?= base_url('logout'); ?>" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-power-off me-1"></i> Logout
                </a>
            </div>
        </nav>

        <!-- Content Section -->
        <main class="p-4">
            <?= $this->renderSection('content') ?>
        </main>

        <!-- Footer -->
        <footer class="text-center p-4 text-muted border-top border-secondary mt-5">
            <strong>Copyright &copy; <?= date('Y'); ?> AM2 Vapestore & Relaxing Place.</strong>
        </footer>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    <?php if (session()->getFlashdata('success')) : ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('success'); ?>', timer: 2000, showConfirmButton: false });
    <?php endif; ?>
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>