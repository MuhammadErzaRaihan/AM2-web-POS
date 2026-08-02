<?php
/**
 * Sidebar Component Dynamic Role Management - AM2 Vapestore POS
 * Mendukung Role: owner, kasir, penjualan, inventaris, gudang, keuangan
 */
$session = session();
$userRole = strtolower($session->get('role') ?? 'owner');
$userName = $session->get('nama') ?? $session->get('username') ?? 'User AM2';
$userAvatar = $session->get('foto') ? base_url('uploads/users/' . $session->get('foto')) : null;

// Helper untuk deteksi URI String aktif
$currentUri = uri_string();
$dashboardUrl = ($userRole === 'owner') ? base_url('owner/dashboard') : base_url('karyawan/dashboard');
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
            <small class="text-muted lh-1 mt-1" style="font-size: 0.7rem;">& Relaxing Place POS</small>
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
                    <?php if ($userRole === 'owner'): ?>
                        <span class="badge bg-warning text-dark fw-bold px-2 py-1 small" style="font-size: 0.65rem;">
                            <i class="fas fa-crown me-1"></i> OWNER
                        </span>
                    <?php elseif ($userRole === 'kasir' || $userRole === 'penjualan'): ?>
                        <span class="badge bg-info text-dark fw-bold px-2 py-1 small" style="font-size: 0.65rem;">
                            <i class="fas fa-cash-register me-1"></i> KASIR
                        </span>
                    <?php elseif ($userRole === 'inventaris' || $userRole === 'gudang'): ?>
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

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column gap-1" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-item">
                    <a href="<?= $dashboardUrl; ?>" class="nav-link <?= (strpos($currentUri, 'dashboard') !== false) ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt text-gold"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <?php if ($userRole === 'owner'): ?>
                    <li class="nav-header text-uppercase text-muted fw-bold small px-3 mt-3 mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">KONTROL EXECUTIVE</li>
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
                <?php endif; ?>

                <?php if ($userRole === 'kasir' || $userRole === 'penjualan' || $userRole === 'owner'): ?>
                    <li class="nav-header text-uppercase text-muted fw-bold small px-3 mt-3 mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">MENU KASIR</li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/penjualan'); ?>" class="nav-link <?= (strpos($currentUri, 'karyawan/penjualan') !== false) ? 'active' : ''; ?>">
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
                        <a class="nav-link" href="<?= base_url('karyawan/input_restok') ?>">
                            <i class="fas fa-boxes me-2" style="color: #bfa75d;"></i>
                            <span>Input Stok Masuk</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($userRole === 'inventaris' || $userRole === 'gudang' || $userRole === 'owner'): ?>
                    <li class="nav-header text-uppercase text-muted fw-bold small px-3 mt-3 mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">INVENTARIS</li>
                    <li class="nav-item">
                        <a href="<?= base_url('karyawan/inventaris'); ?>" class="nav-link <?= (strpos($currentUri, 'karyawan/inventaris') !== false) ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-boxes text-gold"></i>
                            <p>Stok Produk</p>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-header text-uppercase text-muted fw-bold small px-3 mt-4 mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">PENGATURAN</li>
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