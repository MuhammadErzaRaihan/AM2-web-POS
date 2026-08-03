<?php
/**
 * Sidebar Component Dynamic Role Management - AM2 Vapestore POS
 * Mendukung Role: owner, kasir, penjualan, inventaris, gudang, keuangan, admin, superadmin
 */
$session = session();
$userRole = strtolower($session->get('role') ?? 'owner');
$userName = $session->get('nama') ?? $session->get('username') ?? 'User AM2';
$userAvatar = $session->get('foto') ? base_url('uploads/users/' . $session->get('foto')) : null;

// Helper untuk deteksi URI String aktif
$currentUri = uri_string();

// URL Dashboard dinamis sesuai role
if ($userRole === 'owner' || $userRole === 'pemilik' || $userRole === 'admin' || $userRole === 'superadmin') {
    $dashboardUrl = base_url('owner/dashboard');
} elseif ($userRole === 'keuangan') {
    $dashboardUrl = base_url('karyawan/keuangan/dashboard');
} elseif ($userRole === 'inventaris' || $userRole === 'gudang') {
    $dashboardUrl = base_url('karyawan/inventaris');
} else {
    $dashboardUrl = base_url('karyawan/dashboard');
}
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4 border-end border-secondary">
    
    <!-- Brand Logo Header -->
    <a href="<?= $dashboardUrl; ?>" class="brand-link d-flex align-items-center px-3 py-3 text-decoration-none border-bottom border-secondary">
        <div class="brand-logo-circle me-2 d-flex align-items-center justify-content-center bg-gold text-dark rounded-circle shadow-sm" style="width: 38px; height: 38px;">
            <i class="fas fa-smoking fa-lg"></i>
        </div>
        <div class="d-flex flex-column">
            <span class="brand-text font-weight-bold text-gold fs-6 lh-1">AM2 VAPESTORE</span>
            <small class="text-light opacity-75 lh-1 mt-1" style="font-size: 0.7rem;">& Relaxing Place POS</small>
        </div>
    </a>

    <!-- Sidebar Scrollable Container -->
    <div class="sidebar px-2 py-3">

        <!-- User Profile Card in Sidebar -->
        <div class="user-panel d-flex align-items-center p-2 mb-3 bg-dark bg-opacity-50 rounded border border-secondary">
            <div class="image me-2 position-relative">
                <?php if ($userAvatar): ?>
                    <img src="<?= $userAvatar; ?>" class="img-circle elevation-1 rounded-circle" alt="User Image" style="width: 40px; height: 40px; object-fit: cover;">
                <?php else: ?>
                    <div class="bg-secondary rounded-circle text-gold d-flex align-items-center justify-content-center font-weight-bold" style="width: 40px; height: 40px; font-size: 1.1rem;">
                        <?= strtoupper(substr($userName, 0, 1)); ?>
                    </div>
                <?php endif; ?>
                <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-dark rounded-circle" title="Online"></span>
            </div>
            <div class="info text-truncate w-100">
                <a href="#" class="d-block text-light fw-semibold text-truncate text-decoration-none mb-0 small">
                    <?= esc($userName); ?>
                </a>
                <div class="mt-1">
                    <?php if (in_array($userRole, ['owner', 'pemilik', 'admin', 'superadmin'])): ?>
                        <span class="badge bg-warning text-dark fw-bold px-2 py-1 small" style="font-size: 0.65rem;">
                            <i class="fas fa-crown me-1"></i> OWNER
                        </span>
                    <?php elseif (in_array($userRole, ['kasir', 'penjualan'])): ?>
                        <span class="badge bg-info text-dark fw-bold px-2 py-1 small" style="font-size: 0.65rem;">
                            <i class="fas fa-cash-register me-1"></i> KASIR
                        </span>
                    <?php elseif (in_array($userRole, ['inventaris', 'gudang'])): ?>
                        <span class="badge bg-primary text-light fw-bold px-2 py-1 small" style="font-size: 0.65rem;">
                            <i class="fas fa-boxes me-1"></i> GUDANG
                        </span>
                    <?php elseif ($userRole === 'keuangan'): ?>
                        <span class="badge bg-success text-light fw-bold px-2 py-1 small" style="font-size: 0.65rem;">
                            <i class="fas fa-calculator me-1"></i> KEUANGAN
                        </span>
                    <?php else: ?>
                        <span class="badge bg-secondary text-light fw-bold px-2 py-1 small" style="font-size: 0.65rem;">
                            <i class="fas fa-user me-1"></i> STAFF
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu Navigation -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column gap-1" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- Menu Dashboard -->
                <li class="nav-item">
                    <a href="<?= $dashboardUrl; ?>" class="nav-link <?= (strpos($currentUri, 'dashboard') !== false || $currentUri === 'karyawan') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt text-gold"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- MENU OWNER / EXECUTIVE -->
                <?php if (in_array($userRole, ['owner', 'pemilik', 'admin', 'superadmin'])): ?>
                    <li class="nav-header text-uppercase text-gold opacity-90 fw-bold small px-3 mt-3 mb-1" style="font-size: 0.72rem; letter-spacing: 1px;">KONTROL EXECUTIVE</li>
                    <li class="nav-item">
                        <a href="<?= base_url('owner/manajemen_produk'); ?>" class="nav-link <?= (strpos($currentUri, 'owner/manajemen_produk') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-boxes text-info"></i>
                            <p>Manajemen Produk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('owner/restok'); ?>" class="nav-link <?= (strpos($currentUri, 'owner/restok') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-clipboard-check text-warning"></i>
                            <p>Approval Restok PO</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('owner/laporan_penjualan'); ?>" class="nav-link <?= (strpos($currentUri, 'owner/laporan_penjualan') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-chart-line text-success"></i>
                            <p>Laporan Penjualan</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- MENU KASIR / PENJUALAN -->
                <?php if (in_array($userRole, ['kasir', 'penjualan', 'owner', 'pemilik', 'admin', 'superadmin'])): ?>
                    <li class="nav-header text-uppercase text-gold opacity-90 fw-bold small px-3 mt-3 mb-1" style="font-size: 0.72rem; letter-spacing: 1px;">MENU KASIR</li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/penjualan'); ?>" class="nav-link <?= (strpos($currentUri, 'karyawan/penjualan') !== false || strpos($currentUri, 'karyawan/input_penjualan') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-calculator text-gold"></i>
                            <p>Input Transaksi POS</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/riwayat_penjualan'); ?>" class="nav-link <?= (strpos($currentUri, 'karyawan/riwayat_penjualan') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-history text-info"></i>
                            <p>Riwayat Penjualan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/input_restok'); ?>" class="nav-link <?= (strpos($currentUri, 'karyawan/input_restok') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-boxes text-warning"></i>
                            <p>Input Stok Masuk</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- MENU INVENTARIS / GUDANG -->
                <?php if (in_array($userRole, ['inventaris', 'gudang', 'owner', 'pemilik', 'admin', 'superadmin'])): ?>
                    <li class="nav-header text-uppercase text-gold opacity-90 fw-bold small px-3 mt-3 mb-1" style="font-size: 0.72rem; letter-spacing: 1px;">INVENTARIS & STOK</li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/inventaris'); ?>" class="nav-link <?= (strpos($currentUri, 'karyawan/inventaris') !== false && strpos($currentUri, 'supplier') === false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-boxes text-gold"></i>
                            <p>Stok Produk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/inventaris/supplier'); ?>" class="nav-link <?= (strpos($currentUri, 'karyawan/inventaris/supplier') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-truck text-info"></i>
                            <p>Data Supplier</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- MENU KEUANGAN (AKSES KEUANGAN / OWNER / ADMIN) -->
                <?php if (in_array($userRole, ['keuangan', 'owner', 'pemilik', 'admin', 'superadmin'])): ?>
                    <li class="nav-header text-uppercase text-gold opacity-90 fw-bold small px-3 mt-3 mb-1" style="font-size: 0.72rem; letter-spacing: 1px;">MANAJEMEN KEUANGAN</li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/keuangan/pemasukan'); ?>" class="nav-link <?= (strpos($currentUri, 'keuangan/pemasukan') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-arrow-down text-success"></i>
                            <p>Rincian Pemasukan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/keuangan/pengeluaran'); ?>" class="nav-link <?= (strpos($currentUri, 'keuangan/pengeluaran') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-arrow-up text-danger"></i>
                            <p>Rincian Pengeluaran</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/keuangan/laporan'); ?>" class="nav-link <?= (strpos($currentUri, 'keuangan/laporan') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-file-invoice-dollar text-gold"></i>
                            <p>Laporan Laba Rugi</p>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- PENGATURAN & AKUN -->
                <li class="nav-header text-uppercase text-gold opacity-90 fw-bold small px-3 mt-4 mb-1" style="font-size: 0.72rem; letter-spacing: 1px;">PENGATURAN</li>
                <li class="nav-item">
                    <a href="<?= base_url('logout'); ?>" class="nav-link text-danger border border-danger border-opacity-25 bg-danger bg-opacity-10">
                        <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                        <p class="fw-bold">Keluar (Logout)</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>