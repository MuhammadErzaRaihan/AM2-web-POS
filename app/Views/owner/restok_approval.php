<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid py-2">
    <!-- Top Header & Page Title -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="font-weight-bold text-gold mb-1">
                <i class="fas fa-clipboard-check me-2"></i> Approval Restok & Control Anggaran Belanja
            </h3>
            <p class="text-muted small mb-0">Verifikasi dan setujui pengajuan restok dari staff gudang sebelum transaksi pembelian ke supplier diproses.</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <button class="btn btn-outline-info btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalPengajuanBaru">
                <i class="fas fa-plus-circle me-1"></i> Buat Pengajuan Restok
            </button>
            <a href="<?= base_url('keuangan/laporan'); ?>" class="btn btn-gold btn-sm px-3 font-weight-bold">
                <i class="fas fa-wallet me-1"></i> Cek Kasir & Laba Rugi
            </a>
        </div>
    </div>

    <!-- Capital Budget Limit & Impact Alert Indicator -->
    <div class="alert border-warning bg-black p-3 mb-4 rounded shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-3" id="budgetImpactAlert">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-warning bg-opacity-25 p-3 text-warning border border-warning" id="budgetIcon">
                <i class="fas fa-shield-alt fa-2x"></i>
            </div>
            <div>
                <h5 class="text-warning font-weight-bold mb-1" id="budgetTitle">
                    SIMULASI BATAS ANGGARAN RESTOK
                </h5>
                <p class="text-muted small mb-0" id="budgetDesc">
                    Sisa Anggaran Belanja Kas Bulan Ini: <strong class="text-gold">Rp 12.500.000</strong>. Total Pengajuan Restok Menunggu Approval: <strong class="text-warning">Rp 9.800.000</strong>.
                </p>
            </div>
        </div>
        <div class="text-end ms-auto">
            <span class="text-muted small d-block">Sisa Kas Jika Semua Disetujui:</span>
            <h3 class="text-success font-weight-bold mb-0" id="projectedCashflow">+ Rp 2.700.000</h3>
        </div>
    </div>

    <!-- Restock Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- 1. Menunggu Approval -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Pending Approval</span>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 text-warning">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-warning font-weight-bold mb-1">3 Faktur PO</h3>
                    <small class="text-muted">Nominal: Rp 9.800.000</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-warning" style="height: 3px;"></div>
            </div>
        </div>

        <!-- 2. Disetujui Bulan Ini -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Restok Disetujui</span>
                        <div class="rounded-circle bg-success bg-opacity-10 p-2 text-success">
                            <i class="fas fa-check-circle fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-success font-weight-bold mb-1">8 PO Selesai</h3>
                    <small class="text-muted">Total: Rp 22.000.000</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-success" style="height: 3px;"></div>
            </div>
        </div>

        <!-- 3. Ditolak / Dibatalkan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Ditolak (Overbudget)</span>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-2 text-danger">
                            <i class="fas fa-times-circle fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-light font-weight-bold mb-1">2 Pengajuan</h3>
                    <small class="text-muted">Dicegah dari defisit modal</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-danger" style="height: 3px;"></div>
            </div>
        </div>

        <!-- 4. Supplier Aktif -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Mitra Supplier</span>
                        <div class="rounded-circle bg-info bg-opacity-10 p-2 text-info">
                            <i class="fas fa-truck-loading fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-light font-weight-bold mb-1">6 Supplier</h3>
                    <small class="text-muted">Vape Wholesale & Distributors</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-info" style="height: 3px;"></div>
            </div>
        </div>
    </div>

    <!-- Restock Requests Table -->
    <div class="card border-0 bg-dark shadow-sm">
        <div class="card-header bg-transparent border-secondary p-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 text-gold font-weight-bold">
                <i class="fas fa-list-check me-2"></i> Daftar Pengajuan Purchase Order (PO) Gudang
            </h5>
            <div class="input-group input-group-sm" style="max-width: 250px;">
                <span class="input-group-text bg-secondary border-secondary text-muted"><i class="fas fa-search"></i></span>
                <input type="text" id="searchPoInput" class="form-control bg-dark border-secondary text-light" placeholder="Cari Kode PO / Supplier...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0" id="poTable">
                <thead class="bg-black text-gold border-secondary">
                    <tr class="small text-uppercase">
                        <th>No. Pengajuan PO</th>
                        <th>Tanggal</th>
                        <th>Pemohon (Gudang)</th>
                        <th>Supplier / Distributor</th>
                        <th>Metode Bayar</th>
                        <th class="text-end">Total Nominal</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 180px;">Aksi Kontrol Owner</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Request 1 -->
                    <tr>
                        <td><code class="text-gold font-weight-bold">PO/REQ/202607/005</code></td>
                        <td>30 Jul 2026</td>
                        <td><span class="badge bg-secondary text-light">Rian Gudang</span></td>
                        <td><strong>CV Vape Wholesale Indo</strong></td>
                        <td><span class="badge bg-outline-info text-info border border-info">Cash Tunai</span></td>
                        <td class="text-end font-weight-bold text-gold">Rp 5.200.000</td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark font-weight-bold"><i class="fas fa-hourglass-half me-1"></i> Menunggu Owner</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-info text-info" title="Detail Item" onclick="showPODetail('PO/REQ/202607/005', 'CV Vape Wholesale Indo', 'Rp 5.200.000')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-success text-dark font-weight-bold" title="Setujui Restok" onclick="approvePO('PO/REQ/202607/005', 5200000)">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-outline-danger" title="Tolak PO" onclick="rejectPO('PO/REQ/202607/005')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Request 2 -->
                    <tr>
                        <td><code class="text-gold font-weight-bold">PO/REQ/202607/006</code></td>
                        <td>30 Jul 2026</td>
                        <td><span class="badge bg-secondary text-light">Rian Gudang</span></td>
                        <td><strong>Distributor Juice Nation</strong></td>
                        <td><span class="badge bg-outline-info text-info border border-info">Cash Tunai</span></td>
                        <td class="text-end font-weight-bold text-gold">Rp 4.600.000</td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark font-weight-bold"><i class="fas fa-hourglass-half me-1"></i> Menunggu Owner</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-info text-info" title="Detail Item" onclick="showPODetail('PO/REQ/202607/006', 'Distributor Juice Nation', 'Rp 4.600.000')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-success text-dark font-weight-bold" title="Setujui Restok" onclick="approvePO('PO/REQ/202607/006', 4600000)">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-outline-danger" title="Tolak PO" onclick="rejectPO('PO/REQ/202607/006')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Request 3 (Tempo / Hutang) -->
                    <tr>
                        <td><code class="text-gold font-weight-bold">PO/REQ/202607/002</code></td>
                        <td>28 Jul 2026</td>
                        <td><span class="badge bg-secondary text-light">Rian Gudang</span></td>
                        <td><strong>Vaporesso Official Indo</strong></td>
                        <td><span class="badge bg-primary text-light">Tempo (30 Hari)</span></td>
                        <td class="text-end font-weight-bold text-gold">Rp 8.500.000</td>
                        <td class="text-center">
                            <span class="badge bg-success text-dark font-weight-bold"><i class="fas fa-check me-1"></i> Disetujui</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-secondary text-light disabled" disabled>
                                Selesai
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL DETAIL ITEM PO ================= -->
<div class="modal fade" id="modalDetailPO" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-gold-top border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold font-weight-bold">
                    <i class="fas fa-boxes me-2"></i> Detail Pengajuan Restok: <span id="poFakturTitle">PO/REQ/202607/005</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3 p-3 bg-black rounded border border-secondary">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Supplier Target</small>
                        <strong class="text-light" id="poSupplier">CV Vape Wholesale Indo</strong>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small class="text-muted d-block">Estimasi Biaya Restok</small>
                        <strong class="text-gold fs-5" id="poTotalNominal">Rp 5.200.000</strong>
                    </div>
                </div>

                <h6 class="text-gold font-weight-bold mb-2"><i class="fas fa-list me-1"></i> Daftar Barang Yang Diajukan</h6>
                <div class="table-responsive">
                    <table class="table table-dark table-bordered border-secondary mb-0">
                        <thead class="bg-black text-gold">
                            <tr>
                                <th>Produk Vape</th>
                                <th class="text-center">Qty Restok</th>
                                <th class="text-end">Harga Modal Satuan</th>
                                <th class="text-end">Subtotal Belanja</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong class="text-light">Oat Drips V1 60ml 3mg</strong>
                                    <small class="d-block text-muted">Stok Toko Saat Ini: 2 pcs (Menipis)</small>
                                </td>
                                <td class="text-center font-weight-bold text-gold">30 pcs</td>
                                <td class="text-end">Rp 105.000</td>
                                <td class="text-end text-gold font-weight-bold">Rp 3.150.000</td>
                            </tr>
                            <tr>
                                <td>
                                    <strong class="text-light">Fruity Salt Mango 30ml 30mg</strong>
                                    <small class="d-block text-muted">Stok Toko Saat Ini: 4 pcs (Menipis)</small>
                                </td>
                                <td class="text-center font-weight-bold text-gold">20 pcs</td>
                                <td class="text-end">Rp 80.000</td>
                                <td class="text-end text-gold font-weight-bold">Rp 1.600.000</td>
                            </tr>
                            <tr>
                                <td>
                                    <strong class="text-light">OCC Cartridge 0.6 Ohm</strong>
                                    <small class="d-block text-muted">Stok Toko Saat Ini: 1 pcs (Habis)</small>
                                </td>
                                <td class="text-center font-weight-bold text-gold">15 pcs</td>
                                <td class="text-end">Rp 30.000</td>
                                <td class="text-end text-gold font-weight-bold">Rp 450.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-secondary text-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL BUAT PENGAJUAN RESTOK (GUDANG/STAFF) ================= -->
