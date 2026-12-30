<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-3 px-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Edit Produk</h1>
            <p class="text-muted mb-0">Perbarui: <strong><?= esc($product['name'] ?? 'Tidak diketahui') ?></strong></p>
        </div>
        <div class="d-flex flex-column flex-md-row gap-2 w-100 w-md-auto">
            <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary w-100 w-md-auto">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <a href="<?= base_url('admin/add-product') ?>" class="btn btn-outline-dark w-100 w-md-auto">
                Produk Baru
            </a>
        </div>
    </div>

    <!-- Alert -->
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p class="mb-0"><?= esc($error) ?></p>
            <?php endforeach; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- FORM EDIT -->
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">

                    <form action="<?= base_url('admin/update-product/' . $product['id']) ?>" method="POST" class="d-flex flex-column">
                        <?= csrf_field() ?>

                        <!-- HIDDEN: GAMBAR CROP -->
                        <input type="hidden" name="image" id="cropped-image-data">

                        <!-- GAMBAR PRODUK -->
                        <div class="p-3 pb-0">
                            <div class="position-relative bg-light rounded mx-auto" style="width: 280px; height: 280px;">
                                <?php if (!empty($product['image']) && file_exists(ROOTPATH . 'public/uploads/products/' . $product['image'])): ?>
                                    <img src="<?= base_url('uploads/products/' . $product['image']) ?>" 
                                         alt="<?= esc($product['name']) ?>"
                                         id="current-product-image"
                                         class="w-100 h-100 rounded object-fit-cover shadow-sm">
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted rounded bg-white shadow-sm">
                                        <i class="bi bi-image fs-1"></i>
                                    </div>
                                <?php endif; ?>

                                <button type="button" 
                                        class="btn btn-dark position-absolute start-50 translate-middle-x bottom-0 mb-3 shadow-sm"
                                        data-bs-toggle="modal" data-bs-target="#cropModal"
                                        style="z-index: 10; border-radius: 50px; font-size: 0.875rem; padding: 0.4rem 1.2rem;">
                                    <i class="bi bi-camera"></i> Ganti
                                </button>
                            </div>

                            <div id="image-preview" class="mt-3 text-center" style="display: none;">
                                <p class="mb-1 text-muted small">Preview:</p>
                                <img id="cropped-preview" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                        </div>

                        <!-- FORM BODY -->
                        <div class="p-4 pt-3">

                            <!-- Nama Produk -->
                            <div class="mb-4">
                                <label for="name" class="form-label fw-bold">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg <?= session('errors.name') ? 'is-invalid' : '' ?>" 
                                       id="name" name="name" required minlength="3" maxlength="255"
                                       value="<?= old('name', $product['name'] ?? '') ?>">
                                <div class="form-text">Minimal 3 karakter</div>
                                <?php if (session('errors.name')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.name')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">Deskripsi</label>
                                <textarea class="form-control <?= session('errors.description') ? 'is-invalid' : '' ?>" 
                                          id="description" name="description" rows="3" maxlength="2000"><?= old('description', $product['description'] ?? '') ?></textarea>
                                <div class="form-text">Opsional, maks 2000 karakter</div>
                                <?php if (session('errors.description')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.description')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Harga & Stok -->
                            <div class="row g-3 mb-4">
<!-- GANTI BAGIAN HARGA LAMA DENGAN INI -->
<div class="mb-4">
    <label for="price" class="form-label fw-bold">Harga <span class="text-danger">*</span></label>
    <div class="input-group input-group-lg">
        <span class="input-group-text">Rp</span>
        <input type="text"
               class="form-control <?= session('errors.price') ? 'is-invalid' : '' ?>"
               id="price"
               name="price"
               required
               autocomplete="off"
               placeholder="179.000"
               value="<?= old('price', $product['price'] ? number_format($product['price'], 0, ',', '.') : '') ?>">
        <span class="input-group-text">,00</span>
    </div>
    <div class="form-text">Ketik angka → otomatis jadi ribuan</div>
    <?php if (session('errors.price')): ?>
        <div class="invalid-feedback"><?= esc(session('errors.price')) ?></div>
    <?php endif; ?>
</div>
                                <div class="col-6">
                                    <label for="stock" class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control <?= session('errors.stock') ? 'is-invalid' : '' ?>" 
                                           id="stock" name="stock" required min="0"
                                           value="<?= (int)old('stock', $product['stock'] ?? 0) ?>">
                                    <?php if (session('errors.stock')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.stock')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Kategori & Kondisi -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label for="category" class="form-label">Category</label>
                                    <select class="form-select <?= session('errors.category') ? 'is-invalid' : '' ?>" 
                                            id="category" name="category">
                                        <option value="">Pilih</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat['id'] ?>" 
                                                    <?= old('category', $product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                                <?= esc($cat['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (session('errors.category')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.category')) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6">
                                    <label for="condition" class="form-label">Kondisi</label>
                                    <select class="form-select <?= session('errors.condition') ? 'is-invalid' : '' ?>" 
                                            id="condition" name="condition">
                                        <option value="like_new" <?= old('condition', $product['condition'] ?? '') == 'like_new' ? 'selected' : '' ?>>Seperti Baru</option>
                                        <option value="excellent" <?= old('condition', $product['condition'] ?? '') == 'excellent' ? 'selected' : '' ?>>Sangat Baik</option>
                                        <option value="good" <?= old('condition', $product['condition'] ?? '') == 'good' ? 'selected' : '' ?>>Baik</option>
                                        <option value="fair" <?= old('condition', $product['condition'] ?? '') == 'fair' ? 'selected' : '' ?>>Layak Pakai</option>
                                    </select>
                                    <?php if (session('errors.condition')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.condition')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Ukuran & Warna -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label for="size" class="form-label">Ukuran</label>
                                    <input type="text" class="form-control <?= session('errors.size') ? 'is-invalid' : '' ?>" 
                                           id="size" name="size" placeholder="L"
                                           value="<?= old('size', $product['size'] ?? '') ?>">
                                    <?php if (session('errors.size')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.size')) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6">
                                    <label for="color" class="form-label">Warna</label>
                                    <input type="text" class="form-control <?= session('errors.color') ? 'is-invalid' : '' ?>" 
                                           id="color" name="color" placeholder="Abu Misty"
                                           value="<?= old('color', $product['color'] ?? '') ?>">
                                    <?php if (session('errors.color')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.color')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Gender & SKU -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                                    <?php $currentGender = trim(old('gender', $product['gender'] ?? 'Pria')); ?>
<select class="form-select <?= session('errors.gender') ? 'is-invalid' : '' ?>" 
        id="gender" name="gender" required>
    <option value="Pria" <?= $currentGender === 'Pria' ? 'selected' : '' ?>>Pria</option>
    <option value="Wanita" <?= $currentGender === 'Wanita' ? 'selected' : '' ?>>Wanita</option>
    <option value="Unisex" <?= trim(old('gender', $product['Unisex'] ?? '')) === 'Unisex' ? 'selected' : '' ?>>Unisex</option>
</select>
                                    <?php if (session('errors.gender')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.gender')) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6">
                                    <label for="sku" class="form-label d-flex justify-content-between align-items-center">
                                        <span>SKU</span>
                                        <button type="button" id="toggle-sku" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-lock-fill"></i>
                                        </button>
                                    </label>
                                    <input type="text" class="form-control <?= session('errors.sku') ? 'is-invalid' : '' ?>" 
                                           id="sku" name="sku" readonly
                                           value="<?= old('sku', $product['sku'] ?? '') ?>" 
                                           placeholder="HOOD002">
                                    <div class="form-text text-warning small">
                                        <i class="bi bi-info-circle"></i> SKU hanya boleh diubah jika ada alasan administratif. Harus unik.
                                    </div>
                                    <?php if (session('errors.sku')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.sku')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-grid d-md-flex gap-2 mt-4">
                                <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-danger order-2 order-md-1">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-outline-success order-1 order-md-2 flex-fill flex-md-grow-0">
                                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- CARD PANDUAN -->
        <div class="col-lg-4 order-1 order-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header text-black">
                    <h6 class="mb-0 fw-bold">Catatan Resmi: Prosedur Pengeditan Produk</h6>
                </div>
                <div class="card-body small text-muted" style="font-size: 0.875rem; line-height: 1.5;">
                    <p class="mb-2"><strong>Tujuan:</strong> Menjaga akurasi data produk.</p>
                    <hr class="my-3">
                    <h6 class="fw-bold text-dark mb-2">Langkah Umum</h6>
                    <ol class="ps-3 mb-3" style="font-size: 0.8rem;">
                        <li>Login sebagai <strong>Admin</strong>.</li>
                        <li>Pilih produk dari daftar.</li>
                        <li>Perbarui field yang diperlukan.</li>
                        <li>Klik <strong>Simpan Perubahan</strong>.</li>
                    </ol>
                    <hr class="my-3">
                    <h6 class="fw-bold text-success mb-2">Diperbolehkan</h6>
                    <ul class="list-unstyled ps-3 mb-3" style="font-size: 0.8rem;">
                        <li class="mb-1">Perbaiki kesalahan penulisan</li>
                        <li class="mb-1">Ganti foto lama</li>
                        <li class="mb-1">Sesuaikan stok & harga</li>
                        <li class="mb-1">Ubah kategori/ukuran jika relevan</li>
                        <li class="mb-1"><strong>Ubah SKU</strong> jika ada alasan resmi & unik</li>
                    </ul>
                    <h6 class="fw-bold text-danger mb-2">Tidak Diperbolehkan</h6>
                    <ul class="list-unstyled ps-3 mb-0" style="font-size: 0.8rem;">
                        <li class="mb-1">Edit tanpa login/Admin</li>
                        <li class="mb-1">Foto tidak pantas</li>
                        <li class="mb-1">SKU duplikat</li>
                        <li class="mb-1">Kosongkan field wajib</li>
                    </ul>
                    <hr class="my-3">
                    <p class="mb-0 text-center small"><strong>Semua perubahan terekam. Cek sebelum simpan!</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CROP -->
<div class="modal fade" id="cropModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Gambar Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <input type="file" id="image-input" accept="image/*" class="d-none">
                <button type="button" class="btn btn-outline-secondary mb-3" onclick="document.getElementById('image-input').click()">
                    <i class="bi bi-upload"></i> Pilih Gambar
                </button>
                <div id="cropper-container" style="max-height: 400px; overflow: hidden;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="crop-btn" class="btn btn-success" disabled>
                    <i class="bi bi-check"></i> Gunakan Gambar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Cropper.js -->
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.js"></script>

<script>
let cropper;

// Toggle SKU
document.getElementById('toggle-sku')?.addEventListener('click', function() {
    const sku = document.getElementById('sku');
    const icon = this.querySelector('i');
    if (sku.hasAttribute('readonly')) {
        sku.removeAttribute('readonly');
        sku.focus();
        icon.classList.replace('bi-lock-fill', 'bi-unlock-fill');
        this.classList.replace('btn-outline-warning', 'btn-outline-danger');
    } else {
        sku.setAttribute('readonly', true);
        icon.classList.replace('bi-unlock-fill', 'bi-lock-fill');
        this.classList.replace('btn-outline-danger', 'btn-outline-warning');
    }
});

// Cropper
document.getElementById('image-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    if (!['image/jpeg', 'image/png'].includes(file.type)) {
        alert('Hanya JPG/PNG!');
        e.target.value = '';
        return;
    }
    if (file.size > 2 * 1024 * 1024) {
        alert('Maks 2MB!');
        e.target.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function(ev) {
        const img = new Image();
        img.src = ev.target.result;
        const container = document.getElementById('cropper-container');
        container.innerHTML = '';
        container.appendChild(img);

        cropper = new Cropper(img, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 0.8,
            responsive: true,
        });
        document.getElementById('crop-btn').disabled = false;
    };
    reader.readAsDataURL(file);
});

document.getElementById('crop-btn').addEventListener('click', function() {
    const canvas = cropper.getCroppedCanvas({ width: 800, height: 800 });
    const base64 = canvas.toDataURL('image/jpeg', 0.9);

    document.getElementById('cropped-image-data').value = base64;
    document.getElementById('cropped-preview').src = base64;
    document.getElementById('image-preview').style.display = 'block';

    const mainImg = document.getElementById('current-product-image');
    if (mainImg) mainImg.src = base64;

    bootstrap.Modal.getInstance(document.getElementById('cropModal')).hide();
});

document.getElementById('cropModal').addEventListener('hidden.bs.modal', function() {
    if (cropper) cropper.destroy();
    document.getElementById('cropper-container').innerHTML = '';
    document.getElementById('crop-btn').disabled = true;
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const priceInput = document.getElementById('price');

    // Format ribuan dengan titik
    function formatRupiah(angka) {
        if (!angka) return '';
        let number = angka.toString().replace(/[^0-9]/g, '');
        if (!number) return '';
        return number.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Real-time saat mengetik
    priceInput.addEventListener('input', function () {
        let value = this.value.replace(/[^0-9]/g, '');
        this.value = formatRupiah(value);
    });

    // SEBELUM SUBMIT: Hapus titik → kirim angka bersih
    const form = priceInput.closest('form');
    if (form) {
        form.addEventListener('submit', function (e) {
            // Hapus semua titik
            let clean = priceInput.value.replace(/\./g, '');
            if (clean === '') clean = '0';
            
            // Kembalikan ke input supaya controller terima angka bersih
            priceInput.value = clean;

            // Tambah field hidden biar pasti ke-update (solusi utama!)
            let hidden = document.getElementById('force_update');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'force_update';
                hidden.value = Date.now(); // nilai selalu beda
                hidden.id = 'force_update';
                form.appendChild(hidden);
            } else {
                hidden.value = Date.now();
            }
        });
    }

    // Format ulang saat halaman dimuat (edit)
    if (priceInput.value && !priceInput.value.includes('.')) {
        // Jika masih angka mentah (dari old()), format
        priceInput.value = formatRupiah(priceInput.value);
    }
});
</script>
<?= $this->endSection() ?>