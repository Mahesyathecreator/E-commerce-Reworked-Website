<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row g-5">
        <!-- Sidebar Kiri -->
  <div class="col-lg-3">
    <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
          <div class="card-body text-center p-4">
                    <?php 
                    $imageFile = $user['image'] ?? '';
                    $imagePath = (!empty($imageFile) && file_exists(FCPATH . 'uploads/users/' . $imageFile))
                        ? base_url('uploads/users/' . $imageFile) . '?v=' . time()
                        : base_url('assets/img/default-avatar.png');
                    ?>
                    <img src="<?= $imagePath ?>" 
                         class="rounded-circle mb-3" width="120" height="120" 
                         style="object-fit: cover; border: 5px solid #fff; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
                    <h5 class="mb-1"><?= esc($user['nama_lengkap'] ?? session()->get('nama_lengkap')) ?></h5>
                    <small class="text-muted"><?= esc($user['email'] ?? session()->get('email')) ?></small>
                </div>
        <div class="list-group list-group-flush">
            <a href="<?= base_url('customer/profile') ?>" 
               class="list-group-item list-group-item-action <?= uri_string() === 'customer/profile' ? 'active bg-dark text-white' : '' ?>">
                <i class="bi bi-person me-2"></i> Profil Saya
            </a>
            <a href="<?= base_url('customer/profile/addresses') ?>" 
               class="list-group-item list-group-item-action <?= uri_string() === 'customer/profile/addresses' ? 'active bg-dark text-white' : '' ?>">
                <i class="bi bi-house-door me-2"></i> Alamat Pengiriman
            </a>
            <a href="<?= base_url('customer/profile/orders') ?>" 
               class="list-group-item list-group-item-action <?= (uri_string() === 'customer/profile/orders' || str_starts_with(uri_string(), 'customer/profile/orders/')) ? 'active bg-dark text-white' : '' ?>">
                <i class="bi bi-bag me-2"></i> Pesanan Saya
            </a>
            <a href="<?= base_url('customer/profile/wishlist') ?>" 
               class="list-group-item list-group-item-action <?= uri_string() === 'customer/profile/wishlist' ? 'active bg-dark text-white' : '' ?>">
                <i class="bi bi-heart me-2"></i> Wishlist
            </a>
        </div>
    </div>
</div>

        <!-- Konten Utama -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h4 class="mb-0"><i class="bi bi-person-circle me-2"></i> Profil Saya</h4>
                    <small class="text-muted">Kelola informasi profil Anda</small>
                </div>

                <div class="card-body pt-4">

                    <!-- ALERT -->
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

                    <form method="post" action="<?= base_url('customer/profile/update') ?>" id="profile-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="image" id="cropped-image-data" value="">

                        <!-- Foto Profil -->
                        <div class="text-center mb-5">
                            <div class="position-relative d-inline-block" style="width: 200px; height: 200px;">
                                <div id="image-placeholder" class="w-100 h-100 rounded-circle bg-white shadow d-flex align-items-center justify-content-center overflow-hidden">
                                    <?php if (!empty($user['image']) && file_exists(FCPATH . 'uploads/users/' . $user['image'])): ?>
                                        <img src="<?= base_url('uploads/users/' . $user['image']) . '?v=' . time() ?>" 
                                             id="current-profile-image" class="w-100 h-100 object-fit-cover" alt="Foto Profil">
                                    <?php else: ?>
                                        <i class="bi bi-person-circle fs-1 text-muted"></i>
                                    <?php endif; ?>
                                </div>

                                <button type="button" class="btn btn-dark position-absolute bottom-0 start-50 translate-middle-x mb-3 shadow-sm"
                                        id="open-crop-modal" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                                    <i class="bi bi-camera"></i> Ganti Foto
                                </button>
                            </div>

                            <div id="image-preview" class="mt-3" style="display:none;">
                                <p class="mb-1 text-muted small">Preview:</p>
                                <img id="cropped-preview" class="rounded-circle shadow" style="width:80px;height:80px;object-fit:cover;">
                            </div>
                        </div>

                        <div class="row g-4">
                            <!-- Nama Lengkap -->
                            <div class="col-12">
                                <label for="nama_lengkap" class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="nama_lengkap" name="nama_lengkap" required
                                       value="<?= old('nama_lengkap', $user['nama_lengkap'] ?? '') ?>" placeholder="Masukkan nama lengkap">
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required
                                       value="<?= old('email', $user['email'] ?? '') ?>" readonly>
                                <div class="form-text">Email tidak bisa diubah</div>
                            </div>

                            <!-- No. Telepon -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold">No. Telepon</label>
                                <input type="text" class="form-control" id="phone" name="phone" maxlength="15"
                                       value="<?= old('phone', $user['phone'] ?? '') ?>" placeholder="081234567890">
                                <div class="form-text">Opsional</div>
                            </div>

                            <!-- Password Baru -->
                            <div class="col-12">
                                <label for="password" class="form-label fw-bold">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Kosongkan jika tidak ingin mengubah password">
                                <div class="form-text">Minimal 6 karakter</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-outline-secondary px-5">Batal</a>
                            <button type="submit" class="btn btn-dark px-5">
                                <i class="bi bi-check-lg"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crop Foto (tetap sama) -->
<div class="modal fade" id="cropModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Foto Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <input type="file" id="image-input" accept="image/jpeg,image/png" class="d-none">
                <button type="button" class="btn btn-outline-secondary mb-3" id="select-image-btn">
                    Pilih Gambar
                </button>
                <div id="cropper-container" class="mx-auto" style="max-height: 400px; display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="crop-btn" class="btn btn-success" disabled>Gunakan Foto</button>
            </div>
        </div>
    </div>
</div>

<!-- Cropper.js -->
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.js"></script>

<script>
let cropper = null;

document.getElementById('open-crop-modal').addEventListener('click', () => {
    document.getElementById('image-input').click();
});

document.getElementById('image-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
        alert('Hanya JPG/PNG yang diperbolehkan!');
        e.target.value = '';
        return;
    }
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran maksimal 2MB!');
        e.target.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function(ev) {
        const img = document.createElement('img');
        img.src = ev.target.result;

        const container = document.getElementById('cropper-container');
        container.innerHTML = '';
        container.appendChild(img);
        container.style.display = 'block';

        if (cropper) cropper.destroy();
        cropper = new Cropper(img, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 0.8,
            responsive: true,
            minCropBoxWidth: 100,
            minCropBoxHeight: 100
        });

        document.getElementById('crop-btn').disabled = false;
        new bootstrap.Modal(document.getElementById('cropModal')).show();
    };
    reader.readAsDataURL(file);
});

document.getElementById('crop-btn').addEventListener('click', function() {
    if (!cropper) return;

    const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
    const base64 = canvas.toDataURL('image/jpeg', 0.9);

    document.getElementById('cropped-image-data').value = base64;
    document.getElementById('cropped-preview').src = base64;
    document.getElementById('image-preview').style.display = 'block';

    document.getElementById('image-placeholder').innerHTML = 
        `<img src="${base64}" class="w-100 h-100 rounded-circle object-fit-cover">`;

    bootstrap.Modal.getInstance(document.getElementById('cropModal')).hide();
});

document.getElementById('cropModal').addEventListener('hidden.bs.modal', function() {
    if (cropper) { cropper.destroy(); cropper = null; }
    document.getElementById('cropper-container').innerHTML = '';
    document.getElementById('cropper-container').style.display = 'none';
    document.getElementById('crop-btn').disabled = true;
    document.getElementById('image-input').value = '';
});
</script>

<?= $this->endSection() ?>