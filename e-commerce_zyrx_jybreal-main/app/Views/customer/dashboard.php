<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('hero') ?>

<!-- Hero Carousel Full-Width (tidak diubah) -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner" data-bs-interval="4000"> <!-- Auto-slide 4 detik -->
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <div class="hero-banner" style="background-image: url('<?= base_url('uploads/bander/3.jpg') ?>'); background-size: cover; background-position: center; height: 70vh;">
                <div class="hero-fallback" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://via.placeholder.com/1920x800?text=Banner+1') center/cover;"></div>
                <div class="hero-overlay">
                    <div class="hero-content text-center text-white">
                        <h1 class="display-3 fw-bold mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">LIGHT THE BAY</h1>
                        <p class="fs-4 mb-4">Kimi Antonelli & George Russell</p>
                        <p class="lead mb-4">Bersama Koleksi adidas x Mercedes-AMG Petronas F1 Team</p>
                        <a href="<?= base_url('customer/products?filter=new') ?>" class="btn btn-dark btn-lg px-5">BELI SEKARANG →</a>
                        <div class="mt-4 small">Official Team Partner</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item">
            <div class="hero-banner" style="background-image: url('<?= base_url('uploads/bander/b1.jpg') ?>'); background-size: cover; background-position: center; height: 70vh;">
                <div class="hero-fallback" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://via.placeholder.com/1920x800?text=Banner+2') center/cover;"></div>
                <div class="hero-overlay">
                    <div class="hero-content text-center text-white">
                        <h1 class="display-3 fw-bold mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">NEW ARRIVALS</h1>
                        <p class="fs-4 mb-4">Koleksi Terbaru Musim Ini</p>
                        <p class="lead mb-4">Running & Football Essentials</p>
                        <a href="<?= base_url('customer/products?filter=new') ?>" class="btn btn-dark btn-lg px-5">BELI SEKARANG →</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="carousel-item">
            <div class="hero-banner" style="background-image: url('<?= base_url('uploads/bander/b3.jpg') ?>'); background-size: cover; background-position: center; height: 70vh;">
                <div class="hero-fallback" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://via.placeholder.com/1920x800?text=Banner+3') center/cover;"></div>
                <div class="hero-overlay">
                    <div class="hero-content text-center text-white">
                        <h1 class="display-3 fw-bold mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">SALE UP TO 25%</h1>
                        <p class="fs-4 mb-4">Promo Spesial Terbatas</p>
                        <p class="lead mb-4">Diskon Terbesar Tahun Ini</p>
                        <a href="<?= base_url('customer/pria/hoodie') ?>" class="btn btn-dark btn-lg px-5">BELI SEKARANG →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<?= $this->endSection('hero') ?>

<?= $this->section('content') ?>

<style>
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

<!-- Section Produk Jaket/Hoodie (Di Atas) -->
<section class="products-section">
    <div class="container-fluid">
        <!-- Filter Buttons dan VIEW ALL -->
        <div class="row mb-3 align-items-center">
            <div class="col-8">
                <div class="d-flex gap-2 justify-content-start" style="flex-wrap: nowrap; overflow-x: auto; padding-bottom: 10px;">
                    <a href="<?= base_url('customer/products?filter=new') ?>" class="btn btn-outline-secondary btn-sm rounded-0 fw-bold px-3 py-2" style="white-space: nowrap; min-width: fit-content;">Koleksi Terbaru</a>
                    <a href="<?= base_url('customer/products?filter=originals') ?>" class="btn btn-outline-secondary btn-sm rounded-0 fw-bold px-3 py-2" style="white-space: nowrap; min-width: fit-content;">Edisi Original</a>
                    <a href="<?= base_url('customer/products?filter=running') ?>" class="btn btn-outline-secondary btn-sm rounded-0 fw-bold px-3 py-2" style="white-space: nowrap; min-width: fit-content;">Koleksi Running</a>
                    <a href="<?= base_url('customer/products?filter=football') ?>" class="btn btn-outline-secondary btn-sm rounded-0 fw-bold px-3 py-2" style="white-space: nowrap; min-width: fit-content;">Perlengkapan Sepak Bola</a>
                    <a href="<?= base_url('customer/products?filter=bestseller') ?>" class="btn btn-outline-secondary btn-sm rounded-0 fw-bold px-3 py-2" style="white-space: nowrap; min-width: fit-content;">Produk Terlaris</a>
                </div>
            </div>
            <div class="col-4 text-end">
                <a href="<?= base_url('customer/products') ?>" class="btn btn-outline-secondary btn-sm rounded-0 fw-bold px-3 py-2" style="white-space: nowrap; min-width: fit-content;">Lihat Semua</a>
            </div>
        </div>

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
                                                    <span class="position-absolute top-0 start-0 bg-black text-white small fw-bold px-2 py-1" style="font-size: 0.7rem; z-index: 2;">Rilisan Baru</span>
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

            <!-- Tombol prev/next carousel -->
            <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- Section Tambahan di Tengah (Foto ke 1) -->
