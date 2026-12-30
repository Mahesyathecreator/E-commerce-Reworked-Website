<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row g-5">

        <!-- Sidebar Kiri -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body text-center p-4">
                    <?php 
                    $imageFile = $user['image'] ?? '';
                    $imagePath = (!empty($imageFile) && file_exists(FCPATH . 'uploads/users/' . $imageFile))
                        ? base_url('uploads/users/' . $imageFile) . '?v=' . time()
                        : base_url('assets/img/default-avatar.png');
                    ?>
                    <img src="<?= $imagePath ?>" class="rounded-circle mb-3" width="120" height="120" 
                         style="object-fit: cover; border: 5px solid #fff; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
                    <h5 class="mb-1"><?= esc($user['nama_lengkap'] ?? session()->get('nama_lengkap')) ?></h5>
                    <small class="text-muted"><?= esc($user['email'] ?? session()->get('email')) ?></small>
                </div>
                <div class="list-group list-group-flush">
                    <a href="<?= base_url('customer/profile') ?>" class="list-group-item list-group-item-action <?= uri_string() === 'customer/profile' ? 'active bg-dark text-white' : '' ?>">
                        <i class="bi bi-person me-2"></i> Profil Saya
                    </a>
                    <a href="<?= base_url('customer/profile/addresses') ?>" class="list-group-item list-group-item-action <?= uri_string() === 'customer/profile/addresses' ? 'active bg-dark text-white' : '' ?>">
                        <i class="bi bi-house-door me-2"></i> Alamat Pengiriman
                    </a>
                    <a href="<?= base_url('customer/profile/orders') ?>" class="list-group-item list-group-item-action <?= (uri_string() === 'customer/profile/orders' || str_starts_with(uri_string(), 'customer/profile/orders/')) ? 'active bg-dark text-white' : '' ?>">
                        <i class="bi bi-bag me-2"></i> Pesanan Saya
                    </a>
                    <a href="<?= base_url('customer/profile/wishlist') ?>" class="list-group-item list-group-item-action <?= uri_string() === 'customer/profile/wishlist' ? 'active bg-dark text-white' : '' ?>">
                        <i class="bi bi-heart me-2"></i> Wishlist
                    </a>
                </div>
            </div>
        </div>

        <!-- Konten Kanan -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-3">
                    <h4 class="mb-0 fw-semibold">Pesanan Saya</h4>
                </div>

                <!-- Tab Filter (mirip Shopee) -->
                <div class="border-bottom px-4 pb-3">
                    <div class="nav nav-pills-order gap-4">
                        <?php 
                        $tabs = ['all'=>'Semua', 'belum-bayar'=>'Belum Bayar', 'dikemas'=>'Dikemas', 'dikirim'=>'Dikirim', 'selesai'=>'Selesai'];
                        foreach ($tabs as $key => $label): ?>
                            <a href="<?= base_url("customer/profile/orders/$key") ?>" 
                               class="nav-link-order <?= $active_tab == $key ? 'active' : '' ?>">
                                <?= $label ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card-body p-0">

                    <!-- DETAIL PESANAN -->
                    <?php if ($selected_order): ?>
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h5 class="fw-bold mb-1">#<?= esc($selected_order['order_id']) ?></h5>
                                    <small class="text-muted"><?= date('d M Y H:i', strtotime($selected_order['created_at'])) ?></small>
                                </div>
                                <a href="<?= base_url('customer/profile/orders') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-4">
                                    Kembali
                                </a>
                            </div>

                            <?php
                            $status = $selected_order['status'] ?? 'completed';
                            $ds = $selected_order['delivery_status'] ?? 'processing';
                            if ($status === 'pending') {
                                $label = 'Belum Bayar'; $bg = 'bg-danger';
                            } else {
                                if ($ds === 'processing') { $label = 'Dikemas'; $bg = 'bg-warning text-dark'; }
                                elseif ($ds === 'shipped') { $label = 'Dikirim'; $bg = 'bg-info'; }
                                elseif ($ds === 'delivered') { $label = 'Selesai'; $bg = 'bg-success'; }
                                else { $label = 'Dikemas'; $bg = 'bg-secondary'; }
                            }
                            ?>

                            <div class="d-flex align-items-center gap-3 mb-4">
                                <span class="fw-bold">Status:</span>
                                <span class="badge <?= $bg ?> px-4 py-2 rounded-pill fs-6"><?= $label ?></span>
                            </div>

                            <div class="bg-light rounded-4 p-4">
                                <?php foreach ($selected_order['items'] as $item): ?>
                                    <div class="d-flex gap-4 align-items-center mb-4 pb-4 border-bottom last:border-0">
                                        <img src="<?= base_url('uploads/products/' . ($item['image'] ?? 'default-product.png')) ?>" 
                                             class="rounded-3 flex-shrink-0" style="width: 90px; height: 90px; object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-2 fw-semibold"><?= esc($item['name']) ?></h6>
                                            <small class="text-muted">
                                                Rp <?= number_format($item['price'], 0, ',', '.') ?> × <?= $item['quantity'] ?>
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <strong class="fs-5">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <div class="text-end pt-4 border-top">
                                    <h4 class="fw-bold text-dark">
                                        Total: Rp <?= number_format($selected_order['total'], 0, ',', '.') ?>
                                    </h4>
                                </div>
                            </div>
                        </div>

                    <?php else: ?>
                        <!-- LIST PESANAN (mirip Shopee banget!) -->
                        <?php if ($orders): ?>
                            <?php foreach ($orders as $order): ?>
                                <?php
                                $status = $order['status'] ?? 'completed';
                                $ds = $order['delivery_status'] ?? 'processing';
                                if ($status === 'pending') {
                                    $label = 'Belum Bayar'; $bg = 'bg-danger';
                                } else {
                                    if ($ds === 'processing') { $label = 'Dikemas'; $bg = 'bg-warning text-dark'; }
                                    elseif ($ds === 'shipped') { $label = 'Dikirim'; $bg = 'bg-info'; }
                                    elseif ($ds === 'delivered') { $label = 'Selesai'; $bg = 'bg-success'; }
                                    else { $label = 'Dikemas'; $bg = 'bg-secondary'; }
                                }
                                ?>

                                <div class="border-0 border-bottom border-top-0 p-4 order-item-hover">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h6 class="fw-bold">#<?= esc($order['order_id']) ?></h6>
                                            <small class="text-muted"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></small>
                                        </div>
                                        <span class="badge <?= $bg ?> px-4 py-2 rounded-pill"><?= $label ?></span>
                                    </div>

                                    <div class="row g-3 align-items-center">
                                        <div class="col-auto">
                                            <div class="d-flex gap-2">
                                                <?php foreach (array_slice($order['items'], 0, 3) as $i => $item): ?>
                                                    <div class="position-relative">
                                                        <img src="<?= base_url('uploads/products/' . ($item['image'] ?? 'default-product.png')) ?>" 
                                                             class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                        <?php if ($i === 2 && count($order['items']) > 3): ?>
                                                            <div class="position-absolute inset-0 bg-black bg-opacity-50 rounded-3 d-flex align-items-center justify-content-center">
                                                                <small class="text-white fw-bold">+<?= count($order['items']) - 3 ?></small>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <div class="col">
                                            <div class="small text-muted">
                                                <?php 
                                                $names = array_map(fn($i) => $i['name'] . ' × ' . $i['quantity'], array_slice($order['items'], 0, 2));
                                                echo implode('<br>', $names);
                                                if (count($order['items']) > 2) echo '<br><span class="text-muted">dan ' . (count($order['items']) - 2) . ' produk lainnya...</span>';
                                                ?>
                                            </div>
                                        </div>

                                        <div class="col-auto text-end">
                                            <div class="fw-bold fs-5 mb-3">Rp <?= number_format($order['total'], 0, ',', '.') ?></div>
                                            <a href="<?= base_url('customer/profile/orders/all/detail/'.$order['order_id']) ?>" 
                                               class="btn btn-outline-dark rounded-pill px-4 py-2 small">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5 my-5">
                                <i class="bi bi-bag fs-1 text-muted mb-4"></i>
                                <h5 class="text-muted">Belum ada pesanan</h5>
                                <p class="text-muted">Yuk mulai belanja sekarang!</p>
                                <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-dark rounded-pill px-5">Mulai Belanja</a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Tab Filter mirip Shopee */
.nav-pills-order {
    display: flex;
    gap: 2rem;
    overflow-x: auto;
    padding-bottom: 8px;
}
.nav-link-order {
    color: #666;
    font-weight: 500;
    padding: 8px 0;
    border-bottom: 3px solid transparent;
    white-space: nowrap;
    text-decoration: none;
    transition: all 0.2s;
}
.nav-link-order:hover {
    color: #000;
}
.nav-link-order.active {
    color: #000;
    font-weight: 600;
    border-bottom: 3px solid #000;
}

/* Hover effect halus */
.order-item-hover {
    transition: all 0.3s ease;
    background: #fff;
}
.order-item-hover:hover {
    background: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

/* Badge lebih keren */
.badge {
    font-weight: 600;
    letter-spacing: 0.5px;
}
.bg-warning { background-color: #ffc107 !important; }
.bg-info { background-color: #0dcaf0 !important; }
</style>

<?= $this->endSection() ?>