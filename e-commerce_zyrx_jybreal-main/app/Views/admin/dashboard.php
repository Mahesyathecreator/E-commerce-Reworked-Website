<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="dashboard-container">
    <div class="dashboard-grid">

        <!-- Metric Cards (6 cards) -->

         <div class="metric-card revenue-card" data-bs-toggle="modal" data-bs-target="#modalRevenue" style="cursor:pointer;">
            <div class="metric-value">Rp <?= number_format($total_revenue, 0, ',', '.') ?></div>
            <div class="metric-label">Pendapatan Bulan Ini</div>
            <div class="metric-delta positive">+12.4%</div>
        </div>

        <div class="metric-card orders-card" data-bs-toggle="modal" data-bs-target="#modalOrders" style="cursor:pointer;">
            <div class="metric-value"><?= $total_orders ?></div>
            <div class="metric-label">Total Pesanan</div>
            <div class="metric-delta positive">+8.1%</div>
        </div>

        <div class="metric-card users-card" data-bs-toggle="modal" data-bs-target="#modalCustomers" style="cursor:pointer;">
            <div class="metric-value"><?= $total_users ?></div>
            <div class="metric-label">Pengguna Aktif</div>
            <div class="metric-delta neutral">+0.3%</div>
        </div>

        <div class="metric-card products-card" data-bs-toggle="modal" data-bs-target="#modalProducts" style="cursor:pointer;">
            <div class="metric-value"><?= $total_products ?></div>
            <div class="metric-label">Total Produk</div>
            <div class="metric-delta neutral">0.0%</div>
        </div>

        <div class="metric-card stock-card" data-bs-toggle="modal" data-bs-target="#modalProcessing" style="cursor: pointer;">
            <div class="metric-value"><?= $processing_count ?? 0 ?></div>
            <div class="metric-label">Sedang Diproses</div>
            <div class="metric-delta negative">Perlu Dikemas</div>
        </div>

        <div class="metric-card reviews-card" data-bs-toggle="modal" data-bs-target="#modalShipped" style="cursor: pointer;">
            <div class="metric-value"><?= $shipped_count ?? 0 ?></div>
            <div class="metric-label">Sudah Dikirim</div>
            <div class="metric-delta positive">Dalam Perjalanan</div>
        </div>

        <!-- Modal: Sedang Diproses -->
