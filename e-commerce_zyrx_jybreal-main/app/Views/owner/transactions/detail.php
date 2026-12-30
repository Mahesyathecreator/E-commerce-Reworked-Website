<?= $this->extend('layout/owner_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        Detail Pesanan #<?= esc($order['order_id']) ?>
                    </h4>
                    <a href="<?= base_url('owner/transactions') ?>" class="btn btn-light btn-sm">
                        Kembali
                    </a>
                </div>

                <div class="card-body">
                    <!-- Info Customer & Alamat -->
                    <div class="row mb-4">
                       <div class="row mb-3">
    <div class="col-sm-4 fw-bold">Pelanggan</div>
    <div class="col-sm-8">
        <strong><?= esc($customer['nama_lengkap'] ?? 'Customer') ?></strong><br>
        <?= esc($customer['phone'] ?? $customer['no_hp'] ?? '-') ?>
    </div>
</div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary">Alamat Pengiriman</h6>
                            <p class="mb-1">
                                <strong><?= esc($address['recipient_name'] ?? '-') ?></strong><br>
                                <?= esc($address['full_address']) ?><br>
                                <?= esc($address['district']) ?>, <?= esc($address['postal_code']) ?>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <!-- Daftar Item -->
                    <h6 class="fw-bold mb-3">Item yang Dibeli</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th width="100" class="text-center">Jumlah</th>
                                    <th width="150" class="text-end">Harga</th>
                                    <th width="150" class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($item['image'])): ?>
                                            <img src="<?= base_url('uploads/products/' . $item['image']) ?>" 
                                                 width="50" class="me-3 rounded" style="object-fit: cover;">
                                        <?php endif; ?>
                                        <?= esc($item['name']) ?>
                                    </td>
                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                    <td class="text-end">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                    <td class="text-end">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold fs-5">
                                    <td colspan="3" class="text-end">Total Bayar</td>
                                    <td class="text-end text-primary">
                                        Rp <?= number_format($order['total'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Status -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Status Pembayaran:</strong>
                                <span class="badge bg-<?= $order['status'] === 'paid' ? 'success' : 'warning' ?> fs-6">
                                    <?= strtoupper($order['status']) ?>
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong>Status Pengiriman:</strong>
                                <?php if ($order['delivery_status']): ?>
                                    <span class="badge bg-info fs-6">
                                        <?= ucfirst(str_replace('_', ' ', $order['delivery_status'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">Belum diproses</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 text-muted small">
                        Dibuat pada: <?= date('d M Y H:i', strtotime($order['created_at'])) ?>
                        <?php if ($order['updated_at'] && $order['updated_at'] !== $order['created_at']): ?>
                            <br>Terakhir diupdate: <?= date('d M Y H:i', strtotime($order['updated_at'])) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>