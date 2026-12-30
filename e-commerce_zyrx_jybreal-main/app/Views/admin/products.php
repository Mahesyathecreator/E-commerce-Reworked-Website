<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Manajemen Produk</h1>
        <p class="text-muted">Kelola katalog preloved Zyrx & Jybreal (<?= $total_products ?> produk)</p>
    </div>
    <div class="btn-group" role="group">
        <a href="<?= base_url('admin/add-product') ?>" class="btn btn-outline-dark">
            <i class="bi bi-plus-circle me-2"></i>Tambah Produk
        </a>
        <a href="<?= base_url('admin/add-category') ?>" class="btn btn-outline-dark">
            <i class="bi bi-plus-circle me-2"></i>Tambah Category
        </a>
    </div>
</div>

<!-- Filter Form -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="get" class="row g-3" id="filterForm">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau deskripsi" 
                       value="<?= esc($search ?? '') ?>">
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select">
                    <option value="all">Semua Product</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat['id']) ?>" 
                            <?= ($selected_category ?? 'all') === (string)$cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="gender" class="form-select">
                    <option value="all">Semua Category</option>
                    <option value="Anak" <?= ($selected_gender ?? 'all') === 'Anak' ? 'selected' : '' ?>>Anak</option>
                    <option value="Pria" <?= ($selected_gender ?? 'all') === 'Pria' ? 'selected' : '' ?>>Pria</option>
                    <option value="Wanita" <?= ($selected_gender ?? 'all') === 'Wanita' ? 'selected' : '' ?>>Wanita</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-success flex-fill">
                    <i class="bi bi-search"></i> Cari...
                </button>
                <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary flex-fill">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- TAMPILAN DESKTOP: TABEL -->
<div class="card shadow-sm border-0 d-none d-md-block">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th style="width: 120px;">Harga</th>
                        <th style="width: 80px;">Stok</th>
                        <th style="width: 120px;">Jenis Product</th>
                        <th style="width: 100px;">Gender</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-1 d-block mb-3"></i>
                                <h5>Tidak ada produk ditemukan.</h5>
                                <p class="text-muted">Coba ubah filter atau tambah produk baru.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <?php if ($product['image'] && file_exists(ROOTPATH . 'public/uploads/products/' . $product['image'])): ?>
                                    <img src="<?= base_url('uploads/products/' . $product['image']) ?>" 
                                         alt="<?= esc($product['name']) ?>" 
                                         class="rounded" 
                                         style="width: 50px; height: 50px; object-fit: cover;"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-muted fs-4"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= esc($product['name']) ?></strong>
                                <br>
                                <small class="text-muted">
                                    <?= esc(strlen($product['description']) > 60 ? substr($product['description'], 0, 60) . '...' : $product['description']) ?>
                                </small>
                            </td>
                            <td class="text-end">
                                <strong>Rp <?= number_format($product['price'], 0, ',', '.') ?></strong>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= $product['stock'] >= 10 ? 'bg-dark' : ($product['stock'] > 0 ? 'bg-warning' : 'bg-danger') ?>">
                                    <?= $product['stock'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="text-truncate d-inline-block" style="max-width: 110px;">
                                    <?= esc($product['category_name'] ?? 'Tanpa Kategori') ?>
                                </span>
                            </td>
                            <td>
                                <span class="text-dark">
                                    <?= esc($product['gender'] ?? '—') ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= base_url('admin/edit-product/' . $product['id']) ?>" 
                                       class="btn btn-outline-dark" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-outline-dark"
                                            onclick="confirmDelete(<?= $product['id'] ?>, '<?= esc($product['name'], 'js') ?>')"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER: Info + Pagination (TETAP ADA!) -->
        <?php if ($total_products > $per_page): ?>
        <div class="card-footer bg-transparent border-top-0 px-4 py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <!-- Info Kiri (bisa ditambah nanti) -->
                <div class="text-muted small">
                    Menampilkan <?= count($products) ?> dari <?= $total_products ?> produk
                </div>

                <!-- Pagination Tengah -->
                <div class="flex-grow-1 d-flex justify-content-center">
                    <?= $pager->links('default', 'bootstrap_pagination') ?>
                </div>

                <!-- Spacer Kanan -->
                <div class="d-none d-md-block" style="width: 1px;"></div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- TAMPILAN MOBILE: CARD -->
<div class="d-md-none">
    <div class="row g-3">
        <?php if (empty($products)): ?>
            <div class="col-12">
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox display-1 d-block mb-3"></i>
                    <h5>Tidak ada produk ditemukan.</h5>
                    <p class="text-muted">Coba ubah filter atau tambah produk baru.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
            <div class="col-12">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="row g-0">
                        <div class="col-4">
                            <?php if ($product['image'] && file_exists(ROOTPATH . 'public/uploads/products/' . $product['image'])): ?>
                                <img src="<?= base_url('uploads/products/' . $product['image']) ?>" 
                                     class="img-fluid rounded-start h-100 w-100" 
                                     style="object-fit: cover;" 
                                     alt="<?= esc($product['name']) ?>">
                            <?php else: ?>
                                <div class="bg-light rounded-start d-flex align-items-center justify-content-center h-100">
                                    <i class="bi bi-image fs-2 text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-8">
                            <div class="card-body py-3 px-3 d-flex flex-column h-100">
                                <h6 class="card-title mb-1 fw-bold"><?= esc($product['name']) ?></h6>
                                <small class="text-muted mb-2">
                                    <?= esc(strlen($product['description']) > 50 ? substr($product['description'], 0, 50) . '...' : $product['description']) ?>
                                </small>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-dark fw-bold small">
                                        Rp <?= number_format($product['price'], 0, ',', '.') ?>
                                    </span>
                                    <span class="badge rounded-pill <?= $product['stock'] >= 10 ? 'bg-susscedd' : ($product['stock'] > 0 ? 'bg-warning' : 'bg-danger') ?>">
                                        <?= $product['stock'] ?>
                                    </span>
                                </div>

                                <div class="small text-muted mb-3">
                                    <i class="bi bi-tag me-1"></i> <?= esc($product['category_name'] ?? 'Tanpa Kategori') ?>
                                    <span class="mx-2">•</span>
                                    <i class="bi bi-person me-1"></i> <?= esc($product['gender'] ?? '—') ?>
                                </div>

                                <div class="mt-auto d-flex gap-2">
                                    <a href="<?= base_url('admin/edit-product/' . $product['id']) ?>" 
                                       class="btn btn-sm btn-outline-dark flex-fill">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-dark flex-fill"
                                            onclick="confirmDelete(<?= $product['id'] ?>, '<?= esc($product['name'], 'js') ?>')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination untuk Mobile -->
    <?php if ($total_products > $per_page): ?>
    <div class="mt-4 d-flex justify-content-center">
        <?= $pager->links('default', 'bootstrap_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="deleteMessage">Hapus produk ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<style>
    .card.shadow-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.1) !important;
    }

    @media (max-width: 767.98px) {
        .card-body {
            padding: 0.75rem;
        }
        .btn-sm {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit filter saat pilih dropdown
    const selects = document.querySelectorAll('#filterForm select');
    selects.forEach(select => {
        select.addEventListener('change', () => {
            document.getElementById('filterForm').submit();
        });
    });
});

function confirmDelete(id, name) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    document.getElementById('deleteMessage').innerHTML = `Hapus produk <strong>"${name}"</strong>?`;
    document.getElementById('confirmDeleteBtn').href = `<?= base_url('admin/delete-product/') ?>${id}`;
    modal.show();
}
</script>

<?= $this->endSection() ?>