<section class="mid-section">
    <div class="mid-container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="mid-image position-relative overflow-hidden rounded">
                    <img src="<?= base_url('uploads/bander/b4.jpg') ?>" class="w-100" alt="Promo Center" style="height: 400px; object-fit: cover;">
                    <div class="mid-overlay text-white">
                        <h3 class="fw-bold">PROMO KHUSUS</h3>
                        <p class="mb-0">Diskon hingga 30% untuk semua kategori!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Pilihan Gender/Age: Pria, Anak, Wanita -->
<section class="py-3 bg-light">
    <div class="container-fluid px-3">
        <!-- Layout 3 Foto Horizontal seperti Gambar -->
        <div class="row g-3 justify-content-start">
            <!-- Kolom 1: Pria -->
            <div class="col-md-4 position-relative">
                <div class="position-relative overflow-hidden rounded">
                    <!-- Gambar Utama (Placeholder - ganti dengan path gambar asli) -->
                    <img src="<?= base_url('uploads/bander/pria.jpg') ?>" class="w-100 d-block" alt="Pria Adidas" style="height: 400px; object-fit: cover;">
                    
                    <!-- Overlay Label di Bawah dengan Tombol seperti foto ke-2 -->
                    <div class="position-absolute bottom-0 start-0 w-100 bg-black bg-opacity-50 text-white py-3">
                        <div class="text-center">
                            <a href="<?= base_url('customer/pria/hoodie') ?>" class="btn category-btn">PRIA →</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kolom 2: Anak -->
            <div class="col-md-4 position-relative">
                <div class="position-relative overflow-hidden rounded">
                    <!-- Gambar Utama (Placeholder - ganti dengan path gambar asli) -->
                    <img src="<?= base_url('uploads/bander/anak.jpg') ?>" class="w-100 d-block" alt="Anak Adidas" style="height: 400px; object-fit: cover;">
                    
                    <!-- Overlay Label di Bawah dengan Tombol -->
                    <div class="position-absolute bottom-0 start-0 w-100 bg-black bg-opacity-50 text-white py-3">
                        <div class="text-center">
                            <a href="<?=  base_url('customer/Anak/hoodie')  ?>" class="btn category-btn">ANAK →</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kolom 3: Wanita -->
            <div class="col-md-4 position-relative">
                <div class="position-relative overflow-hidden rounded">
                    <!-- Gambar Utama (Placeholder - ganti dengan path gambar asli) -->
                    <img src="<?= base_url('uploads/bander/wanita.jpg') ?>" class="w-100 d-block" alt="Wanita Adidas" style="height: 400px; object-fit: cover;">
                    
                    <!-- Overlay Label di Bawah dengan Tombol -->
                    <div class="position-absolute bottom-0 start-0 w-100 bg-black bg-opacity-50 text-white py-3">
                        <div class="text-center">
                            <a href="<?= base_url('customer/Wanita/hoodie') ?>" class="btn category-btn">WANITA →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Section Shop by Icons - Hoodie Edition -->
