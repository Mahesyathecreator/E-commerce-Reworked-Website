<?= $this->extend('layout/pegawai_layout') ?>
<?= $this->section('page_title') ?>Dashboard Pegawai<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --primary: #4361ee;
        --success: #2ecc71;
        --warning: #f39c12;
        --danger: #e74c3c;
        --dark: #2c3e50;
        --light: #f8f9fa;
        --gray-100: #f1f3f5;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .dashboard-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .dashboard-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .stat-card {
        background: white;
        padding: 1.8rem;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.07);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%;
        height: 5px;
    }

    .stat-processing::before { background: var(--warning); }
    .stat-shipped::before   { background: var(--primary); }
    .stat-delivered::before { background: var(--success); }
    .stat-sales::before     { background: linear-gradient(90deg, #11998e, #38ef7d); }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin-bottom: 1rem;
    }

    .urgent-header {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        border-radius: 12px 12px 0 0;
    }

    .table-modern tbody tr {
        transition: all 0.2s ease;
    }

    .table-modern tbody tr:hover {
        background-color: #fff5f5 !important;
        transform: scale(1.01);
    }

    .badge-status {
        padding: 0.5em 1em;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-action {
        border-radius: 50px;
        padding: 0.5rem 1.2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(231, 76, 60, 0.3);
    }

    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
        color: #95a5a6;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <!-- Header -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="display-6 fw-bold text-dark mb-2">
                Dashboard Pegawai
            </h2>
            <p class="text-muted lead">Selamat datang kembali! Berikut ringkuman aktivitas hari ini — <?= date('d F Y') ?></p>
        </div>
    </div>

    <!-- STATISTIK UTAMA -->
<!-- ==================== 4 CARD STATISTIK (SUDAH BISA DIKLIK + MODAL) ==================== -->
<div class="row g-4 mb-5">

    <!-- 1. Sedang Diproses -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-processing" 
             data-bs-toggle="modal" 
             data-bs-target="#modalProcessing" 
             style="cursor: pointer;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-icon bg-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h3 class="mb-1 fw-bold text-dark"><?= number_format($processing_count ?? 0) ?></h3>
                    <p class="mb-0 text-muted fw-medium">Sedang Diproses</p>
                </div>
                <i class="bi bi-arrow-right-circle text-warning fs-1 opacity-25"></i>
            </div>
        </div>
    </div>

    <!-- 2. Sudah Dikirim -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-shipped" 
             data-bs-toggle="modal" 
             data-bs-target="#modalShipped" 
             style="cursor: pointer;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-icon bg-primary">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h3 class="mb-1 fw-bold text-dark"><?= number_format($shipped_count ?? 0) ?></h3>
                    <p class="mb-0 text-muted fw-medium">Sudah Dikirim</p>
                </div>
                <i class="bi bi-send-check text-primary fs-1 opacity-25"></i>
            </div>
        </div>
    </div>

    <!-- 3. Sampai Tujuan -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-delivered" 
             data-bs-toggle="modal" 
             data-bs-target="#modalDelivered" 
             style="cursor: pointer;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-icon bg-success">
                        <i class="bi bi-check2-all"></i>
                    </div>
                    <h3 class="mb-1 fw-bold text-dark"><?= number_format($delivered_count ?? 0) ?></h3>
                    <p class="mb-0 text-muted fw-medium">Sampai Tujuan</p>
                </div>
                <i class="bi bi-trophy text-success fs-1 opacity-25"></i>
            </div>
        </div>
    </div>

    <!-- 4. Penjualan Hari Ini -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-sales" 
             data-bs-toggle="modal" 
             data-bs-target="#modalTodaySales" 
             style="cursor: pointer;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <h3 class="mb-1 fw-bold text-dark">Rp <?= number_format($today_sales ?? 0, 0, ',', '.') ?></h3>
                    <p class="mb-0 text-muted fw-medium">Penjualan Hari Ini</p>
                </div>
                <i class="bi bi-graph-up-arrow text-success fs-1 opacity-25"></i>
            </div>
        </div>
    </div>

</div>
<!-- AKHIR 4 CARD -->

<!-- ==================== MODAL-MODAL (PASTIKAN DATA SUDAH DIKIRIM DARI CONTROLLER) ==================== -->

<!-- Modal: Sedang Diproses -->
<div class="modal fade" id="modalProcessing" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-warning">
                <h5 class="modal-title fw-bold">
                    Sedang Diproses – Perlu Dikemas (<?= count($modal_processing ?? []) ?>)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($modal_processing)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Waktu Order</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($modal_processing as $o): ?>
                                <tr>
                                    <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                    <td><?= esc($o['customer_name'] ?? 'Guest') ?></td>
                                    <td class="text-danger fw-bold">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                    <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= base_url('pegawai/transactions/detail/'.$o['order_id']) ?>" 
                                           class="btn btn-sm btn-danger">Proses</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-success fw-bold fs-4">
                        Semua pesanan sudah diproses!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Sudah Dikirim -->
<div class="modal fade" id="modalShipped" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-primary">
                <h5 class="modal-title fw-bold">
                    Sudah Dikirim – Dalam Perjalanan (<?= count($modal_shipped ?? []) ?>)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($modal_shipped)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal Dikirim</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($modal_shipped as $o): ?>
                                <tr>
                                    <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                    <td><?= esc($o['customer_name'] ?? 'Guest') ?></td>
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

<!-- Modal: Sampai Tujuan -->
<div class="modal fade" id="modalDelivered" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-success">
                <h5 class="modal-title fw-bold">
                    Pesanan Selesai – Sudah Diterima (<?= count($modal_delivered ?? []) ?>)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($modal_delivered)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal Selesai</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($modal_delivered as $o): ?>
                                <tr>
                                    <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                    <td><?= esc($o['customer_name'] ?? 'Guest') ?></td>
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

<!-- Modal: Penjualan Hari Ini -->
<div class="modal fade" id="modalTodaySales" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-dark" style="background:;">
                <h5 class="modal-title fw-bold">Penjualan Hari Ini – <?= date('d F Y') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-5">
                <h1 class="display-4 fw-bold text-success">
                    Rp <?= number_format($today_sales ?? 0, 0, ',', '.') ?>
                </h1>
                <p class="lead text-muted">Total penjualan hari ini (sudah lunas)</p>
                <?php if (!empty($modal_pending ?? [])): ?>
                <hr>
                <p class="text-danger fw-bold mb-2">
                    Menunggu Pembayaran: <?= count($modal_pending) ?> order
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Sampai Tujuan -->
<div class="modal fade" id="modalDelivered" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Pesanan Selesai – Sudah Diterima (<?= count($modal_delivered) ?>)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($modal_delivered)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal Selesai</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modal_delivered as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name'] ?? 'Guest') ?></td>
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

<!-- MODAL: Menunggu Pembayaran -->
<div class="modal fade" id="modalTodaySales" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                <h5 class="modal-title">Penjualan Hari Ini – <?= date('d F Y') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-4 bg-light text-center">
                    <h2 class="text-success fw-bold">Rp <?= number_format($today_sales, 0, ',', '.') ?></h2>
                    <p class="text-muted">Total penjualan hari ini (sudah lunas)</p>
                </div>
                <?php if (!empty($modal_pending)): ?>
                <div class="p-4">
                    <h6 class="text-danger fw-bold">Menunggu Pembayaran (<?= count($modal_pending) ?> order)</h6>
                    <div class="table-responsive mt-3">
                        <table class="table table-sm table-hover">
                            <thead><tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Waktu</th></tr></thead>
                            <tbody>
                                <?php foreach ($modal_pending as $o): ?>
                                <tr>
                                    <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                    <td><?= esc($o['customer_name'] ?? 'Guest') ?></td>
                                    <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                    <td><?= date('H:i', strtotime($o['created_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

    <div class="row g-5">
        <!-- PERLU DIPROSES SEKARANG (PRIORITAS TERTINGGI) -->
        <div class="col-lg-7">
            <div class="card dashboard-card border-0">
                <div class="card-header urgent-header d-flex justify-content-between align-items-center py-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-exclamation-triangle-fill me-3"></i>
                        PERLU DIPROSES SEKARANG 
                        <span class="badge bg-light text-danger fs-6 ms-2"><?= $need_process_now ?? 0 ?></span>
                    </h5>
                    <a href="<?= base_url('pegawai/transactions') ?>" class="btn btn-light btn-sm rounded-pill px-4">
                        <i class="bi bi-list-ul me-2"></i>Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($need_process_orders)): ?>
                        <div class="table-responsive">
                            <table class="table table-modern table-hover mb-0 align-middle">
                                <tbody>
                                    <?php foreach ($need_process_orders as $o): ?>
                                    <tr class="border-start border-danger border-4">
                                        <td width="90" class="text-muted small fw-medium">
                                            <?= date('H:i', strtotime($o['created_at'])) ?>
                                        </td>
                                        <td class="fw-bold text-danger">#<?= esc($o['order_id']) ?></td>
                                        <td class="text-dark"><?= esc($o['customer_name'] ?? 'Guest') ?></td>
                                        <td class="text-end fw-bold text-danger">
                                            Rp <?= number_format($o['total'], 0, ',', '.') ?>
                                        </td>
                                        <td width="130">
                                            <a href="<?= base_url('pegawai/transactions/detail/' . $o['order_id']) ?>"
                                               class="btn btn-danger btn-action btn-sm shadow-sm">
                                                <i class="bi bi-box-arrow-in-right me-1"></i> Proses
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-check2-all"></i>
                            <h4 class="mt-3 text-success fw-bold">Semua Pesanan Sudah Diproses!</h4>
                            <p class="text-muted">Kerja bagus! Tidak ada yang tertunda saat ini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- AKTIVITAS TERBARU -->
        <div class="col-lg-5">
            <div class="card dashboard-card border-0">
                <div class="card-header bg-dark text-white d-flex align-items-center py-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history me-3"></i>Aktivitas Terbaru
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($recent_orders)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recent_orders as $o): 
                                $ds = $o['delivery_status'] ?? 'processing';
                                $status_text = $ds === 'processing' ? 'Diproses' : ($ds === 'shipped' ? 'Dikirim' : 'Selesai');
                                $status_color = $ds === 'processing' ? 'warning' : ($ds === 'shipped' ? 'primary' : 'success');
                            ?>
                            <div class="list-group-item px-4 py-3">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted"><?= date('H:i', strtotime($o['created_at'])) ?></small>
                                        <h6 class="mb-1 fw-bold">#<?= esc($o['order_id']) ?> - <?= esc($o['customer_name'] ?? 'Guest') ?></h6>
                                        <small class="text-success fw-bold">Rp <?= number_format($o['total'], 0, ',', '.') ?></small>
                                    </div>
                                    <span class="badge bg-<?= $status_color ?> badge-status text-white">
                                        <?= $status_text ?>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h5 class="mt-3 text-muted">Belum ada aktivitas hari ini</h5>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>






    <!-- MENUNGGU PEMBAYARAN (PENDING) -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card dashboard-card border-0">
                <div class="card-header d-flex justify-content-between align-items-center py-4" 
                     style="background: linear-gradient(135deg, #8e2de2, #4a00e0); color: white;">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clock-fill me-3"></i>
                        Menunggu Pembayaran Pelanggan 
                        <span class="badge bg-light text-dark fs-6 ms-2"><?= $pending_count ?> order</span>
                    </h5>
                    <small class="opacity-90">Otomatis expired dalam 24 jam</small>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($pending_orders)): ?>
                        <div class="table-responsive">
                            <table class="table table-modern table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="100" class="text-muted small">Waktu</th>
                                        <th>Order ID</th>
                                        <th>Pelanggan</th>
                                        <th class="text-end">Total</th>
                                        <th width="140" class="text-center text-dark">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pending_orders as $o): ?>
                                    <tr class="border-start border-purple border-4" 
                                        style="border-left-color: #8e2de2 !important;">
                                        <td class="small text-muted">
                                            <?= date('H:i', strtotime($o['created_at'])) ?>
                                            <div class="text-muted opacity-75" style="font-size: 0.7rem;">
                                                <?= date('d/m', strtotime($o['created_at'])) ?>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-primary">#<?= esc($o['order_id']) ?></td>
                                        <td><?= esc($o['customer_name'] ?? 'Guest') ?></td>
                                        <td class="text-end fw-bold text-dark">
                                            Rp <?= number_format($o['total'], 0, ',', '.') ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-gradient bg-purple text-dark px-3 py-2" 
                                                  style="background: linear-gradient(135deg, #8e2de2, #4a00e0);">
                                                <i class="bi bi-hourglass-split me-1"></i> Pending
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-check2-circle text-success"></i>
                            <h5 class="mt-3 text-success fw-bold">Tidak Ada Order Pending!</h5>
                            <p class="text-muted">Semua pelanggan langsung bayar. Keren!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div> <!-- penutup container-fluid -->


<?= $this->endSection() ?>