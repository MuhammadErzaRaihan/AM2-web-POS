<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid py-2">
    <!-- Top Header & Month Filter Controls -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="font-weight-bold text-gold mb-1">
                <i class="fas fa-calculator me-2"></i> Rekap Laba Rugi & Proteksi Modal Belanja
            </h3>
            <p class="text-light opacity-75 small mb-0">Kalkulasi modal restok, HPP barang terjual, biaya operasional, dan arus kas bersih bulanan AM2 Vapestore.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <button class="btn btn-outline-info btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahOpex">
                <i class="fas fa-plus-circle me-1"></i> Input Biaya Operasional
            </button>
            <button class="btn btn-outline-success btn-sm px-3" onclick="exportLaporanExcel()">
                <i class="fas fa-file-excel me-1"></i> Export Laporan
            </button>
            <button class="btn btn-gold btn-sm px-3 font-weight-bold" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Filter Periode Bulan & Tahun -->
    <div class="card border-0 bg-dark shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="" method="get" class="row g-3 align-items-end" id="filterLaporanForm">
                <div class="col-12 col-md-4">
                    <label class="form-label text-light small mb-1">Pilih Bulan Laporan</label>
                    <select name="bulan" id="filterBulan" class="form-select bg-black border-secondary text-light">
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7" selected>Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label text-light small mb-1">Tahun Laporan</label>
                    <select name="tahun" id="filterTahun" class="form-select bg-black border-secondary text-light">
                        <option value="2025">2025</option>
                        <option value="2026" selected>2026</option>
                        <option value="2027">2027</option>
                    </select>
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="button" class="btn btn-gold w-100 font-weight-bold" onclick="recalculateReport()">
                        <i class="fas fa-sync-alt me-1"></i> Hitung Ulang Arus Kas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Status Kesehatan Kas & Proteksi Modal Warning Banner -->
    <div class="alert border-secondary bg-black p-3 mb-4 rounded shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-3" id="capitalSafetyAlert">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-success bg-opacity-25 p-3 text-success border border-success" id="statusBadgeIcon">
                <i class="fas fa-shield-alt fa-2x"></i>
            </div>
            <div>
                <h5 class="text-success font-weight-bold mb-1" id="statusTitle">
                    STATUS KAS TOKO: SURPLUS (AMAN)
                </h5>
                <p class="text-light opacity-75 small mb-0" id="statusDesc">
                    Total omset penjualan bulan ini mencukupi untuk menutup modal restok barang baru dan biaya operasional. Modal belanja utama Anda <strong class="text-white">AMAN & TIDAK MINUS</strong>.
                </p>
            </div>
        </div>
        <div class="text-end ms-auto">
            <span class="text-light opacity-75 small d-block">Sisa Net Cash Flow Bulan Ini:</span>
            <h3 class="text-gold font-weight-bold mb-0" id="netCashflowValue">+ Rp 8.450.000</h3>
        </div>
    </div>

    <!-- Executive Financial Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Omset / Penjualan Kotor -->
        <div class="col-12 col-sm-6 col-xl-2-4">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-light opacity-75 font-weight-bold">1. Total Omset (Gross)</span>
                        <div class="rounded-circle bg-gold bg-opacity-10 p-2 text-gold">
                            <i class="fas fa-cash-register"></i>
                        </div>
                    </div>
                    <h4 class="text-gold font-weight-bold mb-1" id="statOmset">Rp 48.500.000</h4>
                    <small class="text-light opacity-75">342 Transaksi Selesai</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-gold" style="height: 3px;"></div>
            </div>
        </div>

        <!-- 2. HPP / Modal Barang Terjual -->
        <div class="col-12 col-sm-6 col-xl-2-4">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-light opacity-75 font-weight-bold">2. HPP Barang Terjual</span>
                        <div class="rounded-circle bg-info bg-opacity-10 p-2 text-info">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                    <h4 class="text-light font-weight-bold mb-1" id="statHPP">Rp 35.800.000</h4>
                    <small class="text-light opacity-75">Modal dasar item terpakai</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-info" style="height: 3px;"></div>
            </div>
        </div>

        <!-- 3. Belanja Restok Stok Baru -->
        <div class="col-12 col-sm-6 col-xl-2-4">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-light opacity-75 font-weight-bold">3. Modal Belanja Stok</span>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 text-warning">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                    </div>
                    <h4 class="text-warning font-weight-bold mb-1" id="statBelanjaStok">Rp 22.000.000</h4>
                    <small class="text-light opacity-75">Total restok dari supplier</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-warning" style="height: 3px;"></div>
            </div>
        </div>

        <!-- 4. Biaya Operasional (OpEx) -->
        <div class="col-12 col-sm-6 col-xl-2-4">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-light opacity-75 font-weight-bold">4. Biaya Operasional</span>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-2 text-danger">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                    </div>
                    <h4 class="text-danger font-weight-bold mb-1" id="statOpEx">Rp 5.250.000</h4>
                    <small class="text-light opacity-75">Gaji, Listrik, WiFi, Sewa</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-danger" style="height: 3px;"></div>
            </div>
        </div>

        <!-- 5. Laba Bersih Arus Kas -->
        <div class="col-12 col-sm-6 col-xl-2-4">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-light opacity-75 font-weight-bold">5. Laba Bersih Net</span>
                        <div class="rounded-circle bg-success bg-opacity-10 p-2 text-success">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <h4 class="text-success font-weight-bold mb-1" id="statLabaBersih">Rp 7.450.000</h4>
                    <small class="text-success fw-semibold"><i class="fas fa-arrow-up me-1"></i>Margin Kotor 26.2%</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-success" style="height: 3px;"></div>
            </div>
        </div>
    </div>

    <!-- Formulasi & Simulasi Persamaan Laba Rugi -->
    <div class="row g-3 mb-4">
        <!-- Breakdown Math Formula Matrix -->
        <div class="col-lg-7">
            <div class="card border-0 bg-dark shadow-sm h-100">
                <div class="card-header bg-transparent py-3 border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-gold font-weight-bold">
                        <i class="fas fa-calculator me-2"></i> Formulasi Rincian Arus Kas & Proteksi Modal
                    </h5>
                    <span class="badge bg-secondary text-light">Periode Juli 2026</span>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-dark table-borderless align-middle mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-light opacity-75">Total Omset Penjualan Kotor (A)</td>
                                    <td class="text-end font-weight-bold text-light">Rp 48.500.000</td>
                                </tr>
                                <tr>
                                    <td class="text-light opacity-75">Modal HPP Barang Terjual (B)</td>
                                    <td class="text-end font-weight-bold text-danger">- Rp 35.800.000</td>
                                </tr>
                                <tr class="border-top border-secondary">
                                    <th class="text-gold font-weight-bold">= Laba Kotor Produk (A - B)</th>
                                    <td class="text-end font-weight-bold text-gold fs-5">Rp 12.700.000</td>
                                </tr>
                                <tr>
                                    <td class="text-light opacity-75">Biaya Operasional Toko / OpEx (C)</td>
                                    <td class="text-end font-weight-bold text-danger">- Rp 5.250.000</td>
                                </tr>
                                <tr class="border-top border-secondary">
                                    <th class="text-light font-weight-bold">= Laba Bersih Operasional (A - B - C)</th>
                                    <td class="text-end font-weight-bold text-light fs-5">Rp 7.450.000</td>
                                </tr>
                                <tr class="bg-black rounded">
                                    <td class="p-3">
                                        <strong class="text-warning d-block"><i class="fas fa-shopping-cart me-1"></i> Pengeluaran Belanja Restok Stok Baru (D)</strong>
                                        <small class="text-light opacity-75">Kas keluar aktual untuk pembelian stok produk baru bulan ini</small>
                                    </td>
                                    <td class="text-end font-weight-bold text-warning p-3 fs-6">
                                        Rp 22.000.000
                                    </td>
                                </tr>
                                <tr class="border-top border-warning">
                                    <td class="p-3">
                                        <strong class="text-success d-block fs-5" id="finalCashLabel"><i class="fas fa-wallet me-1"></i> SISA ARUS KAS / NET CASH SURPLUS</strong>
                                        <small class="text-light opacity-75">Uang tunai/digital nyata yang tersisa di kasir/rekening setelah belanja stok & bayar operasional</small>
                                    </td>
                                    <td class="text-end font-weight-bold text-success fs-4 p-3" id="finalCashValue">
                                        + Rp 8.450.000
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Capital Protection Rules Widget -->
        <div class="col-lg-5">
            <div class="card border-0 bg-dark shadow-sm h-100">
                <div class="card-header bg-transparent py-3 border-secondary">
                    <h5 class="card-title mb-0 text-gold font-weight-bold">
                        <i class="fas fa-user-shield me-2"></i> Indikator Keamanan Modal Utama
                    </h5>
                </div>
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="p-3 bg-black rounded border border-secondary mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-light opacity-75">Rasio Belanja Stok vs Omset</span>
                                <span class="small text-gold font-weight-bold">45.3% (Aman)</span>
                            </div>
                            <div class="progress bg-secondary" style="height: 10px;">
                                <div class="progress-bar bg-gold" role="progressbar" style="width: 45.3%;" aria-valuenow="45.3" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-light opacity-75 mt-2 d-block style-italic" style="font-size: 0.75rem;">
                                *Batas aman belanja stok maksimal 60% dari total omset agar tidak menggerogoti kas modal.
                            </small>
                        </div>

                        <div class="p-3 bg-black rounded border border-secondary mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-light opacity-75">Rasio Biaya Operasional (OpEx)</span>
                                <span class="small text-info font-weight-bold">10.8% (Sangat Baik)</span>
                            </div>
                            <div class="progress bg-secondary" style="height: 10px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 10.8%;" aria-valuenow="10.8" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <div class="p-3 bg-black rounded border border-warning">
                            <h6 class="text-gold font-weight-bold mb-1"><i class="fas fa-lightbulb me-2 text-warning"></i> Aturan Proteksi Modal AM2 POS:</h6>
                            <ul class="text-light opacity-75 small ps-3 mb-0">
                                <li class="mb-1"><strong class="text-white">Jangan Gunakan Modal Pokok:</strong> Pastikan Total Modal Restok tidak melebihi (Omset - OpEx).</li>
                                <li class="mb-1"><strong class="text-white">Sistem Alert Otomatis:</strong> Jika Sisa Arus Kas berwarna <span class="text-danger fw-bold">MERAH (MINUS)</span>, artinya Anda melakukan <i>over-restock</i> (terlalu banyak belanja stok baru).</li>
                                <li><strong class="text-white">Proteksi Margin:</strong> Jaga margin keuntungan rata-rata di atas 22% untuk produk Liquid dan Device.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Tabbed Section: Belanja Restok & Biaya Operasional -->
    <div class="card border-0 bg-dark shadow-sm">
        <div class="card-header bg-transparent border-secondary p-0">
            <ul class="nav nav-tabs border-0" id="reportTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active text-gold bg-dark border-0 py-3 px-4 fw-bold" id="restok-tab" data-bs-toggle="tab" data-bs-target="#restokTabContent" type="button" role="tab">
                        <i class="fas fa-truck-loading me-2"></i> Rincian Modal Belanja Restok Bulanan
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-light bg-dark border-0 py-3 px-4 fw-bold" id="opex-tab" data-bs-toggle="tab" data-bs-target="#opexTabContent" type="button" role="tab">
                        <i class="fas fa-file-invoice-dollar me-2"></i> Rincian Biaya Operasional (OpEx)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-light bg-dark border-0 py-3 px-4 fw-bold" id="margin-tab" data-bs-toggle="tab" data-bs-target="#marginTabContent" type="button" role="tab">
                        <i class="fas fa-layer-group me-2"></i> Profit & HPP Per Kategori Produk
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="tab-content" id="reportTabsContent">
                
                <!-- TAB 1: RINCIAN BELANJA RESTOK -->
                <div class="tab-pane fade show active p-3" id="restokTabContent" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead class="bg-black text-gold">
                                <tr class="small text-uppercase">
                                    <th>No. Faktur Supplier</th>
                                    <th>Tanggal Belanja</th>
                                    <th>Nama Supplier / Distributor</th>
                                    <th class="text-center">Jumlah Item</th>
                                    <th class="text-end">Total Nominal Belanja Modal</th>
                                    <th class="text-center">Metode Bayar</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code class="text-gold">PO/202607/001</code></td>
                                    <td>05 Jul 2026</td>
                                    <td><strong>CV Vape Wholesale Indonesia</strong></td>
                                    <td class="text-center">120 pcs</td>
                                    <td class="text-end font-weight-bold text-gold">Rp 12.500.000</td>
                                    <td class="text-center"><span class="badge bg-secondary text-light">Transfer Bank</span></td>
                                    <td class="text-center"><span class="badge bg-success text-dark font-weight-bold">Lunas</span></td>
                                </tr>
                                <tr>
                                    <td><code class="text-gold">PO/202607/004</code></td>
                                    <td>18 Jul 2026</td>
                                    <td><strong>Distributor Juice Nation</strong></td>
                                    <td class="text-center">80 pcs</td>
                                    <td class="text-end font-weight-bold text-gold">Rp 9.500.000</td>
                                    <td class="text-center"><span class="badge bg-secondary text-light">Transfer Bank</span></td>
                                    <td class="text-center"><span class="badge bg-success text-dark font-weight-bold">Lunas</span></td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-black border-top border-secondary">
                                <tr class="font-weight-bold text-gold">
                                    <td colspan="4" class="text-end">TOTAL MODAL BELANJA STOK RESTOK BULAN INI:</td>
                                    <td class="text-end fs-6">Rp 22.000.000</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: RINCIAN BIAYA OPERASIONAL (OPEX) -->
                <div class="tab-pane fade p-3" id="opexTabContent" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead class="bg-black text-gold">
                                <tr class="small text-uppercase">
                                    <th>Tanggal</th>
                                    <th>Kategori Biaya</th>
                                    <th>Deskripsi / Pengeluaran</th>
                                    <th>Keterangan / PJ</th>
                                    <th class="text-end">Jumlah Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>01 Jul 2026</td>
                                    <td><span class="badge bg-primary text-light">Sewa Ruko</span></td>
                                    <td>Sewa Tempat Bulanan Toko AM2</td>
                                    <td>Owner</td>
                                    <td class="text-end font-weight-bold text-danger">Rp 2.500.000</td>
                                </tr>
                                <tr>
                                    <td>02 Jul 2026</td>
                                    <td><span class="badge bg-info text-dark">Listrik & WiFi</span></td>
                                    <td>Tagihan PLN Toko & Indihome Internet</td>
                                    <td>Kasir Budi</td>
                                    <td class="text-end font-weight-bold text-danger">Rp 750.000</td>
                                </tr>
                                <tr>
                                    <td>25 Jul 2026</td>
                                    <td><span class="badge bg-success text-dark">Gaji Karyawan</span></td>
                                    <td>Gaji Kasir & Staff Gudang 2 Orang</td>
                                    <td>Owner</td>
                                    <td class="text-end font-weight-bold text-danger">Rp 2.000.000</td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-black border-top border-secondary">
                                <tr class="font-weight-bold text-danger">
                                    <td colspan="4" class="text-end">TOTAL BIAYA OPERASIONAL (OPEX) BULAN INI:</td>
                                    <td class="text-end fs-6">Rp 5.250.000</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: PROFIT & HPP PER KATEGORI -->
                <div class="tab-pane fade p-3" id="marginTabContent" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead class="bg-black text-gold">
                                <tr class="small text-uppercase">
                                    <th>Kategori Produk Vape</th>
                                    <th class="text-center">Qty Terjual</th>
                                    <th class="text-end">Total Omset Penjualan</th>
                                    <th class="text-end">Total Modal HPP</th>
                                    <th class="text-end">Laba Kotor</th>
                                    <th class="text-center">Margin (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong class="text-light"><i class="fas fa-flask text-gold me-2"></i>Liquid Freebase</strong></td>
                                    <td class="text-center">142 pcs</td>
                                    <td class="text-end">Rp 19.880.000</td>
                                    <td class="text-end">Rp 14.910.000</td>
                                    <td class="text-end text-gold font-weight-bold">Rp 4.970.000</td>
                                    <td class="text-center"><span class="badge bg-success">25.0%</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="text-light"><i class="fas fa-tint text-gold me-2"></i>Liquid Saltnic</strong></td>
                                    <td class="text-center">110 pcs</td>
                                    <td class="text-end">Rp 12.100.000</td>
                                    <td class="text-end">Rp 8.800.000</td>
                                    <td class="text-end text-gold font-weight-bold">Rp 3.300.000</td>
                                    <td class="text-center"><span class="badge bg-success">27.2%</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="text-light"><i class="fas fa-charging-station text-gold me-2"></i>Pod & Mod Device</strong></td>
                                    <td class="text-center">32 pcs</td>
                                    <td class="text-end">Rp 10.240.000</td>
                                    <td class="text-end">Rp 8.320.000</td>
                                    <td class="text-end text-gold font-weight-bold">Rp 1.920.000</td>
                                    <td class="text-center"><span class="badge bg-success">18.75%</span></td>
                                </tr>
                                <tr>
                                    <td><strong class="text-light"><i class="fas fa-cog text-gold me-2"></i>Coil, Cartridge & Aksesoris</strong></td>
                                    <td class="text-center">158 pcs</td>
                                    <td class="text-end">Rp 6.280.000</td>
                                    <td class="text-end">Rp 3.770.000</td>
                                    <td class="text-end text-gold font-weight-bold">Rp 2.510.000</td>
                                    <td class="text-center"><span class="badge bg-success">39.9%</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH BIAYA OPERASIONAL ================= -->
<div class="modal fade" id="modalTambahOpex" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-gold-top border-secondary text-light">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-gold font-weight-bold"><i class="fas fa-file-invoice-dollar me-2"></i> Input Biaya Operasional Toko</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('keuangan/simpan_opex'); ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-light opacity-75 small">Tanggal Pengeluaran</label>
                        <input type="date" name="tanggal" class="form-control bg-black border-secondary text-light" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light opacity-75 small">Kategori Biaya</label>
                        <select name="kategori" class="form-select bg-black border-secondary text-light" required>
                            <option value="Sewa Ruko">Sewa Ruko / Tempat</option>
                            <option value="Listrik & WiFi">Listrik, Air & Internet</option>
                            <option value="Gaji Karyawan">Gaji Karyawan / Bonus</option>
                            <option value="Perlengkapan Toko">Perlengkapan / Plastik / Thermal Roll</option>
                            <option value="Lain-lain">Lain-lain Operasional</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light opacity-75 small">Deskripsi Pengeluaran</label>
                        <input type="text" name="deskripsi" class="form-control bg-black border-secondary text-light" placeholder="Contoh: Beli Kertas Thermal Roll 10 Roll" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light opacity-75 small">Nominal Biaya (Rp)</label>
                        <input type="number" name="nominal" class="form-control bg-black border-secondary text-gold font-weight-bold" placeholder="0" min="1" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary text-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold font-weight-bold px-4">Simpan Biaya</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    function recalculateReport() {
        const bulan = document.getElementById('filterBulan').value;
        const tahun = document.getElementById('filterTahun').value;

        // Simulasi perubahan data laporan berdasarkan bulan yang dipilih
        if (bulan === "8") { // Contoh skenario jika pilih Agustus (Misal Restok Banyak sehingga Arus Kas Defisit)
            document.getElementById('statOmset').innerText = "Rp 32.000.000";
            document.getElementById('statHPP').innerText = "Rp 24.000.000";
            document.getElementById('statBelanjaStok').innerText = "Rp 28.000.000";
            document.getElementById('statOpEx').innerText = "Rp 5.000.000";
            document.getElementById('statLabaBersih').innerText = "Rp 3.000.000";

            // Update Math Matrix
            document.getElementById('finalCashLabel').innerHTML = '<i class="fas fa-exclamation-triangle me-1 text-danger"></i> DEFISIT ARUS KAS (OVER RESTOCK)';
            document.getElementById('finalCashLabel').className = 'text-danger d-block fs-5';
            document.getElementById('finalCashValue').innerText = '- Rp 1.000.000';
            document.getElementById('finalCashValue').className = 'text-end font-weight-bold text-danger fs-4 p-3';

            // Warning Alert Display
            document.getElementById('capitalSafetyAlert').className = "alert border-danger bg-black p-3 mb-4 rounded shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-3";
            document.getElementById('statusBadgeIcon').className = "rounded-circle bg-danger bg-opacity-25 p-3 text-danger border border-danger";
            document.getElementById('statusBadgeIcon').innerHTML = '<i class="fas fa-exclamation-triangle fa-2x"></i>';
            document.getElementById('statusTitle').innerText = "STATUS KAS TOKO: WARNING / DEFISIT (- Rp 1.000.000)";
            document.getElementById('statusTitle').className = "text-danger font-weight-bold mb-1";
            document.getElementById('statusDesc').innerHTML = "Pengeluaran belanja stok barang baru melebihi batas omset bersih bulan ini. <strong class='text-white'>Awas! Uang Modal Pokok Anda Terganggu</strong>.";
            document.getElementById('netCashflowValue').innerText = "- Rp 1.000.000";
            document.getElementById('netCashflowValue').className = "text-danger font-weight-bold mb-0";
        } else {
            // Default Skenario Juli (Surplus Sehat)
            document.getElementById('statOmset').innerText = "Rp 48.500.000";
            document.getElementById('statHPP').innerText = "Rp 35.800.000";
            document.getElementById('statBelanjaStok').innerText = "Rp 22.000.000";
            document.getElementById('statOpEx').innerText = "Rp 5.250.000";
            document.getElementById('statLabaBersih').innerText = "Rp 7.450.000";

            document.getElementById('finalCashLabel').innerHTML = '<i class="fas fa-wallet me-1"></i> SISA ARUS KAS / NET CASH SURPLUS';
            document.getElementById('finalCashLabel').className = 'text-success d-block fs-5';
            document.getElementById('finalCashValue').innerText = '+ Rp 8.450.000';
            document.getElementById('finalCashValue').className = 'text-end font-weight-bold text-success fs-4 p-3';

            document.getElementById('capitalSafetyAlert').className = "alert border-secondary bg-black p-3 mb-4 rounded shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-3";
            document.getElementById('statusBadgeIcon').className = "rounded-circle bg-success bg-opacity-25 p-3 text-success border border-success";
            document.getElementById('statusBadgeIcon').innerHTML = '<i class="fas fa-shield-alt fa-2x"></i>';
            document.getElementById('statusTitle').innerText = "STATUS KAS TOKO: SURPLUS (AMAN)";
            document.getElementById('statusTitle').className = "text-success font-weight-bold mb-1";
            document.getElementById('statusDesc').innerHTML = "Total omset penjualan bulan ini mencukupi untuk menutup modal restok barang baru dan biaya operasional. Modal belanja utama Anda <strong class='text-white'>AMAN & TIDAK MINUS</strong>.";
            document.getElementById('netCashflowValue').innerText = "+ Rp 8.450.000";
            document.getElementById('netCashflowValue').className = "text-gold font-weight-bold mb-0";
        }
    }

    function exportLaporanExcel() {
        alert('Laporan Laba Rugi & Modal Restok Bulanan berhasil diexport ke file Excel.');
    }
</script>
<?= $this->endSection(); ?>