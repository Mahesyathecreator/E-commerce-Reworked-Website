<?= $this->extend('layout/owner_layout') ?>
<?= $this->section('content') ?>

<div class="dashboard-container">
    <div class="dashboard-grid">

        <!-- Metric Cards (6 cards) - SAMA PERSIS DENGAN ADMIN -->
        <div class="metric-card revenue-card">
            <div class="metric-value">Rp <?= number_format($omzet_bulan_ini ?? 0, 0, ',', '.') ?></div>
            <div class="metric-label">Pendapatan Bulan Ini</div>
            <div class="metric-delta positive">+12.4%</div>
        </div>

        <div class="metric-card orders-card">
            <div class="metric-value"><?= $total_transaksi ?? 0 ?></div>
            <div class="metric-label">Total Pesanan</div>
            <div class="metric-delta positive">+8.1%</div>
        </div>

        <div class="metric-card users-card">
            <div class="metric-value"><?= number_format($total_pengguna ?? 0) ?></div>
            <div class="metric-label">Pengguna Aktif</div>
            <div class="metric-delta neutral">+0.3%</div>
        </div>

        <div class="metric-card products-card">
            <div class="metric-value"><?= number_format($total_produk ?? 0) ?></div>
            <div class="metric-label">Total Produk</div>
            <div class="metric-delta neutral">0.0%</div>
        </div>

        <div class="metric-card stock-card">
            <div class="metric-value"><?= $status_processing ?? 0 ?></div>
            <div class="metric-label">Sedang Diproses</div>
            <div class="metric-delta negative">Perlu Dikemas</div>
        </div>

        <div class="metric-card reviews-card">
            <div class="metric-value"><?= $status_shipped ?? 0 ?></div>
            <div class="metric-label">Sudah Dikirim</div>
            <div class="metric-delta positive">Dalam Perjalanan</div>
        </div>

      <!-- Chart Penjualan -->
        <div class="chart-card sales-chart">
            <div class="chart-header">
                <h3 class="chart-title">Penjualan (30 Hari)</h3>
                <div class="chart-actions">
                    <select class="period-selector" onchange="changePeriod(this.value)">
                        <option value="7">7H</option>
                        <option value="30" selected>30H</option>
                        <option value="90">90H</option>
                    </select>
                    <button class="btn-export" onclick="exportPDF()">PDF</button>
                </div>
            </div>
            <div class="chart-wrapper">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Chart Status Pesanan -->
        <div class="chart-card status-chart">
            <h3 class="chart-title">Status Pesanan</h3>
            <div class="chart-wrapper">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- PESANAN TERBARU -->
        <div class="table-card">
            <h3 class="section-title">Pesanan Terbaru</h3>
            <div class="table-wrapper">
                <table class="data-table compact">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th class="text-right">Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recent_transactions)): ?>
                            <?php foreach ($recent_transactions as $order): ?>
                            <tr>
                                <td class="id-col">#<?= esc(substr($order['order_id'], -8)) ?></td>
                                <td class="name-col"><?= esc($order['customer_name'] ?? 'Guest') ?></td>
                                <td class="date-col"><?= date('d M', strtotime($order['created_at'])) ?></td>
                                <td class="text-right price-col">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                <td>
                                    <?php
                                    $ds = $order['delivery_status'] ?? 'processing';
                                    $statusClass = $ds === 'processing' ? 'info' : ($ds === 'shipped' ? 'warning' : 'success');
                                    $statusText  = $ds === 'processing' ? 'Diproses' : ($ds === 'shipped' ? 'Dikirim' : 'Selesai');
                                    ?>
                                    <span class="status-badge status-<?= $statusClass ?>"><?= $statusText ?></span>
                                </td>
                                <td><a href="<?= base_url('owner/transactions/detail/' . $order['order_id']) ?>" class="action-link">Detail</a></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada pesanan</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- STOK KRITIS -->
        <div class="table-card">
            <h3 class="section-title text-danger">Stok Kritis! (≤ 10)</h3>
            <div class="table-wrapper">
                <table class="data-table compact">
                    <tbody>
                        <?php if (!empty($low_stock)): ?>
                            <?php foreach ($low_stock as $p): ?>
                            <tr>
                                <td><strong><?= esc($p['name']) ?></strong></td>
                                <td class="text-danger fw-bold">Stok: <?= $p['stock'] ?></td>
                                <td class="text-end">
                                    <a href="<?= base_url('owner/products') ?>" class="btn btn-sm btn-outline-danger">
                                        Restok
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-success py-3">
                                    Semua stok aman!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<style>
    :root {
        --primary: #1a1a1a;
        --secondary: #555;
        --success: #2e7d32;
        --danger: #d32f2f;
        --blue: #1976d2;
        --purple: #7b1fa2;
        --gray: #78909c;
        --bg: #ffffff;
        --hover: #f8f9fa;
        --border: #e0e0e0;
        --shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .dashboard-container { padding: 0.75rem; }
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.875rem;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Metric Cards */
    .metric-card {
        background: var(--bg);
        border-radius: 10px;
        padding: 1rem;
        box-shadow: var(--shadow);
        text-align: center;
        border-top: 4px solid transparent;
        transition: all 0.2s ease;
        min-height: 100px;
    }
    .metric-card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
    .revenue-card { border-top-color: var(--success); }
    .orders-card { border-top-color: var(--blue); }
    .users-card { border-top-color: var(--purple); }
    .products-card { border-top-color: var(--gray); }
    .stock-card { border-top-color: var(--danger); }
    .reviews-card { border-top-color: var(--success); }
    .metric-value { font-size: 1.5rem; font-weight: 700; color: var(--primary); margin: 0 0 0.25rem; }
    .metric-label { font-size: 0.8rem; color: var(--secondary); margin-bottom: 0.4rem; }
    .metric-delta { font-size: 0.7rem; padding: 0.2rem 0.5rem; border-radius: 4px; font-weight: 600; }
    .metric-delta.positive { background: rgba(46,125,50,0.12); color: var(--success); }
    .metric-delta.negative { background: rgba(211,47,47,0.12); color: var(--danger); }
    .metric-delta.neutral { background: rgba(85,85,85,0.08); color: var(--secondary); }

    /* Chart Cards */
    .chart-card, .table-card, .list-card {
        background: var(--bg);
        border-radius: 10px;
        box-shadow: var(--shadow);
        overflow: hidden;
        grid-column: span 2;
    }
    .full-width { grid-column: 1 / -1; }
    .chart-header {
        display: flex; justify-content: space-between; align-items: center;
        padding: 0.875rem 1rem; border-bottom: 1px solid var(--border);
        flex-wrap: wrap; gap: 0.5rem;
    }
    .chart-title, .section-title { font-size: 1rem; font-weight: 600; margin: 0; color: var(--primary); }
    .chart-actions { display: flex; gap: 0.5rem; }
    .period-selector, .btn-export {
        font-size: 0.8rem; padding: 0.4rem 0.7rem; border-radius: 6px; border: 1px solid var(--border);
    }
    .btn-export { background: var(--success); color: white; border: none; cursor: pointer; }
    .chart-wrapper { height: 260px; padding: 0.75rem; position: relative; }

    /* TABLE COMPACT – NO SCROLL */
    .table-wrapper { overflow-x: auto; padding: 0 1rem 1rem; }
    .data-table.compact { min-width: unset; font-size: 0.80rem; }
    .data-table.compact th, .data-table.compact td { padding: 0.55rem 0.45rem; }
    .data-table.compact .id-col { font-family: Consolas, monospace; font-weight: 600; min-width: 90px; }
    .data-table.compact .name-col { max-width: 110px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .data-table.compact .date-col { min-width: 68px; font-size: 0.78rem; }
    .data-table.compact .price-col { min-width: 90px; font-weight: 600; }
    .data-table th { font-size: 0.75rem; text-transform: uppercase; color: var(--secondary); }
    .data-table tbody tr:hover { background: var(--hover); }

    .status-badge { padding: 0.2rem 0.55rem; border-radius: 5px; font-size: 0.7rem; font-weight: 600; }
    .status-success { background: rgba(46,125,50,0.12); color: var(--success); }
    .status-warning { background: rgba(255,193,7,0.15); color: #b38700; }
    .status-info    { background: rgba(25,118,210,0.12); color: #1565c0; }
    .status-danger  { background: rgba(211,47,47,0.12); color: var(--danger); }
    .action-link { color: var(--blue); font-weight: 500; text-decoration: none; }
    .action-link:hover { text-decoration: underline; }

    /* LIST SEDANG DIPROSES */
    .list-items { padding: 0 1rem 1rem; display: grid; gap: 0.6rem; }
    .list-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: var(--hover); border-radius: 8px; font-size: 0.88rem; }
    .list-item.empty { justify-content: center; color: var(--secondary); font-style: italic; }
    .rank { font-weight: 700; font-size: 1.1rem; min-width: 28px; }
    .list-item .name.text-truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 600; }
    .list-item .meta { font-size: 0.76rem; color: var(--secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    /* PANDUAN ADMIN – PUTIH + BORDER HITAM */
    .guide-card {
        background: #ffffff;
        border: 1.5px solid #000000;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-top: 2rem;
        grid-column: 1 / -1;
    }
    .guide-header {
        background: #000000;
        color: #ffffff;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .guide-title { font-size: 1.15rem; font-weight: 700; margin: 0; }
    .guide-subtitle { font-size: 0.82rem; opacity: 0.9; }
    .guide-content { padding: 1.5rem; color: #1a1a1a; line-height: 1.65; }
    .guide-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin: 1.5rem 0;
        padding: 1rem;
        background: #f9f9f9;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
    }
    .guide-block h4 {
        margin: 0 0 0.75rem;
        font-size: 1.02rem;
        color: #000;
        font-weight: 600;
        border-bottom: 2px solid #000;
        padding-bottom: 0.35rem;
        display: inline-block;
    }
    .guide-block ul { margin: 0.75rem 0 0; padding-left: 1.1rem; }
    .guide-block li { margin-bottom: 0.5rem; }
    .guide-tips {
        background: #fff8e1;
        border-left: 4px solid #ff9800;
        padding: 1rem 1.25rem;
        border-radius: 0 8px 8px 0;
        margin: 1.5rem 0;
    }
    .guide-tips h4 { color: #e65100; margin: 0 0 0.75rem; font-weight: 700; }

    /* RESPONSIVE */
    @media (min-width: 640px) {
        .dashboard-grid { grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .metric-value { font-size: 1.7rem; }
    }
    @media (min-width: 1024px) {
        .dashboard-grid { grid-template-columns: repeat(4, 1fr); }
        .chart-card, .table-card, .list-card { grid-column: span 2; }
        .chart-wrapper { height: 300px; }
    }
    @media (min-width: 1280px) {
        .dashboard-grid { grid-template-columns: repeat(6, 1fr); }
        .metric-card { grid-column: span 1; }
        .chart-card.sales-chart { grid-column: span 4; }
        .chart-card.status-chart { grid-column: span 2; }
        .table-card:not(.full-width), .list-card { grid-column: span 3; }
    }
    @media (max-width: 480px) {
        .metric-value { font-size: 1.4rem; }
        .chart-wrapper { height: 220px; }
        .data-table.compact { font-size: 0.76rem; }
        .data-table.compact th, .data-table.compact td { padding: 0.5rem 0.35rem; }
        .data-table.compact .name-col { max-width: 90px; }
        .guide-content { padding: 1.25rem; font-size: 0.94rem; }
        .guide-header { flex-direction: column; text-align: center; }
    }
    @media (min-width: 768px) {
        .guide-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
    }
    @media (min-width: 1024px) {
        .guide-grid { grid-template-columns: repeat(3, 1fr); }
    }
</style>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Grafik Penjualan
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode($chart_labels ?? []) ?>,
                datasets: [{
                    data: <?= json_encode($chart_data ?? []) ?>,
                    borderColor: '#2e7d32',
                    backgroundColor: 'rgba(46,125,50,0.08)',
                    borderWidth: 3,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: '#f0f0f0' } }
                }
            }
        });

        // Donut Status Pesanan
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($order_status_labels ?? []) ?>,
                datasets: [{
                    data: <?= json_encode($order_status_data ?? []) ?>,
                    backgroundColor: ['#f59e0b', '#1976d2', '#7b1fa2', '#d32f2f'],
                    borderWidth: 0,
                    cutout: '70%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    });
</script>

<?= $this->endSection() ?>