<div class="modal fade" id="modalPengajuanBaru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-gold-top border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold font-weight-bold"><i class="fas fa-cart-plus me-2"></i> Buat Pengajuan Restok Barang Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('owner/simpan_po'); ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Pilih Supplier / Distributor</label>
                            <select name="supplier_id" class="form-select bg-black border-secondary text-light" required>
                                <option value="">-- Pilih Supplier --</option>
                                <option value="1">CV Vape Wholesale Indo</option>
                                <option value="2">Distributor Juice Nation</option>
                                <option value="3">Vaporesso Official Indo</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Skema Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select bg-black border-secondary text-light" required>
                                <option value="cash">Tunai (Langsung Memotong Kas)</option>
                                <option value="tempo">Tempo / Hutang Dagang (30 Hari)</option>
                            </select>
                        </div>
                    </div>

                    <label class="form-label text-muted small">Item Produk Vape yang Ingin Direstok</label>
                    <div class="p-3 bg-black rounded border border-secondary mb-3">
                        <div class="row g-2 align-items-center mb-2">
                            <div class="col-md-6">
                                <select class="form-select form-select-sm bg-dark border-secondary text-light">
                                    <option value="">Oat Drips V1 60ml (Rp 105.000)</option>
                                    <option value="">XROS 3 Pod Kit (Rp 260.000)</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" class="form-control form-control-sm bg-dark border-secondary text-light" placeholder="Qty pcs" value="10">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm bg-dark border-secondary text-gold fw-bold" readonly value="Rp 1.050.000">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary text-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold font-weight-bold px-4">Kirim Pengajuan ke Owner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    function showPODetail(faktur, supplier, total) {
        document.getElementById('poFakturTitle').innerText = faktur;
        document.getElementById('poSupplier').innerText = supplier;
        document.getElementById('poTotalNominal').innerText = total;

        var modal = new bootstrap.Modal(document.getElementById('modalDetailPO'));
        modal.show();
    }

    function approvePO(faktur, nominal) {
        if (confirm('Konfirmasi Approve Restok ' + faktur + '?\nPengeluaran kas sebesar Rp ' + nominal.toLocaleString('id-ID') + ' akan dicatat dan stok otomatis bertambah.')) {
            alert('Restok ' + faktur + ' berhasil disetujui! Stok barang telah diperbarui.');
            location.reload();
        }
    }

    function rejectPO(faktur) {
        let alasan = prompt('Masukkan alasan penolakan (Misal: Melampaui Anggaran Bulan Ini):');
        if (alasan) {
            alert('Pengajuan restok ' + faktur + ' telah ditolak.');
            location.reload();
        }
    }
</script>
<?= $this->endSection(); ?>