<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid py-2">
    <!-- Top Header & Filter Controls -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="font-weight-bold text-gold mb-1">
                <i class="fas fa-history me-2"></i> Riwayat Transaksi Penjualan
            </h3>
            <p class="text-muted small mb-0">Pantau seluruh riwayat transaksi kasir, rekap omset harian, dan cetak ulang struk belanja.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <button class="btn btn-outline-success btn-sm px-3" onclick="exportExcel()">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </button>
            <a href="<?= base_url('penjualan'); ?>" class="btn btn-gold btn-sm px-3 font-weight-bold">
                <i class="fas fa-plus me-1"></i> Transaksi Baru
            </a>
        </div>
    </div>

    <!-- Sales Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Omset -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Total Omset Periode Ini</span>
                        <div class="rounded-circle bg-gold bg-opacity-10 p-2 text-gold">
                            <i class="fas fa-coins fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-gold font-weight-bold mb-1" id="sumTotalOmset">Rp 4.250.000</h3>
                    <small class="text-muted"><i class="fas fa-receipt me-1"></i>32 Transaksi Selesai</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-gold" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Transaksi Tunai -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Pembayaran Tunai (Cash)</span>
                        <div class="rounded-circle bg-success bg-opacity-10 p-2 text-success">
                            <i class="fas fa-money-bill-wave fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-light font-weight-bold mb-1">Rp 2.150.000</h3>
                    <small class="text-muted">18 Transaksi Cash</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-success" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Transaksi Digital (QRIS/Transfer) -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Digital (QRIS / Transfer)</span>
                        <div class="rounded-circle bg-info bg-opacity-10 p-2 text-info">
                            <i class="fas fa-qrcode fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-light font-weight-bold mb-1">Rp 2.100.000</h3>
                    <small class="text-muted">14 Transaksi Digital</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-info" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Estimasi Laba Bersih -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Estimasi Laba Kotor</span>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 text-warning">
                            <i class="fas fa-chart-line fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-warning font-weight-bold mb-1">Rp 1.120.000</h3>
                    <small class="text-success fw-semibold"><i class="fas fa-arrow-up me-1"></i>Margin Rata-rata 26.3%</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-warning" style="height: 3px;"></div>
            </div>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card border-0 bg-dark shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="" method="get" class="row g-3 align-items-end" id="filterForm">
                <div class="col-12 col-md-3">
                    <label class="form-label text-muted small mb-1">Mulai Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control bg-black border-secondary text-light" value="<?= date('Y-m-d'); ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label text-muted small mb-1">Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" class="form-control bg-black border-secondary text-light" value="<?= date('Y-m-d'); ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label text-muted small mb-1">Metode Pembayaran</label>
                    <select name="metode_bayar" id="filterMetode" class="form-select bg-black border-secondary text-light">
                        <option value="all">Semua Metode</option>
                        <option value="cash">Tunai (Cash)</option>
                        <option value="qris">QRIS Digital</option>
                        <option value="transfer">Bank Transfer</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="button" class="btn btn-gold w-100 font-weight-bold" onclick="applyFilter()">
                        <i class="fas fa-filter me-1"></i> Filter Data
                    </button>
                    <button type="reset" class="btn btn-outline-secondary text-light" title="Reset Filter">
                        <i class="fas fa-undo"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transaction History Table -->
    <div class="card border-0 bg-dark shadow-sm">
        <div class="card-header bg-transparent border-secondary p-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 text-gold font-weight-bold">
                <i class="fas fa-list-alt me-2"></i> Daftar Struk Penjualan
            </h5>
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-secondary border-secondary text-muted"><i class="fas fa-search"></i></span>
                <input type="text" id="searchTableInput" class="form-control bg-dark border-secondary text-light" placeholder="Cari No. Faktur / Kasir...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle" id="historyTable">
                <thead class="bg-black text-gold border-secondary">
                    <tr class="small text-uppercase">
                        <th>No. Faktur</th>
                        <th>Tanggal & Waktu</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th class="text-center">Metode</th>
                        <th class="text-end">Total Belanja</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Row 1 -->
                    <tr data-faktur="INV/20260730/001" data-metode="cash">
                        <td><code class="text-gold font-weight-bold">INV/20260730/001</code></td>
                        <td>30 Jul 2026 <small class="text-muted d-block">10:45:12 WIB</small></td>
                        <td>Pelanggan Umum</td>
                        <td><span class="badge bg-secondary text-light">Budi Kasir</span></td>
                        <td class="text-center">
                            <span class="badge bg-success bg-opacity-25 text-success border border-success px-2 py-1">
                                <i class="fas fa-money-bill-wave me-1"></i> Cash
                            </span>
                        </td>
                        <td class="text-end font-weight-bold text-gold">Rp 290.000</td>
                        <td class="text-center">
                            <span class="badge bg-success text-dark font-weight-bold">Lunas</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-info text-info" title="Lihat Detail" onclick="showDetailModal('INV/20260730/001')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-gold text-dark" title="Cetak Struk Thermal" onclick="printReceipt('INV/20260730/001')">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr data-faktur="INV/20260730/002" data-metode="qris">
                        <td><code class="text-gold font-weight-bold">INV/20260730/002</code></td>
                        <td>30 Jul 2026 <small class="text-muted d-block">11:15:40 WIB</small></td>
                        <td><span class="text-warning"><i class="fas fa-crown me-1"></i>Andi (VIP Member)</span></td>
                        <td><span class="badge bg-secondary text-light">Budi Kasir</span></td>
                        <td class="text-center">
                            <span class="badge bg-info bg-opacity-25 text-info border border-info px-2 py-1">
                                <i class="fas fa-qrcode me-1"></i> QRIS
                            </span>
                        </td>
                        <td class="text-end font-weight-bold text-gold">Rp 430.000</td>
                        <td class="text-center">
                            <span class="badge bg-success text-dark font-weight-bold">Lunas</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-info text-info" title="Lihat Detail" onclick="showDetailModal('INV/20260730/002')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-gold text-dark" title="Cetak Struk Thermal" onclick="printReceipt('INV/20260730/002')">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr data-faktur="INV/20260730/003" data-metode="transfer">
                        <td><code class="text-gold font-weight-bold">INV/20260730/003</code></td>
                        <td>30 Jul 2026 <small class="text-muted d-block">11:30:05 WIB</small></td>
                        <td>Pelanggan Umum</td>
                        <td><span class="badge bg-secondary text-light">Siti Kasir</span></td>
                        <td class="text-center">
                            <span class="badge bg-primary bg-opacity-25 text-primary border border-primary px-2 py-1">
                                <i class="fas fa-university me-1"></i> Transfer
                            </span>
                        </td>
                        <td class="text-end font-weight-bold text-gold">Rp 140.000</td>
                        <td class="text-center">
                            <span class="badge bg-success text-dark font-weight-bold">Lunas</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-info text-info" title="Lihat Detail" onclick="showDetailModal('INV/20260730/003')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-gold text-dark" title="Cetak Struk Thermal" onclick="printReceipt('INV/20260730/003')">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-transparent border-secondary p-3 d-flex justify-content-between align-items-center">
            <small class="text-muted">Menampilkan 3 transaksi terbaru hari ini</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link bg-dark text-muted border-secondary" href="#">Prev</a></li>
                    <li class="page-item active"><a class="page-link bg-gold text-dark border-warning" href="#">1</a></li>
                    <li class="page-item"><a class="page-link bg-dark text-light border-secondary" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- ================= MODAL DETAIL TRANSAKSI ================= -->
