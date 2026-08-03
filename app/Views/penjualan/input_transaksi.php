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

    <!-- Alert Notifikasi Flashdata -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3 border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success'); ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3 border-0 shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?= session()->getFlashdata('error'); ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Form Utama Transaksi POS -->
    <form id="form-transaksi" action="<?= base_url('karyawan/store_penjualan') ?>" method="POST"
          data-url-search-pelanggan="<?= base_url('karyawan/search_pelanggan') ?>"
          data-url-search-produk="<?= base_url('karyawan/search_produk') ?>"
          data-url-add-pelanggan="<?= base_url('karyawan/add_pelanggan') ?>">
        <?= csrf_field(); ?>

        <!-- Hidden Inputs untuk Payload Controller -->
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
                                <input type="date" name="tanggal" id="tanggal" class="form-control bg-dark border-secondary text-light" value="<?= date('Y-m-d') ?>" onchange="cekValidasiForm()" required>
                            </div>

                            <!-- Filter Pencarian Cepat Native -->
                            <div class="col-md-5">
                                <label class="small text-gold mb-1">Cari Produk / Scan Barcode</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-gold"><i class="fas fa-search"></i></span>
                                    <input type="text" id="quickSearchInput" class="form-control bg-dark border-secondary text-light" placeholder="Ketik nama / SKU produk..." oninput="filterQuickCatalog(this.value)">
                                </div>
                            </div>

                            <!-- Pelanggan Select -->
                            <div class="col-md-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="small text-gold mb-0">Pelanggan</label>
                                    <button type="button" class="btn btn-link text-gold p-0 small text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
                                        <i class="fas fa-plus-circle me-1"></i> Baru
                                    </button>
                                </div>
                                <select name="id_pelanggan" id="cari-pelanggan" class="form-select bg-dark border-secondary text-light" onchange="cekValidasiForm()" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    <?php if (!empty($pelanggan)): ?>
                                        <?php foreach ($pelanggan as $idx => $pel): ?>
                                            <?php 
                                                $isUmum = (strtolower($pel['nama_pelanggan']) == 'umum' || strtolower($pel['nama_pelanggan']) == 'pelanggan umum' || $idx === 0);
                                            ?>
                                            <option value="<?= $pel['id_pelanggan'] ?>" <?= $isUmum ? 'selected' : '' ?>>
                                                <?= esc($pel['nama_pelanggan']) ?> (<?= esc($pel['no_hp']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Filter Kategori Pills -->
                        <div class="d-flex gap-2 mt-3 overflow-auto pb-1 align-items-center" id="categoryFilter">
                            <span class="small text-muted me-1"><i class="fas fa-filter text-gold me-1"></i>Kategori:</span>
                            <button type="button" class="btn btn-gold btn-sm active px-3 rounded-pill filter-btn" data-category="all" onclick="filterKategoriPills(this, 'all')">
                                Semua
                            </button>
                            <?php if (!empty($kategori)): ?>
                                <?php foreach ($kategori as $kat): ?>
                                    <button type="button" class="btn btn-outline-gold btn-sm px-3 rounded-pill filter-btn" data-category="<?= $kat['id_kategori'] ?>" onclick="filterKategoriPills(this, '<?= $kat['id_kategori'] ?>')">
                                        <?= esc($kat['nama_kategori']) ?>
                                    </button>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Product Grid Catalog -->
                <!-- Product Grid Catalog (Tampilan Baru Teks Cerah) -->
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
                                    onclick="pilihProdukCard(this)"
                                    data-id="<?= $p['id_produk'] ?>"
                                    data-kode="<?= htmlspecialchars($p['kode_produk'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-nama="<?= htmlspecialchars($p['nama_produk'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-harga="<?= $p['harga'] ?>"
                                    data-stok="<?= $p['stok'] ?>">
                                    
                                    <!-- Badge Stok -->
                                    <span class="badge badge-stok position-absolute top-0 end-0 m-2">
                                        Stok: <?= $p['stok'] ?>
                                    </span>
                                    
                                    <!-- Foto Produk -->
                                    <div class="card-img-top py-2 text-center">
                                        <img src="<?= $gambarUrl ?>" alt="<?= esc($p['nama_produk']) ?>" style="height: 85px; width: 85px; object-fit: cover; border-radius: 6px; border: 1px solid #606060;">
                                    </div>
                                    
                                    <!-- Detail Teks Cerah / Putih -->
                                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                                        <div>
                                            <!-- SKU / Sub-text -->
                                            <small class="sku-text d-block text-uppercase mb-1" style="font-size: 0.73rem;">
                                                <?= esc($p['kode_produk']) ?>
                                            </small>
                                            <!-- Nama Produk -->
                                            <h6 class="card-title text-truncate mb-1" title="<?= esc($p['nama_produk']) ?>" style="font-size: 0.84rem;">
                                                <?= esc($p['nama_produk']) ?>
                                            </h6>
                                        </div>
                                        <!-- Harga -->
                                        <div class="mt-2">
                                            <span class="harga-text">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5 text-muted">
                            <i class="fas fa-box-open fa-3x mb-2 text-gold opacity-50"></i>
                            <p class="text-light">Belum ada produk yang tersedia.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ================= RIGHT COLUMN: CART & PAYMENT SUMMARY ================= -->
            <div class="col-lg-5 col-xl-4">
                <div class="card border-0 shadow border-gold-top h-100 bg-card">
                    <div class="card-header bg-dark d-flex justify-content-between align-items-center py-3 border-secondary">
                        <h5 class="mb-0 text-gold font-weight-bold"><i class="fas fa-shopping-cart me-2"></i> Keranjang Kasir</h5>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="btn-reset" onclick="resetCartTotal()" title="Bersihkan Keranjang">
                            <i class="fas fa-trash-alt me-1"></i> Reset
                        </button>
                    </div>

                    <!-- List Keranjang Belanja -->
                    <div class="card-body p-2 overflow-auto" id="cart-items-list" style="max-height: 380px; min-height: 280px;">
                        <div class="text-center py-5" id="cart-empty-state">
                            <i class="fas fa-shopping-basket fa-3x mb-2 text-gold opacity-50"></i>
                            <p class="text-muted mb-0">Keranjang masih kosong</p>
                            <small class="text-muted">Klik produk di kiri untuk menambahkan</small>
                        </div>
                    </div>

                    <!-- Summary & Tombol Eksekusi -->
                    <div class="card-footer bg-dark border-top border-secondary p-3">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="small text-gold mb-1">Status Pembayaran</label>
                                <select name="status_bayar" id="status_bayar" class="form-select form-select-sm bg-black text-light border-secondary" onchange="toggleDpField()">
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

                        <!-- Nominal DP jika Belum Lunas -->
                        <div class="mb-3" id="input-dp" style="display: none;">
                            <label for="jumlah_dp" class="small text-warning mb-1">Nominal DP / Bayar Awal (Rp)</label>
                            <input type="number" name="jumlah_dp" id="jumlah_dp" class="form-control bg-black border-warning text-warning fw-bold" placeholder="Masukkan Nominal DP" oninput="cekValidasiForm()">
                        </div>

                        <!-- Total Display Highlight -->
                        <div class="p-3 mb-3 bg-black border border-warning rounded d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-gold text-uppercase font-weight-bold d-block">Total Bayar</small>
                                <h2 class="text-gold font-weight-bold mb-0" id="total-belanja-display">Rp 0</h2>
                            </div>
                            <i class="fas fa-receipt fa-2x text-gold opacity-50"></i>
                        </div>

                        <!-- Action Button -->
                        <button type="submit" class="btn btn-gold w-100 btn-lg font-weight-bold py-3 shadow" id="btn-bayar" disabled>
                            <i class="fas fa-cash-register me-2"></i> SIMPAN & PROSES TRANSAKSI
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Tambah Pelanggan Baru -->
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-gold-top border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="form-add-pelanggan" onsubmit="simpanPelangganNative(event)">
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
                        <label for="alamat" class="form-label text-gold small">Alamat</label>
                        <textarea class="form-control bg-black border-secondary text-light" id="alamat" name="alamat" rows="2" placeholder="Alamat pelanggan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold fw-bold" id="btn-simpan-pelanggan">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= LOGIKA JAVASCRIPT POS (DILAMPIRKAN DIRECTLY) ================= -->
<script>
// State global keranjang POS
window.cart = [];

function numberFormat(num) {
    return new Intl.NumberFormat('id-ID').format(num || 0);
}

window.pilihProdukCard = function(el) {
    var card = el.classList.contains('produk-item') ? el : el.closest('.produk-item');
    if (!card) return;

    var id = String(card.getAttribute('data-id'));
    var kode = card.getAttribute('data-kode') || '';
    var nama = card.getAttribute('data-nama') || '';
    var harga = parseFloat(card.getAttribute('data-harga')) || 0;
    var stok = parseInt(card.getAttribute('data-stok')) || 0;

    if (!id || id === 'null' || id === 'undefined') return;

    var itemAda = window.cart.find(function(i) { return String(i.id) === id; });

    if (itemAda) {
        if (itemAda.qty < stok) {
            itemAda.qty++;
        } else {
            alert('Stok produk ' + nama + ' tersisa ' + stok + ' pcs!');
            return;
        }
    } else {
        if (stok > 0) {
            window.cart.push({
                id: id,
                kode: kode,
                nama: nama,
                harga: harga,
                stok: stok,
                qty: 1
            });
        } else {
            alert('Stok produk ' + nama + ' telah habis!');
            return;
        }
    }
    renderCart();
};

function renderCart() {
    var cartList = document.getElementById('cart-items-list');
    if (!cartList) return;

    if (!window.cart || window.cart.length === 0) {
        cartList.innerHTML = '<div class="text-center py-5" id="cart-empty-state">' +
            '<i class="fas fa-shopping-basket fa-3x mb-2 text-gold opacity-50"></i>' +
            '<p class="text-muted mb-0">Keranjang masih kosong</p>' +
            '<small class="text-muted">Klik produk di kiri untuk menambahkan</small>' +
            '</div>';
    } else {
        var html = '';
        window.cart.forEach(function(item) {
            var subtotal = item.harga * item.qty;
            html += '<div class="p-2 mb-2 border border-secondary rounded bg-dark cart-item-card">' +
                '<div class="d-flex justify-content-between align-items-start mb-2">' +
                '<div class="flex-grow-1">' +
                '<h6 class="mb-1 fw-bold text-light" style="font-size: 0.88rem;">' +
                '<i class="fas fa-box me-1 text-gold"></i>' + item.nama + '</h6>' +
                '<small class="text-muted d-block mb-1">@ Rp ' + numberFormat(item.harga) + '</small>' +
                '<small class="fw-bold text-gold">Subtotal: Rp ' + numberFormat(subtotal) + '</small>' +
                '</div>' +
                '<button type="button" class="btn btn-link text-danger p-0 border-0 ms-2" onclick="hapusCartItem(\'' + item.id + '\')" title="Hapus">' +
                '<i class="fas fa-trash-alt"></i></button>' +
                '</div>' +
                '<div class="d-flex align-items-center justify-content-between pt-1 border-top border-secondary">' +
                '<label class="mb-0 text-muted small">Kuantitas:</label>' +
                '<div class="input-group input-group-sm" style="width: 110px;">' +
                '<button class="btn btn-outline-warning btn-sm" type="button" onclick="ubahQtyCart(\'' + item.id + '\', -1)">-</button>' +
                '<input type="text" class="form-control form-control-sm text-center bg-black text-gold fw-bold border-secondary px-1" value="' + item.qty + '" readonly>' +
                '<button class="btn btn-outline-warning btn-sm" type="button" onclick="ubahQtyCart(\'' + item.id + '\', 1)">+</button>' +
                '</div>' +
                '</div>' +
                '</div>';
        });
        cartList.innerHTML = html;
    }

    hitungTotalCart();
}

window.ubahQtyCart = function(id, delta) {
    var item = window.cart.find(function(i) { return String(i.id) === String(id); });
    if (!item) return;

    var card = document.querySelector('.produk-item[data-id="' + id + '"]');
    var stokAsli = card ? parseInt(card.getAttribute('data-stok')) : item.stok;

    if (delta > 0) {
        if (item.qty < stokAsli) {
            item.qty++;
            renderCart();
        } else {
            alert('Stok tersisa hanya: ' + stokAsli);
        }
    } else {
        if (item.qty > 1) {
            item.qty--;
            renderCart();
        } else {
            hapusCartItem(id);
        }
    }
};

window.hapusCartItem = function(id) {
    window.cart = window.cart.filter(function(i) { return String(i.id) !== String(id); });
    renderCart();
};

function hitungTotalCart() {
    var total = 0;
    window.cart.forEach(function(item) {
        item.subtotal = item.harga * item.qty;
        total += item.subtotal;
    });

    var totalDisplay = document.getElementById('total-belanja-display');
    var totalHidden = document.getElementById('total_belanja_hidden');
    var cartHidden = document.getElementById('cart_items_hidden');

    if (totalDisplay) totalDisplay.innerText = 'Rp ' + numberFormat(total);
    if (totalHidden) totalHidden.value = total;
    if (cartHidden) cartHidden.value = JSON.stringify(window.cart);

    cekValidasiForm();
}

window.cekValidasiForm = function() {
    var isValid = true;

    if (!window.cart || window.cart.length === 0) {
        isValid = false;
    }

    var tgl = document.getElementById('tanggal');
    if (!tgl || !tgl.value) {
        isValid = false;
    }

    var pelanggan = document.getElementById('cari-pelanggan');
    if (!pelanggan || !pelanggan.value) {
        isValid = false;
    }

    var statusBayar = document.getElementById('status_bayar');
    if (statusBayar && statusBayar.value === 'belum_lunas') {
        var dp = document.getElementById('jumlah_dp');
        var dpVal = dp ? parseFloat(dp.value) : 0;
        if (isNaN(dpVal) || dpVal <= 0) {
            isValid = false;
        }
    }

    var btnBayar = document.getElementById('btn-bayar');
    if (btnBayar) {
        btnBayar.disabled = !isValid;
    }
};

window.resetCartTotal = function() {
    if (confirm('Anda yakin ingin mereset isi keranjang?')) {
        window.cart = [];
        renderCart();
    }
};

window.toggleDpField = function() {
    var status = document.getElementById('status_bayar').value;
    var dpDiv = document.getElementById('input-dp');
    if (status === 'belum_lunas') {
        dpDiv.style.display = 'block';
    } else {
        dpDiv.style.display = 'none';
        document.getElementById('jumlah_dp').value = '';
    }
    cekValidasiForm();
};

window.filterKategoriPills = function(el, catId) {
    var btns = document.querySelectorAll('.filter-btn');
    btns.forEach(function(b) {
        b.classList.remove('btn-gold', 'active');
        b.classList.add('btn-outline-gold');
    });
    if (el) {
        el.classList.remove('btn-outline-gold');
        el.classList.add('btn-gold', 'active');
    }

    var selected = String(catId);
    var items = document.querySelectorAll('.product-item');

    items.forEach(function(item) {
        var cat = String(item.getAttribute('data-category'));
        if (selected === 'all' || cat === selected) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
};

window.filterQuickCatalog = function(keyword) {
    var kw = (keyword || '').toLowerCase().trim();
    var items = document.querySelectorAll('.product-item');

    items.forEach(function(item) {
        var name = (item.getAttribute('data-name') || '').toLowerCase();
        var code = (item.getAttribute('data-code') || '').toLowerCase();

        if (kw === '' || name.indexOf(kw) !== -1 || code.indexOf(kw) !== -1) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
};

window.simpanPelangganNative = function(e) {
    if (e) e.preventDefault();

    var formAdd = document.getElementById('form-add-pelanggan');
    var modalErrors = document.getElementById('modal-errors');
    var selectPelanggan = document.getElementById('cari-pelanggan');

    if (modalErrors) {
        modalErrors.style.display = 'none';
        modalErrors.innerHTML = '';
    }

    var formData = new FormData(formAdd);
    var formTransaksi = document.getElementById('form-transaksi');
    var url = formTransaksi ? formTransaksi.getAttribute('data-url-add-pelanggan') : '/karyawan/add_pelanggan';

    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(function(res) {
        return res.json().then(function(data) {
            return { status: res.status, body: data };
        });
    })
    .then(function(result) {
        if (result.status === 200 && result.body.status === 'success') {
            var modalElem = document.getElementById('modalTambahPelanggan');
            if (window.bootstrap && bootstrap.Modal) {
                var modalInst = bootstrap.Modal.getInstance(modalElem) || new bootstrap.Modal(modalElem);
                modalInst.hide();
            } else if (window.jQuery) {
                jQuery('#modalTambahPelanggan').modal('hide');
            }
            
            var backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(function(b) { b.remove(); });

            alert(result.body.message || 'Pelanggan berhasil ditambahkan!');

            if (selectPelanggan) {
                var opt = document.createElement('option');
                opt.value = result.body.data.id;
                opt.text = result.body.data.text;
                opt.selected = true;
                selectPelanggan.appendChild(opt);
            }

            formAdd.reset();
            cekValidasiForm();
        } else if (result.body && result.body.errors) {
            var errList = '<ul class="mb-0 text-start">';
            for (var k in result.body.errors) {
                errList += '<li>' + result.body.errors[k] + '</li>';
            }
            errList += '</ul>';
            if (modalErrors) {
                modalErrors.innerHTML = errList;
                modalErrors.style.display = 'block';
            }
        } else {
            alert('Gagal menyimpan pelanggan. Silakan periksa inputan Anda.');
        }
    })
    .catch(function(err) {
        console.error(err);
        alert('Terjadi kesalahan sistem saat menyimpan pelanggan.');
    });
};

document.addEventListener('DOMContentLoaded', function() {
    cekValidasiForm();
});
</script>

<?= $this->endSection(); ?>