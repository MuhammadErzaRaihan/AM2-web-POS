<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<!-- Custom Inline Styling Palet Warna AM2 Vapestore -->
<style>
    :root {
        --am2-bg-dark: #222222;
        --am2-card-header: #606060;
        --am2-border: #838181;
        --am2-gold: #bfa75d;
        --am2-platinum: #c9c9c9;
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

    .am2-gold-border {
        border-color: var(--am2-gold) !important;
    }

    .am2-badge-lunas {
        background-color: #2e7d32 !important;
        color: #ffffff !important;
    }

    .am2-badge-dp {
        background-color: var(--am2-gold) !important;
        color: #111111 !important;
        font-weight: bold;
    }

    .table-am2 {
        color: var(--am2-platinum) !important;
    }

    .table-am2 thead {
        background-color: var(--am2-card-header) !important;
        color: #ffffff !important;
    }

    .table-am2 tbody tr {
        border-bottom: 1px solid #333333;
    }

    .table-am2 tbody tr:hover {
        background-color: #2c2c2c !important;
    }
</style>

<div class="container-fluid px-3 py-2">
    <!-- 1. Welcome Card -->
    <div class="card am2-card shadow-sm mb-4" style="border-left: 5px solid var(--am2-gold) !important;">
        <div class="card-body p-3">
            <div class="d-flex align-items-center">
                <i class="fas fa-user-circle fa-3x me-3 am2-gold-text"></i>
                <div>
                    <h4 class="h5 mb-0 fw-bold am2-gold-text">Selamat Datang, <?= esc(session()->get('username')) ?>!</h4>
                    <p class="mb-0" style="color: var(--am2-platinum);">Dashboard Penjualan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Chart Ringkasan Hari Ini -->
    <div class="card am2-card shadow-sm mb-4">
        <div class="card-header am2-card-header py-3">
            <h6 class="m-0 fw-bold am2-gold-text"><i class="fas fa-chart-bar me-2"></i>Ringkasan Hari Ini</h6>
        </div>
        <div class="card-body">
            <div class="chart-container" style="position: relative; height: 320px;">
                <canvas id="summaryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 3. Chart Omzet 7 Hari Terakhir -->
    <div class="card am2-card shadow-sm mb-4">
        <div class="card-header am2-card-header py-3">
            <h6 class="m-0 fw-bold am2-gold-text"><i class="fas fa-chart-line me-2"></i>Grafik Omzet 7 Hari Terakhir</h6>
        </div>
        <div class="card-body">
            <div class="chart-container" style="position: relative; height: 320px;">
                <canvas id="omzetChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 4. Table Transaksi Terakhir -->
    <div class="card am2-card shadow-sm mb-4">
        <div class="card-header am2-card-header py-3">
            <h6 class="m-0 fw-bold am2-gold-text"><i class="fas fa-history me-2"></i>Riwayat Transaksi</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-am2 table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transaksi_terakhir)) : ?>
                            <tr>
                                <td colspan="5" class="text-center py-4" style="color: var(--am2-platinum);">
                                    <i class="fas fa-info-circle me-1 am2-gold-text"></i>Belum ada transaksi hari ini.
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($transaksi_terakhir as $trx) : ?>
                                <tr>
                                    <td class="ps-3 fw-bold am2-gold-text">#<?= $trx['id_penjualan']; ?></td>
                                    <td class="fw-semibold" style="color: var(--am2-platinum);"><?= esc($trx['nama_pelanggan'] ?? 'N/A'); ?></td>
                                    <td class="fw-bold" style="color: #ffffff;">Rp <?= number_format($trx['total'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php
                                        $isLunas = ($trx['status_pembayaran'] == 'Lunas');
                                        $badgeClass = $isLunas ? 'am2-badge-lunas' : 'am2-badge-dp';
                                        ?>
                                        <span class="badge <?= $badgeClass; ?> px-2 py-1"><?= $trx['status_pembayaran']; ?></span>
                                    </td>
                                    <td style="color: var(--am2-platinum);"><small><?= date('d M Y', strtotime($trx['tanggal'])); ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Colors from AM2 Soft Gold Palette
        const goldMain = '#bfa75d';
        const goldSoft = 'rgba(191, 167, 93, 0.2)';
        const platinumText = '#c9c9c9';
        const gridBorderColor = '#606060';

        // 1. CHART OMZET 7 HARI TERAKHIR
        const chartLabels = <?= $chart_labels; ?>;
        const chartData = <?= $chart_data; ?>;

        const ctxOmzet = document.getElementById('omzetChart').getContext('2d');
        new Chart(ctxOmzet, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Omzet (Rp)',
                    data: chartData,
                    backgroundColor: goldSoft,
                    borderColor: goldMain,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.2,
                    pointRadius: 4,
                    pointBackgroundColor: goldMain
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: { color: platinumText },
                        grid: { color: 'rgba(96, 96, 96, 0.3)' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: platinumText,
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        },
                        grid: { color: 'rgba(96, 96, 96, 0.3)' }
                    }
                },
                plugins: {
                    legend: { labels: { color: '#ffffff' } },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Omzet: Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                        }
                    }
                }
            }
        });

        // 2. BAR CHART RINGKASAN HARI INI
        const penjualanHariIni = <?= $penjualan_hari_ini ?? 0; ?>;
        const produkTerjual = <?= $produk_terjual_hari_ini ?? 0; ?>;
        const omzetHariIni = <?= $omzet_hari_ini ?? 0; ?>;

        const ctxSummary = document.getElementById('summaryChart').getContext('2d');
        new Chart(ctxSummary, {
            type: 'bar',
            data: {
                labels: ['Penjualan Hari Ini', 'Produk Terjual', 'Total Omzet Hari Ini'],
                datasets: [
                    {
                        label: 'Jumlah (Satuan)',
                        data: [penjualanHariIni, produkTerjual, null],
                        backgroundColor: 'rgba(201, 201, 201, 0.7)',
                        borderColor: '#c9c9c9',
                        yAxisID: 'yJumlah',
                        borderWidth: 1
                    },
                    {
                        label: 'Omzet (Rupiah)',
                        data: [null, null, omzetHariIni],
                        backgroundColor: 'rgba(191, 167, 93, 0.8)',
                        borderColor: goldMain,
                        yAxisID: 'yRupiah',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: { color: platinumText },
                        grid: { color: 'rgba(96, 96, 96, 0.3)' }
                    },
                    'yJumlah': {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        title: { display: true, text: 'Jumlah (Transaksi/Pcs)', color: platinumText },
                        ticks: { color: platinumText },
                        grid: { drawOnChartArea: false }
                    },
                    'yRupiah': {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        title: { display: true, text: 'Omzet (Rp)', color: goldMain },
                        ticks: {
                            color: goldMain,
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        },
                        grid: { color: 'rgba(96, 96, 96, 0.3)' }
                    }
                },
                plugins: {
                    legend: { labels: { color: '#ffffff' } },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) { label += ': '; }
                                if (context.dataset.yAxisID === 'yRupiah') {
                                    label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                } else {
                                    label += context.parsed.y + ' unit/transaksi';
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>