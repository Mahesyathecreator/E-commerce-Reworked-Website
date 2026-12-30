<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row g-5">
        <!-- Sidebar Kiri (tetap sama) -->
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

        <!-- Konten Wishlist -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex align-items-center">
                    <i class="bi bi-heart-fill text-danger fs-3 me-3"></i>
                    <h4 class="mb-0 fw-semibold">Wishlist Saya</h4>
                    <small class="text-muted ms-3">(<?= count($wishlist ?? []) ?> item)</small>
                </div>

                <div class="card-body p-4">
                    <?php if (empty($wishlist)): ?>
                        <div class="text-center py-5 my-5">
                            <i class="bi bi-heart fs-1 text-muted mb-4"></i>
                            <h4 class="text-muted">Wishlist kamu masih kosong</h4>
                            <p class="text-muted mb-4">Yuk tambahkan produk favoritmu!</p>
                            <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-dark rounded-pill px-5">
                                Lanjut Belanja
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($wishlist as $item): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="product-card position-relative overflow-hidden rounded-3 bg-white shadow-sm">
                                        <!-- Gambar -->
                                        <div class="position-relative">
                                            <img src="<?= base_url('uploads/products/' . $item['image']) ?>" 
                                                 class="w-100 rounded-top-3" style="height: 260px; object-fit: cover;">
                                            <button class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 shadow-sm remove-wishlist"
                                                    data-id="<?= $item['product_id'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Body -->
                                        <div class="p-3">
                                            <h6 class="fw-semibold text-dark mb-2 line-clamp-2">
                                                <?= esc($item['name']) ?>
                                            </h6>

                                            <!-- Harga (bukan merah lagi) -->
                                            <div class="d-flex align-items-center mb-3">
                                                <span class="fs-5 fw-bold text-dark">
                                                    Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                                </span>
                                            </div>

                                            <!-- Tombol -->
                                            <div class="d-grid gap-2">
                                                <a href="<?= base_url('customer/product/' . $item['product_id']) ?>" 
                                                   class="btn btn-dark btn-sm rounded-pill">
                                                    <i class="bi bi-eye me-1"></i> Lihat Produk
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Hapus Wishlist (sama, cuma selector diupdate) -->
<script>
document.querySelectorAll('.remove-wishlist').forEach(btn => {
    btn.addEventListener('click', async function() {
        if (!confirm('Hapus dari wishlist?')) return;
        const id = this.dataset.id;

        const res = await fetch('<?= base_url('customer/wishlist/remove') ?>', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
            },
            body: JSON.stringify({ product_id: id })
        });

        const data = await res.json();
        if (data.success) {
            this.closest('.col-md-6, .col-lg-4').remove();
            const count = document.querySelectorAll('.product-card').length;
            document.querySelector('small.text-muted').textContent = `(${count} item)`;
            
            if (count === 0) {
                document.querySelector('.card-body').innerHTML = `
                    <div class="text-center py-5 my-5">
                        <i class="bi bi-heart fs-1 text-muted mb-4"></i>
                        <h4 class="text-muted">Wishlist kamu masih kosong</h4>
                        <p class="text-muted mb-4">Yuk tambahkan produk favoritmu!</p>
                        <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-dark rounded-pill px-5">
                            Lanjut Belanja
                        </a>
                    </div>`;
            }
        }
    });
});
</script>

<!-- Style Baru -->
<style>
.product-card {
    transition: all 0.3s ease;
    border: 1px solid #eee !important;
}
.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.btn-danger {
    background: #dc3545;
    border: none;
}
.btn-danger:hover {
    background: #bb2d3b !important;
}
.list-group-item.active {
    background-color: #212529 !important;
    border-color: #212529 !important;
}
</style>

<?= $this->endSection() ?>