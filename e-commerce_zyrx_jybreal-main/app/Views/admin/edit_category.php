<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Edit Kategori</h1>
        <p class="text-muted">Perbarui kategori: <strong><?= esc($category['name'] ?? 'Tidak diketahui') ?></strong></p>
    </div>
    <a href="<?= base_url('admin/add-category') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <p class="mb-0"><?= esc($error) ?></p>
        <?php endforeach; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Form Edit Kategori -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="<?= base_url('admin/update-category/' . $category['id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <!-- Nama Kategori -->
                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>" 
                               id="name" name="name" required minlength="3" maxlength="255"
                               placeholder="Contoh: Hoodie Pria" 
                               value="<?= old('name', $category['name'] ?? '') ?>">
                        <div class="form-text">Minimal 3 karakter, maksimal 255 karakter</div>
                        <?php if (session('errors.name')): ?>
                            <div class="invalid-feedback"><?= esc(session('errors.name')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control <?= session('errors.description') ? 'is-invalid' : '' ?>" 
                                  id="description" name="description" rows="4" maxlength="1000"
                                  placeholder="Opsional: Jelaskan jenis produk dalam kategori ini"><?= old('description', $category['description'] ?? '') ?></textarea>
                        <div class="form-text">Maksimal 1000 karakter (opsional)</div>
                        <?php if (session('errors.description')): ?>
                            <div class="invalid-feedback"><?= esc(session('errors.description')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('admin/add-category') ?>" class="btn btn-outline-danger me-md-2">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-outline-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- CARD PANDUAN RESMI: PENGEDITAN KATEGORI -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header text-dark">
                <h6 class="mb-0 fw-bold">Catatan Resmi: Prosedur Pengeditan Kategori</h6>
            </div>
            <div class="card-body small text-muted" style="font-size: 0.875rem; line-height: 1.5;">
                <h6 class="fw-bold text-dark mb-2">Langkah Umum</h6>
                <ol class="ps-3 mb-3" style="font-size: 0.8rem;">
                    <li>Login sebagai <strong>Admin</strong>.</li>
                    <li>Pilih kategori dari daftar.</li>
                    <li>Edit <strong>Nama</strong> atau <strong>Deskripsi</strong>.</li>
                    <li>Klik <strong>Simpan Perubahan</strong>.</li>
                    <li>Pastikan muncul pesan sukses.</li>
                </ol>

                <hr class="my-3">

                <h6 class="fw-bold text-success mb-2">Diperbolehkan</h6>
                <ul class="list-unstyled ps-3 mb-3" style="font-size: 0.8rem;">
                    <li class="mb-1">Perbaiki ejaan</li>
                    <li class="mb-1">Ubah deskripsi</li>
                    <li class="mb-1">Biarkan field tidak berubah</li>
                    <li class="mb-1">Nama tetap relevan & jelas</li>
                </ul>

                <h6 class="fw-bold text-danger mb-2">Tidak Diperbolehkan</h6>
                <ul class="list-unstyled ps-3 mb-3" style="font-size: 0.8rem;">
                    <li class="mb-1">Edit kategori tidak ditemukan</li>
                    <li class="mb-1">Nama sudah dipakai kategori lain</li>
                    <li class="mb-1">Kosongkan nama kategori</li>
                    <li class="mb-1">Nama > 255 karakter</li>
                    <li class="mb-1">Deskripsi > 1000 karakter</li>
                    <li class="mb-1">Simbol/emoji tidak relevan</li>
                    <li class="mb-1">Tanpa hak Admin</li>
                    <li class="mb-1">Simpan tanpa perubahan</li>
                </ul>

                <hr class="my-3">

                <h6 class="fw-bold text-dark mb-2">Catatan Tambahan</h6>
                <ul class="list-unstyled ps-3 mb-0" style="font-size: 0.8rem;">
                    <li class="mb-1">Gunakan variasi: <em>Hoodie Oversize</em></li>
                    <li class="mb-1">Cek daftar kategori</li>
                    <li class="mb-1">Semua perubahan terekam</li>
                    <li class="mb-1">Kategori langsung update</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Script Validasi Klien -->
<script>
document.getElementById('name')?.addEventListener('input', function(e) {
    const input = e.target;
    const value = input.value.trim();
    if (value.length > 0 && value.length < 3) {
        input.setCustomValidity('Nama minimal 3 karakter.');
    } else if (value.length > 255) {
        input.setCustomValidity('Nama maksimal 255 karakter.');
    } else {
        input.setCustomValidity('');
    }
});

document.getElementById('description')?.addEventListener('input', function(e) {
    const input = e.target;
    if (input.value.length > 1000) {
        input.value = input.value.slice(0, 1000);
        alert('Deskripsi maksimal 1000 karakter.');
    }
});
</script>

<?= $this->endSection() ?>