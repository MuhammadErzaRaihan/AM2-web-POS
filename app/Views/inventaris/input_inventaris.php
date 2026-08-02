<?= $this->extend('layout/template'); ?>

<?= $this->section('head'); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<link href="<?= base_url('css/input_inventaris.css') ?>" rel="stylesheet">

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
    }

    .am2-card-header {
        background-color: var(--am2-card-header) !important;
        border-bottom: 1px solid var(--am2-border) !important;
        color: #ffffff !important;
    }

    .am2-gold-text {
        color: var(--am2-gold) !important;
    }

    .btn-am2-gold {
        background-color: var(--am2-gold) !important;
        color: #111111 !important;
        font-weight: bold;
        border: none;
    }

    .btn-am2-gold:hover {
        background-color: #a8924d !important;
        color: #000000 !important;
    }

    /* === OVERRIDE DATATABLES AGAR TEMA DARK GOLD AM2 KONSISTEN === */
    .dataTables_wrapper,
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_processing,
    .dataTables_wrapper .dataTables_paginate {
        color: var(--am2-platinum) !important;
        margin-bottom: 10px;
        padding: 0 15px;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        background-color: #2c2c2c !important;
        border: 1px solid var(--am2-border) !important;
        color: #ffffff !important;
        padding: 4px 8px;
        border-radius: 4px;
    }

    .table-am2 {
        background-color: var(--am2-bg-dark) !important;
        color: var(--am2-platinum) !important;
        border-color: var(--am2-border) !important;
    }

    .table-am2 thead th {
        background-color: var(--am2-card-header) !important;
        color: #ffffff !important;
        border-bottom: 2px solid var(--am2-gold) !important;
    }

    /* Paksa background baris ganjil & genap DataTables tetap gelap */
    .table-am2 tbody tr,
    table.dataTable.table-striped tbody tr.odd,
    table.dataTable.table-striped tbody tr.even {
        background-color: #222222 !important;
        color: var(--am2-platinum) !important;
        border-bottom: 1px solid #333333 !important;
    }

    .table-am2 tbody tr:hover {
        background-color: #2c2c2c !important;
    }

    /* Pagination DataTables Styling */
    .page-item.active .page-link {
        background-color: var(--am2-gold) !important;
        border-color: var(--am2-gold) !important;
        color: #111111 !important;
        font-weight: bold;
    }

    .page-link {
        background-color: #2c2c2c !important;
        border-color: var(--am2-border) !important;
        color: var(--am2-platinum) !important;
    }

        /* Menimpa warna teks Nama Produk & Harga di dalam tabel */
    .table-am2 tbody td,
    .table-am2 tbody td span,
    .table-am2 tbody td .fw-bold {
        color: #bfa75d !important; /* Memastikan teks berwarna putih terang */
    }

    /* Warna khusus untuk ID / SKU */
    .table-am2 tbody td code {
        color: var(--am2-gold, #bfa75d) !important;
    }

    /* Memastikan latar belakang baris tabel tetap gelap charcoal */
    .table-am2 tbody tr,
    table.dataTable.table-striped tbody tr.odd,
    table.dataTable.table-striped tbody tr.even {
        background-color: #222222 !important;
    }

    /* Efek hover pada baris tabel */
    .table-am2 tbody tr:hover {
        background-color: #2c2c2c !important;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 am2-gold-text fw-bold">
        <i class="fas fa-boxes me-2"></i>
        <?= esc($title); ?>
    </h1>
    <!-- Atribut rangkap kompatibel Bootstrap 4 & 5 -->
    <button type="button" class="btn btn-am2-gold shadow-sm"
        data-toggle="modal" data-target="#modalProduk"
        data-bs-toggle="modal" data-bs-target="#modalProduk" id="btnTambahProduk">
        <i class="fas fa-plus fa-sm me-1"></i> Tambah Produk / Varian Baru
    </button>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "<?= session()->getFlashdata('success'); ?>",
            timer: 2500,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "<?= session()->getFlashdata('error'); ?>",
        });
    </script>
<?php endif; ?>

