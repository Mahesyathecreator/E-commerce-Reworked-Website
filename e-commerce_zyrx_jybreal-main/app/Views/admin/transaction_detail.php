<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h2 class="mb-4">Detail Transaksi #<?= esc($order['order_id']) ?></h2>

    <div class="row">
        <!-- Info Pembeli -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Informasi Pembeli</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> <?= esc($user['nama_lengkap'] ?? 'Guest') ?></p>
                    <p><strong>Email:</strong> <?= esc($user['email'] ?? '-') ?></p>
                    <p><strong>No. HP:</strong> <?= esc($user['phone'] ?? '-') ?></p>
                </div>
            </div>
        </div>

        <!-- Alamat Pengiriman -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Alamat Pengiriman</h5>
                </div>
                <div class="card-body">
                    <?php if ($address): ?>
                        <p><strong>Penerima:</strong> <?= esc($address['recipient_name']) ?></p>
                        <p><strong>Telepon:</strong> <?= esc($address['phone']) ?></p>
                        <p><strong>Alamat:</strong><br>
                            <?= esc($address['full_address']) ?><br>
                            <?= esc($address['district']) ?>, <?= esc($address['postal_code']) ?>
                        </p>
                    <?php else: ?>
                        <p class="text-muted">Alamat tidak tersedia</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Order -->
    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Detail Order</h5>
        </div>
        <div class="card-body">
            <p><strong>ID Order:</strong> <?= esc($order['order_id']) ?></p>
            <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($order['created_at'])) ?></p>
            <p><strong>Status:</strong> 
                <span class="badge bg-<?= $order['status'] == 'paid' ? 'success' : 'warning' ?>">
                    <?= $order['status'] == 'paid' ? 'LUNAS' : 'PENDING' ?>
                </span>
            </p>
            <p><strong>Total:</strong> Rp <?= number_format($order['total'], 0, ',', '.') ?></p>
        </div>
    </div>

    <!-- Daftar Produk -->
    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Produk yang Dibeli</h5>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= esc($item['name']) ?></td>
                        <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="3" class="text-end">Total:</td>
                        <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <a href="<?= base_url('admin/transactions') ?>" class="btn btn-outline-dark">Kembali</a>
    </div>
</div>

<?= $this->endSection() ?>