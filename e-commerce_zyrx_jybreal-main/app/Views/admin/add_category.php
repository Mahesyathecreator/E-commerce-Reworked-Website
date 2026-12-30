<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Tambah Jenis product Baru</h1>
        <p class="text-muted">Buat kategori baru untuk pengelompokan produk</p>
    </div>
    <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary">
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
    <!-- Form Tambah Kategori -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="<?= base_url('admin/store-category') ?>" method="POST">
                    <?= csrf_field() ?>

                    <!-- Nama Kategori -->
                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold">Nama Product<span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>" 
                               id="name" name="name" required minlength="3" maxlength="255"
                               placeholder="Contoh: Hoodie, Kaos, Jaket" value="<?= old('name') ?>">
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
                                  placeholder="Opsional: Jelaskan jenis produk dalam kategori ini"><?= old('description') ?></textarea>
                        <div class="form-text">Maksimal 1000 karakter (opsional)</div>
                        <?php if (session('errors.description')): ?>
                            <div class="invalid-feedback"><?= esc(session('errors.description')) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-danger me-md-2">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-outline-success">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Kategori (di bawah form) -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0 fw-bold">Daftar product Saat Ini</h6>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($categories)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nama</th>
                                    <th>Deskripsi</th>
                                    <th>Dibuat</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td class="ps-4"><?= esc($category['name']) ?></td>
                                        <td class="text-muted small">
                                            <?= esc($category['description'] ?? '-') ?>
                                        </td>
                                        <td class="small">
                                            <?= date('d M Y', strtotime($category['created_at'])) ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= base_url('admin/edit-category/' . $category['id']) ?>" 
                                                   class="btn btn-outline-dark" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="<?= base_url('admin/delete-category/' . $category['id']) ?>" 
                                                   class="btn btn-outline-dark" title="Hapus"
                                                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center text-muted py-4 mb-0">Belum ada product yang ditambahkan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- CARD PANDUAN RESMI: PENAMBAHAN KATEGORI -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header text-dark">
                <h6 class="mb-0 fw-bold">Catatan Resmi: Prosedur Penambahan product</h6>
            </div>
            <div class="card-body small text-muted" style="font-size: 0.875rem; line-height: 1.5;">
                <p class="mb-2"><strong>Tujuan:</strong> Menambah products baru untuk produk.</p>

                <hr class="my-3">

                <h6 class="fw-bold text-success mb-2">Diperbolehkan</h6>
                <ul class="list-unstyled ps-3 mb-3" style="font-size: 0.8rem;">
                    <li class="mb-1">Nama kategori baru & unik</li>
                    <li class="mb-1">Deskripsi singkat (opsional)</li>
                    <li class="mb-1">Huruf besar/kecil sesuai kebutuhan</li>
                    <li class="mb-1">Cek daftar sebelum tambah</li>
                    <li class="mb-1">Buat sesuai kebutuhan bisnis</li>
                </ul>

                <h6 class="fw-bold text-danger mb-2">Tidak Diperbolehkan</h6>
                <ul class="list-unstyled ps-3 mb-3" style="font-size: 0.8rem;">
                    <li class="mb-1">Nama sudah ada (sistem tolak)</li>
                    <li class="mb-1">Kosongkan nama kategori</li>
                    <li class="mb-1">Nama > 255 karakter</li>
                    <li class="mb-1">Deskripsi > 1000 karakter</li>
                    <li class="mb-1">Simbol/emoji tidak relevan</li>
                    <li class="mb-1">Duplikasi kategori</li>
                    <li class="mb-1">Tanpa hak Admin</li>
                </ul>

                <hr class="my-3">

                <h6 class="fw-bold text-dark mb-2">Catatan Tambahan</h6>
                <ul class="list-unstyled ps-3 mb-0" style="font-size: 0.8rem;">
                    <li class="mb-1">Gunakan variasi: <em>Hoodie Pria</em></li>
                    <li class="mb-1">Minimal 3 huruf, bukan spasi</li>
                    <li class="mb-1">Semua terekam di log</li>
                    <li class="mb-1">Langsung bisa dipakai di produk</li>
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