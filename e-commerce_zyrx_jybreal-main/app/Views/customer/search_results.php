<?php $this->extend('layout/customer_layout') ?>
<?php $this->section('content') ?>


<style>
    /* Premium Adidas-inspired theme */
    :root {
        --adidas-bg: #ffffff;
        --adidas-text: #000000;
        --adidas-border: #000000;
        --adidas-hover: #f0f0f0;
        --adidas-shadow: 0 4px 12px rgba(0,0,0,0.1);
        --adidas-accent: #000000;
    }
    body {
        background: var(--adidas-bg);
        color: var(--adidas-text);
        font-family: 'Arial', sans-serif;
    }
    .filter-bar {
        background: var(--adidas-bg);
        border-bottom: 1px solid var(--adidas-border);
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: var(--adidas-shadow);
        transition: all 0.3s ease;
    }
    .filter-bar.scrolled {
        padding: 1rem 0;
        background: rgba(255, 255, 255, 0.95);
    }
    .filter-dropdown {
        position: relative;
    }
    .filter-dropdown .btn {
        background: var(--adidas-bg);
        border: 2px solid var(--adidas-border);
        color: var(--adidas-text);
        border-radius: 0;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        font-size: 0.9rem;
    }
    .filter-dropdown .btn::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 0;
        background: var(--adidas-text);
        transition: width 0.3s ease;
    }
    .filter-dropdown .btn:hover::after {
        width: 100%;
    }
    .filter-dropdown .btn:hover {
        background: var(--adidas-hover);
        transform: translateY(-3px);
        box-shadow: var(--adidas-shadow);
    }
    .filter-dropdown .dropdown-menu {
        border: 2px solid var(--adidas-border);
        border-radius: 0;
        box-shadow: var(--adidas-shadow);
        padding: 1.5rem;
        background: var(--adidas-bg);
        animation: slideDown 0.3s ease;
        min-width: 250px;
        margin-top: 0.5rem;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .form-check {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
    }
    .form-check-input {
        appearance: none;
        -webkit-appearance: none;
        width: 20px;
        height: 20px;
        border: 2px solid var(--adidas-border);
        background: var(--adidas-bg);
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }
    .form-check-input:checked {
        background: var(--adidas-accent);
        border-color: var(--adidas-accent);
        box-shadow: 0 0 8px rgba(0,0,0,0.2);
        transform: scale(1.1);
    }
    .form-check-input:checked::after {
        content: '\2713';
        color: #ffffff;
        font-size: 14px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    .form-check-label {
        color: var(--adidas-text);
        font-weight: 500;
        padding-left: 0.75rem;
        cursor: pointer;
        transition: color 0.3s ease;
    }
    .form-check:hover .form-check-label {
        color: var(--adidas-accent);
    }

    /* Product Card */
        .product-card {
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        padding: 10px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
 .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }
    .product-card img {
        width: 100%;
        height: 400px; /* Tingkatkan tinggi untuk mencegah pemotongan */
        object-fit: cover;
        border-radius: 8px 8px 0 0;
    }
    .product-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.6);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        border-radius: 8px;
    }
    .product-card:hover .product-overlay {
        opacity: 1;
    }
    .overlay-content {
        text-align: center;
        color: #fff;
        padding: 10px;
    }
    .overlay-content h6 {
        font-family: 'Helvetica Neue', sans-serif;
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .overlay-content p {
        font-family: 'Helvetica Neue', sans-serif;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }
    .overlay-btn {
        background-color: #000;
        color: #fff;
        border: none;
        padding: 8px 16px;
        margin: 5px;
        border-radius: 20px;
        font-family: 'Helvetica Neue', sans-serif;
        font-weight: 500;
        transition: background-color 0.3s ease;
    }
    .overlay-btn:hover {
        background-color: #333;
    }
    .product-card .p-3 {
        padding: 1rem;
    }
    .product-card .fw-bold {
        font-family: 'Helvetica Neue', sans-serif;
        font-weight: 700;
        font-size: 1rem;
    }
    .product-card .text-dark {
        color: #333 !important;
    }
    .category-btn {
        background-color: black !important;
        border: none !important;
        color: white !important;
        padding: 10px 20px !important;
        border-radius: 0 !important;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }
    .category-btn:hover {
        background-color: #333 !important;
        color: white !important;
        text-decoration: none;
    }
    .mid-section {
        margin: 1rem 0;
    }
    .mid-image {
        position: relative;
        overflow: hidden;
        height: 400px;
    }
    .mid-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .mid-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        padding: 1rem;
        text-align: center;
    }
    .mid-container {
        width: 100%;
        max-width: none;
        padding: 0 15px;
    }
</style>

    <h1 class="category-title">
    Hasil Pencarian: "<?= esc($query) ?>"
    <small class="text-muted fs-6">
