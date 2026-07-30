<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="font-weight-bold text-gold mb-1">
                <i class="fas fa-cash-register me-2"></i> Closing Shift & Serah Terima Kas Kasir
            </h3>
            <p class="text-muted small mb-0">Hitung total penerimaan kas fisik di laci kasir dan cocokkan dengan transaksi sistem sebelum menutup shift.</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= base_url('penjualan'); ?>" class="btn btn-outline-secondary text-light btn-sm px-3">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Kasir
            </a>
            <button class="btn btn-gold btn-sm px-3 font-weight-bold" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Cetak Struk Closing
            </button>
        </div>
    </div>

    <div class="card border-0 bg-dark shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="row g-3 align-items-center">
                <div class="col-6 col-md-3 border-end border-secondary">
                    <small class="text-muted d-block">Kasir Bertugas</small>
                    <strong class="text-gold fs-6"><i class="fas fa-user-circle me-1"></i> Budi (Shift 1 - Pagi)</strong>
                </div>
                <div class="col-6 col-md-3 border-end border-secondary">
                    <small class="text-muted d-block">Jam Buka Kasir</small>
                    <strong class="text-light">30 Jul 2026, 08:00 WIB</strong>
                </div>
                <div class="col-6 col-md-3 border-end border-secondary">
                    <small class="text-muted d-block">Modal Awal Kasir (Kembalian)</small>
                    <strong class="text-info">Rp 200.000</strong>
                </div>
                <div class="col-6 col-md-3">
                    <small class="text-muted d-block">Status Shift Saat Ini</small>
                    <span class="badge bg-warning text-dark fw-bold"><i class="fas fa-clock me-1"></i> Shift Aktif (Belum Closed)</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <!-- Total Omset Shift -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Total Omset Shift Ini</span>
                        <div class="rounded-circle bg-gold bg-opacity-10 p-2 text-gold">
                            <i class="fas fa-coins fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-gold font-weight-bold mb-1" id="systemTotalSales">Rp 2.450.000</h3>
                    <small class="text-muted">18 Struk Penjualan Selesai</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-gold" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Penjualan Cash / Tunai -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Penjualan Tunai (Cash)</span>
                        <div class="rounded-circle bg-success bg-opacity-10 p-2 text-success">
                            <i class="fas fa-money-bill-wave fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-light font-weight-bold mb-1" id="systemCashSales">Rp 1.350.000</h3>
                    <small class="text-muted">Harus ada di laci kasir</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-success" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Penjualan Non-Tunai / Digital -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Digital (QRIS / Bank)</span>
                        <div class="rounded-circle bg-info bg-opacity-10 p-2 text-info">
                            <i class="fas fa-qrcode fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-light font-weight-bold mb-1">Rp 1.100.000</h3>
                    <small class="text-muted">Masuk langsung ke rekening</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-info" style="height: 3px;"></div>
            </div>
        </div>

        <!-- Target Kas Fisik Wajib Ada -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 bg-dark shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase small text-muted font-weight-bold">Target Kasir (Modal + Cash)</span>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 text-primary">
                            <i class="fas fa-vault fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="text-info font-weight-bold mb-1" id="targetCashInDrawer">Rp 1.550.000</h3>
                    <small class="text-muted">Rp 200rb modal + Rp 1.350rb cash</small>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 bg-primary" style="height: 3px;"></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <!-- Physical Cash Calculator Form -->
        <div class="col-lg-7">
            <div class="card border-0 bg-dark shadow-sm h-100">
                <div class="card-header bg-transparent py-3 border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-gold font-weight-bold">
                        <i class="fas fa-calculator me-2"></i> Perhitungan Pecahan Uang Fisik di Laci Kasir
                    </h5>
                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="resetDenominations()">
                        <i class="fas fa-undo me-1"></i> Reset Input
                    </button>
                </div>
                <div class="card-body p-4">
                    <form id="cashCountForm">
                        <div class="table-responsive">
                            <table class="table table-dark table-borderless align-middle mb-0">
                                <thead class="bg-black text-gold">
                                    <tr class="small text-uppercase">
                                        <th>Pecahan Uang</th>
                                        <th class="text-center" style="width: 140px;">Jumlah Lembar/Koin</th>
                                        <th class="text-end">Subtotal Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge bg-danger text-light px-3 py-2">Rp 100.000</span></td>
                                        <td>
                                            <input type="number" min="0" class="form-control form-control-sm bg-black border-secondary text-light text-center denom-input" data-value="100000" value="12" oninput="calculateCashTotal()">
                                        </td>
                                        <td class="text-end font-weight-bold text-light denom-subtotal">Rp 1.200.000</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary text-light px-3 py-2">Rp 50.000</span></td>
                                        <td>
                                            <input type="number" min="0" class="form-control form-control-sm bg-black border-secondary text-light text-center denom-input" data-value="50000" value="6" oninput="calculateCashTotal()">
                                        </td>
                                        <td class="text-end font-weight-bold text-light denom-subtotal">Rp 300.000</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-success text-light px-3 py-2">Rp 20.000</span></td>
                                        <td>
                                            <input type="number" min="0" class="form-control form-control-sm bg-black border-secondary text-light text-center denom-input" data-value="20000" value="2" oninput="calculateCashTotal()">
                                        </td>
                                        <td class="text-end font-weight-bold text-light denom-subtotal">Rp 40.000</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-warning text-dark px-3 py-2">Rp 10.000</span></td>
                                        <td>
                                            <input type="number" min="0" class="form-control form-control-sm bg-black border-secondary text-light text-center denom-input" data-value="10000" value="1" oninput="calculateCashTotal()">
                                        </td>
                                        <td class="text-end font-weight-bold text-light denom-subtotal">Rp 10.000</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-info text-dark px-3 py-2">Rp 5.000</span></td>
                                        <td>
                                            <input type="number" min="0" class="form-control form-control-sm bg-black border-secondary text-light text-center denom-input" data-value="5000" value="0" oninput="calculateCashTotal()">
                                        </td>
                                        <td class="text-end font-weight-bold text-light denom-subtotal">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-secondary text-light px-3 py-2">Koin / Pecahan Lain</span></td>
                                        <td>
                                            <input type="number" min="0" class="form-control form-control-sm bg-black border-secondary text-light text-center denom-input" data-value="1000" value="0" oninput="calculateCashTotal()">
                                        </td>
                                        <td class="text-end font-weight-bold text-light denom-subtotal">Rp 0</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 bg-dark shadow-sm h-100">
                <div class="card-header bg-transparent py-3 border-secondary">
                    <h5 class="card-title mb-0 text-gold font-weight-bold">
                        <i class="fas fa-check-double me-2"></i> Rekonsiliasi & Hasil Serah Terima Kas
                    </h5>
                </div>
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Actual Cash Counted Result -->
                        <div class="p-3 bg-black rounded border border-secondary mb-3 text-center">
                            <span class="text-muted small text-uppercase d-block mb-1">Total Uang Fisik Dihitung Kasir</span>
                            <h2 class="text-gold font-weight-bold mb-0" id="actualCashCount">Rp 1.550.000</h2>
                        </div>

                        <!-- Discrepancy Status Alert -->
                        <div class="alert border-success bg-black p-3 mb-3 rounded" id="discrepancyAlert">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-check-circle fa-2x text-success" id="discrepancyIcon"></i>
                                <div>
                                    <h6 class="text-success font-weight-bold mb-1" id="discrepancyTitle">STATUS KASIR: MATCH (COCOK)</h6>
                                    <p class="text-muted small mb-0" id="discrepancyDesc">Uang kasir di laci 100% cocok dengan total kalkulasi sistem.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Handover Note Field -->
                        <div class="mb-3">
                            <label class="form-label text-muted small">Catatan Serah Terima Shift / Keterangan Selisih</label>
                            <textarea id="shiftNotes" class="form-control bg-black border-secondary text-light" rows="3" placeholder="Contoh: Shift berjalan lancar. Uang tunai diserahkan ke Kasir Shift 2 (Siti)..."></textarea>
                        </div>
                    </div>

                    <!-- Submit Closing Shift Action -->
                    <button type="button" class="btn btn-gold w-100 btn-lg font-weight-bold py-3 shadow" onclick="submitClosingShift()">
                        <i class="fas fa-lock me-2"></i> PROSES CLOSING SHIFT & SIMPAN
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    const targetCash = 1550000; // Modal Awal 200rb + Cash Sales 1.350rb

    function calculateCashTotal() {
        let totalFisik = 0;
        const inputs = document.querySelectorAll('.denom-input');

        inputs.forEach(input => {
            const val = parseInt(input.getAttribute('data-value')) || 0;
            const count = parseInt(input.value) || 0;
            const subtotal = val * count;

            totalFisik += subtotal;
            input.closest('tr').querySelector('.denom-subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        });

        document.getElementById('actualCashCount').innerText = 'Rp ' + totalFisik.toLocaleString('id-ID');

        // Check Discrepancy (Selisih Kas)
        const diff = totalFisik - targetCash;
        const alertBox = document.getElementById('discrepancyAlert');
        const icon = document.getElementById('discrepancyIcon');
        const title = document.getElementById('discrepancyTitle');
        const desc = document.getElementById('discrepancyDesc');

        if (diff === 0) {
            alertBox.className = "alert border-success bg-black p-3 mb-3 rounded";
            icon.className = "fas fa-check-circle fa-2x text-success";
            title.innerText = "STATUS KASIR: MATCH (COCOK)";
            title.className = "text-success font-weight-bold mb-1";
            desc.innerHTML = "Uang kasir di laci 100% cocok dengan total kalkulasi sistem.";
        } else if (diff > 0) {
            alertBox.className = "alert border-warning bg-black p-3 mb-3 rounded";
            icon.className = "fas fa-exclamation-triangle fa-2x text-warning";
            title.innerText = "STATUS KASIR: SURPLUS (+ Rp " + diff.toLocaleString('id-ID') + ")";
            title.className = "text-warning font-weight-bold mb-1";
            desc.innerHTML = "Ada kelebihan uang tunai di laci kasir dibanding catatan sistem.";
        } else {
            alertBox.className = "alert border-danger bg-black p-3 mb-3 rounded";
            icon.className = "fas fa-times-circle fa-2x text-danger";
            title.innerText = "STATUS KASIR: DEFISIT / MINUS (- Rp " + Math.abs(diff).toLocaleString('id-ID') + ")";
            title.className = "text-danger font-weight-bold mb-1";
            desc.innerHTML = "Awas! Terjadi kekurangan kas tunai di laci. Periksa kembali kembalian transaksi.";
        }
    }

    function resetDenominations() {
        document.querySelectorAll('.denom-input').forEach(input => input.value = 0);
        calculateCashTotal();
    }

    function submitClosingShift() {
        const notes = document.getElementById('shiftNotes').value;
        alert('Closing Shift Kasir Berhasil Disimpan!\n\nLaporan serah terima kasir telah dicatat dan akun kasir siap diserahterimakan.');
        window.location.href = "<?= base_url('penjualan/riwayat'); ?>";
    }
</script>
<?= $this->endSection(); ?>