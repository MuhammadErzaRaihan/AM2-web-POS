<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid py-2">
    <!-- Top Header Banner -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="font-weight-bold text-gold mb-1">
                <i class="fas fa-chart-line me-2"></i> Dashboard Owner & Kontrol Stok
            </h3>
            <p class="text-muted small mb-0">Ringkasan performa penjualan dan pemantauan inventaris AM2 Vapestore real-time.</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-dark border border-secondary text-gold px-3 py-2 d-flex align-items-center gap-2">
                <i class="fas fa-calendar-alt"></i> <?= date('d M Y'); ?>
            </span>
            <button class="btn btn-gold btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                <i class="fas fa-plus me-1"></i> Tambah Produk Baru
            </button>
            <button class="btn btn-outline-warning btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalRestokBarang">
                <i class="fas fa-boxes me-1"></i> Quick Restok
            </button>
        </div>
    </div>

    <!-- Executive Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Total Omset Hari Ini -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Penjualan Hari Ini</span>
                        <div class="rounded-circle bg-gold bg-opacity-10 p-2 text-gold">
                            <i class="fas fa-wallet fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-gold font-weight-bold mb-1">Rp 3.850.000</h3>
                    <small class="text-success fw-semibold"><i class="fas fa-arrow-up me-1"></i>+12.5% dibanding kemarin</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-gold" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Card 2: Total Transaksi -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Total Transaksi</span>
                        <div class="rounded-circle bg-info bg-opacity-10 p-2 text-info">
                            <i class="fas fa-shopping-bag fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-light font-weight-bold mb-1">28 Struk</h3>
                    <small class="text-muted">Rata-rata Rp 137.500 / transaksi</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-info" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Card 3: Total SKU Produk -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Total Item Produk</span>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 text-primary">
                            <i class="fas fa-boxes fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-light font-weight-bold mb-1">142 SKU</h3>
                    <small class="text-muted">Freebase, Salt, Pods & Accessories</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-primary" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Card 4: Alert Stok Menipis -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Peringatan Stok</span>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-2 text-danger">
                            <i class="fas fa-exclamation-triangle fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-danger font-weight-bold mb-1">5 Item Menipis</h3>
                    <small class="text-warning"><i class="fas fa-bell me-1"></i>Perlu restok segera</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-danger" style="height: 3px;"></div>
            </div>
        </div>
    </div>

    <!-- Middle Section: Chart & Top Fast-Moving Items -->
    <div class="row g-3 mb-4">
        <!-- Sales Trend Graphic Summary -->
        <div class="col-lg-8">
            <div class="card border-0 bg-dark shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3 border-secondary">
                    <h5 class="card-title mb-0 text-gold font-weight-bold">
                        <i class="fas fa-chart-area me-2"></i> Grafik Omset Penjualan Minggu Ini
                    </h5>
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-secondary text-light active">Harian</button>
                        <button type="button" class="btn btn-outline-secondary text-light">Mingguan</button>
                        <button type="button" class="btn btn-outline-secondary text-light">Bulanan</button>
                    </div>
                </div>
                <div class="card-body p-3">
                    <!-- Chart Simulation Bars -->
                    <div class="d-flex align-items-end justify-content-between pt-4 pb-2 px-2 h-100" style="min-height: 220px;">
                        <div class="text-center flex-fill">
                            <div class="bg-gold opacity-50 rounded-top mx-auto" style="height: 110px; width: 35px;"></div>
                            <small class="text-muted d-block mt-2">Sen</small>
                            <small class="text-gold font-weight-bold">2.1M</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="bg-gold opacity-50 rounded-top mx-auto" style="height: 140px; width: 35px;"></div>
                            <small class="text-muted d-block mt-2">Sel</small>
                            <small class="text-gold font-weight-bold">2.8M</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="bg-gold opacity-50 rounded-top mx-auto" style="height: 90px; width: 35px;"></div>
                            <small class="text-muted d-block mt-2">Rab</small>
                            <small class="text-gold font-weight-bold">1.8M</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="bg-gold opacity-50 rounded-top mx-auto" style="height: 160px; width: 35px;"></div>
                            <small class="text-muted d-block mt-2">Kam</small>
                            <small class="text-gold font-weight-bold">3.2M</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="bg-gold opacity-75 rounded-top mx-auto" style="height: 190px; width: 35px;"></div>
                            <small class="text-muted d-block mt-2">Jum</small>
                            <small class="text-gold font-weight-bold">3.8M</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="bg-gold rounded-top mx-auto border border-warning" style="height: 230px; width: 35px;"></div>
                            <small class="text-gold font-weight-bold d-block mt-2">Sab</small>
                            <small class="text-gold font-weight-bold">4.5M</small>
                        </div>
                        <div class="text-center flex-fill">
                            <div class="bg-secondary opacity-25 rounded-top mx-auto" style="height: 40px; width: 35px;"></div>
                            <small class="text-muted d-block mt-2">Min</small>
                            <small class="text-muted">-</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Selling Vape Items -->
        <div class="col-lg-4">
            <div class="card border-0 bg-dark shadow-sm h-100">
                <div class="card-header bg-transparent py-3 border-secondary">
                    <h5 class="card-title mb-0 text-gold font-weight-bold">
                        <i class="fas fa-fire me-2"></i> Produk Vape Terlaris
                    </h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush bg-transparent">
                        <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="badge bg-gold text-dark font-weight-bold rounded-circle p-2" style="width: 32px; height: 32px;">1</div>
                                <div>
                                    <h6 class="mb-0 text-light font-weight-bold">Oat Drips V1 60ml</h6>
                                    <small class="text-muted">Liquid Freebase • 3mg</small>
                                </div>
                            </div>
                            <span class="badge bg-secondary text-gold">42 Terjual</span>
                        </li>
                        <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="badge bg-secondary text-light font-weight-bold rounded-circle p-2" style="width: 32px; height: 32px;">2</div>
                                <div>
                                    <h6 class="mb-0 text-light font-weight-bold">XROS 3 Pod Kit</h6>
                                    <small class="text-muted">Pod System</small>
                                </div>
                            </div>
                            <span class="badge bg-secondary text-gold">28 Terjual</span>
                        </li>
                        <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="badge bg-secondary text-light font-weight-bold rounded-circle p-2" style="width: 32px; height: 32px;">3</div>
                                <div>
                                    <h6 class="mb-0 text-light font-weight-bold">Fruity Salt Mango 30ml</h6>
                                    <small class="text-muted">Liquid Saltnic • 30mg</small>
                                </div>
                            </div>
                            <span class="badge bg-secondary text-gold">25 Terjual</span>
                        </li>
                        <li class="list-group-item bg-transparent text-light border-0 d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="badge bg-secondary text-light font-weight-bold rounded-circle p-2" style="width: 32px; height: 32px;">4</div>
                                <div>
                                    <h6 class="mb-0 text-light font-weight-bold">OCC Cartridge 0.6 Ohm</h6>
                                    <small class="text-muted">Coil & Cartridge</small>
                                </div>
                            </div>
                            <span class="badge bg-secondary text-gold">19 Terjual</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Inventory & Stock Management Table Section -->
    <div class="card border-0 bg-dark shadow-sm">
        <div class="card-header bg-transparent border-secondary p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <h5 class="card-title mb-0 text-gold font-weight-bold">
                        <i class="fas fa-boxes me-2"></i> Manajemen Stok & Katalog Vape
                    </h5>
                </div>
                <!-- Search & Filter Controls -->
                <div class="col-md-8">
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        <div class="input-group input-group-sm" style="max-width: 260px;">
                            <span class="input-group-text bg-secondary border-secondary text-muted">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" id="searchInventory" class="form-control bg-dark border-secondary text-light" placeholder="Cari nama / Kode SKU...">
                        </div>

                        <select id="filterCategory" class="form-select form-select-sm bg-dark border-secondary text-light" style="width: auto;">
                            <option value="all">Semua Kategori</option>
                            <option value="Liquid Freebase">Liquid Freebase</option>
                            <option value="Liquid Saltnic">Liquid Saltnic</option>
                            <option value="Pod Device">Pod / Mod Device</option>
                            <option value="Coil & Cartridge">Coil & Cartridge</option>
                            <option value="Kapas & Aksesoris">Kapas & Aksesoris</option>
                        </select>

                        <select id="filterStockStatus" class="form-select form-select-sm bg-dark border-secondary text-light" style="width: auto;">
                            <option value="all">Semua Stok</option>
                            <option value="low">Menipis (&le; 10)</option>
                            <option value="empty">Habis (0)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table View -->
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle" id="inventoryTable">
                <thead class="bg-black text-gold border-secondary">
                    <tr class="small text-uppercase">
                        <th>SKU</th>
                        <th>Nama Produk Vape</th>
                        <th>Kategori</th>
                        <th>Harga Modal</th>
                        <th>Harga Jual</th>
                        <th>Margin</th>
                        <th class="text-center">Sisa Stok</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    <!-- Item 1 -->
                    <tr data-category="Liquid Freebase" data-stock="18">
                        <td><code class="text-gold">LQD-FB-001</code></td>
                        <td>
                            <strong class="text-light">Oat Drips V1 60ml</strong>
                            <small class="d-block text-muted">Nicotine: 3mg • Vol: 60ml</small>
                        </td>
                        <td><span class="badge bg-secondary text-light">Liquid Freebase</span></td>
                        <td>Rp 105.000</td>
                        <td class="text-gold font-weight-bold">Rp 140.000</td>
                        <td><span class="text-success small">+25%</span></td>
                        <td class="text-center font-weight-bold">18 pcs</td>
                        <td class="text-center">
                            <span class="badge bg-success bg-opacity-25 text-success border border-success">Aman</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-warning text-gold" title="Quick Restok" onclick="openRestokModal('LQD-FB-001', 'Oat Drips V1 60ml')">
                                    <i class="fas fa-plus-circle"></i>
                                </button>
                                <button class="btn btn-outline-secondary text-light" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Item 2 -->
                    <tr data-category="Liquid Saltnic" data-stock="24">
                        <td><code class="text-gold">LQD-SL-002</code></td>
                        <td>
                            <strong class="text-light">Fruity Salt Mango 30ml</strong>
                            <small class="d-block text-muted">Nicotine: 30mg • Vol: 30ml</small>
                        </td>
                        <td><span class="badge bg-secondary text-light">Liquid Saltnic</span></td>
                        <td>Rp 80.000</td>
                        <td class="text-gold font-weight-bold">Rp 110.000</td>
                        <td><span class="text-success small">+27%</span></td>
                        <td class="text-center font-weight-bold">24 pcs</td>
                        <td class="text-center">
                            <span class="badge bg-success bg-opacity-25 text-success border border-success">Aman</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-warning text-gold" title="Quick Restok" onclick="openRestokModal('LQD-SL-002', 'Fruity Salt Mango 30ml')">
                                    <i class="fas fa-plus-circle"></i>
                                </button>
                                <button class="btn btn-outline-secondary text-light" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Item 3 (Low Stock Alert) -->
                    <tr data-category="Pod Device" data-stock="4">
                        <td><code class="text-gold">DEV-POD-001</code></td>
                        <td>
                            <strong class="text-light">XROS 3 Pod Kit Black</strong>
                            <small class="d-block text-muted">Vaporesso • Built-in 1000mAh</small>
                        </td>
                        <td><span class="badge bg-secondary text-light">Pod Device</span></td>
                        <td>Rp 260.000</td>
                        <td class="text-gold font-weight-bold">Rp 320.000</td>
                        <td><span class="text-success small">+18%</span></td>
                        <td class="text-center font-weight-bold text-warning">4 pcs</td>
                        <td class="text-center">
                            <span class="badge bg-warning bg-opacity-25 text-warning border border-warning">Menipis</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-gold" title="Quick Restok" onclick="openRestokModal('DEV-POD-001', 'XROS 3 Pod Kit Black')">
                                    <i class="fas fa-plus-circle"></i>
                                </button>
                                <button class="btn btn-outline-secondary text-light" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Item 4 (Empty Stock Alert) -->
                    <tr data-category="Coil & Cartridge" data-stock="0">
                        <td><code class="text-gold">ACC-COIL-005</code></td>
                        <td>
                            <strong class="text-light">Caliburn G2 Cartridge 1.2 Ohm</strong>
                            <small class="d-block text-muted">Uwell Original Pack</small>
                        </td>
                        <td><span class="badge bg-secondary text-light">Coil & Cartridge</span></td>
                        <td>Rp 28.000</td>
                        <td class="text-gold font-weight-bold">Rp 40.000</td>
                        <td><span class="text-success small">+30%</span></td>
                        <td class="text-center font-weight-bold text-danger">0 pcs</td>
                        <td class="text-center">
                            <span class="badge bg-danger bg-opacity-25 text-danger border border-danger">Habis</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-gold" title="Quick Restok" onclick="openRestokModal('ACC-COIL-005', 'Caliburn G2 Cartridge 1.2 Ohm')">
                                    <i class="fas fa-plus-circle"></i>
                                </button>
                                <button class="btn btn-outline-secondary text-light" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- Table Footer Pagination -->
        <div class="card-footer bg-transparent border-secondary p-3 d-flex justify-content-between align-items-center">
            <small class="text-muted">Menampilkan 4 dari 142 total varian produk</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link bg-dark text-muted border-secondary" href="#">Prev</a></li>
                    <li class="page-item active"><a class="page-link bg-gold text-dark border-warning" href="#">1</a></li>
                    <li class="page-item"><a class="page-link bg-dark text-light border-secondary" href="#">2</a></li>
                    <li class="page-item"><a class="page-link bg-dark text-light border-secondary" href="#">3</a></li>
                    <li class="page-item"><a class="page-link bg-dark text-light border-secondary" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH PRODUK BARU ================= -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-gold-top border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold font-weight-bold"><i class="fas fa-box-open me-2"></i> Tambah Produk Vape Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('produk/simpan'); ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Kode SKU / Barcode</label>
                            <input type="text" name="kode_sku" class="form-control bg-black border-secondary text-light" placeholder="Contoh: LQD-FB-010" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Kategori Produk</label>
                            <select name="kategori" class="form-select bg-black border-secondary text-light" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Liquid Freebase">Liquid Freebase</option>
                                <option value="Liquid Saltnic">Liquid Saltnic</option>
                                <option value="Pod Device">Pod Device</option>
                                <option value="Mod Device">Mod Device</option>
                                <option value="Coil & Cartridge">Coil & Cartridge</option>
                                <option value="Atomizer RDA/RTA">Atomizer RDA/RTA</option>
                                <option value="Kapas & Aksesoris">Kapas & Aksesoris</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-muted small">Nama Produk Vape</label>
                            <input type="text" name="nama_produk" class="form-control bg-black border-secondary text-light" placeholder="Nama lengkap misal: Oat Drips V1 60ml 3mg" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Harga Modal (Rp)</label>
                            <input type="number" name="harga_modal" class="form-control bg-black border-secondary text-light" placeholder="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control bg-black border-secondary text-gold font-weight-bold" placeholder="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Jumlah Stok Awal</label>
                            <input type="number" name="stok" class="form-control bg-black border-secondary text-light" value="10" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Batas Alert Stok Menipis</label>
                            <input type="number" name="min_stok" class="form-control bg-black border-secondary text-light" value="5" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary text-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold font-weight-bold px-4">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL QUICK RESTOK / ADJUSTMENT ================= -->