</h1>

    <form method="get" id="filterForm">
        <div class="filter-bar d-flex flex-wrap gap-3 align-items-center justify-content-start" id="filterBar">
            <div class="filter-dropdown">
                <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Price</button>
                <div class="dropdown-menu p-3">
                    <?php foreach ($price_options as $option): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="price_range[]" value="<?= esc($option['value']) ?>" id="price<?= esc($option['value']) ?>" <?= in_array($option['value'], $selected_price_ranges ?? []) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="price<?= esc($option['value']) ?>"><?= esc($option['label']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-dropdown">
                <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Size</button>
                <div class="dropdown-menu p-3">
                    <?php foreach ($unique_sizes as $size): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="size[]" value="<?= esc($size) ?>" id="size<?= esc($size) ?>" <?= in_array($size, $selected_sizes ?? []) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="size<?= esc($size) ?>"><?= esc($size) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-dropdown">
                <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Color</button>
                <div class="dropdown-menu p-3">
                    <?php foreach ($unique_colors as $color): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="color[]" value="<?= esc($color) ?>" id="color<?= esc($color) ?>" <?= in_array($color, $selected_colors ?? []) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="color<?= esc($color) ?>"><?= esc($color) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-dropdown ms-auto">
                <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Sort</button>
                <div class="dropdown-menu p-3">
                    <div class="form-check">
                        <input class="form-check-input sort-checkbox" type="checkbox" name="sort" value="" id="sortRecommended" <?= $sort == '' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="sortRecommended">Recommended</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input sort-checkbox" type="checkbox" name="sort" value="price_asc" id="sortPriceAsc" <?= $sort == 'price_asc' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="sortPriceAsc">Price Low-High</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input sort-checkbox" type="checkbox" name="sort" value="price_desc" id="sortPriceDesc" <?= $sort == 'price_desc' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="sortPriceDesc">Price High-Low</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input sort-checkbox" type="checkbox" name="sort" value="new" id="sortNew" <?= $sort == 'new' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="sortNew">Newest</label>
                    </div>
                </div>
            </div>
        </div>
    </form>

     <div id="productCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                <?php if (isset($products) && !empty($products)): ?>
                    <?php $chunked = array_chunk($products, 4); ?>
                    <?php foreach ($chunked as $index => $chunk): ?>
                        <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                            <div class="row g-3">
                                <?php foreach ($chunk as $product): ?>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <a href="<?= base_url('customer/product/' . $product['id']) ?>" class="text-decoration-none">
                                            <div class="position-relative h-100 product-card">
                                                <?php if (isset($product['is_new']) && $product['is_new']): ?>
                                                    <span class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 rounded fw-bold small" style="z-index: 1;">BARU</span>
                                                <?php endif; ?>
                                                <img src="<?= base_url('uploads/products/' . $product['image']) ?>" class="w-100 rounded-0" alt="<?= esc($product['name']) ?>" style="height: 400px; object-fit: cover;">
                                                
                                                <!-- Overlay Animasi Kotak Hitam dengan Pilihan -->
                                                <button class="overlay-btn add-to-cart-btn"
                                                        data-id="<?= $product['id'] ?>"
                                                        data-name="<?= esc($product['name']) ?>"
                                                        data-image="<?= base_url('uploads/products/' . $product['image']) ?>">
                                                        Add to Cart
                                                </button>
                                                
                                                
                                                <div class="p-3">
                                                    <h6 class="fw-bold mb-2" style="font-size: 0.9rem; line-height: 1.2;"><?= esc($product['name']) ?></h6>
                                                    <p class="fw-bold text-dark mb-0" style="font-size: 1rem;">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-12 text-center">
                                <p class="text-muted">Belum ada produk.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <div class="mt-4">
        <?= $pager->links() ?>
    </div>
</div>

<?php if (isset($no_results)): ?>
    <div class="text-center py-5">
        <i class="bi bi-search fs-1 text-muted mb-3"></i>
        <h4 class="text-muted">Produk "<?= esc($query) ?>" tidak ditemukan</h4>
        <p class="text-muted">Coba kata kunci lain atau jelajahi kategori kami</p>
        <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-dark mt-3">Kembali Belanja</a>
    </div>
<?php else: ?>
    <!-- Grid produk + filter sama persis seperti kategori -->
<?php endif; ?>

<script>
    // Sticky filter bar
    document.addEventListener('scroll', () => {
        const filterBar = document.getElementById('filterBar');
        if (window.scrollY > 50) {
            filterBar.classList.add('scrolled');
        } else {
            filterBar.classList.remove('scrolled');
        }
    });

    // Auto-submit filter
    const checkboxes = document.querySelectorAll('.form-check-input');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            document.getElementById('filterForm').dispatchEvent(new Event('submit'));
        });
    });

    // Sort: Only one option
    const sortCheckboxes = document.querySelectorAll('.sort-checkbox');
    sortCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                sortCheckboxes.forEach(other => {
                    if (other !== this) other.checked = false;
                });
            }
        });
    });

    // Form submit handler
    document.getElementById('filterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const params = new URLSearchParams();

        formData.getAll('size[]').forEach(size => params.append('size[]', size));
        formData.getAll('color[]').forEach(color => params.append('color[]', color));
        formData.getAll('price_range[]').forEach(range => params.append('price_range[]', range));

        const selectedSort = formData.get('sort');
        if (selectedSort !== null) {
            params.set('sort', selectedSort);
        }

        window.location.search = params.toString();
    });
</script>

<?php $this->endSection() ?>