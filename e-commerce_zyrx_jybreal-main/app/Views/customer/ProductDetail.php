<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="container py-5 py-lg-7">
    <?php if (isset($product) && $product): ?>
        <div class="row g-5 align-items-start">
            <!-- Gambar Produk -->
            <div class="col-lg-6">
                <?php 
                $imagePath = !empty($product['image']) 
                    ? base_url('uploads/products/' . $product['image']) 
                    : base_url('assets/img/no-image.jpg'); 
                ?>
                <div class="position-relative">
                    <img src="<?= $imagePath ?>" 
                         class="img-fluid rounded-4 shadow-lg w-100" 
                         alt="<?= esc($product['name']) ?>" 
                         style="max-height: 700px; object-fit: cover;">
                    
                    <?php 
                    $isNew = false;
                    if ($product['created_at']) {
                        $created = new DateTime($product['created_at']);
                        $now = new DateTime();
                        $interval = $now->diff($created);
                        $isNew = $interval->days <= 7;
                    }
                    if ($isNew): ?>
                        <span class="position-absolute top-0 start-0 m-4 badge bg-danger text-white px-4 py-2 rounded-pill shadow">
                            BARU
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Detail Produk -->
            <div class="col-lg-6">
                <div class="bg-white rounded-4 shadow-sm p-5" style="min-height: 700px; border: 1px solid #eee;">
                    <h1 class="display-5 fw-bold mb-3"><?= esc($product['name']) ?></h1>
                    
                    <p class="text-muted mb-1">SKU: <strong><?= esc($product['sku']) ?></strong></p>
                    <p class="text-muted mb-4">
                        <?= esc($product['gender']) ?>
                        <?= !empty($product['color']) ? ' • ' . esc($product['color']) : '' ?>
                    </p>

                    <p class="h1 fw-bold text-dark mb-5">
                        Rp <?= number_format($product['price'], 0, ',', '.') ?>
                    </p>

                    <?php if ($product['stock'] <= 0): ?>
                        <div class="alert alert-danger rounded-pill py-3 mb-4">Stok Habis</div>
                    <?php elseif ($product['stock'] <= 5): ?>
                        <div class="alert alert-warning rounded-pill py-3 mb-4 border-0">
                            Hanya <?= $product['stock'] ?> tersisa!
                        </div>
                    <?php endif; ?>

                    <!-- Size Selector -->
                    <?php if (!empty($product['size'])): 
                        $sizes = array_filter(explode(',', $product['size']));
                    ?>
                        <div class="mb-5">
                            <label class="form-label fw-bold text-uppercase tracking-wider mb-3">Pilih Ukuran</label>
                            <div class="d-flex flex-wrap gap-3">
                                <?php foreach ($sizes as $size): ?>
                                    <button type="button" 
                                            class="btn btn-outline-dark size-btn rounded-pill px-4 py-2"
                                            data-size="<?= esc(trim($size)) ?>">
                                        <?= esc(trim($size)) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Tombol Aksi -->
                    <div class="d-flex gap-4 align-items-center mb-5">
                        <button class="btn btn-dark btn-lg rounded-pill px-5 py-3 add-to-cart-btn shadow-sm flex-grow-1"
                                data-id="<?= $product['id'] ?>"
                                data-name="<?= esc($product['name']) ?>">
                            Tambah ke Keranjang
                        </button>

                        <button id="wishlist-btn" 
                                class="btn btn-outline-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                style="width: 62px; height: 62px;"
                                onclick="toggleWishlist(<?= $product['id'] ?>)"
                                title="Wishlist">
                            <i class="bi bi-heart fs-4"></i>
                        </button>
                    </div>

                    <hr class="my-5">

                    <div>
                        <h5 class="fw-bold mb-3">Detail Produk</h5>
                        <p class="text-muted lh-lg">
                            <?= nl2br(esc($product['description'] ?? 'Deskripsi produk belum tersedia.')) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <h2>Produk Tidak Ditemukan</h2>
            <a href="<?= base_url('customer/products') ?>" class="btn btn-dark px-5 py-3 mt-4">Kembali Belanja</a>
        </div>
    <?php endif; ?>
</div>

<script>
// Global
let selectedSize = '';

// CSRF Token
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?= csrf_hash() ?>';
}

