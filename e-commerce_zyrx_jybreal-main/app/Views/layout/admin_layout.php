<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'REXBRILL - Admin') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('css/theme-toggle.css') ?>">
    <style>
        :root {
            --border-color: #dee2e6;
            --sidebar-bg: #ffffff;
            --sidebar-active: #f8f9fa;
            --card-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --text-color: #212529;
            --body-bg: #f8f9fa;
            --transition-soft: all 0.3s ease-in-out;
            --transition-theme: background-color 0.5s ease, color 0.5s ease, border-color 0.5s ease;
        }

        [data-bs-theme="dark"] {
            --border-color: #444;
            --sidebar-bg: #1a1a1a;
            --sidebar-active: #2d2d2d;
            --card-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.3);
            --text-color: #e9ecef;
            --body-bg: #121212;
        }

        /* SIDEBAR */
        .sidebar {
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            height: 100vh;
            position: fixed;
            width: 260px;
            padding: 1.5rem 0;
            box-shadow: var(--card-shadow);
            z-index: 1030;
            overflow-y: auto;
            transition: width 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55),
                        padding 0.4s ease,
                        border 0.4s ease,
                        var(--transition-theme);
            -webkit-overflow-scrolling: touch;
        }

        .sidebar-collapsed {
            width: 0 !important;
            padding: 0 !important;
            overflow: hidden !important;
            border-right: none !important;
        }

        .sidebar .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            padding: 0.75rem 1.5rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition-theme);
        }

        .sidebar .nav-link {
            color: #6c757d;
            padding: 0.875rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem 1rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: var(--transition-soft);
            display: flex;
            align-items: center;
        }

        [data-bs-theme="dark"] .sidebar .nav-link { color: #adb5bd; }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #000;
            background-color: var(--sidebar-active);
            border-left-color: #000;
            transform: translateX(4px);
        }

        [data-bs-theme="dark"] .sidebar .nav-link:hover,
        [data-bs-theme="dark"] .sidebar .nav-link.active {
            color: #fff;
            border-left-color: #fff;
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
            opacity: 0.8;
        }

        .sidebar .user-profile {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
            margin-top: auto;
        }

        .sidebar .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #000;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 0.75rem;
        }

        [data-bs-theme="dark"] .sidebar .user-avatar {
            background: #fff;
            color: #000;
        }

        .sidebar .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .sidebar .placeholder {
            background: linear-gradient(135deg, #000, #333);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        [data-bs-theme="dark"] .sidebar .placeholder {
            background: linear-gradient(135deg, #fff, #ccc);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            padding: 2rem;
            min-height: 100vh;
            transition: margin-left 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55), var(--transition-theme);
            background-color: var(--body-bg);
        }

        .main-content.expanded {
            margin-left: 0 !important;
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        /* OFFCANVAS MOBILE */
        .offcanvas {
            width: 260px !important;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55),
                        background-color 0.5s ease,
                        border-color 0.5s ease;
        }

        @keyframes offcanvasSlideIn { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes offcanvasSlideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(-100%); opacity: 0; } }

        .offcanvas.show { animation: offcanvasSlideIn 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55) forwards; }
        .offcanvas:not(.show) { animation: offcanvasSlideOut 0.35s cubic-bezier(0.32, 0, 0.67, 0) forwards; }

        .offcanvas-header { border-bottom: 1px solid var(--border-color); padding: 1rem 1.5rem; }

        .offcanvas .nav-link {
            color: #6c757d;
            padding: 0.875rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem 1rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: var(--transition-soft);
            display: flex;
            align-items: center;
        }

        [data-bs-theme="dark"] .offcanvas .nav-link { color: #adb5bd; }

        .offcanvas .nav-link:hover,
        .offcanvas .nav-link.active {
            color: #000;
            background-color: var(--sidebar-active);
            border-left-color: #000;
            transform: translateX(4px);
        }

        [data-bs-theme="dark"] .offcanvas .nav-link:hover,
        [data-bs-theme="dark"] .offcanvas .nav-link.active {
            color: #fff;
            border-left-color: #fff;
        }

        .offcanvas .nav-link i { width: 20px; margin-right: 0.75rem; }

        .offcanvas .badge {
            font-size: 0.75rem;
            background-color: #000 !important;
            color: #fff;
        }

        [data-bs-theme="dark"] .offcanvas .badge {
            background-color: #fff !important;
            color: #000;
        }

        /* TOGGLE BUTTON (DI KIRI TANGGAL) */
        .sidebar-toggle-btn {
            background: var(--sidebar-bg);
            border: 1px solid var(--border-color);
            color: var(--text-color);
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            position: relative;
        }

        .sidebar-toggle-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.2);
        }

        [data-bs-theme="dark"] .sidebar-toggle-btn:hover {
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
        }

        /* TOOLTIP */
        .sidebar-toggle-btn::after {
            content: attr(data-tooltip);
            position: absolute;
            top: 50%;
            left: 48px;
            transform: translateY(-50%);
            background: var(--sidebar-active);
            color: var(--text-color);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            white-space: nowrap;
            font-size: 0.875rem;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            box-shadow: var(--card-shadow);
            z-index: 1050;
            pointer-events: none;
        }

        .sidebar-toggle-btn:hover::after {
            opacity: 1;
            visibility: visible;
        }

        /* SCROLLBAR */
        .sidebar::-webkit-scrollbar,
        .offcanvas-body::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track,
        .offcanvas-body::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb,
        .offcanvas-body::-webkit-scrollbar-thumb { background: #000; border-radius: 2px; }
        [data-bs-theme="dark"] .sidebar::-webkit-scrollbar-thumb,
        [data-bs-theme="dark"] .offcanvas-body::-webkit-scrollbar-thumb { background: #fff; }

        /* CARD & ALERT */
        .card, .alert, .btn { border-radius: 0.75rem; transition: var(--transition-theme); }
        .card:hover { transform: translateY(-2px); box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); }

        body:not(.theme-ready) * { transition: none !important; }
    </style>
    <script>
        (function() {
            let savedTheme;
            try { savedTheme = localStorage.getItem('theme'); } catch (e) {}
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme || (systemDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', theme);
            document.body.classList.add('theme-ready');
        })();
    </script>
</head>
<body data-bs-theme="<?= $theme ?? 'light' ?>" class="theme-ready">
    <noscript>
        <style>
            .sidebar { transform: translateX(0) !important; }
            .main-content { margin-left: 260px !important; }
            .offcanvas { display: none; }
        </style>
        <div class="alert alert-warning">JavaScript dinonaktifkan. Aktifkan untuk fitur penuh.</div>
    </noscript>

    <!-- Mobile Toggle (Hamburger) -->
    <button class="btn mobile-toggle d-lg-none position-fixed" 
            style="top: 20px; left: 20px; z-index: 1040; width: 40px; height: 40px;" 
            data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
        <i class="bi bi-list"></i>
    </button>

    <!-- SIDEBAR DESKTOP -->
    <div class="sidebar <?= service('request')->getGet('sidebar') === 'collapsed' ? 'sidebar-collapsed' : '' ?>" id="sidebar">
        <a class="navbar-brand d-flex align-items-center justify-content-center justify-content-lg-start" href="<?= base_url('admin/dashboard') ?>">
            <span>  REXBRILL</span>
        </a>

        <nav class="nav flex-column mt-4">
            <a class="nav-link <?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                <i class="bi bi-house-door"></i><span class="ms-2">Dashboard</span>
            </a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'admin/products') ? 'active' : '' ?>" href="<?= base_url('admin/products') ?>">
                <i class="bi bi-box-seam"></i><span class="ms-2">Produk</span>
                <span class="badge bg-dark ms-auto"><?= $total_products ?? 0 ?></span>
            </a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'admin/users') ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>">
                <i class="bi bi-people"></i><span class="ms-2">Pengguna</span>
                <span class="badge bg-dark ms-auto"><?= $total_staff ?? 0 ?></span>
            </a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'admin/transactions') ? 'active' : '' ?>" href="<?= base_url('admin/transactions') ?>">
                <i class="bi bi-cart"></i><span class="ms-2">Transaksi</span>
                <span class="badge bg-dark ms-auto"><?= $total_orders ?? 0 ?></span>
            </a>

            </a>
        </nav>

        <div class="user-profile mt-auto">
            <div class="dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center p-2 rounded" href="#" role="button" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        <?php if (!empty($user['image']) && file_exists(ROOTPATH . 'public/uploads/users/' . $user['image'])): ?>
                            <img src="<?= base_url('uploads/users/' . $user['image']) ?>" alt="Profil">
                        <?php else: ?>
                            <div class="placeholder"><i class="bi bi-person"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="d-none d-lg-flex flex-column ms-2 text-start">
                        <small class="text-muted mb-0"><?= esc($user['role'] ?? 'Admin') ?></small>
                        <strong><?= esc(substr($user['nama_lengkap'] ?? 'Admin', 0, 15)) ?></strong>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><h6 class="dropdown-header text-center py-2"><i class="bi bi-person-circle"></i> <?= esc($user['nama_lengkap'] ?? 'Super Admin') ?></h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= base_url('admin/profile') ?>"><i class="bi bi-person me-2"></i>Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                </ul>
            </div>
        </div>
    </div>