<?php $validation = \Config\Services::validation(); ?>
<?php if ($validation->getErrors()) : ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($validation->getErrors() as $error) : ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card am2-card shadow mb-4">
    <div class="card-header am2-card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-list me-2"></i>Daftar Produk & Varian Inventaris</h6>
    </div>
    <div class="card-body p-2">
        <div class="table-responsive">
            <table class="table table-am2 table-hover mb-0 align-middle" id="dataTableInventaris" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Gambar</th>
                        <th>Kode/SKU</th>
                        <th>Nama Produk & Varian</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($produk as $p) : ?>
                        <tr>
                            <td class="ps-3 fw-bold am2-gold-text"><?= $i++; ?></td>
                            <td>
                                <div class="produk-img-container">
                                    <?php 
                                        $pathFisik = FCPATH . 'uploads/produk/' . $p['gambar_produk'];
                                        $gambarUrl = (!empty($p['gambar_produk']) && file_exists($pathFisik)) 
                                            ? base_url('uploads/produk/' . $p['gambar_produk']) 
                                            : base_url('uploads/produk/default.jpg');
                                    ?>
                                    <img src="<?= $gambarUrl; ?>" alt="<?= esc($p['nama_produk']); ?>" style="width: 48px; height: 48px; object-fit: cover; border-radius: 4px; border: 1px solid var(--am2-border);">
                                </div>
                            </td>
                            <td><code style="color: var(--am2-gold);"><?= esc($p['kode_produk']); ?></code></td>
                            <td><span class="fw-bold text-white"><?= esc($p['nama_produk']); ?></span></td>
                            <td class="fw-bold text-white">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if ($p['stok'] <= 5): ?>
                                    <span class="badge bg-danger text-white"><?= esc($p['stok']); ?> (Mulai Tipis)</span>
                                <?php else: ?>
                                    <span class="badge bg-success text-white"><?= esc($p['stok']); ?> pcs</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= base_url('karyawan/inventaris/detail/' . $p['id_produk']); ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-info-circle"></i>
                                    </a>

                                    <button type="button" class="btn btn-warning btn-sm btn-edit"
                                        data-toggle="modal" data-target="#modalProduk"
                                        data-bs-toggle="modal" data-bs-target="#modalProduk"
                                        data-id="<?= $p['id_produk']; ?>"
                                        data-kode_produk="<?= esc($p['kode_produk']); ?>"
                                        data-nama="<?= esc($p['nama_produk']); ?>"
                                        data-id_kategori="<?= esc($p['id_kategori']); ?>"
                                        data-harga="<?= esc($p['harga']); ?>"
                                        data-stok="<?= esc($p['stok']); ?>"
                                        data-id_supplier="<?= esc($p['id_supplier']); ?>"
                                        data-tanggal_masuk="<?= esc($p['tanggal_masuk']); ?>"
                                        data-gambar="<?= $gambarUrl; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <button type="button" class="btn btn-danger btn-sm"
                                        onclick="confirmDelete(<?= $p['id_produk']; ?>, '<?= base_url('karyawan/inventaris/delete/' . $p['id_produk']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Produk (Fixed Contrast & Maxlength) -->
