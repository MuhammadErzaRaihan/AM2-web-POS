<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid py-2">
    <!-- Header Title Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <div>
            <h3 class="font-weight-bold text-gold mb-1">
                <i class="fas fa-cash-register me-2"></i> Input Transaksi POS Kasir
            </h3>
            <p class="text-muted small mb-0">Pilih produk atau scan SKU/barcode untuk memproses transaksi penjualan.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-dark border border-secondary text-gold px-3 py-2">
                <i class="fas fa-user-circle me-1"></i> Kasir: <?= esc(session()->get('nama') ?? session()->get('username') ?? 'Kasir'); ?>
            </span>
            <a href="<?= base_url('karyawan/riwayat_penjualan'); ?>" class="btn btn-outline-info btn-sm">
                <i class="fas fa-history me-1"></i> Riwayat Penjualan
            </a>
        </div>
    </div>

    <!-- Form Utama Transaksi POS -->
    <form id="form-transaksi" action="<?= base_url('karyawan/store_penjualan') ?>" method="POST"
          data-url-search-pelanggan="<?= base_url('karyawan/search_pelanggan') ?>"
          data-url-search-produk="<?= base_url('karyawan/search_produk') ?>"
          data-url-add-pelanggan="<?= base_url('karyawan/add_pelanggan') ?>">
        <?= csrf_field(); ?>

        <!-- Hidden Input untuk dikirim ke Controller -->
        <input type="hidden" name="cart_items" id="cart_items_hidden">
        <input type="hidden" name="total_belanja" id="total_belanja_hidden">

        <div class="row g-3">
            <!-- ================= LEFT COLUMN: CATALOG & BARCODE SEARCH ================= -->
            <div class="col-lg-7 col-xl-8">
                <div class="card border-0 shadow-sm mb-3 bg-card">
                    <div class="card-body p-3">
                        <div class="row g-2 align-items-center">
                            <!-- Tanggal Transaksi -->
                            <div class="col-md-3">
                                <label class="small text-gold mb-1">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control bg-dark border-secondary text-light" value="<?= date('Y-m-d') ?>" required>
                            </div>

                            <!-- Cari Barang via Select2 (AJAX) -->
                            <div class="col-md-5">
                                <label class="small text-gold mb-1">Ketik Nama / Scan SKU</label>
                                <select id="cari-barang" class="form-select bg-dark border-secondary text-light">
                                    <option value=""></option>
                                </select>
                            </div>

                            <!-- Pelanggan Select via Select2 (AJAX) -->
                            <div class="col-md-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="small text-gold mb-0">Pelanggan</label>
                                    <button type="button" class="btn btn-link text-gold p-0 small text-decoration-none" data-toggle="modal" data-target="#modalTambahPelanggan" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
                                        <i class="fas fa-plus-circle me-1"></i> Baru
                                    </button>
                                </div>
                                <select name="id_pelanggan" id="cari-pelanggan" class="form-select bg-dark border-secondary text-light" required>
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>

                        <!-- Filter Pengkategorian Rapi (Sub-Jenis) -->
                        <div class="d-flex gap-2 mt-3 overflow-auto pb-1 align-items-center" id="categoryFilter">
                            <span class="small text-muted me-1"><i class="fas fa-filter text-gold me-1"></i>Kategori:</span>
                            <button type="button" class="btn btn-gold btn-sm active px-3 rounded-pill filter-btn" data-category="all">
                                Semua
                            </button>
                            <?php if (!empty($kategori)): ?>
                                <?php foreach ($kategori as $kat): ?>
                                    <button type="button" class="btn btn-outline-gold btn-sm px-3 rounded-pill filter-btn" data-category="<?= $kat['id_kategori'] ?>">
                                        <?= esc($kat['nama_kategori']) ?>
                                    </button>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Product Grid Catalog (DINAMIS DARI DATABASE) -->
                <div class="row g-3" id="daftar-produk" style="max-height: 520px; overflow-y: auto;">
                    <?php if (!empty($produk)): ?>
                        <?php foreach ($produk as $p): ?>
                            <?php 
                                $pathFisik = FCPATH . 'uploads/produk/' . $p['gambar_produk'];
                                $gambarUrl = (!empty($p['gambar_produk']) && file_exists($pathFisik)) 
                                    ? base_url('uploads/produk/' . $p['gambar_produk']) 
                                    : base_url('uploads/produk/default.jpg');
                            ?>
                            <div class="col-6 col-md-4 col-xl-3 product-item" 
                                 data-category="<?= $p['id_kategori'] ?>" 
                                 data-name="<?= strtolower(esc($p['nama_produk'])) ?>" 
                                 data-code="<?= strtolower(esc($p['kode_produk'])) ?>">
                                
                                <div class="card h-100 border-secondary text-center p-2 position-relative bg-card product-card produk-item" 
                                     style="cursor: pointer;"
                                     data-id="<?= $p['id_produk'] ?>"
                                     data-kode="<?= esc($p['kode_produk']) ?>"
                                     data-nama="<?= esc($p['nama_produk']) ?>"
                                     data-harga="<?= $p['harga'] ?>"
                                     data-stok="<?= $p['stok'] ?>">
                                    
                                    <span class="badge bg-gold text-dark position-absolute top-0 end-0 m-2 font-weight-bold">
                                        Stok: <?= $p['stok'] ?>
                                    </span>
                                    
                                    <div class="card-img-top py-2 text-center">
                                        <img src="<?= $gambarUrl ?>" alt="<?= esc($p['nama_produk']) ?>" style="height: 80px; width: 80px; object-fit: cover; border-radius: 6px; border: 1px solid var(--am2-border, #838181);">
                                    </div>
                                    
                                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                                        <div>
                                            <small class="text-muted d-block text-uppercase small" style="font-size: 0.72rem;"><?= esc($p['kode_produk']) ?></small>
                                            <h6 class="card-title text-light font-weight-bold text-truncate mb-1" title="<?= esc($p['nama_produk']) ?>" style="font-size: 0.82rem;">
                                                <?= esc($p['nama_produk']) ?>
                                            </h6>
                                        </div>
                                        <div class="mt-2">
                                            <span class="text-gold font-weight-bold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5 text-muted">
                            <i class="fas fa-box-open fa-3x mb-2 text-gold opacity-50"></i>
                            <p>Belum ada produk yang tersedia.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ================= RIGHT COLUMN: CART & PAYMENT SUMMARY ================= -->
            <div class="col-lg-5 col-xl-4">
                <div class="card border-0 shadow border-gold-top h-100 bg-card">
                    <div class="card-header bg-dark d-flex justify-content-between align-items-center py-3 border-secondary">
                        <h5 class="mb-0 text-gold font-weight-bold"><i class="fas fa-shopping-cart me-2"></i> Keranjang Kasir</h5>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="btn-reset" title="Bersihkan Keranjang">
                            <i class="fas fa-trash-alt me-1"></i> Reset
                        </button>
                    </div>

                    <!-- Cart Items List Container -->
                    <div class="card-body p-2 overflow-auto" id="cart-items-list" style="max-height: 380px; min-height: 280px;">
                        <div class="text-center py-5" id="cart-empty-state">
                            <i class="fas fa-shopping-basket fa-3x mb-2 text-gold opacity-50"></i>
                            <p class="text-muted mb-0" id="cart-empty-msg">Keranjang masih kosong</p>
                            <small class="text-muted">Klik produk di kiri atau cari barang</small>
                        </div>
                    </div>

                    <!-- Total & Payment Calculation Section -->
                    <div class="card-footer bg-dark border-top border-secondary p-3">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="small text-gold mb-1">Status Pembayaran</label>
                                <select name="status_bayar" id="status_bayar" class="form-select form-select-sm bg-black text-light border-secondary">
                                    <option value="lunas" selected>Lunas</option>
                                    <option value="belum_lunas">DP / Belum Lunas</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small text-gold mb-1">Metode Bayar</label>
                                <select name="metode_pembayaran" id="metode_bayar" class="form-select form-select-sm bg-black text-light border-secondary">
                                    <option value="Tunai">Tunai</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="Transfer">Transfer</option>
                                </select>
                            </div>
                        </div>

                        <!-- Nominal DP (Jika Belum Lunas) -->
                        <div class="mb-3" id="input-dp" style="display: none;">
                            <label for="jumlah_dp" class="small text-warning mb-1">Nominal DP / Bayar Awal (Rp)</label>
                            <input type="number" name="jumlah_dp" id="jumlah_dp" class="form-control bg-black border-warning text-warning fw-bold" placeholder="Masukkan Nominal DP">
                        </div>

                        <!-- Display Total Highlight -->
                        <div class="p-3 mb-3 bg-black border border-warning rounded d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-gold text-uppercase font-weight-bold d-block">Total Bayar</small>
                                <h2 class="text-gold font-weight-bold mb-0" id="total-belanja-display">Rp 0</h2>
                            </div>
                            <i class="fas fa-receipt fa-2x text-gold opacity-50"></i>
                        </div>

                        <!-- Payment Action Button -->
                        <button type="submit" class="btn btn-gold w-100 btn-lg font-weight-bold py-3 shadow" id="btn-bayar" disabled>
                            <i class="fas fa-cash-register me-2"></i> SIMPAN & PROSES TRANSAKSI
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- MODAL TAMBAH PELANGGAN BARU -->
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-gold-top border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-add-pelanggan">
                <?= csrf_field(); ?>
                <div class="modal-body p-4">
                    <div id="modal-errors" class="alert alert-danger" style="display: none;"></div>

                    <div class="mb-3">
                        <label for="nama_pelanggan" class="form-label text-gold small">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-black border-secondary text-light" id="nama_pelanggan" name="nama_pelanggan" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_hp" class="form-label text-gold small">No. HP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-black border-secondary text-light" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label text-gold small">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control bg-black border-secondary text-light" id="alamat" name="alamat" rows="2" placeholder="Alamat pelanggan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-gold fw-bold" id="btn-simpan-pelanggan">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<!-- ================= JAVASCRIPT INTEGRASI KASIR ================= -->
<?= $this->section('script'); ?>
<!-- Select2 CSS & JS Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="<?= base_url('js/input_transaksi.js') ?>"></script>
<?= $this->endSection(); ?>