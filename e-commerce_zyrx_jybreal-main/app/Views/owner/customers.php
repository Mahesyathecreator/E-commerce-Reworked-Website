<?= $this->extend('layout/owner_layout') ?>

<?= $this->section('title') ?>Pelanggan<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Daftar Pelanggan<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .customer-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    .customer-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .avatar-lg {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .loyalty-badge {
        font-size: 0.8rem;
        padding: 0.4em 0.9em;
        border-radius: 50px;
        font-weight: 600;
    }
    .loyalty-gold   { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
    .loyalty-silver { background: #e5e7eb; color: #374151; }
    .loyalty-bronze { background: #fed7aa; color: #7c2d12; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- HEADER STATISTIK -->
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="customer-card text-center">
            <i class="bi bi-people fs-1 text-primary mb-3"></i>
            <h5 class="text-muted">Total Pelanggan</h5>
            <h2 class="fw-bold text-primary"><?= count($customers ?? []) ?></h2>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="customer-card text-center">
            <i class="bi bi-cart-check fs-1 text-success mb-3"></i>
            <h5 class="text-muted">Pelanggan Aktif (Pernah Beli)</h5>
            <h2 class="fw-bold text-success"><?= $active_customers ?? 0 ?></h2>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="customer-card text-center">
            <i class="bi bi-clock-history fs-1 text-info mb-3"></i>
            <h5 class="text-muted">Member Baru Bulan Ini</h5>
            <h2 class="fw-bold text-info"><?= $new_this_month ?? 0 ?></h2>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="customer-card text-center">
            <i class="bi bi-trophy fs-1 text-warning mb-3"></i>
            <h5 class="text-muted">Pelanggan VIP</h5>
            <h2 class="fw-bold text-warning"><?= $vip_count ?? 0 ?></h2>
        </div>
    </div>
</div>

<!-- DAFTAR PELANGGAN -->
<div class="row g-4">
    <?php if (!empty($customers)): ?>
        <?php foreach ($customers as $c): ?>
        <div class="col-md-6 col-lg-4">
            <div class="customer-card h-100">
                <div class="d-flex align-items-center mb-3">
                    <img src="<?= $c['image'] ? base_url('uploads/users/'.$c['image']) : 'https://ui-avatars.com/api/?name='.urlencode($c['nama_lengkap']).'&background=0d6efd&color=fff&size=128' ?>" 
                         class="rounded-circle avatar-lg me-3" alt="<?= esc($c['nama_lengkap']) ?>">
                    
                    <div class="flex-grow-1">
                        <h5 class="mb-1 fw-bold"><?= esc($c['nama_lengkap']) ?></h5>
                        <small class="text-muted">
                            <i class="bi bi-telephone"></i> <?= esc($c['no_hp'] ?? '—') ?>
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="bi bi-envelope"></i> <?= esc($c['email']) ?>
                        </small>
                    </div>
                </div>

                <hr class="my-3">

                <div class="row text-center g-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Total Belanja</small>
                        <strong class="text-success fs-5">
                            Rp <?= number_format($c['total_spent'] ?? 0, 0, ',', '.') ?>
                        </strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Jumlah Order</small>
                        <strong class="text-primary fs-5"><?= $c['order_count'] ?? 0 ?></strong>
                    </div>
                </div>

                <hr class="my-3">

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Bergabung</small><br>
                        <strong><?= date('d M Y', strtotime($c['created_at'])) ?></strong>
                    </div>
                    
                    <?php 
                    $level = 'bronze';
                    if (($c['total_spent'] ?? 0) >= 10000000) $level = 'gold';
                    elseif (($c['total_spent'] ?? 0) >= 5000000) $level = 'silver';
                    ?>
                    <span class="loyalty-badge loyalty-<?= $level ?>">
                        <?= ucfirst($level) ?> Member
                    </span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="bi bi-person-x fs-1 text-muted d-block mb-4"></i>
                <h3 class="text-muted">Belum ada pelanggan</h3>
                <p>Tunggu pembeli pertama REXBRILL!</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>