<!-- OFFCANVAS MOBILE (PAKAI LAYOUT SAMA DENGAN SIDEBAR DESKTOP) -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarOffcanvas">
    <div class="offcanvas-header bg-white text-dark">
        <h5 class="offcanvas-title">REXBRILL</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column">
        <!-- Copy seluruh isi sidebar di atas (menu + profile) -->
        <div class="flex-grow-1 overflow-auto">
            <nav class="nav flex-column px-3 pt-3">
                <a class="nav-link <?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
                <a class="nav-link <?= str_starts_with(uri_string(), 'admin/products') ? 'active' : '' ?>" href="<?= base_url('admin/products') ?>">
                    <i class="bi bi-box-seam"></i> Produk
                    <span class="badge bg-dark ms-auto"><?= $total_products ?? 0 ?></span>
                </a>
                <a class="nav-link <?= str_starts_with(uri_string(), 'admin/users') ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>">
                    <i class="bi bi-people"></i> Pengguna
                    <span class="badge bg-dark ms-auto"><?= $total_users ?? 0 ?></span>
                </a>
                <a class="nav-link <?= str_starts_with(uri_string(), 'admin/transactions') ? 'active' : '' ?>" href="<?= base_url('admin/transactions') ?>">
                    <i class="bi bi-cart"></i> Transaksi
                    <span class="badge bg-dark ms-auto"><?= $total_orders ?? 0 ?></span>
                </a>
            </nav>
        </div>

        <!-- PROFILE BAGIAN BAWAH (SAMA PERSIS) -->
        <div class="border-top border-white border-opacity-25 p-4 text-center" style="background: ;">
            <div class="mx-auto mb-3 position-relative">
                <?php if (!empty($user['image']) && file_exists(FCPATH . 'uploads/users/' . $user['image'])): ?>
                    <img src="<?= base_url('uploads/users/' . $user['image']) ?>" 
                         alt="Admin" 
                         class="rounded-circle shadow-lg" 
                         width="50" height="52" 
                         style="object-fit: cover; border: 4px">
                <?php else: ?>
                    <div class="bg-dark rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-lg"
                         style="width: 80px; height: 80px; font-size: 2rem; border: 4px solid #dc3545;">
                        <?= substr($user['nama_lengkap'] ?? 'A', 0, 1) ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="px-3 py-2 bg-gradient rounded-pill text-dark fw-bold shadow-sm d-inline-block">
                <?= esc($user['nama_lengkap'] ?? 'Administrator') ?>
            </div>

            <div class="text-dark-50 small mt-2">
                <i class="bi bi-person-gear"></i> <?= esc($user['role'] ?? 'Admin') ?>
            </div>

            <div class="dropdown mt-3">
                <button class="btn btn-outline-dark btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="<?= base_url('admin/profile') ?>"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

    <!-- MAIN CONTENT -->
    <div class="main-content <?= service('request')->getGet('sidebar') === 'collapsed' ? 'expanded' : '' ?>">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <button class="btn sidebar-toggle-btn d-none d-lg-inline-flex" id="sidebarToggle" data-tooltip="Sembunyikan Sidebar">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>
        <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0"></ol>
                </nav>
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <!-- TOMBOL TOGGLE DI KIRI TANGGAL -->
              

                <!-- TANGGAL & JAM (Real-time) -->
                <span class="badge bg-light text-dark fs-6" id="currentDate">11 Nov 2025</span>
                <span class="badge bg-dark fs-6" id="currentTime">16:07</span>
            </div>
        </div>

        <div id="alertContainer">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        </div>

        <div class="content-wrapper">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/theme-toggle.js') ?>"></script>
    <script>
        // Update waktu real-time
        function updateClock() {
            const now = new Date();
            const options = { day: '2-digit', month: 'short', year: 'numeric' };
            const date = now.toLocaleDateString('id-ID', options);
            const time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

            document.getElementById('currentDate').textContent = date;
            document.getElementById('currentTime').textContent = time;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Sidebar Collapse
        class SidebarCollapse {
            constructor() {
                this.sidebar = document.getElementById('sidebar');
                this.mainContent = document.querySelector('.main-content');
                this.toggleBtn = document.getElementById('sidebarToggle');
                this.icon = this.toggleBtn?.querySelector('i');
                this.init();
            }

            init() {
                if (!this.toggleBtn) return;

                const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                this.applyState(collapsed);

                this.toggleBtn.addEventListener('click', () => {
                    const newState = !this.sidebar.classList.contains('sidebar-collapsed');
                    this.applyState(newState);
                    localStorage.setItem('sidebarCollapsed', newState);
                });

                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.get('sidebar') === 'collapsed') this.applyState(true);
            }

            applyState(collapsed) {
                if (collapsed) {
                    this.sidebar.classList.add('sidebar-collapsed');
                    this.mainContent.classList.add('expanded');
                    this.icon?.classList.replace('bi-layout-sidebar-inset', 'bi-layout-sidebar');
                    this.toggleBtn.setAttribute('data-tooltip', 'Buka Sidebar');
                } else {
                    this.sidebar.classList.remove('sidebar-collapsed');
                    this.mainContent.classList.remove('expanded');
                    this.icon?.classList.replace('bi-layout-sidebar', 'bi-layout-sidebar-inset');
                    this.toggleBtn.setAttribute('data-tooltip', 'Sembunyikan Sidebar');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            window.SidebarCollapseInstance = new SidebarCollapse();

            const offcanvas = document.getElementById('sidebarOffcanvas');
            if (offcanvas) {
                offcanvas.addEventListener('hide.bs.offcanvas', () => offcanvas.style.visibility = 'hidden');
                offcanvas.addEventListener('show.bs.offcanvas', () => offcanvas.style.visibility = 'visible');
            }
        });
    </script>
</body>
</html>