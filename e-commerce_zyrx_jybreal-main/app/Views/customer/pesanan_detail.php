<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <h4>Detail Pesanan #<?= $order['order_id'] ?></h4>

    <div class="card">
        <div class="card-body">
            <p><strong>Status:</strong> 
                <span class="badge bg-success"><?= ucwords(str_replace(['-', '_'], ' ', $order['status'])) ?></span>
            </p>
            <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($order['created_at'])) ?></p>
            <p><strong>Total:</strong> Rp <?= number_format($order['total']) ?></p>

            <hr>
            <h6>Produk:</h6>
            <?php foreach ($order['items'] as $item): ?>
                <div class="d-flex justify-content-between mb-2">
                    <span><?= esc($item['name']) ?> × <?= $item['quantity'] ?></span>
                    <span>Rp <?= number_format($item['price'] * $item['quantity']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="card-footer">
            <a href="<?= base_url('customer/pesanan-saya') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>