<?= $this->extend('layout/owner_layout') ?>
<?= $this->section('title') ?>Penjualan & Laporan<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/apexcharts@3.45.1/dist/apexcharts.css" rel="stylesheet">
<style>
    :root {
        --primary: #3b82f6; --success: #10b981; --warning: #f59e0b; --purple: #8b5cf6;
        --gray: #64748b; --light: #f8fafc; --border: #e2e8f0;
    }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
    .stat-card {
        background: white; border-radius: 1.5rem; padding: 2rem 1.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid var(--border);
        transition: all 0.3s ease; position: relative; overflow: hidden;
    }
    .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 6px; background: var(--primary); }
    .stat-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
    .stat-icon {
        width: 60px; height: 60px; border-radius: 18px; display: flex; align-items: center; justify-content: center;
        margin-bottom: 1rem; font-size: 1.9rem; color: white;
    }
    .card-1 .stat-icon { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .card-2 .stat-icon { background: linear-gradient(135deg, #10b981, #059669); }
    .card-3 .stat-icon { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .card-4 .stat-icon { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .stat-title { font-size: 1rem; color: var(--gray); margin-bottom: 0.5rem; font-weight: 500; }
    .stat-value { font-size: 2.6rem; font-weight: 800; color: #1e293b; margin: 0.5rem 0; line-height: 1; }
    .stat-change { font-size: 0.95rem; font-weight: 600; display: flex; align-items: center; gap: 0.4rem; }
    .positive { color: var(--success); }
    .chart-container { background: white; border-radius: 1.5rem; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid var(--border); }
    .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border); }
    .chart-title { font-size: 1.4rem; font-weight: 700; color: #1e293b; }
    .period-btn { padding: 0.6rem 1.2rem; border: 1px solid var(--border); background: white; border-radius: 0.6rem; font-weight: 500; }
    .period-btn.active { background: var(--primary); color: white; border-color: var(--primary); }
    .export-btn { padding: 0.6rem 1.2rem; border-radius: 0.6rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4 py-3">

    <!-- 4 CARD UTAMA -->
    <div class="stats-grid">
        <div class="stat-card card-1">
            <div class="stat-icon"><i class="bi bi-currency-exchange"></i></div>
            <div class="stat-title">Omzet Hari Ini</div>
            <div class="stat-value">Rp <?= number_format($omzet_hari_ini, 0, ',', '.') ?></div>
            <div class="stat-change positive"><i class="bi bi-arrow-up"></i> +12% dari kemarin</div>
        </div>
        <div class="stat-card card-2">
            <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-title">Omzet Bulan Ini</div>
            <div class="stat-value">Rp <?= number_format($omzet_bulan_ini, 0, ',', '.') ?></div>
            <div class="stat-change positive"><i class="bi bi-arrow-up"></i> +28% dari bulan lalu</div>
        </div>
        <div class="stat-card card-3">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-title">Total Transaksi</div>
            <div class="stat-value"><?= number_format($total_transaksi) ?></div>
            <div class="stat-change">Bulan <?= date('F Y') ?></div>
        </div>
        <div class="stat-card card-4">
            <div class="stat-icon"><i class="bi bi-trophy"></i></div>
            <div class="stat-title">Produk Terlaris</div>
            <div class="stat-value" style="font-size:2rem;"><?= esc($produk_terlaris['name'] ?? 'Belum ada') ?></div>
            <div class="stat-change"><?= $produk_terlaris['terjual'] ?? 0 ?> terjual bulan ini</div>
        </div>
    </div>

    <!-- GRAFIK + EXPORT -->
    <div class="chart-container">
        <div class="chart-header">
            <h3 class="chart-title">Grafik Penjualan 30 Hari Terakhir</h3>
            <div>
                <button class="period-btn me-2">7 Hari</button>
                <button class="period-btn active me-2">30 Hari</button>
                <button class="period-btn me-2">90 Hari</button>
                <a href="<?= base_url('owner/sales/export/excel') ?>" class="export-btn bg-success text-white me-2">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Excel
                </a>
                <a href="<?= base_url('owner/sales/export/pdf') ?>" class="export-btn bg-danger text-white">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
            </div>
        </div>
        <div id="salesChart"></div>
    </div>

    <!-- TABEL 5 PRODUK TERLARIS -->
    <?php if (!empty($top_products)): ?>
    <div class="chart-container mt-4">
        <div class="chart-header">
            <h3 class="chart-title">5 Produk Terlaris Bulan Ini</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="80">Rank</th>
                        <th>Produk</th>
                        <th class="text-center">Terjual</th>
                        <th class="text-end">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($top_products as $i => $p): ?>
                    <tr>
                        <td><span class="badge bg-warning text-dark fs-5">#<?= $i + 1 ?></span></td>
                        <td><strong><?= esc($p['name']) ?></strong></td>
                        <td class="text-center fw-bold"><?= $p['terjual'] ?> pcs</td>
                        <td class="text-end fw-bold">Rp <?= number_format($p['pendapatan'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.45.1"></script>
<script>
    const options = {
        series: [{ name: 'Penjualan', data: <?= json_encode($chart_data) ?> }],
        chart: { type: 'area', height: 420, toolbar: { show: false } },
        colors: ['#3b82f6'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.1 } },
        stroke: { curve: 'smooth', width: 4 },
        grid: { borderColor: '#e2e8f0', strokeDashArray: 6 },
        xaxis: { categories: <?= json_encode($chart_labels) ?>, labels: { style: { fontSize: '13px', colors: '#64748b' } } },
        yaxis: { labels: { formatter: v => 'Rp' + v.toLocaleString('id-ID'), style: { fontSize: '13px' } } },
        tooltip: { y: { formatter: v => 'Rp' + v.toLocaleString('id-ID') } },
        markers: { size: 0, hover: { size: 6 } }
    };
    new ApexCharts(document.getElementById('salesChart'), options).render();
</script>
<?= $this->endSection() ?>