<div class="modal fade" id="modalProcessing" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-danger">
                <h5 class="modal-title">Sedang Diproses – Perlu Dikemas (<?= $processing_count ?>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($processing_orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Waktu Order</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($processing_orders as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                                <td><a href="<?= base_url('admin/transactions/detail/'.$o['order_id']) ?>" class="btn btn-sm btn-outline-warning">Proses Sekarang</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5 text-success fw-bold">Semua pesanan sudah diproses!</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Sudah Dikirim -->
<div class="modal fade" id="modalShipped" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-success">
                <h5 class="modal-title">Sudah Dikirim – Dalam Perjalanan (<?= $shipped_count ?>)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($shipped_orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal Dikirim</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($shipped_orders as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><?= $o['updated_at'] ? date('d M Y H:i', strtotime($o['updated_at'])) : '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5 text-muted">Belum ada pesanan yang dikirim.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Selesai (Bonus Keren) -->
<div class="modal fade" id="modalDelivered" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Pesanan Selesai – Sudah Diterima (<?= $delivered_count ?>)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($delivered_orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal Selesai</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($delivered_orders as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><?= $o['delivered_at'] ? date('d M Y H:i', strtotime($o['delivered_at'])) : date('d M Y H:i', strtotime($o['updated_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5 text-muted">Belum ada pesanan selesai.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- 1. Modal Pendapatan Bulan Ini -->
<div class="modal fade" id="modalRevenue" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-success">
                <h5>Pendapatan Bulan Ini – Rp <?= number_format($total_revenue, 0, ',', '.') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal</th></tr></thead>
                        <tbody>
                            <?php foreach ($monthly_orders as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. Modal Total Pesanan -->
<div class="modal fade" id="modalOrders" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-primary">
                <h5>Total Pesanan (<?= $total_orders ?>)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Status Pengiriman</th></tr></thead>
                        <tbody>
                            <?php foreach ($all_paid_orders as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><span class="badge bg-<?= $o['delivery_status']=='processing'?'warning':($o['delivery_status']=='shipped'?'primary':'success') ?>">
                                    <?= ucfirst($o['delivery_status']) ?>
                                </span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Modal Pengguna Aktif -->
<div class="modal fade" id="modalCustomers" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-purple" style="">
                <h5>Pengguna Aktif (<?= $total_users ?> Pelanggan)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Total Belanja</th><th>Bergabung</th></tr></thead>
                        <tbody>
                            <?php foreach ($active_customers as $c): ?>
                            <tr>
                                <td><?= esc($c['nama_lengkap'] ?? $c['email']) ?></td>
                                <td><?= esc($c['email']) ?></td>
                                <td>Rp <?= number_format($c['total_spent'], 0, ',', '.') ?></td>
                                <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. Modal Total Produk -->
<div class="modal fade" id="modalProducts" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-secondary">
                <h5>Daftar Produk (<?= $total_products ?> Item)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Gambar</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($all_products as $p): ?>
                            <tr>
                                <td><img src="<?= base_url('uploads/products/'.$p['image']) ?>" width="50" class="rounded"></td>
                                <td><?= esc($p['name']) ?></td>
                                <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                                <td><?= $p['stock'] ?></td>
                                <td><span class="badge bg-<?= $p['stock']>0?'success':'danger' ?>"><?= $p['stock']>0?'Tersedia':'Habis' ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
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

        <!-- PESANAN TERBARU – SUDAH RAPAT & NO SCROLL -->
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
                        <?php if (!empty($recent_orders)): ?>
                            <?php foreach ($recent_orders as $order): ?>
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
                                <td><a href="<?= base_url('admin/transactions/detail/' . $order['order_id']) ?>" class="action-link">Detail</a></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada pesanan</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SEDANG DIPROSES – SUDAH RAPAT & NO SCROLL -->
        <div class="list-card">
            <h3 class="section-title">Sedang Diproses</h3>
            <div class="list-items">
                <?php if (!empty($processing_orders)): ?>
                    <?php foreach ($processing_orders as $i => $o): ?>
                    <div class="list-item">
                        <div class="rank">#<?= $i + 1 ?></div>
                        <div class="info" style="flex:1;min-width:0;">
                            <div class="name text-truncate">#<?= esc($o['order_id']) ?> - <?= esc($o['customer_name'] ?? 'Guest') ?></div>
                            <div class="meta">Rp <?= number_format($o['total'], 0, ',', '.') ?> • <?= date('H:i', strtotime($o['created_at'])) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="list-item empty">Semua pesanan sudah diproses</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- MENUNGGU PEMBAYARAN – SUDAH RAPAT & NO SCROLL -->

        <link rel="stylesheet" href="path-ke-file-ini.css">
        <div class="table-khusus">
            <h3 class="section-title">Menunggu Pembayaran Pelanggan</h3>
            <div class="table-wrapper">
                <table class="data-table compact">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>ID Order</th>
                            <th>Pelanggan</th>
                            <th class="text-right">Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pending_orders)): ?>
                            <?php foreach ($pending_orders as $o): ?>
                            <tr>
                                <td class="date-col"><?= date('d M H:i', strtotime($o['created_at'])) ?></td>
                                <td class="id-col"><strong>#<?= esc(substr($o['order_id'], -10)) ?></strong></td>
                                <td class="name-col"><?= esc($o['customer_name'] ?? 'Guest') ?></td>
                                <td class="text-right price-col">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><span class="status-badge status-danger">PENDING</span></td>
                                <td><a href="<?= base_url('admin/transactions/detail/' . $o['order_id']) ?>" class="action-link">Lihat</a></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada order pending</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PANDUAN ADMIN – VERSI PUTIH BERSIH + BORDER HITAM -->
        <div class="guide-card full-width">
            <div class="guide-header">
                <h3 class="guide-title">PANDUAN ADMIN PANEL – SUPER SIMPLE</h3>
                <span class="guide-subtitle">(R&B ENTERPRICE CO)</span>
            </div>
            <div class="guide-content">
                <div class="guide-grid">
                    <div class="guide-block"><h4>1. Dashboard (Halaman Utama)</h4><ul><li>Lihat berapa order yang harus dipacking hari ini → kotak “Sedang Diproses”</li><li>Lihat order yang sudah dikirim → kotak “Sudah Dikirim”</li><li>Mau laporan bulanan? → klik tombol <strong>PDF</strong> di kanan atas chart → pilih 30 hari → download</li></ul></div>
                    <div class="guide-block"><h4>2. Produk</h4><ul><li>Lihat semua produk → menu <strong>Produk</strong></li><li>Tambah produk baru → tombol “Tambah Produk”</li><li><strong>Wajib isi:</strong> Nama, Harga, Stok, SKU, Gender, Foto (crop dulu!)</li><li>Edit / Hapus → langsung dari tabel</li></ul></div>
                    <div class="guide-block"><h4>3. Kategori</h4><ul><li>Tambah/edit/hapus → menu <strong>Kategori</strong></li><li>Tidak bisa hapus kalau masih ada produk yang pakai kategori itu</li></ul></div>
                    <div class="guide-block"><h4>4. Staff / Pengguna</h4><ul><li>Menu <strong>Pengguna</strong> → hanya kelola Admin, Owner, Pegawai</li><li>Tambah staff baru → tombol “Tambah Pengguna”</li><li>Bisa non-aktifkan atau hapus staff</li><li><strong>Tidak bisa hapus diri sendiri</strong></li></ul></div>
                    <div class="guide-block"><h4>5. Transaksi</h4><ul><li>Lihat semua order (termasuk yang belum dibayar)</li><li>Klik nomor order → lihat detail + alamat customer</li></ul></div>
                    <div class="guide-block"><h4>6. Profil Saya</h4><ul><li>Ganti foto, nama, password, no HP, alamat</li><li><strong>Selalu crop foto dulu</strong> sebelum simpan</li></ul></div>
                </div>
                <div class="guide-tips">
                    <h4>Tips Harian (WAJIB!)</h4>
                    <ul>
                        <li>Pagi buka Dashboard → langsung tahu harus packing berapa</li>
                        <li>Prioritas = order yang paling lama di “Sedang Diproses”</li>
                        <li>Upload foto produk/profil <strong>selalu di-crop dulu</strong></li>
                        <li>SKU harus unik & mudah diingat</li>
                        <li>Mau laporan ke owner? Pakai tombol <strong>Ekspor PDF</strong></li>
                    </ul>
                </div>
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


    /* ==========================
   TABLE KHUSUS - Styling Lengkap
   ========================== */
.table-khusus {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin: 20px 0;
    width: 610%;                    /* Lebar penuh container */
    max-width: 1200px;              /* Batas maksimal lebar (bisa diubah) */
    margin-left: auto;
    margin-right: auto;
}

.table-khusus .section-title {
    margin: 0;
    padding: 20px 25px 15px;
    font-size: 1.35rem;
    font-weight: 600;
    color: #2d3748;
    border-bottom: 1px solid #e2e8f0;
}

/* Wrapper agar tabel bisa scroll horizontal di mobile + batas tinggi */
.table-wrapper {
    overflow-x: auto;               /* Scroll horizontal kalau tabel kepotong */
    overflow-y: auto;               /* Scroll vertikal kalau terlalu banyak baris */
    max-height: 600px;              /* <<< Tinggi maksimal tabel (ubah sesuka hati) */
    border-radius: 0 0 12px 12px;
}

/* Tabel utama */
.data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14.5px;
    min-width: 800px;               /* Agar tetap lebar meski di mobile */
}

/* Header tabel */
.data-table thead th {
    padding: 14px 12px;
    text-align: left;
    font-weight: 600;
    position: sticky;
    top: 0;
    z-index: 10;
    white-space: nowrap;
}

.data-table thead th.text-right {
    text-align: right;
}

/* Baris body */
.data-table tbody tr {
    transition: all 0.25s ease;
}

.data-table tbody tr:nth-child(even) {
    background-color: #f8fafc;
}

.data-table tbody tr:hover {
    background-color: #e6fffa;
    transform: scale(1.005);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

/* Sel tabel */
.data-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #e2e8f0;
    color: #2d3748;
}

.data-table td.text-right {
    text-align: right;
    font-weight: 600;
}

/* Kolom khusus */
.date-col   { width: 110px; }
.id-col     { font-family: 'Courier New', monospace; }
.price-col  { font-weight: 600; color: #e53e3e; }
.name-col   { max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* Badge status */
.status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.status-danger {
    background: #fed7d7;
    color: #c53030;
}

/* Tombol aksi */
.action-link {
    color: #3182ce;
    font-weight: 600;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    transition: all 0.2s;
}

.action-link:hover {
    background: #bee3f8;
    color: #2b6cb0;
}

/* Empty state */
.text-center.text-muted {
    color: #a0aec0 !important;
    font-style: italic;
}

/* Responsif untuk layar sangat kecil */
@media (max-width: 640px) {
    .table-khusus .section-title {
        font-size: 1.2rem;
        padding: 15px;
    }
    
    .data-table {
        font-size: 13.5px;
    }
    
    .data-table td,
    .data-table th {
        padding: 10px 8px;
    }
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
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode($sales_labels ?? []) ?>,
                datasets: [{
                    data: <?= json_encode($sales_data ?? []) ?>,
                    borderColor: '#2e7d32',
                    backgroundColor: 'rgba(46,125,50,0.08)',
                    borderWidth: 2.5,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                    y: { beginAtZero: true, grid: { color: '#f0f0f0' }, ticks: { font: { size: 10 } } }
                }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($order_status_labels ?? []) ?>,
                datasets: [{
                    data: <?= json_encode($order_status_data ?? []) ?>,
                    backgroundColor: ['#2e7d32', '#1976d2', '#7b1fa2', '#d32f2f'],
                    borderWidth: 0,
                    cutout: '70%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { padding: 12, font: { size: 10 } } } }
            }
        });
    });

    function changePeriod(val) {
        location.href = location.pathname + '?period=' + val;
    }
    function exportPDF() {
        const period = document.querySelector('.period-selector').value;
        location.href = '<?= base_url('admin/dashboard/export_pdf') ?>?period=' + period;
    }
</script>

<style>
    .metric-card { cursor: default; }
    .metric-card[data-bs-toggle="modal"] { 
        cursor: pointer !important; 
        transition: all 0.3s ease;
    }
    .metric-card[data-bs-toggle="modal"]:hover { 
        transform: translateY(-8px) scale(1.03); 
        box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important; 
    }
    .success-card { border-top-color: #2e7d32; }
    .success-card .metric-delta { background: rgba(46,125,50,0.15); color: #2e7d32; }
</style>

<?= $this->endSection() ?>