<div class="modal fade" id="modalProduk" tabindex="-1" role="dialog" aria-labelledby="modalProdukLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="background-color: #222222; border: 1px solid #bfa75d; color: #c9c9c9;">

            <form id="formProduk" action="<?= base_url('karyawan/inventaris/store_produk') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id_produk_edit" id="id_produk_edit" value="">

                <div class="modal-header" style="border-bottom: 1px solid #606060;">
                    <h5 class="modal-title fw-bold" id="modalProdukLabel" style="color: #bfa75d;"><i class="fas fa-box me-2"></i>Tambah Produk / Varian Vape</h5>
                    <button type="button" class="close text-white border-0 bg-transparent fs-4" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <!-- Row 1: Kode & Tanggal -->
                    <div class="form-row row">
                        <div class="form-group col-md-6 mb-3">
                            <label for="kode_produk" class="text-white fw-semibold mb-1">Kode SKU / Barcode <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="kode_produk" name="kode_produk" placeholder="Contoh: CRK-FB3-STR" autocomplete="off" required maxlength="30">
                            <div class="invalid-feedback" id="error-kode-msg"></div>
                            <small class="form-text" style="color: #838181;">SKU Unik per varian (Huruf, Angka & Strip).</small>
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label for="tanggal_masuk" class="text-white fw-semibold mb-1">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>

                    <!-- Row 2: Helper Builder Varian (PERBAIKAN WARNA TEKS DIBUAT TERANG) -->
                    <div class="p-3 mb-3 border rounded" style="background-color: #181818; border-color: #606060 !important;">
                        <span class="badge mb-2 px-2 py-1" style="background-color: #bfa75d; color: #111111; font-weight: bold;">
                            <i class="fas fa-magic me-1"></i> Form Generator Varian/Sub-Benda
                        </span>
                        <div class="form-row row">
                            <div class="form-group col-md-5 mb-2">
                                <label class="small fw-semibold text-white mb-1">Nama Merk / Seri Produk</label>
                                <input type="text" class="form-control form-control-sm" id="variant_brand" placeholder="Contoh: Crackz Series">
                            </div>
                            <div class="form-group col-md-3 mb-2">
                                <label class="small fw-semibold text-white mb-1">Tipe / Nicotine</label>
                                <input type="text" class="form-control form-control-sm" id="variant_nic" placeholder="FB 3mg / Salt 30mg">
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label class="small fw-semibold text-white mb-1">Varian Rasa / Warna</label>
                                <input type="text" class="form-control form-control-sm" id="variant_flavor" placeholder="Strawberry Cheesecake">
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Nama Produk Final & Kategori (MAXLENGTH DIPANJANGKAN) -->
                    <div class="form-row row">
                        <div class="form-group col-md-6 mb-3">
                            <label for="nama_produk" class="text-white fw-semibold mb-1">Nama Produk & Varian (Final) <span class="text-danger">*</span></label>
                            <!-- Maxlength dinaikkan menjadi 100 agar nama panjang tidak terpotong -->
                            <input type="text" class="form-control fw-bold" id="nama_produk" name="nama_produk" placeholder="Crackz Series FB 3mg - Strawberry Cheesecake" required maxlength="100">
                            <small class="form-text" style="color: #838181;">Akan tersimpan ke database sebagai nama produk unik.</small>
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label for="id_kategori" class="text-white fw-semibold mb-1">Kategori Produk <span class="text-danger">*</span></label>
                            <select id="id_kategori" name="id_kategori" class="form-control" required>
                                <option value="" selected disabled>-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori']; ?>"><?= esc($kat['nama_kategori']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Row 4: Supplier & Harga -->
                    <div class="form-row row">
                        <div class="form-group col-md-6 mb-3">
                            <label for="id_supplier" class="text-white fw-semibold mb-1">Supplier / Distributor <span class="text-danger">*</span></label>
                            <select id="id_supplier" name="id_supplier" class="form-control" required>
                                <option value="" selected disabled>-- Pilih Supplier --</option>
                                <?php foreach ($suppliers as $supplier): ?>
                                    <option value="<?= $supplier['id_supplier']; ?>"><?= esc($supplier['nama_supplier']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label for="harga" class="text-white fw-semibold mb-1">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend input-group-text bg-secondary text-white border-0">Rp</div>
                                <input type="number" class="form-control" id="harga" name="harga" required placeholder="140000">
                            </div>
                        </div>
                    </div>

                    <!-- Row 5: Stok & Gambar -->
                    <div class="form-row row">
                        <div class="form-group col-md-6 mb-3">
                            <label for="stok" class="text-white fw-semibold mb-1">Kuantitas Stok Varian Ini <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="stok" name="stok" required min="1" placeholder="10">
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="text-white fw-semibold mb-1">Gambar Varian / Botol</label>
                            <div id="gambar-preview-container" class="mb-2" style="display: none;">
                                <img id="gambar-preview" src="" alt="Preview Gambar" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px; border: 1px solid #bfa75d;">
                            </div>
                            <input type="file" class="form-control" id="gambar_produk" name="gambar_produk" accept=".png, .jpg, .jpeg">
                        </div>
                    </div>

                    <div class="modal-footer" style="border-top: 1px solid #606060;">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn fw-bold" id="btnSimpan" style="background-color: #bfa75d; color: #111111;">Simpan Varian Produk</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('script'); ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script>
    const BASE_URL = "<?= base_url('karyawan/inventaris'); ?>";

    // Script Generator Otomatis Varian Vape (Merk + Nic + Rasa)
    $(document).ready(function() {
        $('#variant_brand, #variant_nic, #variant_flavor').on('input', function() {
            let brand  = $('#variant_brand').val().trim();
            let nic    = $('#variant_nic').val().trim();
            let flavor = $('#variant_flavor').val().trim();

            let fullName = brand;
            if (nic) { fullName += ' ' + nic; }
            if (flavor) { fullName += ' - ' + flavor; }

            $('#nama_produk').val(fullName);
        });
    });
</script>
<script src="<?= base_url('js/input_inventaris.js') ?>"></script>
<?= $this->endSection(); ?>