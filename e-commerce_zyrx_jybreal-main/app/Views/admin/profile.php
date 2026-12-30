<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-3 px-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Profil Saya</h1>
            <p class="text-muted mb-0">Kelola identitas digital Anda sebagai pengelola sistem</p>
        </div>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-secondary w-100 w-md-auto">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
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

    <div class="row g-4">
        <!-- FORM PROFIL -->
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">

                    <form method="post" action="<?= base_url('admin/update-profile') ?>" id="profile-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="image" id="cropped-image-data" value="">

                        <!-- Foto Profil -->
                        <div class="p-3 pb-0 text-center">
                            <div class="position-relative d-inline-block mx-auto" style="width: 280px; height: 280px;">
                                <?php 
                                    $imagePath = !empty($user_data['image']) && file_exists(FCPATH . 'uploads/users/' . $user_data['image'])
                                        ? base_url('uploads/users/' . $user_data['image'])
                                        : null;
                                ?>
                                <div id="image-placeholder" class="w-100 h-100 rounded bg-white shadow-sm d-flex align-items-center justify-content-center text-muted">
                                    <?php if ($imagePath): ?>
                                        <img src="<?= $imagePath ?>" id="current-profile-image" class="w-100 h-100 rounded object-fit-cover" alt="Foto Profil">
                                    <?php else: ?>
                                        <i class="bi bi-person-circle fs-1"></i>
                                    <?php endif; ?>
                                </div>

                                <button type="button" 
                                        class="btn btn-dark position-absolute start-50 translate-middle-x bottom-0 mb-3 shadow-sm"
                                        id="open-crop-modal"
                                        style="z-index:10; border-radius:50px; padding:0.5rem 1.5rem;">
                                    <i class="bi bi-camera"></i> Ganti Foto
                                </button>
                            </div>

                            <div id="image-preview" class="mt-3" style="display:none;">
                                <p class="mb-1 text-muted small">Preview:</p>
                                <img id="cropped-preview" class="rounded shadow-sm" style="width:80px;height:80px;object-fit:cover;">
                            </div>
                        </div>

                        <div class="p-4 pt-3">
                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" required 
                                       value="<?= old('email', $user_data['email'] ?? '') ?>">
                            </div>

                            <!-- Nama Lengkap -->
                            <div class="mb-4">
                                <label for="nama_lengkap" class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                                       value="<?= old('nama_lengkap', $user_data['nama_lengkap'] ?? '') ?>">
                            </div>

                            <!-- Role + Lock/Unlock -->
                            <div class="mb-4">
                                <label class="form-label fw-bold d-block">Role Saat Ini</label>
                                <div class="input-group mb-2">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-shield-lock-fill text-primary"></i>
                                    </span>
                                    <input type="text" class="form-control" value="<?= esc($user_data['role'] ?? 'Admin') ?>" readonly>
                                    <button type="button" class="btn btn-outline-warning" id="toggle-role-edit">
                                        <i class="bi bi-lock-fill" id="lock-icon"></i>
                                        <span id="lock-text">Locked</span>
                                    </button>
                                </div>

                                <div id="role-select-container" style="display:none;">
                                    <label for="role" class="form-label fw-bold text-danger">
                                        Ubah Role (BERBAHAYA!)
                                    </label>
                                    <select class="form-select border-danger" id="role" name="role">
                                        <option value="">-- Pilih Role Baru --</option>
                                        <?php foreach (['Owner', 'Admin', 'Pegawai', 'Customer'] as $r): ?>
                                            <option value="<?= $r ?>" <?= ($user_data['role'] ?? '') === $r ? 'selected' : '' ?>><?= $r ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text text-danger mt-2">
                                        <strong>PERINGATAN:</strong> Mengubah role akan menghilangkan akses Admin Anda!
                                    </div>
                                </div>
                            </div>

                            <!-- Status Akun -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Status Akun</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi <?= $user_data['status'] === 'active' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' ?>"></i>
                                    </span>
                                    <input type="text" class="form-control" value="<?= ucfirst($user_data['status'] ?? 'active') ?>" readonly>
                                </div>
                                <small class="text-muted">Hanya bisa diubah oleh Admin lain.</small>
                            </div>

                            <!-- Password, Telepon, Alamat -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah">
                                <div class="form-text">Minimal 6 karakter</div>
                            </div>

                            <div class="mb-4">
                                <label for="phone" class="form-label fw-bold">Telepon</label>
                                <input type="tel" class="form-control" id="phone" name="phone" maxlength="15"
                                       value="<?= old('phone', $user_data['phone'] ?? '') ?>" placeholder="081234567890">
                                <div class="form-text">Maksimal 15 digit angka</div>
                            </div>

                            <div class="mb-4">
                                <label for="address" class="form-label fw-bold">Alamat</label>
                                <textarea class="form-control" id="address" name="address" rows="3"><?= old('address', $user_data['address'] ?? '') ?></textarea>
                            </div>

                            <div class="d-grid d-md-flex gap-2 mt-4">
                                <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-danger order-2 order-md-1">Batal</a>
                                <button type="submit" class="btn btn-outline-success order-1 order-md-2 flex-fill flex-md-grow-0">
                                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PANDUAN (sama seperti sebelumnya) -->
        <div class="col-lg-4 order-1 order-lg-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #1e3a8a, #1e40af);">
                    <h6 class="mb-0 fw-bold">Panduan Pengelolaan Profil Admin</h6>
                </div>
                <div class="card-body small text-muted" style="font-size: 0.875rem; line-height: 1.7;">
                    <!-- (isi panduan tetap sama seperti versi sebelumnya) -->
                    <h6 class="fw-bold text-success mb-2">Yang Boleh Anda Ubah</h6>
                    <ul class="list-unstyled mb-3">
                        <li class="mb-2">Email</li>
                        <li class="mb-2">Nama Lengkap</li>
                        <li class="mb-2">Password</li>
                        <li class="mb-2">Telepon & Alamat</li>
                        <li class="mb-2">Foto Profil (maks 2MB, JPG/PNG)</li>
                    </ul>
                    <hr class="my-3">
                    <h6 class="fw-bold text-danger mb-2">Yang TIDAK Boleh Anda Ubah Sendiri</h6>
                    <ul class="list-unstyled mb-3">
                        <li class="mb-2">Status Akun</li>
                        <li class="mb-2">Role → terkunci otomatis</li>
                    </ul>
                    <hr class="my-3">
                    <h6 class="fw-bold text-warning mb-2">Pengecualian: Mengubah Role</h6>
                    <div class="bg-warning bg-opacity-10 border border-warning rounded p-3 mb-3">
                        <p class="mb-2"><strong>Cara:</strong> Klik tombol <span class="badge bg-warning text-dark">Locked</span></p>
                        <p class="mb-0"><strong>Konsekuensi:</strong> Anda akan kehilangan akses Admin secara permanen.</p>
                    </div>
                    <div class="alert alert-danger small">
                        JANGAN klik unlock kecuali Anda benar-benar yakin!
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CROP (VERSI YANG SUDAH TERBUKTI STABIL 100%) -->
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
                <button type="button" id="crop-btn" class="btn btn-success" disabled>
                    Gunakan Foto
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Cropper.js + SweetAlert2 -->
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let cropper = null;
let roleEditMode = false;

