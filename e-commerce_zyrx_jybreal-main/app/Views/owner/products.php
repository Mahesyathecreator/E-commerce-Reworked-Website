<?= $this->extend('layout/owner_layout') ?>

<?= $this->section('title') ?>Produk<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Daftar Produk<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .product-card {
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        background: white;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }
    .product-img {
        height: 220px;
        object-fit: cover;
        width: 100%;
    }
    .badge-stock {
        font-weight: 600;
        padding: 0.4em 0.9em;
        border-radius: 50px;
        font-size: 0.85rem;
    }
    .stock-aman { background: #d1edff; color: #0d6efd; }
    .stock-low  { background: #fff3cd; color: #856404; }
    .stock-habis { background: #f8d7da; color: #721c24; }
    .card-body-flex { flex: 1; display: flex; flex-direction: column; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php 
$products = $products ?? [];
$total_produk = count($products);
$tersedia = count(array_filter($products, fn($p) => ($p['stock'] ?? 0) > 0));
$habis = $total_produk - $tersedia;

// Hitung total nilai stok
$total_nilai_stok = 0;
foreach ($products as $p) {
    $total_nilai_stok += ($p['price'] ?? 0) * ($p['stock'] ?? 0);
}
?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="mb-2 fw-bold">Daftar Semua Produk</h2>
        <p class="text-muted mb-0">
            Total: <strong class="text-primary"><?= $total_produk ?></strong> produk  
            | Tersedia: <strong class="text-success"><?= $tersedia ?></strong>  
            | Habis: <strong class="text-danger"><?= $habis ?></strong>
        </p>
    </div>
    <div class="text-end">
        <h3 class="text-primary mb-0">Total Nilai Stok</h3>
        <h2 class="fw-bold text-success">Rp <?= number_format($total_nilai_stok, 0, ',', '.') ?></h2>
    </div>
</div>

<!-- GRID PRODUK -->
<div class="row g-4">
    <?php if (!empty($products)): ?>
        <?php foreach ($products as $p): 
            $stock = $p['stock'] ?? 0;
            $is_available = $stock > 0;
            $stock_class = $stock == 0 ? 'stock-habis' : ($stock <= 10 ? 'stock-low' : 'stock-aman');
            $status_text = $is_available ? 'Tersedia' : 'Habis';
            $status_color = $is_available ? 'success' : 'danger';
            $nilai_stok = ($p['price'] ?? 0) * $stock;
        ?>
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="product-card">
                <img src="<?= $p['image'] ? base_url('uploads/products/'.$p['image']) : 'https://via.placeholder.com/400x400/6366f1/ffffff?text=REXBRILL' ?>" 
                     class="product-img" alt="<?= esc($p['name']) ?>">
                
                <div class="p-4 card-body-flex">
                    <h5 class="fw-bold mb-3" style="height: 56px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                        <?= esc($p['name']) ?>
                    </h5>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="h4 text-primary mb-0">Rp <?= number_format($p['price'] ?? 0, 0, ',', '.') ?></span>
                        </div>
                        <span class="badge-stock <?= $stock_class ?>">
                            Stok: <?= $stock ?>
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                        <span>Kategori: <?= esc($p['category_name'] ?? 'Umum') ?></span>
                        <span class="text-<?= $status_color ?> fw-bold">
                            <?= $status_text ?>
                        </span>
                    </div>

                    <hr class="my-3">

                    <div class="mt-auto text-center">
                        <small class="text-muted d-block mb-2">
                            Terjual: <strong class="text-primary"><?= $p['sold_count'] ?? 0 ?></strong> unit
                        </small>
                        <small class="text-muted">
                            Nilai Stok: <strong class="text-success">Rp <?= number_format($nilai_stok, 0, ',', '.') ?></strong>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="bi bi-box-seam fs-1 text-muted d-block mb-4"></i>
                <h3 class="text-muted">Belum ada produk</h3>
                <p class="text-muted">Admin belum menambahkan produk apapun.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>