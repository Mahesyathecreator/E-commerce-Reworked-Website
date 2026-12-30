<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-3 px-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Edit Pengguna</h1>
            <?php 
                $displayName = !empty($user_data['nama_lengkap']) ? $user_data['nama_lengkap'] : $user_data['email'];
            ?>
            <p class="text-muted mb-0">Perbarui data pengguna: <strong><?= esc($displayName) ?></strong></p>
        </div>
        <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary w-100 w-md-auto">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Alert Messages -->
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

    <!-- SATU ROW UNTUK FORM + PANDUAN -->
    <div class="row g-4">
        <!-- FORM EDIT (Kiri - 8 kolom) -->
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">

                    <form method="post" action="<?= base_url('admin/update-user/' . $user_data['id']) ?>" id="edit-user-form">
                        <?= csrf_field() ?>

                        <!-- Hidden Input untuk Gambar Crop -->
                        <input type="hidden" name="image" id="cropped-image-data" value="">

                        <!-- Profil Gambar -->
                        <div class="p-3 pb-0 text-center">
                            <div class="position-relative d-inline-block mx-auto" style="width: 280px; height: 280px;">
                                <?php 
                                    $imagePath = !empty($user_data['image']) && file_exists(FCPATH . 'uploads/users/' . $user_data['image'])
                                        ? base_url('uploads/users/' . $user_data['image'])
                                        : null;
                                ?>

                                <!-- Gambar Utama -->
                                <div id="image-placeholder" class="w-100 h-100 rounded bg-white shadow-sm d-flex align-items-center justify-content-center text-muted">
                                    <?php if ($imagePath): ?>
                                        <img src="<?= $imagePath ?>" id="current-profile-image" class="w-100 h-100 rounded object-fit-cover" alt="<?= esc($displayName) ?>">
                                    <?php else: ?>
                                        <i class="bi bi-person-circle fs-1"></i>
                                    <?php endif; ?>
                                </div>

                                <!-- Tombol Ganti Foto -->
                                <button type="button" 
                                        class="btn btn-dark position-absolute start-50 translate-middle-x bottom-0 mb-3 shadow-sm"
                                        id="open-crop-modal"
                                        style="z-index: 10; border-radius: 50px; font-size: 0.875rem; padding: 0.4rem 1.2rem;">
                                    <i class="bi bi-camera"></i> Ganti
                                </button>
                            </div>

                            <!-- Preview Hasil Crop -->
                            <div id="image-preview" class="mt-3" style="display: none;">
                                <p class="mb-1 text-muted small">Preview:</p>
                                <img id="cropped-preview" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                        </div>

                        <!-- Form Fields -->
                        <div class="p-4 pt-3">
                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control form-control-lg <?= session('errors.email') ? 'is-invalid' : '' ?>" 
                                       id="email" name="email" required 
                                       value="<?= old('email', $user_data['email']) ?>" 
                                       placeholder="contoh@domain.com">
                                <?php if (session('errors.email')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.email')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Nama Lengkap -->
                            <div class="mb-4">
                                <label for="nama_lengkap" class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" 
                                       class="form-control <?= session('errors.nama_lengkap') ? 'is-invalid' : '' ?>" 
                                       id="nama_lengkap" name="nama_lengkap" 
                                       value="<?= old('nama_lengkap', $user_data['nama_lengkap']) ?>" 
                                       placeholder="John Doe">
                                <?php if (session('errors.nama_lengkap')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.nama_lengkap')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password Baru</label>
                                <input type="password" 
                                       class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" 
                                       id="password" name="password" minlength="6"
                                       placeholder="Kosongkan jika tidak ingin mengubah">
                                <div class="form-text">Minimal 6 karakter. Kosongkan jika tidak ingin mengubah.</div>
                                <?php if (session('errors.password')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.password')) ?></div>
                                <?php endif; ?>
                            </div>

                       <!-- Ganti bagian Role -->
<div class="mb-4">
    <label for="role" class="form-label fw-bold">Role <span class="text-danger">*</span></label>
    <select class="form-select <?= session('errors.role') ? 'is-invalid' : '' ?>" 
            id="role" name="role" required>
        <option value="">Pilih Role</option>
        <?php 
        $current_user = session()->get();
        $is_editing_self = ($current_user['user_id'] ?? 0) == $user_data['id'];
        $is_owner = $user_data['role'] === 'Owner';

        // Admin hanya boleh ubah role ke Pegawai/Customer, kecuali kalau edit Owner atau diri sendiri
        $allowed = ($is_owner || $is_editing_self) ? ['Owner', 'Admin', 'Pegawai', 'Customer'] : ['Pegawai', 'Customer'];
        
        foreach ($allowed as $r): ?>
            <option value="<?= $r ?>" <?= old('role', $user_data['role']) === $r ? 'selected' : '' ?>><?= $r ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (!$is_owner && !$is_editing_self && in_array('Owner', $allowed)): ?>
        <div class="form-text text-danger">Hanya Owner yang bisa mengubah role Owner/Admin.</div>
    <?php endif; ?>
    <?php if (session('errors.role')): ?>
        <div class="invalid-feedback"><?= esc(session('errors.role')) ?></div>
    <?php endif; ?>
</div>

                            <!-- Alamat -->
                            <div class="mb-4">
                                <label for="address" class="form-label fw-bold">Alamat</label>
                                <textarea class="form-control <?= session('errors.address') ? 'is-invalid' : '' ?>" 
                                          id="address" name="address" rows="3" 
                                          placeholder="Masukkan alamat lengkap"><?= old('address', $user_data['address']) ?></textarea>
                                <?php if (session('errors.address')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.address')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Telepon -->
                            <div class="mb-4">
                                <label for="phone" class="form-label fw-bold">Telepon</label>
                                <input type="tel" 
                                       class="form-control <?= session('errors.phone') ? 'is-invalid' : '' ?>" 
                                       id="phone" name="phone" 
                                       value="<?= old('phone', $user_data['phone']) ?>" 
                                       maxlength="15" pattern="\d{1,15}" placeholder="081234567890">
                                <div class="form-text">Maksimal 15 digit angka</div>
                                <?php if (session('errors.phone')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.phone')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Status -->
                            <div class="mb-4">
                                <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                <select class="form-select <?= session('errors.status') ? 'is-invalid' : '' ?>" 
                                        id="status" name="status" required>
                                    <option value="active" <?= old('status', $user_data['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= old('status', $user_data['status']) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                                <?php if (session('errors.status')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.status')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid d-md-flex gap-2 mt-4">
                                <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-danger order-2 order-md-1">Batal</a>
                                <button type="submit" class="btn btn-outline-success order-1 order-md-2 flex-fill flex-md-grow-0">
                                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PANDUAN RESMI (Kanan - 4 kolom) -->
        <div class="col-lg-4 order-1 order-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold text-dark">Panduan Resmi: Edit Data Pengguna</h6>
                </div>
                <div class="card-body small text-muted" style="font-size: 0.875rem; line-height: 1.5;">
                    <p class="mb-2"><strong>Tujuan:</strong> Memperbarui data pengguna.</p>
                    <p class="mb-3"><strong>Akses:</strong> Hanya Admin.</p>

                    <hr class="my-3">

                    <h6 class="fw-bold text-dark mb-2">Ketentuan Pengisian</h6>
                    <ol class="list-unstyled mb-3 ps-3">
                        <li class="mb-2"><strong>Email:</strong> Unik, maks 100 karakter.</li>
                        <li class="mb-2"><strong>Nama Lengkap:</strong> Maks 80 karakter.</li>
                        <li class="mb-2"><strong>Password:</strong> Min 6 karakter (opsional).</li>
                        <li class="mb-2"><strong>Role:</strong> Owner, Admin, Pegawai,</li>
                        <li class="mb-2"><strong>Alamat:</strong> Maks 200 karakter.</li>
                        <li class="mb-2"><strong>Telepon:</strong> Hanya angka, maks 15 digit.</li>
                        <li class="mb-2"><strong>Status:</strong> Active / Inactive.</li>
                        <li class="mb-2"><strong>Foto:</strong> JPG/PNG, maks 2MB.</li>
                    </ol>

                    <hr class="my-3">

                    <h6 class="fw-bold text-dark mb-2">Prosedur</h6>
                    <ol class="ps-3 mb-3" style="font-size: 0.8rem;">
                        <li>Pilih pengguna → klik <strong>Edit</strong>.</li>
                        <li>Periksa & ubah data.</li>
                        <li><strong>Crop foto</strong> jika ganti.</li>
                        <li>Klik <strong>Simpan Perubahan</strong>.</li>
                    </ol>

                    <hr class="my-3">

                    <h6 class="fw-bold text-dark mb-2">Etika</h6>
                    <ul class="list-unstyled ps-3 mb-0" style="font-size: 0.8rem;">
                        <li>Jangan ubah <strong>Owner</strong> tanpa izin.</li>
                        <li>Jangan ganti password tanpa pemberitahuan.</li>
                        <li>Jangan unggah foto tidak pantas.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CROP -->
<div class="modal fade" id="cropModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Gambar Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <input type="file" id="image-input" accept="image/jpeg,image/png" class="d-none">
                <button type="button" class="btn btn-outline-secondary mb-3" id="select-image-btn">
                    <i class="bi bi-upload"></i> Pilih Gambar
                </button>
                <div id="cropper-container" class="mx-auto" style="max-height: 400px; display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="crop-btn" class="btn btn-success" disabled>
                    <i class="bi bi-check"></i> Gunakan Foto
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Cropper.js -->
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.js"></script>

<script>
let cropper = null;

// Buka modal → langsung pilih file
document.getElementById('open-crop-modal').addEventListener('click', () => {
    document.getElementById('image-input').click();
});

// Proses file
document.getElementById('image-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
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

        const modal = new bootstrap.Modal(document.getElementById('cropModal'));
        modal.show();
    };
    reader.readAsDataURL(file);
});

// Simpan crop
document.getElementById('crop-btn').addEventListener('click', function() {
    if (!cropper) return;

    const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
    const base64 = canvas.toDataURL('image/jpeg', 0.9);

    document.getElementById('cropped-image-data').value = base64;
    document.getElementById('cropped-preview').src = base64;
    document.getElementById('image-preview').style.display = 'block';

    // Update placeholder utama
    const placeholder = document.getElementById('image-placeholder');
    placeholder.innerHTML = `<img src="${base64}" class="w-100 h-100 rounded shadow-sm" style="object-fit: cover;">`;

    bootstrap.Modal.getInstance(document.getElementById('cropModal')).hide();
});

// Reset modal
document.getElementById('cropModal').addEventListener('hidden.bs.modal', function() {
    if (cropper) {
        cropper.destroy();
        cropper = null;
    }
    document.getElementById('cropper-container').innerHTML = '';
    document.getElementById('cropper-container').style.display = 'none';
    document.getElementById('crop-btn').disabled = true;
    document.getElementById('image-input').value = '';
});

// Validasi telepon
document.getElementById('phone')?.addEventListener('input', function(e) {
    const value = e.target.value.replace(/\D/g, '');
    if (value.length > 15) {
        e.target.value = value.slice(0, 15);
        alert('Maksimal 15 digit!');
    } else {
        e.target.value = value;
    }
});
</script>

<?= $this->endSection() ?>