<div class="modal fade" id="modalDetailTransaksi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-gold-top border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold font-weight-bold">
                    <i class="fas fa-file-invoice me-2"></i> Rincian Struk: <span id="modalFakturNo">INV/20260730/001</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Meta Info Header -->
                <div class="row g-3 mb-4 p-3 bg-black rounded border border-secondary">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Tanggal Transaksi</small>
                        <strong class="text-light" id="modalTanggal">30 Jul 2026, 10:45 WIB</strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Kasir Bertugas</small>
                        <strong class="text-light" id="modalKasir">Budi Kasir</strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Metode Pembayaran</small>
                        <strong class="text-gold" id="modalMetode">Tunai (Cash)</strong>
                    </div>
                </div>

                <!-- Items Breakdown Table -->
                <h6 class="text-gold font-weight-bold mb-2"><i class="fas fa-boxes me-2"></i> Item Produk Vape Dibeli</h6>
                <div class="table-responsive mb-3">
                    <table class="table table-dark table-bordered border-secondary mb-0">
                        <thead class="bg-black text-gold">
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="modalItemRows">
                            <tr>
                                <td>
                                    <strong class="text-light">Oat Drips V1 60ml 3mg</strong>
                                    <small class="d-block text-muted">Liquid Freebase</small>
                                </td>
                                <td class="text-end">Rp 140.000</td>
                                <td class="text-center">1</td>
                                <td class="text-end text-gold font-weight-bold">Rp 140.000</td>
                            </tr>
                            <tr>
                                <td>
                                    <strong class="text-light">OCC Cartridge 0.6 Ohm</strong>
                                    <small class="d-block text-muted">Coil & Cartridge</small>
                                </td>
                                <td class="text-end">Rp 40.000</td>
                                <td class="text-center">2</td>
                                <td class="text-end text-gold font-weight-bold">Rp 80.000</td>
                            </tr>
                            <tr>
                                <td>
                                    <strong class="text-light">Holy Fiber Cotton</strong>
                                    <small class="d-block text-muted">Aksesoris Kapas</small>
                                </td>
                                <td class="text-end">Rp 45.000</td>
                                <td class="text-center">1</td>
                                <td class="text-end text-gold font-weight-bold">Rp 45.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Payment Calculation Summary -->
                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <ul class="list-group list-group-flush bg-transparent">
                            <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between">
                                <span>Subtotal Belanja</span>
                                <span>Rp 265.000</span>
                            </li>
                            <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between">
                                <span>PPN / Tax (0%)</span>
                                <span>Rp 0</span>
                            </li>
                            <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between font-weight-bold text-gold fs-5">
                                <span>Total Bayar</span>
                                <span>Rp 265.000</span>
                            </li>
                            <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between">
                                <span class="text-muted">Uang Diterima</span>
                                <span class="text-light">Rp 300.000</span>
                            </li>
                            <li class="list-group-item bg-transparent text-light border-0 d-flex justify-content-between font-weight-bold text-success">
                                <span>Kembalian</span>
                                <span>Rp 35.000</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-secondary text-light" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-gold font-weight-bold px-4" onclick="printReceipt('INV/20260730/001')">
                    <i class="fas fa-print me-2"></i> Cetak Struk POS
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================= THERMAL RECEIPT PRINT AREA (HIDDEN FROM SCREEN, VISIBLE ON PRINT) ================= -->
<div id="thermalReceiptPrint" class="d-none">
    <style type="text/css" media="print">
        @page {
            size: 58mm auto; /* Atau 80mm disesuaikan printer */
            margin: 0;
        }
        body {
            background: #fff !important;
            color: #000 !important;
            font-family: 'Courier New', Courier, monospace;
            font-size: 10pt;
            width: 58mm;
            padding: 2mm;
            margin: 0;
        }
        .receipt-header, .receipt-footer {
            text-align: center;
        }
        .receipt-title {
            font-size: 12pt;
            font-weight: bold;
        }
        .receipt-divider {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }
        .receipt-table {
            width: 100%;
            border-collapse: collapse;
        }
        .receipt-table td {
            font-size: 9pt;
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>

    <div class="receipt-header">
        <div class="receipt-title">AM2 VAPESTORE</div>
        <small>Jl. Vape Enthusiast No. 88, City</small><br>
        <small>Telp/WA: 0812-3456-7890</small>
        <div class="receipt-divider"></div>
    </div>

    <div style="font-size: 8pt; margin-bottom: 4px;">
        <div>No: <span id="printFaktur">INV/20260730/001</span></div>
        <div>Tgl: <span id="printTgl">30/07/2026 10:45</span></div>
        <div>Kasir: <span id="printKasir">Budi Kasir</span></div>
    </div>

    <div class="receipt-divider"></div>

    <table class="receipt-table">
        <tbody id="printItems">
            <tr>
                <td colspan="2">Oat Drips V1 60ml 3mg</td>
            </tr>
            <tr>
                <td>1 x 140,000</td>
                <td class="text-right">140,000</td>
            </tr>
            <tr>
                <td colspan="2">OCC Cartridge 0.6 Ohm</td>
            </tr>
            <tr>
                <td>2 x 40,000</td>
                <td class="text-right">80,000</td>
            </tr>
            <tr>
                <td colspan="2">Holy Fiber Cotton</td>
            </tr>
            <tr>
                <td>1 x 45,000</td>
                <td class="text-right">45,000</td>
            </tr>
        </tbody>
    </table>

    <div class="receipt-divider"></div>

    <table class="receipt-table">
        <tr>
            <td>TOTAL:</td>
            <td class="text-right" style="font-weight: bold;">Rp 265,000</td>
        </tr>
        <tr>
            <td>BAYAR (Cash):</td>
            <td class="text-right">Rp 300,000</td>
        </tr>
        <tr>
            <td>KEMBALI:</td>
            <td class="text-right">Rp 35,000</td>
        </tr>
    </table>

    <div class="receipt-divider"></div>

    <div class="receipt-footer" style="font-size: 8pt; margin-top: 6px;">
        <p>-- TERIMA KASIH --<br>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.<br>Vape Responsibly!</p>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    function showDetailModal(fakturNo) {
        document.getElementById('modalFakturNo').innerText = fakturNo;
        var modal = new bootstrap.Modal(document.getElementById('modalDetailTransaksi'));
        modal.show();
    }

    function printReceipt(fakturNo) {
        // Panggil perintah print browser yang disesuaikan CSS @media print
        window.print();
    }

    function applyFilter() {
        const metode = document.getElementById('filterMetode').value;
        const rows = document.querySelectorAll('#historyTable tbody tr');

        rows.forEach(row => {
            const rowMetode = row.getAttribute('data-metode');
            if (metode === 'all' || rowMetode === metode) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    document.getElementById('searchTableInput').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#historyTable tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });

    function exportExcel() {
        alert('Fitur Export Excel laporan transaksi siap diunduh.');
    }
</script>
<?= $this->endSection(); ?>