<!-- FontAwesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Google Fonts (Inter) -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">

<!-- Framework Stylesheet (Bootstrap 5 atau AdminLTE) -->
<link rel="stylesheet" href="<?= base_url('css/adminlte.min.css'); ?>">

<!-- AM2 Vapestore Custom Theme (Tema Gelap Gold) -->
<link rel="stylesheet" href="<?= base_url('css/am2-theme.css'); ?>">


<!-- Navbar / Header Top -->
<nav class="main-header navbar navbar-expand navbar-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('dashboard'); ?>" class="nav-link">Dashboard</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <span class="nav-link text-gold font-weight-bold">
                <i class="fas fa-store mr-1"></i> AM2 Vapestore & Relaxing Place
            </span>
        </li>
        <li class="nav-item">
            <a class="nav-link text-danger" href="<?= base_url('logout'); ?>" title="Keluar">
                <i class="fas fa-power-off"></i>
            </a>
        </li>
    </ul>
</nav>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url(); ?>" class="brand-link text-center">
        <i class="fas fa-smoking text-gold mr-2"></i>
        <span class="brand-text font-weight-bold">AM2 VAPESTORE</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?= base_url('dashboard'); ?>" class="nav-link <?= (uri_string() == 'dashboard' || uri_string() == '') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('penjualan'); ?>" class="nav-link <?= (uri_string() == 'penjualan') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-cash-register"></i>
                        <p>Kasir / Transaksi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('produk'); ?>" class="nav-link <?= (strpos(uri_string(), 'produk') !== false) ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-boxes"></i>
                        <p>Stok & Produk Vape</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('laporan'); ?>" class="nav-link <?= (strpos(uri_string(), 'laporan') !== false) ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Laporan Penjualan</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
    <?= $this->renderSection('content'); ?>
</div>

<!-- Main Footer -->
<footer class="main-footer text-center">
    <strong>Copyright &copy; <?= date('Y'); ?> <a href="#" class="text-gold">AM2 Vapestore & Relaxing Place</a>.</strong> All rights reserved.
</footer>
