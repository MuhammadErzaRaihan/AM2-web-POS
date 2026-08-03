<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Homepage
$routes->get('/', 'Home::homepage');
$routes->get('/homepage', 'Home::homepage');

/*
 * Rute Autentikasi
 */
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/login/switch/(:segment)', 'Login::switchLanguage/$1');
$routes->get('/logout', 'Login::logout');

/*
 * Rute Internal yang Dilindungi
 */
$routes->group('/', ['filter' => 'auth'], static function ($routes) {

    // --- RUTE OWNER (PEMILIK) ---
    $routes->group('owner', ['filter' => 'auth:owner,pemilik,superadmin,admin'], static function ($routes) {
        $routes->get('/', 'Owner::index');
        $routes->get('dashboard', 'Owner::index');

        // Restok Management
        $routes->get('restok', 'OwnerRestokController::index');
        $routes->post('restok/update_status', 'OwnerRestokController::update_status');
        $routes->get('restok/approve/(:num)', 'OwnerRestokController::approve/$1');
        $routes->get('restok/reject/(:num)', 'OwnerRestokController::reject/$1');
        $routes->get('restok/delete/(:num)', 'OwnerRestokController::delete/$1');

        // Manajemen Produk
        $routes->get('manajemen_produk', 'OwnerProdukController::index');
        $routes->post('manajemen_produk/store', 'OwnerProdukController::store');
        $routes->post('manajemen_produk/update/(:num)', 'OwnerProdukController::update/$1');
        $routes->get('manajemen_produk/delete/(:num)', 'OwnerProdukController::delete/$1');
        $routes->post('manajemen_produk/cek-kode', 'OwnerProdukController::cek_kode_otomatis');

        // Laporan Owner
        $routes->get('laporan_penjualan', 'Owner::laporan_penjualan');
        $routes->get('laporan_keuangan', 'OwnerKeuanganController::index');
    });

    // --- RUTE KARYAWAN / STAF / KASIR / INVENTARIS / KEUANGAN ---
    $routes->group('karyawan', ['filter' => 'auth:penjualan,kasir,karyawan,staff,inventaris,keuangan,owner,pemilik,superadmin,admin'], static function ($routes) {

        // [PERBAIKAN UTAMA]: Alihkan /karyawan dan /karyawan/dashboard ke Karyawan::dashboard (Redirector Role)
        $routes->get('/', 'Karyawan::dashboard');
        $routes->get('dashboard', 'Karyawan::dashboard');

        // --- Rute Transaksi POS Penjualan ---
        $routes->get('penjualan', 'PenjualanController::input_penjualan');
        $routes->get('input_penjualan', 'PenjualanController::input_penjualan');
        $routes->post('store_penjualan', 'PenjualanController::store_penjualan');
        $routes->get('riwayat_penjualan', 'PenjualanController::riwayat_penjualan');
        $routes->get('edit_penjualan/(:num)', 'PenjualanController::edit_penjualan/$1');
        $routes->post('update_penjualan/(:num)', 'PenjualanController::update_penjualan/$1');
        $routes->get('delete_penjualan/(:num)', 'PenjualanController::delete_penjualan/$1');
        $routes->get('detail_penjualan/(:num)', 'PenjualanController::detail_penjualan/$1');

        // Restok Barang Masuk oleh Kasir
        $routes->get('input_restok', 'PenjualanController::input_restok');
        $routes->post('store_restok', 'PenjualanController::store_restok');

        // Rute AJAX Kasir
        $routes->get('search_pelanggan', 'PenjualanController::searchPelanggan');
        $routes->get('search_produk', 'PenjualanController::searchProduk');
        $routes->post('add_pelanggan', 'PenjualanController::addPelanggan');

        // --- Rute Inventaris ---
        $routes->get('inventaris', 'InventarisController::index');
        $routes->get('inventaris/restok', 'InventarisController::restok_supplier');
        $routes->get('inventaris/detail/(:num)', 'InventarisController::detail_produk/$1');
        $routes->post('inventaris/cek-kode', 'InventarisController::cek_kode_otomatis');

        // Rute CRUD Produk (Modal)
        $routes->post('inventaris/store', 'InventarisController::store_produk');
        $routes->post('inventaris/store_produk', 'InventarisController::store_produk');
        $routes->post('inventaris/update/(:num)', 'InventarisController::update_produk/$1');
        $routes->get('inventaris/delete/(:num)', 'InventarisController::delete_produk/$1');

        // Rute CRUD Restok (Modal)
        $routes->post('inventaris/store_restok', 'InventarisController::store_restok');
        $routes->get('inventaris/delete_restok/(:num)', 'InventarisController::delete_restok/$1');
        $routes->get('inventaris/detail_restok/(:num)', 'InventarisController::detail_restok/$1');

        // --- Rute Supplier ---
        $routes->get('inventaris/supplier', 'InventarisController::supplier');
        $routes->post('inventaris/store_supplier', 'InventarisController::store_supplier');
        $routes->post('inventaris/update_supplier/(:num)', 'InventarisController::update_supplier/$1');
        $routes->get('inventaris/detail_supplier/(:num)', 'InventarisController::detail_supplier/$1');
        $routes->get('inventaris/delete_supplier/(:num)', 'InventarisController::delete_supplier/$1');

        // --- RUTE KEUANGAN (VIEW & MANAJEMEN) ---
        $routes->get('keuangan', 'KeuanganController::dashboard');
        $routes->get('keuangan/dashboard', 'KeuanganController::dashboard');
        $routes->get('keuangan/pemasukan', 'KeuanganController::pemasukan');
        $routes->get('keuangan/pengeluaran', 'KeuanganController::pengeluaran');
        $routes->get('keuangan/laporan', 'KeuanganController::laporanKeuangan');
        $routes->get('keuangan/get_detail/(:num)', 'KeuanganController::getDetailPenjualan/$1');

        // Aksi Input & Hapus Pengeluaran
        $routes->post('keuangan/store_pengeluaran', 'KeuanganController::store_pengeluaran');
        $routes->get('keuangan/delete_pengeluaran/(:num)', 'KeuanganController::delete_pengeluaran/$1');

        // Export Laporan Keuangan
        $routes->get('keuangan/pemasukan/export/pdf', 'KeuanganController::exportPemasukanPDF');
        $routes->get('keuangan/pemasukan/export/excel', 'KeuanganController::exportPemasukanExcel');
        $routes->get('keuangan/pengeluaran/export/pdf', 'KeuanganController::exportPengeluaranPdf');
        $routes->get('keuangan/pengeluaran/export/excel', 'KeuanganController::exportPengeluaranExcel');
    });

    // --- SHORTCUT NAVIGATION DIRECT ---
    $routes->get('keuangan', 'KeuanganController::dashboard');
    $routes->get('keuangan/dashboard', 'KeuanganController::dashboard');
    $routes->get('keuangan/pemasukan', 'KeuanganController::pemasukan');
    $routes->get('keuangan/pengeluaran', 'KeuanganController::pengeluaran');
    $routes->get('keuangan/laporan', 'KeuanganController::laporanKeuangan');
    $routes->get('penjualan/dashboard', 'PenjualanController::dashboard');
    $routes->get('inventaris/dashboard', 'InventarisController::dashboard');
});