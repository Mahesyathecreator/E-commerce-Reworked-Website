<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>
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

<!-- Breadcrumb like in photo 4 -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= base_url('customer/dashboard') ?>" style="color: var(--adidas-text);">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">Semua Produk</li>
    </ol>
</nav>

<h1 class="mb-4">SEMUA PRODUK</h1>

<!-- Filter Form (adapted from admin for customer use) -->
<div class="row mb-4">
    <div class="col-12">
        <form method="get" class="d-flex gap-2 flex-wrap" id="filterForm">
            <input type="text" name="search" class="form-control" placeholder="Cari nama produk" value="<?= esc($search ?? '') ?>" style="max-width: 200px;">
            <select name="category" class="form-select" style="max-width: 200px;">
                <option value="all">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>  <!-- Assume $categories passed from controller -->
                    <option value="<?= esc($cat['id']) ?>" <?= ($selected_category ?? 'all') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="gender" class="form-select" style="max-width: 200px;">
                <option value="all">Semua Gender</option>
                <option value="Unisex" <?= ($selected_gender ?? 'all') == 'Unisex' ? 'selected' : '' ?>>Anak</option>
                <option value="Pria" <?= ($selected_gender ?? 'all') == 'Pria' ? 'selected' : '' ?>>Pria</option>
                <option value="Wanita" <?= ($selected_gender ?? 'all') == 'Wanita' ? 'selected' : '' ?>>Wanita</option>
            </select>
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
            <a href="<?= base_url('customer/products') ?>" class="btn btn-outline-secondary">Reset</a>
        </form>
    </div>
</div>

<!-- Product Grid like photo 4 -->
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

<!-- Pagination (if you have many products) -->
<?php if (isset($pager)): ?>
    <div class="mt-4">
        <?= $pager->links('default', 'bootstrap_pagination') ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>