<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="container py-4 py-lg-5">
    <div class="row g-4 g-lg-5">
        <!-- KIRI: Metode Pembayaran -->
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-credit-card-2-front me-2 text-primary"></i>
                        Metode Pembayaran
                    </h5>
                    <small class="text-muted">Semua transaksi aman dan terjamin</small>
                </div>
                <div class="card-body">

                    <!-- Credit Card -->
                    <div class="border rounded-3 p-4 mb-4 bg-light">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-credit-card-2-front fs-2 me-3 text-primary"></i>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">CREDIT CARD / DEBIT CARD ONLINE</h6>
                                <small class="text-muted">
                                    *Pastikan kartu debit berlogo MasterCard / Visa telah diaktivasi untuk pembelanjaan online
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- E-WALLETS -->
                    <h6 class="mb-3 fw-bold">E-WALLETS</h6>
                    <div class="row g-3 mb-4 justify-content-start justify-content-lg-end">
                        <?php 
                        $ewallets = [
                            'gopay'     => 'GoPay',
                            'dana'      => 'DANA',
                            'ovo'       => 'OVO',
                            'shopeepay' => 'ShopeePay',
                            'linkaja'   => 'LinkAja',
                            'qris'      => 'QRIS'
                        ];
                        foreach ($ewallets as $file => $nama): ?>
                            <div class="col-4 col-md-3 col-lg-2">
                                <div class="text-center">
                                    <div class="border rounded p-3 bg-white shadow-sm d-inline-block" 
                                         style="width: 110px; height: 80px;">
                                        <img src="<?= base_url('rexbrill/Payment/' . $file . '.png') ?>" 
                                             class="img-fluid" alt="<?= $nama ?>" 
                                             style="max-height: 50px; width: auto;">
                                    </div>
                                    <small class="d-block text-muted mt-1"><?= $nama ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- VIRTUAL ACCOUNT -->
                    <h6 class="mb-3 fw-bold">VIRTUAL ACCOUNT</h6>
                    <div class="row g-3 mb-4 justify-content-start justify-content-lg-end">
                        <?php 
                        $banks = [
                            'bca'       => 'BCA',
                            'mandiri'   => 'Mandiri',
                            'bni'       => 'BNI',
                            'bri'       => 'BRI',
                            'cimbniaga' => 'CIMB Niaga',
                            'permata'   => 'Permata Bank',
                            'seabank'   => 'SeaBank',
                            'danamon'   => 'Danamon'
                        ];
                        foreach ($banks as $file => $nama): ?>
                            <div class="col-4 col-md-3 col-lg-2">
                                <div class="text-center">
                                    <div class="border rounded p-3 bg-white shadow-sm d-inline-block" 
                                         style="width: 110px; height: 80px;">
                                        <img src="<?= base_url('rexbrill/Payment/' . $file . '.png') ?>" 
                                             class="img-fluid" alt="<?= $nama ?>" 
                                             style="max-height: 50px; width: auto;">
                                    </div>
                                    <small class="d-block text-muted mt-1"><?= $nama ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- CONVENIENCE STORE (ALFAMART & INDOMARET) -->
                    <h6 class="mb-3 fw-bold">BAYAR DI TEMPAT</h6>
                    <div class="row g-3 mb-4 justify-content-start justify-content-lg-end">
                        <?php 
                        $stores = [
                            'alfamart'   => 'Alfamart',
                            'indomaret'  => 'Indomaret'
                        ];
                        foreach ($stores as $file => $nama): ?>
                            <div class="col-4 col-md-3 col-lg-2">
                                <div class="text-center">
                                    <div class="border rounded p-3 bg-white shadow-sm d-inline-block" 
                                         style="width: 110px; height: 80px;">
                                        <img src="<?= base_url('rexbrill/Payment/' . $file . '.png') ?>" 
                                             class="img-fluid" alt="<?= $nama ?>" 
                                             style="max-height: 50px; width: auto;">
                                    </div>
                                    <small class="d-block text-muted mt-1"><?= $nama ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Alert QRIS -->
                    <div class="alert alert-warning rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <small>*Maksimal transaksi untuk QRIS adalah IDR 2.000.000,-</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN: Ringkasan Pesanan -->
        <div class="col-lg-4 order-1 order-lg-2">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Ringkasan Pesanan</h5>
                    <a href="<?= base_url('customer/cart') ?>" class="small text-decoration-none">Edit</a>
                </div>
                <div class="card-body">
                    <!-- Produk -->
                    <div class="mb-4">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex mb-3 pb-3 border-bottom">
                            <img src="<?= base_url('uploads/products/' . $item['image']) ?>" 
                                 class="rounded me-3" style="width:60px; height:60px; object-fit:cover;">
                            <div class="flex-grow-1">
                                <small class="d-block fw-bold text-truncate" style="max-width:180px;">
                                    <?= esc($item['name']) ?>
                                </small>
                                <small class="text-muted">
                                    Rp <?= number_format($item['price'], 0, ',', '.') ?> × <?= $item['quantity'] ?>
                                </small>
                            </div>
                            <strong class="text-end">
                                Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                            </strong>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Detail Pengiriman -->
                    <div class="bg-light rounded-3 p-3 mb-4 position-relative">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-2"><i class="bi bi-truck me-2"></i>Detail Pengiriman</h6>
                                <small class="d-block">
                                    <strong><?= esc($address['recipient_name']) ?></strong><br>
                                    <?= esc($address['phone']) ?><br>
                                    <?= esc($address['full_address']) ?>, <?= esc($address['district']) ?><br>
                                    <?= esc($address['postal_code']) ?>
                                </small>
                            </div>
                            <a href="<?= base_url('customer/profile/addresses') ?>" 
                               class="btn btn-sm btn-outline-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                               style="width:40px;height:40px;" title="Ganti Alamat">
                                <i class="bi bi-pencil fs-5"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Produk</span>
                            <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between text-success mb-3">
                            <span>Pengiriman</span>
                            <strong>GRATIS</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Total <small class="text-muted">(Termasuk pajak)</small></h5>
                            <h4 class="mb-0 text-primary fw-bold">
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </h4>
                        </div>
                    </div>

                    <button id="pay-now-btn" class="btn btn-dark btn-lg w-100 mt-4">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="loading"></span>
                        <strong>Pesan Sekarang</strong>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Midtrans Snap -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= env('MIDTRANS_CLIENT_KEY') ?>"></script>