<!-- Shop by Icons - 5 Hoodie Tanpa Scroll & Tanpa Animasi Bulat -->
<section class="py-5 bg-white">
    <div class="container-fluid px-4">
        <h2 class="mb-5 fw-bold text-dark text-center text-md-start">Shop by Icons</h2>

        <div class="row g-4 justify-content-center">
            <!-- Hoodie 1 - Cortez -->
            <div class="col-6 col-md-4 col-lg">
                <a href="<?= base_url('customer/pria/hoodie') ?>" class="text-decoration-none">
                    <div class="text-center">
                        <img src="<?= base_url('uploads/products/1.jpg') ?>" 
                             class="img-fluid rounded shadow-sm mb-3" 
                             alt="Cortez Hoodie"
                             style="height: 380px; width: 100%; object-fit: cover; transition: transform 0.3s ease;">
                        <p class="mb-0 fw-bold text-dark fs-5">Cortez</p>
                    </div>
                </a>
            </div>

            <!-- Hoodie 2 - Air Jordan 1 -->
            <div class="col-6 col-md-4 col-lg">
                <a href="<?= base_url('customer/pria/hoodie') ?>" class="text-decoration-none">
                    <div class="text-center">
                        <img src="<?= base_url('uploads/products/2.jpg') ?>" 
                             class="img-fluid rounded shadow-sm mb-3" 
                             alt="Air Jordan 1 Hoodie"
                             style="height: 380px; width: 100%; object-fit: cover; transition: transform 0.3s ease;">
                        <p class="mb-0 fw-bold text-dark fs-5">Air Jordan 1</p>
                    </div>
                </a>
            </div>

            <!-- Hoodie 3 - Air Force 1 -->
            <div class="col-6 col-md-4 col-lg">
                <a href="<?= base_url('customer/pria/hoodie') ?>" class="text-decoration-none">
                    <div class="text-center">
                        <img src="<?= base_url('uploads/products/3.jpg') ?>" 
                             class="img-fluid rounded shadow-sm mb-3" 
                             alt="Air Force 1 Hoodie"
                             style="height: 380px; width: 100%; object-fit: cover; transition: transform 0.3s ease;">
                        <p class="mb-0 fw-bold text-dark fs-5">Air Force 1</p>
                    </div>
                </a>
            </div>

            <!-- Hoodie 4 - P-6000 -->
            <div class="col-6 col-md-4 col-lg">
                <a href="<?= base_url('customer/pria/hoodie') ?>" class="text-decoration-none">
                    <div class="text-center">
                        <img src="<?= base_url('uploads/products/4.jpg') ?>" 
                             class="img-fluid rounded shadow-sm mb-3" 
                             alt="P-6000 Hoodie"
                             style="height: 380px; width: 100%; object-fit: cover; transition: transform 0.3s ease;">
                        <p class="mb-0 fw-bold text-dark fs-5">P-6000</p>
                    </div>
                </a>
            </div>

            <!-- Hoodie 5 - Metcon -->
            <div class="col-6 col-md-4 col-lg">
                <a href="<?= base_url('customer/pria/hoodie') ?>" class="text-decoration-none">
                    <div class="text-center">
                        <img src="<?= base_url('uploads/products/5.jpg') ?>" 
                             class="img-fluid rounded shadow-sm mb-3" 
                             alt="Metcon Hoodie"
                             style="height: 380px; width: 100%; object-fit: cover; transition: transform 0.3s ease;">
                        <p class="mb-0 fw-bold text-dark fs-5">Metcon</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Efek hover ringan biar tetap hidup (opsional, tapi cakep) -->
<style>
    .col-lg a img:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    }
</style>

<?= $this->endSection('content') ?>