<div class="modal fade" id="modalRestokBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-gold-top border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold font-weight-bold"><i class="fas fa-boxes me-2"></i> Penyesuaian Stok (Restok)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('produk/restok'); ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Nama Produk</label>
                        <input type="text" id="restokNamaProduk" class="form-control bg-black border-secondary text-gold font-weight-bold" readonly value="Pilih Produk">
                        <input type="hidden" id="restokKodeSKU" name="kode_sku">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Jenis Transaksi Stok</label>
                        <select name="jenis_stok" class="form-select bg-black border-secondary text-light">
                            <option value="in">Stok Masuk (+ Restok Supplier)</option>
                            <option value="out">Stok Keluar (- Rusak / Expired / Tester)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Jumlah Tambahan Unit</label>
                        <input type="number" name="jumlah" class="form-control bg-black border-secondary text-light" placeholder="0" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Catatan / Supplier</label>
                        <textarea name="catatan" class="form-control bg-black border-secondary text-light" rows="2" placeholder="Restok dari Distributor/Suplier ABC..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary text-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold font-weight-bold px-4">Update Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    function openRestokModal(sku, nama) {
        document.getElementById('restokKodeSKU').value = sku;
        document.getElementById('restokNamaProduk').value = nama + ' (' + sku + ')';
        
        var modal = new bootstrap.Modal(document.getElementById('modalRestokBarang'));
        modal.show();
    }

    // Dynamic Filter Search Table Script
    document.getElementById('searchInventory').addEventListener('input', filterTable);
    document.getElementById('filterCategory').addEventListener('change', filterTable);
    document.getElementById('filterStockStatus').addEventListener('change', filterTable);

    function filterTable() {
        const searchVal = document.getElementById('searchInventory').value.toLowerCase();
        const catVal = document.getElementById('filterCategory').value;
        const statusVal = document.getElementById('filterStockStatus').value;
        const rows = document.querySelectorAll('#inventoryTable tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const category = row.getAttribute('data-category');
            const stock = parseInt(row.getAttribute('data-stock'));

            let matchesSearch = text.includes(searchVal);
            let matchesCat = (catVal === 'all' || category === catVal);
            let matchesStatus = true;

            if (statusVal === 'low') {
                matchesStatus = (stock > 0 && stock <= 10);
            } else if (statusVal === 'empty') {
                matchesStatus = (stock === 0);
            }

            if (matchesSearch && matchesCat && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
<?= $this->endSection(); ?>