// === TOMBOL GANTI FOTO → BUKA FILE PICKER ===
document.getElementById('open-crop-modal').addEventListener('click', () => {
    document.getElementById('image-input').click();
});

// === KETIKA FILE DIPILIH ===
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

        const modal = new bootstrap.Modal(document.getElementById('cropModal'));
        modal.show();
    };
    reader.readAsDataURL(file);
});

// === SIMPAN HASIL CROP ===
document.getElementById('crop-btn').addEventListener('click', function() {
    if (!cropper) return;

    const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
    const base64 = canvas.toDataURL('image/jpeg', 0.9);

    document.getElementById('cropped-image-data').value = base64;
    document.getElementById('cropped-preview').src = base64;
    document.getElementById('image-preview').style.display = 'block';

    // Update placeholder utama
    document.getElementById('image-placeholder').innerHTML = 
        `<img src="${base64}" class="w-100 h-100 rounded object-fit-cover">`;

    bootstrap.Modal.getInstance(document.getElementById('cropModal')).hide();
});

// === RESET MODAL ===
document.getElementById('cropModal').addEventListener('hidden.bs.modal', function() {
    if (cropper) { cropper.destroy(); cropper = null; }
    document.getElementById('cropper-container').innerHTML = '';
    document.getElementById('cropper-container').style.display = 'none';
    document.getElementById('crop-btn').disabled = true;
    document.getElementById('image-input').value = '';
});

// === LOCK/UNLOCK ROLE ===
document.getElementById('toggle-role-edit').addEventListener('click', function () {
    if (roleEditMode) {
        // Kunci kembali
        document.getElementById('role-select-container').style.display = 'none';
        document.getElementById('lock-icon').classList.replace('bi-unlock-fill', 'bi-lock-fill');
        document.getElementById('lock-text').textContent = 'Locked';
        this.classList.remove('btn-danger');
        this.classList.add('btn-outline-warning');
        roleEditMode = false;
    } else {
        Swal.fire({
            title: 'PERINGATAN! ANDA AKAN MENGUBAH ROLE!',
            html: `<div class="text-start">
                <p>Jika anda mengganti role maka anda <strong>tidak dapat login sebagai admin lagi</strong>.</p>
                <p>Jika tidak disengaja, hubungi <strong>Maintenance IT</strong> segera.</p>
            </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Saya Yakin!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('role-select-container').style.display = 'block';
                document.getElementById('lock-icon').classList.replace('bi-lock-fill', 'bi-unlock-fill');
                document.getElementById('lock-text').textContent = 'Unlocked';
                document.getElementById('toggle-role-edit').classList.remove('btn-outline-warning');
                document.getElementById('toggle-role-edit').classList.add('btn-danger');
                roleEditMode = true;
            }
        });
    }
});
</script>

<?= $this->endSection() ?>