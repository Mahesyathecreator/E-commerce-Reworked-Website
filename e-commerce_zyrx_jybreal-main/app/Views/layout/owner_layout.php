<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ? $this->renderSection('title') . ' | ' : '' ?>REXBRILL - Owner</title>
    <meta name="X-CSRF-TOKEN" content="<?= csrf_hash() ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            color: #212529;
        }
        #sidebar {
            width: 270px;
            background: #ffffff;
            border-right: 1px solid #dee2e6;
            height: 100vh;
            position: fixed;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            z-index: 1000;
        }
        .nav-link {
            color: #495057 !important;
            padding: 0.9rem 1.5rem;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .nav-link:hover {
            background: #f1f3f5;
            color: #0d6efd !important;
            padding-left: 1.8rem;
            border-left-color: #0d6efd;
        }
        .nav-link.active {
            background: #e7f1ff;
            color: #0d6efd !important;
            font-weight: 600;
            border-left: 4px solid #0d6efd;
            padding-left: 1.8rem;
        }
        .main-content {
            margin-left: 270px;
            min-height: 100vh;
        }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 1.2rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 900;
        }
        .page-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            color: #212529;
        }
        .owner-badge {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            font-size: 0.75rem;
            padding: 0.25rem 0.8rem;
            border-radius: 50px;
            font-weight: 600;
        }
        /* Sisanya sama persis seperti yang kamu punya */
        .stats-card { background: #ffffff; border: 1px solid #e9ecef; border-radius: 12px; padding: 1.8rem; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s ease; }
        .stats-card:hover { transform: translateY(-5px); }
        .stats-number { font-size: 2.8rem; font-weight: 700; margin: 0.5rem 0; color: #0d6efd; }
        .stats-label { color: #6c757d; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 500; }
        .table { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table thead { background: #0d6efd; color: white; }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrf_field">

<!-- SIDEBAR OWNER -->
<div id="sidebar">
    <div class="p-4 text-center border-bottom">
        <h3 class="mb-1 fw-bold text-dark">REXBRILL</h3>
        <small class="text-muted fw-medium">OWNER R&B ENTERPRICE</small>
    </div>

    <ul class="nav flex-column mt-4">

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="<?= base_url('owner/dashboard') ?>" class="nav-link <?= uri_string() === 'owner/dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-3"></i> Dashboard
            </a>
        </li>

        <!-- Penjualan & Laporan -->
        <li class="nav-item">
            <a href="<?= base_url('owner/sales') ?>" class="nav-link <?= uri_string() === 'owner/sales' || str_contains(uri_string(), 'owner/sales') ? 'active' : '' ?>">
                <i class="bi bi-graph-up-arrow me-3"></i> Penjualan & Laporan
            </a>
        </li>

        <!-- Semua Transaksi -->
        <li class="nav-item">
            <a href="<?= base_url('owner/transactions') ?>" class="nav-link <?= uri_string() === 'owner/transactions' || str_contains(uri_string(), 'owner/transactions') ? 'active' : '' ?>">
                <i class="bi bi-receipt me-3"></i> Semua Transaksi
            </a>
        </li>

        <!-- Produk -->
        <li class="nav-item">
            <a href="<?= base_url('owner/products') ?>" class="nav-link <?= uri_string() === 'owner/products' || str_contains(uri_string(), 'owner/products') ? 'active' : '' ?>">
                <i class="bi bi-box-seam me-3"></i> Produk
            </a>
        </li>

        <!-- Pelanggan -->
        <li class="nav-item">
            <a href="<?= base_url('owner/customers') ?>" class="nav-link <?= uri_string() === 'owner/customers' || str_contains(uri_string(), 'owner/customers') ? 'active' : '' ?>">
                <i class="bi bi-people me-3"></i> Pelanggan
            </a>
        </li>

        <!-- Kelola Staff -->
        <li class="nav-item">
            <a href="<?= base_url('owner/staff') ?>" class="nav-link <?= uri_string() === 'owner/staff' || str_contains(uri_string(), 'owner/staff') ? 'active' : '' ?>">
                <i class="bi bi-person-badge me-3"></i> Kelola Staff (Admin & Pegawai)
            </a>
        </li>

        <!-- Pengaturan Toko -->
        <li class="nav-item">
            <a href="<?= base_url('owner/settings') ?>" class="nav-link <?= uri_string() === 'owner/settings' ? 'active' : '' ?>">
                <i class="bi bi-gear-wide-connected me-3"></i> Pengaturan Toko
            </a>
        </li>

        <!-- Logout -->
        <li class="nav-item mt-5 pt-4 border-top">
            <a href="<?= base_url('auth/logout') ?>" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right me-3"></i> Keluar
            </a>
        </li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title"><?= $this->renderSection('page_title') ?></h1>
            <small class="text-muted">
                <?= date('l, d F Y') ?> | <?= date('H:i') ?> WIB
            </small>
        </div>

        <div class="dropdown">
            <a class="d-flex align-items-center text-decoration-none dropdown-toggle gap-3" id="userDropdown" data-bs-toggle="dropdown">
                <img src="<?= session()->get('image') ? base_url('uploads/users/' . session()->get('image')) : 'https://ui-avatars.com/api/?name=' . urlencode(session()->get('nama_lengkap')) . '&background=0d6efd&color=fff&bold=true' ?>" 
                     class="rounded-circle border border-dark" width="50" height="50" style="object-fit: cover;">
                <div>
                    <div class="fw-bold"><?= esc(session()->get('nama_lengkap')) ?></div>
                    <small class="text-muted">
                        <span class="owner-badge">OWNER</span>
                    </small>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
            </ul>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="p-4">
        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>

</body>
</html>