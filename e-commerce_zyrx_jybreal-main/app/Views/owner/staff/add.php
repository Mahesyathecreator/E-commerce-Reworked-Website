<?= $this->extend('layout/owner_layout') ?>
<?= $this->section('title') ?>Tambah Staff Baru<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-6">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-gradient-primary text-white text-center py-4 rounded-top-4">
                <h3 class="mb-0 fw-bold">
                    <i class="bi bi-person-plus-fill me-3"></i>Tambah Staff Baru
                </h3>
                <p class="mb-0 mt-2 opacity-90">Isi data dengan benar. Staff akan langsung aktif setelah disimpan.</p>
            </div>

            <div class="card-body p-5">

                <!-- ALERT SUKSES -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- ALERT ERROR VALIDASI -->
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Periksa kembali isian berikut:</strong>
                        <ul class="mt-2 mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- FORM -->
                <form method="post" action="<?= base_url('owner/staff/add') ?>" class="needs-validation" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-4">
                        <label for="nama_lengkap" class="form-label fw-bold text-dark">
                            <i class="bi bi-person-fill me-2"></i>Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control form-control-lg <?= session('errors.nama_lengkap') ? 'is-invalid' : '' ?>" 
                               id="nama_lengkap" 
                               name="nama_lengkap" 
                               value="<?= old('nama_lengkap') ?>" 
                               placeholder="Contoh: Rina Susanti"
                               required>
                        <div class="invalid-feedback">
                            Nama lengkap minimal 3 karakter.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-bold text-dark">
                            <i class="bi bi-envelope-fill me-2"></i>Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control form-control-lg <?= session('errors.email') ? 'is-invalid' : '' ?>" 
                               id="email" 
                               name="email" 
                               value="<?= old('email') ?>" 
                               placeholder="staff@rexbrill.com"
                               required>
                        <div class="form-text">Email ini akan digunakan untuk login.</div>
                        <div class="invalid-feedback">
                            Email tidak valid & belum pernah digunakan.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold text-dark">
                            <i class="bi bi-lock-fill me-2"></i>Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-lg">
                            <input type="password" 
                                   class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" 
                                   id="password" 
                                   name="password" 
                                   minlength="6"
                                   placeholder="Minimal 6 karakter"
                                   required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">
                            Password minimal 6 karakter.
                        </div>
                    </div>

                    <div class="mb-5">
                        <label for="role" class="form-label fw-bold text-dark">
                            <i class="bi bi-shield-fill-check me-2"></i>Role <span class="text-danger">*</span>
                        </label>
                        <select class="form-select form-select-lg <?= session('errors.role') ? 'is-invalid' : '' ?>" 
                               id="role" 
                               name="role" 
                               required>
                            <option value="" disabled <?= old('role') ? '' : 'selected' ?>>Pilih role staff</option>
                            <option value="Admin" <?= old('role') == 'Admin' ? 'selected' : '' ?>>Admin (Full Akses)</option>
                            <option value="Pegawai" <?= old('role') == 'Pegawai' ? 'selected' : '' ?>>Pegawai (Akses Terbatas)</option>
                        </select>
                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle"></i> 
                            Admin bisa kelola semua, Pegawai hanya transaksi & produk.
                        </div>
                    </div>

                    <!-- TOMBOL -->
                    <div class="d-grid d-md-flex justify-content-end gap-3">
                        <a href="<?= base_url('owner/staff') ?>" class="btn btn-lg btn-light border">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-lg btn-primary px-5">
                            <i class="bi bi-person-check-fill me-2"></i>Simpan & Aktifkan Staff
                        </button>
                    </div>
                </form>
            </div>

            <div class="card-footer bg-light text-center py-4">
                <small class="text-muted">
                    <i class="bi bi-shield-lock"></i> 
                    Staff baru akan langsung aktif dan bisa login setelah disimpan.
                </small>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function () {
    const password = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
});

// Bootstrap form validation
(() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>
<?= $this->endSection() ?>