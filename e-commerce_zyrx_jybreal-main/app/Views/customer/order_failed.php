<!-- app/Views/customer/order_failed.php -->
<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="container py-5 text-center">
    <i class="bi bi-x-circle-fill text-danger" style="font-size: 4rem;"></i>
    <h2 class="text-danger mt-3">Pembayaran Gagal</h2>
    <p>Mohon maaf, pembayaran Anda tidak berhasil.</p>
    <?php if ($order): ?>
        <p>ID Order: <strong><?= esc($order['order_id']) ?></strong></p>
    <?php endif; ?>
    <a href="<?= base_url('customer/cart') ?>" class="btn btn-primary mt-3">
        Kembali ke Keranjang
    </a>
</div>

<?= $this->endSection() ?>