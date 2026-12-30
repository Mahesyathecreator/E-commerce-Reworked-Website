<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ? $this->renderSection('title') . ' | ' : '' ?>REXBRILL - Pegawai</title>
    <meta name="X-CSRF-TOKEN" content="<?= csrf_hash() ?>">

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 270px;
            --topbar-height: 78px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            color: #212529;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid #dee2e6;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            z-index: 1040;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        /* Desktop: Collapse */
        @media (min-width: 993px) {
            #sidebar.collapsed {
                transform: translateX(-100%);
            }
            .main-content.collapsed {
                margin-left: 0 !important;
            }
        }

        /* Mobile: Off-canvas */
        @media (max-width: 992px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0 !important;
            }
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1030;
            height: var(--topbar-height);
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: #212529;
        }

        /* Mobile: Topbar lebih kompak */
        @media (max-width: 576px) {
            .page-title { font-size: 1.3rem; }
            .topbar { padding: 0.8rem 1rem; }
        }

        /* ===== NAV LINK ===== */
        .nav-link {
            color: #495057 !important;
            padding: 0.9rem 1.5rem;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            border-radius: 0.375rem;
            margin: 0.25rem 0.75rem;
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

        /* ===== OVERLAY MOBILE ===== */
        .sidebar-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* ===== CARD & TABLE (tetap) ===== */
        .stats-card {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        .stats-card:hover { transform: translateY(-5px); }
        .stats-number { font-size: 2.5rem; font-weight: 700; color: #0d6efd; }
        .stats-label { color: #6c757d; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }

        .table { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table thead { background: #0d6efd; color: white; }
    </style>

    <?= $this->renderSection('styles') ?>
</head>
<body>

    <!-- Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR -->
    <div id="sidebar">
        <div class="p-4 text-center border-bottom">
            <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrf_field">
            <h3 class="mb-1 fw-bold text-dark">REXBRILL</h3>
            <small class="text-muted fw-medium">PEGAWAI R&B ENTERPRICE</small>
        </div>

        <ul class="nav flex-column mt-3 px-2">
            <li class="nav-item">
                <a href="<?= base_url('pegawai/dashboard') ?>" class="nav-link <?= uri_string() === 'pegawai/dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-grid-3x3-gap-fill me-3"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('pegawai/transactions') ?>" class="nav-link <?= uri_string() === 'pegawai/transactions' || str_contains(uri_string(), 'pegawai/transactions') ? 'active' : '' ?>">
                    <i class="bi bi-receipt me-3"></i> Transaksi & Pesanan
                </a>
            </li>
            <li class="nav-item mt-5 pt-4 border-top">
                <a href="<?= base_url('auth/logout') ?>" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right me-3"></i> Keluar
                </a>
            </li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content" id="mainContent">
        <!-- TOPBAR -->
        <div class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <!-- Toggle Button (selalu muncul) -->
                <button class="btn btn-link text-dark p-0" onclick="toggleSidebar()" id="sidebarToggleBtn">
                    <i class="bi bi-list fs-2"></i>
                </button>

                <div class="flex-grow-1">
                    <h1 class="page-title mb-0"><?= $this->renderSection('page_title') ?></h1>
                    <small class="text-muted d-flex align-items-center gap-2 flex-wrap" id="realTimeClock">
                        <span id="clock"><?= date('H:i:s') ?></span> WIB
                        <span class="d-none d-sm-inline">•</span>
                        <span id="date" class="d-block d-sm-inline"><?= date('l, d F Y') ?></span>
                    </small>
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="dropdown">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle gap-2" 
                   id="userDropdown" data-bs-toggle="dropdown">
                    <img src="<?= session()->get('image') ? base_url('uploads/users/' . session()->get('image')) : 'https://ui-avatars.com/api/?name=' . urlencode(session()->get('nama_lengkap')) . '&background=0d6efd&color=fff&bold=true' ?>" 
                         class="rounded-circle border border-2 border-dark" width="45" height="45" style="object-fit: cover;">
                    <div class="d-none d-md-block text-start">
                        <div class="fw-bold small"><?= esc(session()->get('nama_lengkap')) ?></div>
                        <small class="text-muted">Pegawai R&B</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                </ul>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="p-3 p-md-4">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const overlay = document.getElementById('sidebarOverlay');
            const btn = document.getElementById('sidebarToggleBtn');

            if (window.innerWidth <= 992) {
                // Mobile
                const isActive = sidebar.classList.toggle('active');
                overlay.classList.toggle('active', isActive);
            } else {
                // Desktop
                const isCollapsed = sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed', isCollapsed);
                btn.innerHTML = isCollapsed 
                    ? '<i class="bi bi-list fs-2"></i>' 
                    : '<i class="bi bi-x-lg fs-2"></i>';
            }
        }

        // Real-time Clock
        function updateClock() {
            const now = new Date();
            const time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const date = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });

            document.getElementById('clock').textContent = time;
            document.getElementById('date').textContent = date;
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Reset mobile saat resize
        window.addEventListener('resize', () => {
            if (window.innerWidth > 992) {
                document.getElementById('sidebar').classList.remove('active');
                document.getElementById('sidebarOverlay').classList.remove('active');
            }
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>