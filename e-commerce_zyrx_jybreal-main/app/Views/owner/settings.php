<?= $this->extend('layout/owner_layout') ?>

<?= $this->section('title') ?>Pengaturan Toko<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Pengaturan Toko<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .settings-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    .form-label {
        font-weight: 600;
        color: #1e293b;
    }
    .logo-preview {
        width: 120px;
        height: 120px;
        object-fit: contain;
        border: 3px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
    }
    .bank-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1rem;
        border: 1px solid #e2e8f0;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="settings-card">
            <h3 class="mb-4 fw-bold">
                Pengaturan Toko REXBRILL
            </h3>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('owner/settings/update') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- INFORMASI TOKO -->
                <div class="mb-5">
                    <h4 class="mb-4 text-primary">Informasi Toko</h4>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Nama Toko</label>
                            <input type="text" name="store_name" class="form-control form-control-lg" 
                                   value="<?= esc($settings['store_name'] ?? 'REXBRILL') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Slogan / Tagline</label>
                            <input type="text" name="tagline" class="form-control" 
                                   value="<?= esc($settings['tagline'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor WhatsApp Toko</label>
                            <input type="text" name="whatsapp" class="form-control" placeholder="6281234567890"
                                   value="<?= esc($settings['whatsapp'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Toko</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= esc($settings['email'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat Toko</label>
                            <textarea name="address" class="form-control" rows="3"><?= esc($settings['address'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <hr class="my-5">

                <!-- LOGO & BANNER -->
                <div class="mb-5">
                    <h4 class="mb-4 text-primary">Logo & Banner</h4>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label">Logo Toko (PNG/JPG)</label>
                            <div class="text-center">
                                <img src="<?= !empty($settings['logo']) ? base_url('uploads/settings/'.$settings['logo']) : 'https://via.placeholder.com/300x300.png?text=Logo+REXBRILL' ?>" 
                                     class="logo-preview mb-3" id="logoPreview">
                                <input type="file" name="logo" class="form-control" accept="image/*" 
                                       onchange="previewImage(this, 'logoPreview')">
                                <small class="text-muted">Ukuran ideal: 300x300px</small>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Banner Homepage (1920x600px)</label>
                            <input type="file" name="banner" class="form-control" accept="image/*">
                            <?php if (!empty($settings['banner'])): ?>
                                <div class="mt-3">
                                    <img src="<?= base_url('uploads/settings/'.$settings['banner']) ?>" 
                                         class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <hr class="my-5">

                <!-- REKENING BANK -->
                <div class="mb-5">
                    <h4 class="mb-4 text-primary">Rekening Bank (Transfer Manual)</h4>
                    <div id="bankContainer">
                        <?php 
                        $banks = $settings['banks'] ?? [];
                        foreach ($banks as $i => $bank): 
                        ?>
                        <div class="bank-item mb-3 position-relative">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <input type="text" name="banks[<?= $i ?>][name]" class="form-control" 
                                           placeholder="Nama Bank" value="<?= esc($bank['name'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="banks[<?= $i ?>][account]" class="form-control" 
                                           placeholder="No. Rekening" value="<?= esc($bank['account'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="banks[<?= $i ?>][owner]" class="form-control" 
                                           placeholder="Atas Nama" value="<?= esc($bank['owner'] ?? '') ?>">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeBank(this)">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn btn-outline-primary mt-3" onclick="addBank()">
                        Tambah Rekening
                    </button>
                </div>

                <hr class="my-5">

                <!-- PENGATURAN LAIN -->
                <div class="mb-5">
                    <h4 class="mb-4 text-primary">Pengaturan Lainnya</h4>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Minimal Order (Rp)</label>
                            <input type="number" name="min_order" class="form-control" 
                                   value="<?= esc($settings['min_order'] ?? '0') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Biaya Ongkir Default (Rp)</label>
                            <input type="number" name="shipping_cost" class="form-control" 
                                   value="<?= esc($settings['shipping_cost'] ?? '0') ?>">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" 
                                       id="maintenance" <?= ($settings['maintenance_mode'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label fw-bold" for="maintenance">
                                    Mode Maintenance - Toko tidak bisa diakses customer
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        Simpan Semua Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById(previewId).src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}

let bankIndex = <?= count($settings['banks'] ?? []) ?>;
function addBank() {
    const container = document.getElementById('bankContainer');
    const html = `
        <div class="bank-item mb-3 position-relative">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="banks[${bankIndex}][name]" class="form-control" placeholder="Nama Bank">
                </div>
                <div class="col-md-4">
                    <input type="text" name="banks[${bankIndex}][account]" class="form-control" placeholder="No. Rekening">
                </div>
                <div class="col-md-4">
                    <input type="text" name="banks[${bankIndex}][owner]" class="form-control" placeholder="Atas Nama">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeBank(this)">
                        Hapus
                    </button>
                </div>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    bankIndex++;
}

function removeBank(btn) {
    btn.closest('.bank-item').remove();
}
</script>
<?= $this->endSection() ?>