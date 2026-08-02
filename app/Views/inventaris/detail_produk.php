<?= $this->extend('layout/template'); ?>

<?= $this->section('head'); ?>
<style>
    :root {
        --am2-bg-dark: #222222;
        --am2-card-header: #606060;
        --am2-border: #838181;
        --am2-gold: #bfa75d;
        --am2-platinum: #c9c9c9;
    }

    body {
        background-color: #1a1a1a !important;
        color: var(--am2-platinum);
    }

    .am2-card {
        background-color: var(--am2-bg-dark) !important;
        border: 1px solid var(--am2-border) !important;
        color: var(--am2-platinum) !important;
        border-radius: 10px;
    }

    .am2-card-header {
        background-color: var(--am2-card-header) !important;
        border-bottom: 1px solid var(--am2-border) !important;
        color: #ffffff !important;
    }

    .am2-gold-text {
        color: var(--am2-gold) !important;
    }

    .list-group-item-am2 {
        background-color: #222222 !important;
        border-color: #333333 !important;
        color: var(--am2-platinum) !important;
    }

    .list-group-item-am2-highlight {
        background-color: #1c1c1c !important;
        border-color: var(--am2-gold) !important;
    }

    .badge-am2-sku {
        background-color: var(--am2-gold) !important;
        color: #111111 !important;
        font-weight: bold;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<div class="container-fluid px-3 py-2">

    <!-- Header & Tombol Kembali -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 am2-gold-text fw-bold">
            <i class="fas fa-info-circle me-2"></i><?= esc($title); ?> (ID: #<?= esc($produk['id_produk']); ?>)
        </h1>
        <a href="<?= base_url('karyawan/inventaris'); ?>" class="btn btn-outline-secondary text-white btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Inventaris
        </a>
    </div>

    <div class="row">
        <!-- Panel Ringkasan / Foto Produk -->
        <div class="col-lg-4 mb-4">
            <div class="card am2-card shadow-sm">
                <div class="card-header am2-card-header py-3">
                    <h6 class="m-0 fw-bold text-white"><i class="fas fa-image me-2"></i>Foto & Identitas Produk</h6>
                </div>
                <div class="card-body text-center p-4">
                    <?php 
                        $pathFisik = FCPATH . 'uploads/produk/' . $produk['gambar_produk'];
                        $gambarUrl = (!empty($produk['gambar_produk']) && file_exists($pathFisik)) 
                            ? base_url('uploads/produk/' . $produk['gambar_produk']) 
                            : base_url('uploads/produk/default.jpg');
                    ?>
                    <img src="<?= $gambarUrl; ?>"
                        alt="<?= esc($produk['nama_produk']); ?>"
                        class="img-fluid mb-3 shadow-sm"
                        style="max-width: 180px; height: 180px; object-fit: cover; border-radius: 8px; border: 2px solid var(--am2-gold);">
                    
                    <h5 class="fw-bold text-white mb-2"><?= esc($produk['nama_produk']); ?></h5>
                    <p class="mb-2" style="color: var(--am2-gold);"><i class="fas fa-tags me-1"></i> <?= esc($kategori['nama_kategori'] ?? 'Tanpa Kategori'); ?></p>
                    <p class="mb-3 text-muted small"><strong>Supplier:</strong> <?= esc($supplier['nama_supplier'] ?? 'Tanpa Supplier'); ?></p>
                    <span class="badge badge-am2-sku px-3 py-2 fs-6">SKU: <?= esc($produk['kode_produk']); ?></span>
                </div>
            </div>
        </div>

        <!-- Panel Rincian Nilai & Detail Produk -->
        <div class="col-lg-8 mb-4">
            <div class="card am2-card shadow-sm">
                <div class="card-header am2-card-header py-3">
                    <h6 class="m-0 fw-bold am2-gold-text"><i class="fas fa-file-alt me-2"></i>Rincian Stok & Nilai Aset</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush rounded-bottom">
                        <li class="list-group-item list-group-item-am2 d-flex justify-content-between align-items-center p-3">
                            <strong class="text-white"><i class="fas fa-barcode me-2 am2-gold-text"></i>Kode SKU / Barcode</strong>
                            <span class="fw-bold am2-gold-text"><?= esc($produk['kode_produk']); ?></span>
                        </li>
                        <li class="list-group-item list-group-item-am2 d-flex justify-content-between align-items-center p-3">
                            <strong class="text-white"><i class="fas fa-tag me-2 am2-gold-text"></i>Harga Jual Satuan</strong>
                            <span class="fw-bold text-white">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></span>
                        </li>
                        <li class="list-group-item list-group-item-am2 d-flex justify-content-between align-items-center p-3">
                            <strong class="text-white"><i class="fas fa-boxes me-2 am2-gold-text"></i>Kuantitas Stok Tersedia</strong>
                            <span>
                                <?php if ($produk['stok'] <= 5): ?>
                                    <span class="badge bg-danger text-white px-2 py-1"><?= esc($produk['stok']); ?> Unit (Stok Tipis)</span>
                                <?php else: ?>
                                    <span class="badge bg-success text-white px-2 py-1"><?= esc($produk['stok']); ?> Unit</span>
                                <?php endif; ?>
                            </span>
                        </li>
                        <li class="list-group-item list-group-item-am2 d-flex justify-content-between align-items-center p-3">
                            <strong class="text-white"><i class="fas fa-calendar-alt me-2 am2-gold-text"></i>Tanggal Masuk Inventaris</strong>
                            <span style="color: var(--am2-platinum);"><?= date('d M Y', strtotime($produk['tanggal_masuk'])); ?></span>
                        </li>
                        <!-- Total Nilai Aset Stok -->
                        <li class="list-group-item list-group-item-am2-highlight d-flex justify-content-between align-items-center p-3">
                            <h5 class="fw-bold am2-gold-text mb-0"><i class="fas fa-coins me-2"></i>Total Nilai Aset Stok</h5>
                            <h5 class="fw-bold text-white mb-0">
                                Rp <?= number_format($produk['harga'] * $produk['stok'], 0, ',', '.'); ?>
                            </h5>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>