<?= $this->extend('layout/owner_layout') ?>

<?= $this->section('title') ?>Semua Transaksi<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Semua Transaksi<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .status-badge {
        padding: 0.4rem 0.9rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .status-pending    { background: #fff3cd; color: #856404; }
    .status-processing { background: #d1ecf1; color: #0c5460; }
    .status-shipped    { background: #d4edda; color: #155724; }
    .status-delivered  { background: #d1edff; color: #0d6efd; }
    .status-failed     { background: #f8d7da; color: #721c24; }
    .table thead { background: #0d6efd; color: white; }
    .search-filter {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- FILTER & SEARCH -->
<div class="search-filter">
    <div class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label fw-bold">Cari Order ID / Nama Pelanggan</label>
            <input type="text" id="searchInput" class="form-control form-control-lg" placeholder="Masukkan kata kunci...">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold">Status Pembayaran</label>
            <select id="filterStatus" class="form-select form-select-lg">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="paid">Sudah Dibayar</option>
                <option value="failed">Gagal</option>
                <option value="expired">Expired</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold">Status Pengiriman</label>
            <select id="filterDelivery" class="form-select form-select-lg">
                <option value="">Semua Pengiriman</option>
                <option value="processing">Diproses</option>
                <option value="shipped">Dikirim</option>
                <option value="delivered">Selesai</option>
            </select>
        </div>
        <div class="col-md-1">
            <button class="btn btn-primary btn-lg w-100" onclick="applyFilter()">
                Filter
            </button>
        </div>
    </div>
</div>

<!-- TABEL TRANSAKSI -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold">Daftar Semua Transaksi</h4>
        <div>
            <span class="text-muted me-4">Total: <strong><?= count($transactions) ?></strong> transaksi</span>
            <button class="btn btn-success">
                Export Excel
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="transactionsTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Pengiriman</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transactions)): ?>
                        <?php foreach ($transactions as $t): ?>
                        <tr data-status="<?= $t['status'] ?>" data-delivery="<?= $t['delivery_status'] ?? 'processing' ?>">
                            <td>
                                <a href="<?= base_url('owner/transactions/detail/' . $t['order_id']) ?>" class="fw-bold text-primary">
                                    #<?= esc($t['order_id']) ?>
                                </a>
                            </td>
                            <td><?= date('d M Y, H:i', strtotime($t['created_at'])) ?></td>
                            <td>
                                <div>
                                    <strong><?= esc($t['customer_name'] ?? 'Guest') ?></strong><br>
                                    <small class="text-muted"><?= esc($t['user_id'] ?? '-') ?></small>
                                </div>
                            </td>
                            <td class="fw-bold text-success">
                                Rp <?= number_format($t['total'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?php
                                $paymentStatus = $t['status'] ?? 'pending';
                                $paymentBadge = match($paymentStatus) {
                                    'paid'     => 'status-delivered',
                                    'pending'  => 'status-pending',
                                    'failed'   => 'status-failed',
                                    'expired'  => 'status-failed',
                                    default    => 'status-pending'
                                };
                                $paymentText = match($paymentStatus) {
                                    'paid'     => 'Dibayar',
                                    'pending'  => 'Menunggu',
                                    'failed'   => 'Gagal',
                                    'expired'  => 'Expired',
                                    default    => 'Unknown'
                                };
                                ?>
                                <span class="status-badge <?= $paymentBadge ?>">
                                    <?= $paymentText ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $deliveryStatus = $t['delivery_status'] ?? 'processing';
                                $deliveryBadge = match($deliveryStatus) {
                                    'processing' => 'status-processing',
                                    'shipped'    => 'status-shipped',
                                    'delivered'  => 'status-delivered',
                                    default      => 'status-pending'
                                };
                                $deliveryText = match($deliveryStatus) {
                                    'processing' => 'Diproses',
                                    'shipped'    => 'Dikirim',
                                    'delivered'  => 'Selesai',
                                    default      => 'Belum Diproses'
                                };
                                ?>
                                <span class="status-badge <?= $deliveryBadge ?>">
                                    <?= $deliveryText ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('owner/transactions/detail/' . $t['order_id']) ?>" 
                                   class="btn btn-sm btn-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                <h5>Belum ada transaksi</h5>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function applyFilter() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const status = document.getElementById('filterStatus').value;
    const delivery = document.getElementById('filterDelivery').value;

    const rows = document.querySelectorAll('#transactionsTable tbody tr');

    rows.forEach(row => {
        const orderId = row.cells[0].textContent.toLowerCase();
        const customer = row.cells[2].textContent.toLowerCase();
        const rowStatus = row.dataset.status;
        const rowDelivery = row.dataset.delivery;

        const matchSearch = orderId.includes(search) || customer.includes(search);
        const matchStatus = status === '' || rowStatus === status;
        const matchDelivery = delivery === '' || rowDelivery === delivery;

        row.style.display = (matchSearch && matchStatus && matchDelivery) ? '' : 'none';
    });
}

window.addEventListener('load', () => {
    document.getElementById('searchInput').addEventListener('keyup', applyFilter);
    document.getElementById('filterStatus').addEventListener('change', applyFilter);
    document.getElementById('filterDelivery').addEventListener('change', applyFilter);
});
</script>
<?= $this->endSection() ?>