// NOTIFIKASI CANTIK — HANYA INI YANG DIPAKAI
function showNotification(message, type = 'success') {
    document.querySelectorAll('.rex-toast, .toast, .swal2-container, .alert').forEach(el => el.remove());

    const toast = document.createElement('div');
    toast.className = 'rex-toast position-fixed shadow-lg';
    toast.style.cssText = `
        top: 20px; right: 20px; z-index: 9999; 
        min-width: 340px; border-radius: 16px; 
        background: #ffffff; padding: 1.2rem 1.5rem;
        border-left: 6px solid ${type === 'success' ? '#10b981' : '#ef4444'};
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        transform: translateX(400px); opacity: 0;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    `;

    toast.innerHTML = `
        <div class="d-flex align-items-start gap-3">
            <i class="bi ${type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger'} fs-3 mt-1"></i>
            <div class="flex-grow-1">
                <strong style="font-size: 1.05rem;">${type === 'success' ? 'Sukses!' : 'Gagal'}</strong>
                <p class="mb-0 mt-1 text-muted" style="font-size: 0.95rem;">${message}</p>
            </div>
            <button type="button" class="btn-close opacity-50" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;

    document.body.appendChild(toast);
    setTimeout(() => { toast.style.transform = 'translateX(0)'; toast.style.opacity = '1'; }, 100);
    setTimeout(() => { toast.style.transform = 'translateX(400px)'; toast.style.opacity = '0'; setTimeout(() => toast.remove(), 500); }, 3200);
}

// Pilih ukuran
document.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('btn-dark', 'text-white'));
        this.classList.add('btn-dark', 'text-white');
        selectedSize = this.dataset.size;
    });
});

// Add to Cart
document.querySelector('.add-to-cart-btn')?.addEventListener('click', function() {
    const productId = this.dataset.id;

    <?php if (!empty($product['size'])): ?>
    if (!selectedSize) {
        showNotification('Pilih ukuran terlebih dahulu!', 'danger');
        return;
    }
    <?php endif; ?>

    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';

    const payload = { product_id: productId, quantity: 1 };
    <?php if (!empty($product['size'])): ?>
    payload.selected_size = selectedSize;
    <?php endif; ?>

    fetch('<?= base_url("customer/add-to-cart") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(data => {
        if (data.csrf) {
            document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', data.csrf);
        }

        if (data.success) {
            document.querySelectorAll('.cart-badge').forEach(b => {
                b.textContent = data.cart_count || 0;
                b.style.display = data.cart_count > 0 ? 'inline' : 'none';
            });
            showNotification(`${data.name} ditambahkan ke keranjang`, 'success');
            btn.innerHTML = 'Ditambahkan!';
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = 'Tambah ke Keranjang';
            }, 1500);
        } else {
            showNotification('Gagal menambah ke keranjang', 'danger');
            btn.disabled = false;
            btn.innerHTML = 'Tambah ke Keranjang';
        }
    })
    .catch(() => {
        showNotification('Koneksi error', 'danger');
        btn.disabled = false;
        btn.innerHTML = 'Tambah ke Keranjang';
    });
});

// Wishlist — TETAP JALAN 100%
function toggleWishlist(productId) {
    if (!productId) return;

    const btn = document.getElementById('wishlist-btn');
    const icon = btn.querySelector('i');

    fetch('<?= base_url("customer/add-to-wishlist") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify({ product_id: parseInt(productId) })
    })
    .then(r => r.json())
    .then(data => {
        if (data.csrf) {
            document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', data.csrf);
        }

        if (data.success) {
            if (data.added) {
                icon.classList.replace('bi-heart', 'bi-heart-fill');
                icon.classList.add('text-danger');
                showNotification('Ditambahkan ke wishlist', 'success');
            } else {
                icon.classList.replace('bi-heart-fill', 'bi-heart');
                icon.classList.remove('text-danger');
                showNotification('Dihapus dari wishlist', 'success');
            }
            document.querySelectorAll('.wishlist-badge, .wishlist-count').forEach(el => {
                el.textContent = data.total || 0;
                el.style.display = data.total > 0 ? 'inline' : 'none';
            });
        } else {
            showNotification(data.message || 'Gagal!', 'danger');
        }
    })
    .catch(() => showNotification('Koneksi error', 'danger'));
}

// Cek status wishlist saat load
document.addEventListener('DOMContentLoaded', function () {
    const productId = <?= $product['id'] ?? 'null' ?>;
    if (!productId) return;

    fetch('<?= base_url("customer/wishlist/check") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.in_wishlist) {
            const icon = document.querySelector('#wishlist-btn i');
            if (icon) {
                icon.classList.replace('bi-heart', 'bi-heart-fill');
                icon.classList.add('text-danger');
            }
        }
    });
});
</script>

<?= $this->endSection() ?>