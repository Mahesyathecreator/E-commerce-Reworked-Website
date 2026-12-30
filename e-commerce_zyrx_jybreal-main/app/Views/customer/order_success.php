<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="min-vh-100 d-flex align-items-center py-5" style="background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-xl-11 col-lg-12">

                <div class="card border-0 shadow-xl rounded-4 overflow-hidden" style="background: #ffffff;">
                    <div class="text-center py-5 px-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-white" style="font-size: 4.2rem;"></i>
                        </div>
                        <h1 class="display-5 fw-bold text-white mb-2">Pembayaran Berhasil!</h1>
                        <p class="lead text-white opacity-90 mb-0">Terima kasih telah mempercayakan gaya Anda kepada REXBRILL</p>
                    </div>

                    <div class="card-body p-5 p-xl-6">
                        <div class="text-center mb-5">
                            <p class="text-muted fs-5">Pesanan Anda sedang kami siapkan dengan penuh cinta</p>
                        </div>

                        <div class="row g-5 mb-5">
                            <div class="col-lg-5">
                                <div class="bg-light rounded-4 p-4 h-100" style="border-left: 5px solid #10b981;">
                                    <h4 class="fw-bold mb-4 text-dark">Informasi Pesanan</h4>
                                    <div class="row g-3 fs-6">
                                        <div class="col-sm-5"><strong>ID Order</strong></div>
                                        <div class="col-sm-7"><strong class="text-success"><?= esc($order['order_id']) ?></strong></div>
                                        <div class="col-sm-5"><strong>Tanggal</strong></div>
                                        <div class="col-sm-7"><?= date('d M Y | H:i', strtotime($order['created_at'])) ?></div>
                                        <div class="col-sm-5"><strong>Total</strong></div>
                                        <div class="col-sm-7"><span class="fs-4 fw-bold text-success">Rp <?= number_format($order['total'], 0, ',', '.') ?></span></div>
                                        <div class="col-sm-5"><strong>Status</strong></div>
                                        <div class="col-sm-7"><span class="badge bg-success px-4 py-2 fs-6 fw-bold rounded-pill">LUNAS</span></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-7">
                                <h4 class="fw-bold mb-4 text-dark">Item yang Dipesan</h4>
                                <div class="border rounded-4 overflow-hidden shadow-sm">
                                    <?php if (!empty($order['items'])): 
                                        $items = json_decode($order['items'], true);
                                        foreach ($items as $item): ?>
                                        <div class="d-flex align-items-center p-4 border-bottom bg-white">
                                            <img src="<?= base_url('uploads/products/' . ($item['image'] ?? 'no-image.jpg')) ?>" 
                                                 class="rounded-3 me-4 shadow-sm" width="70" height="70" style="object-fit: cover;">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 fw-semibold"><?= esc($item['name']) ?></h6>
                                                <small class="text-muted">
                                                    <?= $item['size'] ?? '' ?> | Qty: <?= $item['quantity'] ?>
                                                </small>
                                            </div>
                                            <strong class="text-dark fs-6">
                                                Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                                            </strong>
                                        </div>
                                        <?php endforeach; 
                                    endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- TOMBOL KIRIM EMAIL -->
                        <div class="text-center mt-5">
                            <button id="send-email-btn" class="btn btn-success btn-lg rounded-pill px-6 py-4 shadow-lg">
                                Kirim Struk ke Email Saya
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <a href="<?= base_url('customer/profile/orders') ?>" class="btn btn-dark rounded-pill px-5 py-3 me-3 shadow">
                                Lihat Semua Pesanan
                            </a>
                            <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-outline-dark rounded-pill px-5 py-3 shadow-sm">
                                Lanjut Belanja
                            </a>
                        </div>

                        <div class="text-center mt-5 pt-5 border-top">
                            <p class="text-muted mb-2">
                                Struk digital akan dikirim ke <strong><?= esc(session()->get('email')) ?></strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('send-email-btn')?.addEventListener('click', function() {
    const btn = this;
    const original = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';

    fetch('<?= base_url("customer/order/send-receipt/{$order['order_id']}") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('input[name="<?= csrf_token() ?>"]')?.value || '<?= csrf_hash() ?>'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showNotification('Struk berhasil dikirim ke email Anda!', 'success');
            btn.innerHTML = 'Terkirim!';
            btn.classList.replace('btn-success', 'btn-outline-success');
        } else {
            showNotification(data.message || 'Gagal mengirim struk', 'danger');
            btn.disabled = false;
            btn.innerHTML = original;
        }
    })
    .catch(() => {
        showNotification('Koneksi error, coba lagi nanti', 'danger');
        btn.disabled = false;
        btn.innerHTML = original;
    });
});
</script>

<?= $this->endSection() ?>