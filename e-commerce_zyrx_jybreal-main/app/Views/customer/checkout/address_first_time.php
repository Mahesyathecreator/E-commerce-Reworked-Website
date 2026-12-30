<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-body p-5">
                    <h2 class="mb-3">Lengkapi Alamat Pengiriman</h2>
                    <p class="text-muted mb-4">Alamat ini akan disimpan dan digunakan untuk pengiriman</p>

                    <form action="<?= base_url('customer/checkout/store-and-pay') ?>" method="post">
                        <?= csrf_field() ?>

                        <!-- Supaya tidak error #1364, tetap kirim nilai default (bisa 0 atau 1) -->
                        <input type="hidden" name="province_id" value="1">
                        <input type="hidden" name="city_id" value="1">

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Nama Penerima</label>
                                <input type="text" name="recipient_name" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">No. Telepon</label>
                                <input type="text" name="phone" class="form-control" placeholder="081234567890" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kode Pos</label>
                                <input type="text" name="postal_code" class="form-control" maxlength="5" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Kecamatan</label>
                                <input type="text" name="district" class="form-control" placeholder="Contoh: Cihapit" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Alamat Lengkap</label>
                                <textarea name="full_address" class="form-control" rows="4" 
                                          placeholder="Jalan, nomor rumah, RT/RW, kelurahan, dll" required></textarea>
                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <button type="submit" class="btn btn-dark btn-lg px-5">
                                Lanjutkan ke Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>