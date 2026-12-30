<?= $this->extend('layout/pegawai_layout') ?>
<?= $this->section('page_title') ?>Transaksi & Pesanan<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --black: #0f172a;
        --gray-900: #1e293b;
        --gray-800: #334155;
        --gray-100: #f8fafc;
        --white: #ffffff;
        --warning: #f59e0b;
        --info: #3b82f6;
        --success: #10b981;
        --danger: #ef4444;
    }

    body {
        background: #f1f5f9;
        color: var(--black);
        font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
    }

    .page-header {
        border-bottom: 3px solid var(--gray-900);
        padding-bottom: 1.5rem;
        margin-bottom: 3rem;
    }

    .page-header h2 {
        font-weight: 800;
        letter-spacing: -0.8px;
        color: var(--gray-900);
    }

    /* CARD STATISTIK — PREMIUM & ELEGAN */
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 2rem 1.8rem;
        height: 100%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e2e8f0;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%;
        height: 5px;
        background: var(--color);
        border-radius: 20px 20px 0 0;
    }

    .stat-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 24px 50px rgba(0,0,0,0.15);
        border-color: var(--color);
    }

    .stat-processing::before { --color: #fbbf24; }
    .stat-shipped::before    { --color: #60a5fa; }
    .stat-delivered::before  { --color: #34d399; }

    .stat-icon {
        width: 68px;
        height: 68px;
        border-radius: 20px;
        background: var(--color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.9rem;
        margin-bottom: 1.2rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .stat-processing .stat-icon { background: linear-gradient(135deg, #fbbf24, #f59e0b); }
    .stat-shipped    .stat-icon { background: linear-gradient(135deg, #60a5fa, #3b82f6); }
    .stat-delivered  .stat-icon { background: linear-gradient(135deg, #34d399, #10b981); }

    .stat-number {
        font-size: 2.8rem;
        font-weight: 800;
        letter-spacing: -1.5px;
        color: var(--gray-900);
        margin: 0.4rem 0;
    }

    .stat-label {
        font-size: 0.98rem;
        color: #64748b;
        font-weight: 600;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }

    .stat-card .arrow {
        opacity: 0;
        transition: all 0.3s ease;
    }

    .stat-card:hover .arrow {
        opacity: 0.4;
        transform: translateX(10px);
    }

    /* TABEL */
    .table-mono {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(0,0,0,0.1);
    }

    .table-mono thead th {
        background: var(--black);
        color: white;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.82rem;
        letter-spacing: 1.2px;
        padding: 1.2rem;
    }

    .table-mono tbody tr:hover {
        background-color: #f8fafc !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .badge-status {
        padding: 0.6em 1.2em;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.84rem;
        min-width: 100px;
    }

    .badge-paid { background: var(--black); color: white; }
    .badge-processing { background: #fffbeb; color: var(--warning); border: 1.5px solid var(--warning); }
    .badge-shipped    { background: #dbeafe; color: var(--info);    border: 1.5px solid var(--info); }
    .badge-delivered  { background: #d1fae5; color: var(--success); border: 1.5px solid var(--success); }

    .btn-detail {
        background: transparent;
        color: var(--black);
        border: 2.5px solid var(--black);
        border-radius: 50px;
        padding: 0.7rem 1.8rem;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-detail:hover {
        background: var(--black);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.22);
    }

    .empty-state {
        padding: 7rem 2rem;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 5.5rem;
        opacity: 0.2;
        margin-bottom: 1.5rem;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-5">

    <div class="page-header mb-5">
        <h2 class="display-6 fw-bold">Transaksi & Pesanan Lunas</h2>
        <p class="lead text-muted">Kelola semua pesanan yang sudah dibayar dengan cepat dan mudah</p>
    </div>

    <!-- 3 CARD STATISTIK PREMIUM -->
    <div class="row g-5 mb-5">
        <!-- Sedang Diproses -->
        <div class="col-xl-4 col-md-6">
            <div class="stat-card stat-processing" data-bs-toggle="modal" data-bs-target="#modalProcessingTrans" style="cursor: pointer;">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                        <div class="stat-number"><?= number_format($count_processing ?? 0) ?></div>
                        <div class="stat-label">Sedang Diproses</div>
                    </div>
                    <i class="bi bi-arrow-right-circle fs-1 text-warning arrow"></i>
                </div>
            </div>
        </div>

        <!-- Sudah Dikirim -->
        <div class="col-xl-4 col-md-6">
            <div class="stat-card stat-shipped" data-bs-toggle="modal" data-bs-target="#modalShippedTrans" style="cursor: pointer;">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-icon"><i class="bi bi-truck"></i></div>
                        <div class="stat-number"><?= number_format($count_shipped ?? 0) ?></div>
                        <div class="stat-label">Sudah Dikirim</div>
                    </div>
                    <i class="bi bi-send-check fs-1 text-primary arrow"></i>
                </div>
            </div>
        </div>

        <!-- Sampai Tujuan -->
        <div class="col-xl-4 col-md-12">
            <div class="stat-card stat-delivered" data-bs-toggle="modal" data-bs-target="#modalDeliveredTrans" style="cursor: pointer;">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="stat-icon"><i class="bi bi-check2-all"></i></div>
                        <div class="stat-number"><?= number_format($count_delivered ?? 0) ?></div>
                        <div class="stat-label">Sampai Tujuan</div>
                    </div>
                    <i class="bi bi-trophy fs-1 text-success arrow"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL TRANSAKSI -->
    <div class="table-responsive rounded-4 overflow-hidden shadow-lg">
        <table class="table table-mono table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">WAKTU</th>
                    <th>ID ORDER</th>
                    <th>PELANGGAN</th>
                    <th class="text-end">TOTAL</th>
                    <th class="text-center">PEMBAYARAN</th>
                    <th class="text-center">PENGIRIMAN</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders): ?>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="text-muted small"><?= date('d/m/Y', strtotime($o['created_at'])) ?></div>
                            <strong><?= date('H:i', strtotime($o['created_at'])) ?></strong>
                        </td>
                        <td class="fw-bold monospace">#<?= esc(substr($o['order_id'], -8)) ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($o['customer_name'] ?? 'Tamu') ?></div>
                            <small class="text-muted"><?= esc($o['phone']) ?></small>
                        </td>
                        <td class="text-end fw-bold text-dark">
                            Rp <?= number_format($o['total'], 0, ',', '.') ?>
                        </td>
                        <td class="text-center">
                            <span class="badge-status badge-paid">LUNAS</span>
                        </td>
                        <td class="text-center">
                            <?php
                            $ds = $o['delivery_status'] ?? 'processing';
                            $badge = match($ds) {
                                'processing' => ['badge-processing', 'DIPROSES'],
                                'shipped'    => ['badge-shipped', 'DIKIRIM'],
                                'delivered'  => ['badge-delivered', 'SELESAI'],
                                default      => ['badge-processing', 'DIPROSES']
                            };
                            ?>
                            <span class="badge-status <?= $badge[0] ?>"><?= $badge[1] ?></span>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('pegawai/transactions/detail/' . $o['order_id']) ?>" 
                               class="btn btn-detail btn-sm">
                                <i class="bi bi-arrow-right-circle me-2"></i>Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h4 class="mt-4 fw-medium">Belum Ada Pesanan Lunas</h4>
                            <p class="mb-0">Pesanan yang sudah dibayar akan muncul di sini.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: Sedang Diproses -->
<div class="modal fade" id="modalProcessingTrans" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-warning">
                <h5 class="modal-title fw-bold">Sedang Diproses (<?= $count_processing ?? 0 ?> Pesanan)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($modal_processing)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Waktu Order</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modal_processing as $o): ?>
                            <tr>
                                <td><strong>#<?= esc($o['order_id']) ?></strong></td>
                                <td><?= esc($o['customer_name']) ?></td>
                                <td class="fw-bold text-danger">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                                <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                                <td><a href="<?= base_url('pegawai/transactions/detail/'.$o['order_id']) ?>" class="btn btn-sm btn-danger">Proses Sekarang</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5 text-success fw-bold fs-3">Semua pesanan sudah diproses!</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Sudah Dikirim -->
<div class="modal fade" id="modalShippedTrans" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-primary">
                <h5 class="modal-title fw-bold">Sudah Dikirim (<?= $count_shipped ?? 0 ?> Pesanan)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($modal_shipped)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Dikirim Pada</th></tr></thead>
                        <tbody>
                            <?php foreach ($modal_shipped as $o): ?>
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Sampai Tujuan -->
<div class="modal fade" id="modalDeliveredTrans" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-success">
                <h5 class="modal-title fw-bold">Sampai Tujuan (<?= $count_delivered ?? 0 ?> Pesanan)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($modal_delivered)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Selesai Pada</th></tr></thead>
                        <tbody>
                            <?php foreach ($modal_delivered as $o): ?>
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>