<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Manajemen Transaksi</h1>
        <p class="text-muted mb-0">Pantau status pengiriman dan riwayat pesanan</p>
    </div>
</div>

<!-- ==================== 3 CARD PREMIUM ==================== -->
<div class="row g-4 mb-5">
    <!-- Diproses -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden stat-card" data-bs-toggle="modal" data-bs-target="#modalProcessing" style="cursor:pointer;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-medium mb-1">Sedang Diproses</h6>
                        <h2 class="mb-0 fw-bold text-warning"><?= $processing_count ?></h2>
                        <small class="text-warning">Perlu dikemas & dikirim</small>
                    </div>
                    <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-box-seam fs-2"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-warning py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-medium">Lihat Daftar</span>
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Dikirim -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden stat-card" data-bs-toggle="modal" data-bs-target="#modalShipped" style="cursor:pointer;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-medium mb-1">Sedang Dikirim</h6>
                        <h2 class="mb-0 fw-bold text-primary"><?= $shipped_count ?></h2>
                        <small class="text-primary">Dalam perjalanan</small>
                    </div>
                    <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-truck fs-2"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-primary py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-medium">Lihat Daftar</span>
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Selesai -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden stat-card" data-bs-toggle="modal" data-bs-target="#modalDelivered" style="cursor:pointer;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-medium mb-1">Selesai</h6>
                        <h2 class="mb-0 fw-bold text-success"><?= $delivered_count ?></h2>
                        <small class="text-success">Sudah diterima pelanggan</small>
                    </div>
                    <div class="icon-circle bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle-fill fs-2"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-success py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-medium">Lihat Riwayat</span>
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 20px 40px rgba(0,0,0,0.15)!important; }
.icon-circle { width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.rounded-4 { border-radius: 1rem !important; }
</style>

<!-- ==================== TABEL SEMUA TRANSAKSI ==================== -->
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body">
        <h5 class="mb-3">Semua Transaksi</h5>
        <?php if (!empty($orders)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID Order</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pengiriman</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                        <td><?= esc($o['customer_name'] ?? 'Guest') ?></td>
                        <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-<?= $o['status']=='paid'?'success':'warning' ?>"><?= ucfirst($o['status']) ?></span></td>
                        <td>
                            <span class="badge bg-<?= $o['delivery_status']=='processing'?'warning':($o['delivery_status']=='shipped'?'primary':'success') ?>">
                                <?= ucfirst($o['delivery_status']) ?>
                            </span>
                        </td>
                        <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                        <td>
                            <a href="<?= base_url('admin/transactions/detail/'.$o['order_id']) ?>" class="btn btn-sm btn-outline-dark">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="text-center text-muted py-5">Belum ada transaksi.</p>
        <?php endif; ?>
    </div>
</div>

<!-- ==================== MODAL DIPROSES ==================== -->
<div class="modal fade" id="modalProcessing" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-warning">
                <h5 class="modal-title"><i class="bi bi-box-seam me-2"></i> Sedang Diproses (<?= $processing_count ?>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($processing_orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach ($processing_orders as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                                <td><a href="<?= base_url('admin/transactions/detail/'.$o['order_id']) ?>" class="btn btn-sm btn-warning">Proses</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-center py-5 text-muted">Semua pesanan sudah diproses!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL DIKIRIM & SELESAI (sama seperti atas, ganti variabel saja) -->
<!-- Dikirim -->
<div class="modal fade" id="modalShipped" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-primary">
                <h5 class="modal-title"><i class="bi bi-truck me-2"></i> Sedang Dikirim (<?= $shipped_count ?>)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($shipped_orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal Dikirim</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach ($shipped_orders as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><?= $o['updated_at'] ? date('d M Y H:i', strtotime($o['updated_at'])) : '-' ?></td>
                                <td><a href="<?= base_url('admin/transactions/detail/'.$o['order_id']) ?>" class="btn btn-sm btn-primary">Lacak</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?><p class="text-center py-5 text-muted">Tidak ada pesanan yang sedang dikirim.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Selesai -->
<div class="modal fade" id="modalDelivered" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-success">
                <h5 class="modal-title"><i class="bi bi-check-circle-fill me-2"></i> Selesai (<?= $delivered_count ?>)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($delivered_orders)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal Selesai</th></tr></thead>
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
                <?php else: ?><p class="text-center py-5 text-muted">Belum ada pesanan selesai.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>