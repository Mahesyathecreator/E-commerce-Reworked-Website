<?php $this->extend('layout/customer_layout') ?>
<?php $this->section('content') ?>


<style>
    /* FILTER BAR PREMIUM - Abu-abu Elegan */
  /* FILTER BAR — VERSI FINAL (Sort tetap hitam, yang lain abu-abu elegan) */
.filter-bar {
    background: #ffffff;
    border-bottom: 1px solid #e5e5e5;
    padding: 2rem 0;
    margin-bottom: 3rem;
    position: sticky;
    top: 0;
    z-index: 1020;
    backdrop-filter: blur(12px);
    transition: all 0.4s ease;
    box-shadow: 0 8px 30px rgba(0,0,0,0.06);
}
.filter-bar.scrolled {
    padding: 1.2rem 0;
    background: rgba(255,255,255,0.97);
}

/* Tombol Filter Biasa (Price, Size, Color) */
.filter-btn {
    background: transparent;
    border: 1.8px solid #999;
    color: #444;
    font-weight: 600;
    font-size: 0.9rem;
    letter-spacing: 1.3px;
    text-transform: uppercase;
    padding: 0.9rem 1.8rem;
    border-radius: 0;
    transition: all 0.35s ease;
}

/* Hover khusus untuk tombol filter biasa */
.filter-btn:not(.sort-btn):hover {
    background: #f8f8f8;
    border-color: #555;
    color: #000;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* SORT BUTTON — SELALU HITAM & TIDAK IKUT HOVER YANG LAIN */
.filter-btn.sort-btn {
    background: #000 !important;
    border-color: #000 !important;
    color: #fff !important;
}
.filter-btn.sort-btn:hover {
    background: #111 !important;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

/* Dropdown Menu */
.filter-dropdown .dropdown-menu {
    border: 1.8px solid #aaa;
    border-radius: 0;
    margin-top: 10px;
    padding: 1.5rem;
    min-width: 260px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    background: #fff;
}
.filter-dropdown .dropdown-menu::before {
    content: '';
    position: absolute;
    top: -9px;
    left: 20px;
    border-left: 9px solid transparent;
    border-right: 9px solid transparent;
    border-bottom: 9px solid #aaa;
}
.filter-dropdown .dropdown-menu::after {
    content: '';
    position: absolute;
    top: -7px;
    left: 21px;
    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-bottom: 8px solid #fff;
}
    /* Checkbox Custom - Abu-abu Premium */
    .form-check-input {
        width: 22px;
        height: 22px;
        border: 2px solid #aaa;
        border-radius: 4px;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
        appearance: none;
        position: relative;
    }
    .form-check-input:checked {
        background: #666;
        border-color: #666;
    }
    .form-check-input:checked::after {
        content: '✓';
        color: white;
        font-weight: bold;
        font-size: 14px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    .form-check-input:hover {
        border-color: #777;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .form-check-label {
        color: #444;
        font-weight: 500;
        margin-left: 12px;
        cursor: pointer;
        transition: color 0.3s;
    }
    .form-check:hover .form-check-label {
        color: #222;
    }

    /* Sort Button di kanan - lebih menonjol */
    .filter-btn.sort-btn {
        background: #222 !important;
        color: white !important;
        border-color: #222 !important;
    }
    .filter-btn.sort-btn:hover {
        background: #000 !important;
        transform: translateY(-4px);
    }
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
    .clean-product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.12);
}
</style>

<div class="container-fluid py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb" style="color: var(--adidas-text);">
        <li class="breadcrumb-item"><a href="<?= base_url('customer/dashboard') ?>" style="color: var(--adidas-text);">Beranda</a></li>
            <li class="breadcrumb-item active" style="color: var(--adidas-text);">T-shirt</li>
        </ol>
    </nav>

    <h1 class="category-title">Kaos Wanita</h1>

  <form method="get" id="filterForm" class="w-100">
    <div class="filter-bar d-flex flex-wrap gap-4 align-items-center justify-content-between" id="filterBar">
        <div class="d-flex flex-wrap gap-3">
            <div class="filter-dropdown">
                <button type="button" class="btn filter-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    Price
                </button>
                <div class="dropdown-menu">
                    <?php foreach ($price_options as $option): ?>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="price_range[]" value="<?= esc($option['value']) ?>" 
                                   id="price<?= esc($option['value']) ?>" <?= in_array($option['value'], $selected_price_ranges ?? []) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="price<?= esc($option['value']) ?>">
                                <?= esc($option['label']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- SIZE -->
            <div class="filter-dropdown">
                <button type="button" class="btn filter-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    Size
                </button>
                <div class="dropdown-menu">
                    <?php if (!empty($unique_sizes)): ?>
                        <?php foreach ($unique_sizes as $size): ?>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="size[]" value="<?= esc($size) ?>" 
                                       id="size<?= esc($size) ?>" <?= in_array($size, $selected_sizes ?? []) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="size<?= esc($size) ?>"><?= esc($size) ?></label>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted px-3">No sizes available</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- COLOR -->
            <div class="filter-dropdown">
                <button type="button" class="btn filter-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    Color
                </button>
                <div class="dropdown-menu">
                    <?php if (!empty($unique_colors)): ?>
                        <?php foreach ($unique_colors as $color): ?>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="color[]" value="<?= esc($color) ?>" 
                                       id="color<?= esc($color) ?>" <?= in_array($color, $selected_colors ?? []) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="color<?= esc($color) ?>"><?= esc($color) ?></label>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted px-3">No colors available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- SORT (Tetap hitam & keren) -->
        <div class="filter-dropdown">
            <button type="button" class="btn filter-btn sort-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                Sort
            </button>
            <div class="dropdown-menu">
                <div class="form-check mb-3">
                    <input class="form-check-input sort-checkbox" type="checkbox" name="sort" value="" id="sortRecommended" <?= $sort == '' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="sortRecommended">Recommended</label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input sort-checkbox" type="checkbox" name="sort" value="price_asc" id="sortPriceAsc" <?= $sort == 'price_asc' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="sortPriceAsc">Price: Low to High</label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input sort-checkbox" type="checkbox" name="sort" value="price_desc" id="sortPriceDesc" <?= $sort == 'price_desc' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="sortPriceDesc">Price: High to Low</label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input sort-checkbox" type="checkbox" name="sort" value="new" id="sortNew" <?= $sort == 'new' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="sortNew">Newest First</label>
                </div>
            </div>
        </div>
    </div>
</form>


      <!-- Product Carousel (Hoodie/Jaket) -->
       <div id="productCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                <?php if (!empty($products)): ?>
                    <?php $chunks = array_chunk($products, 4); // <-- ini yang penting! ?>
                    <?php foreach ($chunks as $index => $chunk): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <div class="row g-4">
                                <?php foreach ($chunk as $product): ?>
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <a href="<?= base_url('customer/product/' . $product['id']) ?>" class="text-decoration-none text-dark">
                                            <div class="clean-product-card position-relative bg-white overflow-hidden" style="border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: all 0.3s ease;">
                                                
                                                <!-- Badge BARU -->
                                                <?php if (!empty($product['is_new'])): ?>
                                                    <span class="position-absolute top-0 start-0 bg-black text-white small fw-bold px-2 py-1" style="font-size: 0.7rem; z-index: 2;">BARU</span>
                                                <?php endif; ?>

                                                <!-- Gambar -->
                                                <img src="<?= base_url('uploads/products/' . $product['image']) ?>" 
                                                     alt="<?= esc($product['name']) ?>"
                                                     class="w-100"
                                                     style="height: 380px; object-fit: cover;">

                                                <!-- Nama + Harga -->
                                                <div class="p-3 pt-2">
                                                    <h6 class="mb-2" style="font-size: 0.92rem; font-weight: 600; line-height: 1.3; height: 2.6em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                                        <?= esc($product['name']) ?>
                                                    </h6>
                                                    <p class="mb-0 fw-bold" style="font-size: 1.05rem; color: #000;">
                                                        Rp <?= number_format($product['price'], 0, ',', '.') ?>
                                                    </p>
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
                        <div class="text-center py-5">
                            <p class="text-muted">Belum ada produk.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <div class="mt-5">

    <div class="mt-4">
        <?= $pager->links('tshirt_wanita') ?>
    </div>
</div>

<script>
    // Sticky filter
    document.addEventListener('scroll', () => {
        const filterBar = document.getElementById('filterBar');
        if (window.scrollY > 50) filterBar.classList.add('scrolled');
        else filterBar.classList.remove('scrolled');
    });

    // Mobile tap → show overlay
    function toggleOverlay(card, event) {
        if (window.innerWidth <= 576 || !window.matchMedia('(hover: hover)').matches) {
            event.preventDefault();
            card.classList.toggle('active');
        }
    }

    // Click outside → close overlay
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.product-card')) {
            document.querySelectorAll('.product-card.active').forEach(card => card.classList.remove('active'));
        }
    });

    // Auto submit filter
    const checkboxes = document.querySelectorAll('.form-check-input');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            document.getElementById('filterForm').dispatchEvent(new Event('submit'));
        });
    });

    // Sort: hanya 1 yang aktif
    const sortCheckboxes = document.querySelectorAll('.sort-checkbox');
    sortCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                sortCheckboxes.forEach(other => { if (other !== this) other.checked = false; });
            }
        });
    });

    // Submit filter via URL
    document.getElementById('filterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const params = new URLSearchParams();
        formData.getAll('size[]').forEach(v => params.append('size[]', v));
        formData.getAll('color[]').forEach(v => params.append('color[]', v));
        formData.getAll('price_range[]').forEach(v => params.append('price_range[]', v));
        const sort = formData.get('sort');
        if (sort !== null) params.set('sort', sort);
        window.location.search = params.toString();
    });
</script>

<?php $this->endSection() ?>