<script>
document.getElementById('pay-now-btn').addEventListener('click', async function() {
    const btn = this;
    const spinner = document.getElementById('loading');
    btn.disabled = true;
    spinner.classList.remove('d-none');
    btn.querySelector('strong').textContent = 'Memproses...';

    const token = document.querySelector('meta[name="<?= csrf_token() ?>"]')?.getAttribute('content') || '<?= csrf_hash() ?>';

    fetch('<?= base_url('customer/checkout/process-payment') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            '<?= csrf_header() ?>': token
        },
        body: JSON.stringify({ items: <?= json_encode($cart_items) ?> })
    })
    .then(r => r.json())
    .then(data => {
        if (data.snapToken) {
            snap.pay(data.snapToken, {
                onSuccess: result => location.href = '<?= base_url('customer/order-success') ?>/' + result.order_id,
                onPending: result => location.href = '<?= base_url('customer/order-pending') ?>/' + result.order_id,
                onError: () => resetBtn(),
                onClose: () => resetBtn()
            });
        } else {
            alert('Gagal: ' + (data.error || 'Terjadi kesalahan'));
            resetBtn();
        }
    })
    .catch(() => { alert('Koneksi bermasalah!'); resetBtn(); });

    function resetBtn() {
        btn.disabled = false;
        spinner.classList.add('d-none');
        btn.querySelector('strong').textContent = 'Pesan Sekarang';
    }
});
</script>

<style>
@media (max-width: 992px) {
    .order-1 { order: 1 !important; }
    .order-2 { order: 2 !important; }
    .sticky-top { position: static !important; }
}
</style>

<?= $this->endSection() ?>