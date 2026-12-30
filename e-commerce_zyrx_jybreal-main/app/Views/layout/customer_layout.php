<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <?= csrf_meta() ?>
     <?= csrf_field() ?>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Rexbrill - Customer') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #000000; /* Hitam untuk primary */
            --secondary-color: #666666; /* Abu-abu gelap untuk secondary */
            --bg-light: #ffffff; /* Putih murni untuk background */
            --bg-white: #ffffff; /* Putih murni untuk cards */
            --text-dark: #000000; /* Hitam untuk teks */
            --border-color: #e0e0e0; /* Abu-abu muda untuk border */
            --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); /* Shadow subtle */
            --footer-bg: #1a1a1a; /* Hitam gelap untuk footer */
            --footer-text: #f5f5f5; /* Putih terang untuk teks footer */
        }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-light); /* Background putih */
            color: var(--text-dark); /* Teks hitam */
            line-height: 1.6;

        }
        
        /* Navbar (Simple & Minimal) */
        .navbar {
            background-color: var(--bg-white); /* Background putih */
            box-shadow: var(--card-shadow);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1030;
            border-bottom: 1px solid var(--border-color);
        }
        
        .navbar-brand {
            font-weight: 600;
            color: var(--primary-color) !important; /* Teks hitam */
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }
        
        .navbar .form-control {
            border: 1px solid var(--border-color);
            border-radius: 0;
            max-width: 300px;
            background-color: var(--bg-white); /* Background putih */
            color: var(--text-dark); /* Teks hitam */
        }
        
        .navbar .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.05);
        }
        
        .navbar .nav-link {
            color: var(--text-dark); /* Teks hitam */
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: color 0.3s ease;
        }
        
        .navbar .nav-link:hover {
            color: var(--primary-color); /* Teks hitam saat hover */
        }
        
        .navbar .nav-link.dropdown-toggle::after {
            border-top-color: var(--text-dark); /* Teks hitam */
            margin-left: 0.5rem;
        }
        
        .navbar .nav-link.dropdown-toggle:hover::after {
            border-top-color: var(--primary-color); /* Teks hitam */
        }
        
        /* Dropdown Menu (Elegan) */
        .dropdown-menu {
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
            border-radius: 0;
            padding: 0.5rem 0;
            background-color: var(--bg-white); /* Background putih */
        }
        
        .dropdown-item {
            color: var(--text-dark); /* Teks hitam */
            padding: 0.75rem 1.5rem;
            transition: background-color 0.3s ease;
        }
        
        .dropdown-item:hover {
            background-color: var(--bg-light); /* Background putih saat hover */
            color: var(--primary-color); /* Teks hitam */
        }
        
        .mega-dropdown .dropdown-menu {
            max-width: 900px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 0;
        }
        
        .mega-dropdown .dropdown-header {
            color: var(--primary-color); /* Teks hitam */
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.75rem 1.5rem 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Icons Badge */
        .cart-icon, .wishlist-icon {
            position: relative;
        }
        
        .cart-badge, .wishlist-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--primary-color); /* Hitam */
            color: var(--bg-white); /* Teks putih untuk kontras */
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        /* Promo Bar (Subtle) */
        .promo-bar {
            background-color: var(--bg-white); /* Background putih */
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 0;
            font-size: 0.9rem;
            color: var(--secondary-color); /* Teks abu-abu gelap */
        }
        
        .promo-bar a {
            color: var(--primary-color); /* Teks hitam */
            text-decoration: none;
            font-weight: 500;
        }
        
        .promo-bar a:hover {
            text-decoration: underline;
        }
        
        /* Hero Carousel Full-Width (Elegan, seperti Nike) */
        #heroCarousel {
            margin-top: -1px; /* Nempel ke promo bar */
        }
        .hero-banner {
            position: relative;
            left: calc(-50vw + 50%);
            width: 100vw;
            height: 70vh;
            background-size: cover !important;
            background-position: center !important;
            z-index: 1;
        }
        .hero-fallback {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.2); /* Overlay ringan untuk elegan */
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .hero-content {
            max-width: 900px;
            padding: 0 2rem;
            text-align: center;
        }
        .hero-content h1 {
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--bg-white); /* Teks putih untuk kontras dengan overlay */
        }
        .hero-content .btn-primary {
            background: var(--bg-white); /* Background putih */
            color: var(--primary-color); /* Teks hitam */
            border: 1px solid var(--bg-white);
            border-radius: 0;
            font-weight: 500;
            padding: 1rem 2.5rem;
            transition: background 0.3s ease;
        }
        .hero-content .btn-primary:hover {
            background: var(--primary-color); /* Hitam saat hover */
            color: var(--bg-white); /* Teks putih */
            border-color: var(--primary-color);
        }
        .carousel-indicators [data-bs-target] {
            background-color: var(--bg-white); /* Putih */
            border: 1px solid var(--primary-color); /* Hitam */
        }
        .carousel-control-prev, .carousel-control-next {
            width: 5%;
            z-index: 3;
            filter: invert(1);
        }
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-size: 100%, 100%;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath d='M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z'/%3e%3c/svg%3e") !important; /* Icon putih */
            width: 2rem;
            height: 2rem;
        }
        .carousel-control-next-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath d='M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e") !important;
        }
        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 0.8; /* Fade in saat hover */
        }
        @media (max-width: 768px) {
            .hero-banner { height: 50vh; }
            .hero-content h1 { font-size: 2rem; }
            .hero-content p { font-size: 1rem; }
            .hero-content .btn-primary { padding: 0.75rem 2rem; }
        }
        
        /* Main Content (Clean Spacing) - Dikurangi padding top untuk produk lebih dekat ke hero */
        .main-content {
            padding: 1rem 0 3rem 0; /* Kurangi top padding dari 3rem ke 1rem */
            max-width: none; /* Hapus max-width untuk full width */
            margin: 0;
            background-color: var(--bg-light); /* Background putih */
            color: var(--text-dark); /* Teks hitam */
        }
        
        /* Product Cards (Elegan) */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .card {
            border: none;
            box-shadow: var(--card-shadow);
            border-radius: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            background-color: var(--bg-white); /* Background putih */
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-img-top {
            height: 220px;
            object-fit: cover;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary-color); /* Teks hitam */
            margin-bottom: 0.5rem;
        }
        
        .price {
            color: var(--primary-color); /* Teks hitam */
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .btn-add-cart {
            background: var(--primary-color); /* Hitam */
            border: none;
            border-radius: 0;
            width: 100%;
            font-weight: 500;
            padding: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--bg-white); /* Teks putih untuk kontras */
        }
        
        .btn-add-cart:hover {
            background: #333; /* Hitam lebih gelap */
        }
        
        /* Footer (Modern dengan kontras tinggi) */
        footer {
            background: var(--footer-bg); /* Hitam gelap */
            color: var(--footer-text); /* Teks putih */
            padding: 3rem 0 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .footer-top {
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .footer-top h5 {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--footer-text); /* Teks putih */
        }
        
        .footer-top ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-top ul li {
            margin-bottom: 0.5rem;
        }
        
        .footer-top ul li a {
            color: var(--secondary-color); /* Abu-abu gelap */
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-top ul li a:hover {
            color: var(--footer-text); /* Teks putih */
        }
        
        .footer-bottom {
            padding-top: 1.5rem;
            font-size: 0.9rem;
            text-align: center;
        }
        
        .footer-bottom p {
            margin: 0.25rem 0;
        }
        
        .footer-bottom a {
            color: var(--secondary-color); /* Abu-abu gelap */
            text-decoration: none;
        }
        
        .footer-bottom a:hover {
            color: var(--footer-text); /* Teks putih */
        }
        
        /* Breadcrumb */
        .breadcrumb {
            background: none;
            padding: 0;
            margin-bottom: 1rem;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            color: var(--secondary-color); /* Abu-abu gelap */
        }
        
        /* Alerts (Elegan) */
        .alert {
            border-radius: 0;
            border: none;
            box-shadow: var(--card-shadow);
            background-color: var(--bg-white); /* Background putih */
            color: var(--text-dark); /* Teks hitam */
        }
        
        /* Loading */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--primary-color); /* Hitam */
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar .form-control { max-width: 100%; margin: 0.5rem 0; }
            .mega-dropdown .dropdown-menu { max-width: 100%; left: 0; transform: none; }
            .main-content { padding: 1rem 1rem 2rem 1rem; } /* Tambah side padding di mobile jika perlu */
            .footer-top .row { margin-bottom: 1.5rem; }
            .footer-top .col-6 { margin-bottom: 1rem; }
        }
        
        .dropdown-menu {
            z-index: 1050;
            min-width: 200px;
        }

        /* Custom untuk section produk agar full width dan dekat ke atas */
        .products-section {
            margin-top: -1rem; /* Naikkan lebih dekat ke hero */
            padding: 1rem 0 2rem 0; /* Kurangi padding vertical */
        }

        .products-section .container-fluid {
            padding-left: 1rem; /* Sedikit padding kiri untuk gambar produk bergeser kiri */
            padding-right: 1rem;
        }

        .products-section .row {
            justify-content: flex-start; /* Geser ke kiri jika ada ruang kosong */
            margin: 0 -0.5rem; /* Kurangi margin untuk hilangkan space samping */
        }

        .products-section .col-lg-3 {
            padding: 0 0.5rem; /* Adjust padding kolom untuk fill space */
        }

        /* Style untuk About Section */
        .about-section {
            padding: 3rem 0;
            background-color: var(--bg-white); /* Background putih */
            text-align: center;
        }

        .about-section h2 {
            color: var(--primary-color); /* Teks hitam */
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .about-section p {
            color: var(--text-dark); /* Teks hitam */
            max-width: 800px;
            margin: 0 auto 1rem;
            line-height: 1.8;
        }

        /* Style untuk Section Baru (Estitik dengan teks normal dan garis kecil) */
        .rexbrill-section {
            padding: 3rem 0;
            background-color: var(--bg-light);
        }
        .rexbrill-section h4 {
            font-size: 1.25rem; /* Ukuran heading normal, tidak terlalu besar */
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .rexbrill-section p {
            font-size: 1rem; /* Ukuran teks biasa */
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        .rexbrill-section hr {
            border: 0;
            border-top: 1px solid rgba(0, 0, 0, 0.1); /* Garis kecil estetik */
            margin: 1.5rem 0;
            width: 50%; /* Garis pendek untuk estetik */
            margin-left: auto;
            margin-right: auto;
        }
        .rex-toast {
            animation: slideInRight 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="<?= base_url('customer/dashboard') ?>">
            REXBRILL
        </a>

        <!-- TOGGLER + PROFIL DI SEBELAHNYA (MOBILE ONLY) -->
        <div class="d-flex align-items-center d-lg-none gap-3">
            <!-- Foto Profil + Nama (Mobile) -->
            <?php if (session()->get('logged_in')): ?>
                <?php 
                $userImage = session()->get('image');
                $avatarUrl = $userImage && file_exists(FCPATH . 'uploads/users/' . $userImage)
                    ? base_url('uploads/users/' . $userImage) . '?v=' . time()
                    : 'https://ui-avatars.com/api/?name=' . urlencode(session()->get('nama_lengkap') ?: 'User') 
                      . '&background=000&color=fff&size=80&bold=true&rounded=true';
                ?>
                <div class="d-flex align-items-center gap-2">
                    <img src="<?= $avatarUrl ?>" alt="Profil" class="rounded-circle border border-3 border-white shadow-sm" width="40" height="40" style="object-fit: cover;">
                    <div class="text-start">
                        <div class="fw-semibold text-dark small lh-1">
                            <?= esc(strlen(session()->get('nama_lengkap')) > 10 ? substr(session()->get('nama_lengkap'),0,10).'..' : session()->get('nama_lengkap')) ?>
                        </div>
                        <small class="text-muted" style="font-size:0.65rem;">Hanya di sini customer adalah dewa</small>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Toggler -->
            <button class="navbar-toggler border-0 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <!-- NAVBAR DESKTOP (tetap collapse seperti semula) -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Produk terbaru</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('customer/new-arrivals') ?>">Koleksi Baru</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown mega-dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Pria</a>
                    <div class="dropdown-menu">
                        <div class="row">
                            <div class="col-md-3">
                                <a class="dropdown-item" href="<?= base_url('customer/pria/hoodie') ?>">Hoodie</a>
                                <a class="dropdown-item" href="<?= base_url('customer/pria/t-shirt') ?>">Kaos</a>
                                <a class="dropdown-item" href="<?= base_url('customer/pria/celana') ?>">Celana</a>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Wanita</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('customer/Wanita/hoodie') ?>">Hoodie</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('customer/Wanita/t-shirt') ?>">Kaos</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('customer/Wanita/Celana') ?>">Celana</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Anak</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('customer/Anak/hoodie') ?>">Hoodie</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('customer/Anak/t-shirt') ?>">Kaos</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('customer/Anak/Celana') ?>">Celana</a></li>
                    </ul>
            </ul>

            <!-- Search Form -->
            <form class="d-flex position-relative me-3" id="searchForm" style="flex: 1; max-width: 500px;">
                <input class="form-control me-2 border-dark" type="search" placeholder="Cari produk..." id="searchInput" autocomplete="off">
                <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
                <div id="searchResults" class="position-absolute top-100 start-0 end-0 bg-white border border-dark shadow-lg mt-1" style="display:none; max-height:70vh; overflow-y:auto; z-index:9999;">
                    <div class="p-3 border-bottom"><small class="text-muted">Kategori Populer</small></div>
                    <a href="<?= base_url('customer/pria/hoodie') ?>" class="d-block px-4 py-3 text-dark text-decoration-none hover-bg-light border-bottom">Hoodie Pria</a>
                    <a href="<?= base_url('customer/pria/t-shirt') ?>" class="d-block px-4 py-3 text-dark text-decoration-none hover-bg-light border-bottom">T-Shirt Pria</a>
                    <a href="<?= base_url('customer/Wanita/hoodie') ?>" class="d-block px-4 py-3 text-dark text-decoration-none hover-bg-light border-bottom">Hoodie Wanita</a>
                    <div class="p-3 border-top" id="productResults"></div>
                </div>
            </form>

            <!-- Icons + Profile (Desktop) -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <a class="nav-link position-relative" href="<?= base_url('customer/wishlist') ?>">
                        <i class="bi bi-heart fs-4"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">
                            <?= $wishlist_count ?? 0 ?>
                        </span>
                    </a>
                </li>
                <li class="nav-item me-4">
                    <a class="nav-link position-relative" href="<?= base_url('customer/cart') ?>">
                        <i class="bi bi-bag fs-4"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark cart-badge">
                            <?= $cart_count ?? 0 ?>
                        </span>
                    </a>
                </li>

                <?php if (session()->get('logged_in')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-3 p-0" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="<?= $avatarUrl ?>" alt="Profil" class="rounded-circle border border-3 border-white shadow-sm" width="44" height="44" style="object-fit: cover;">
                            <div class="text-start d-none d-lg-block">
                                <div class="fw-semibold text-dark small mb-0 lh-1">
                                    <?= esc(strlen(session()->get('nama_lengkap')) > 14 ? substr(session()->get('nama_lengkap'),0,14).'..' : session()->get('nama_lengkap')) ?>
                                </div>
                                <div class="text-muted" style="font-size: 0.72rem;">Kalian proritas kami</div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" style="min-width: 220px;">
                            <li class="dropdown-header small fw-bold text-muted">Akun Saya</li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?= base_url('customer/profile') ?>"><i class="bi bi-person-circle"></i> Profil Saya</a></li>
                            <li><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="<?= base_url('customer/profile/orders') ?>"><i class="bi bi-bag-check"></i> Pesanan Saya</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item text-danger d-flex align-items-center gap-2 py-2" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-dark px-4 py-2" href="<?= base_url('login') ?>"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- TOGGLER MOBILE (di dalam <nav>) -->
<div class="d-flex align-items-center d-lg-none gap-3">
    <!-- Foto profil mobile (jika login) -->

    <!-- Tombol toggle -->
    <button class="navbar-toggler border-0 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavMenu">
        <span class="navbar-toggler-icon"></span>
    </button>
</div>


<!-- TOGGLER MOBILE — SUPER MINIMAL (hanya hamburger) -->
<div class="d-lg-none">
    <button class="navbar-toggler border-0 p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavMenu">
        <span class="navbar-toggler-icon"></span>
    </button>
</div>


<!-- OFFCANVAS MOBILE MENU + SEARCH AJAX (sudah full berfungsi) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNavMenu" aria-labelledby="mobileNavMenuLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold" id="mobileNavMenuLabel">REXBRILL</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body p-0">

        <!-- SEARCH BAR MOBILE (AJAX - 100% SAMA FUNGSINYA DENGAN DESKTOP) -->
        <div class="p-4 border-bottom bg-light">
            <form class="d-flex position-relative" id="searchFormMobile">
                <input class="form-control me-2 border-dark" type="search" placeholder="Cari produk..." id="searchInputMobile" autocomplete="off">
                <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>

                <!-- Hasil pencarian -->
                <div id="searchResultsMobile" class="position-absolute top-100 start-0 end-0 bg-white border border-dark shadow-lg mt-1 rounded-bottom" 
                     style="display:none; max-height:65vh; overflow-y:auto; z-index:9999;">
                    <div class="p-3 border-bottom bg-light">
                        <small class="text-muted fw-medium">Kategori Populer</small>
                    </div>
                    <a href="<?= base_url('customer/pria/hoodie') ?>" class="d-block px-4 py-3 text-dark text-decoration-none hover-bg-light border-bottom">Hoodie Pria</a>
                    <a href="<?= base_url('customer/pria/t-shirt') ?>" class="d-block px-4 py-3 text-dark text-decoration-none hover-bg-light border-bottom">T-Shirt Pria</a>
                    <a href="<?= base_url('customer/Wanita/hoodie') ?>" class="d-block px-4 py-3 text-dark text-decoration-none hover-bg-light border-bottom">Hoodie Wanita</a>
                    <div id="productResultsMobile" class="p-3"></div>
                </div>
            </form>
        </div>

        <!-- MENU AKORDION (sama persis isinya dengan desktop) -->
        <div class="accordion accordion-flush" id="mobileMenuAccordion">

            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTerbaru">
                        Produk terbaru
                    </button>
                </h2>
                <div id="collapseTerbaru" class="accordion-collapse collapse">
                    <div class="accordion-body pt-0">
                        <a href="<?= base_url('customer/new-arrivals') ?>" class="dropdown-item">Koleksi Baru</a>
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePria">
                        Pria
                    </button>
                </h2>
                <div id="collapsePria" class="accordion-collapse collapse">
                    <div class="accordion-body pt-0">
                        <a href="<?= base_url('customer/pria/hoodie') ?>" class="dropdown-item">Hoodie</a>
                        <a href="<?= base_url('customer/pria/t-shirt') ?>" class="dropdown-item">Kaos</a>
                        <a href="<?= base_url('customer/pria/celana') ?>" class="dropdown-item">Celana</a>
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseWanita">
                        Wanita
                    </button>
                </h2>
                <div id="collapseWanita" class="accordion-collapse collapse">
                    <div class="accordion-body pt-0">
                        <a href="<?= base_url('customer/Wanita/hoodie') ?>" class="dropdown-item">Hoodie</a>
                        <a href="<?= base_url('customer/Wanita/t-shirt') ?>" class="dropdown-item">Kaos</a>
                        <a href="<?= base_url('customer/Wanita/Celana') ?>" class="dropdown-item">Celana</a>
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAnak">
                        Anak
                    </button>
                </h2>
                <div id="collapseAnak" class="accordion-collapse collapse">
                    <div class="accordion-body pt-0">
                        <a href="<?= base_url('customer/Anak/hoodie') ?>" class="dropdown-item">Hoodie</a>
                        <a href="<?= base_url('customer/Anak/t-shirt') ?>" class="dropdown-item">Kaos</a>
                        <a href="<?= base_url('customer/Anak/Celana') ?>" class="dropdown-item">Celana</a>
                    </div>
                </div>
            </div>

            <!-- Link bawah -->
            <div class="px-4 py-3 border-top">
                <a href="<?= base_url('customer/wishlist') ?>" class="d-block py-2 text-dark text-decoration-none">
                    Wishlist <span class="badge bg-dark ms-2"><?= $wishlist_count ?? 0 ?></span>
                </a>
                <a href="<?= base_url('customer/cart') ?>" class="d-block py-2 text-dark text-decoration-none">
                    Keranjang <span class="badge bg-dark ms-2"><?= $cart_count ?? 0 ?></span>
                </a>
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= base_url('customer/profile') ?>" class="d-block py-2 text-dark text-decoration-none">Profil Saya</a>
                    <a href="<?= base_url('auth/logout') ?>" class="d-block py-2 text-danger text-decoration-none">Keluar</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="d-block py-2 text-dark text-decoration-none">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

    <!-- Hero Carousel Full-Width (di luar main-content) -->
    <?= $this->renderSection('hero') ?>

    <!-- Main Content -->
    <div class="main-content">
        <?php if (isset($page_title)): ?>
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom" style="border-color: var(--border-color);">
                <div>
                    <h1 class="h3 mb-1 fw-bold"><?= esc($page_title) ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-sm mb-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= esc($page_title) ?></li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-dark fs-6"><?= date('d M Y') ?></span>
                    <span class="badge bg-secondary fs-6"><?= date('H:i') ?></span>
                </div>
            </div>
        <?php endif; ?>

        <div id="alertContainer">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= esc(session()->getFlashdata('warning')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>

        <div class="content-wrapper">
            <?= $this->renderSection('content') ?>
        </div>
    </div>
    <!-- Section Baru: Mimic Foto ke-1 untuk Brand Rexbrill (Ditambahkan di bawah gambar Pria/Anak/Wanita, di atas about) -->
<!-- Section Brand Story + Contact (Versi Kecil, Rapi, dan Sedang) -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container-fluid px-4">
        <div class="row align-items-start g-5">

            <!-- Kiri: Brand Statement (Ukuran sedang & rapi) -->
            <div class="col-lg-6">
                <h2 class="display-6 fw-bold mb-3 lh-1">
                    REXBRILL — 
                    <span class="text-muted fw-normal">Born from Street, Built for Legends</span>
                </h2>
                <p class="lead text-dark mb-3" style="font-size: 1.05rem;">
                    Setiap jahitan adalah cerita. Setiap desain adalah pernyataan.<br>
                    Kami bukan sekadar brand — kami adalah gaya hidup.
                </p>
                <p class="text-dark mb-4" style="font-size: 0.95rem; line-height: 1.7;">
                    Dari hoodie oversized dengan print custom, kaos premium cotton combed 30s, 
                    hingga streetwear yang mendefinisikan generasi — Rexbrill hadir untuk kamu 
                    yang berani beda, berani tampil, dan berani jadi diri sendiri.
                </p>

                <!-- Keunggulan (Ukuran kecil & rapi) -->
                <div class="row g-4 text-center text-md-start">
                    <div class="col-4">
                        <small class="text-muted d-block">100% Original</small>
                        <strong class="d-block">Rexbrill Indonesia</strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block">Garansi Resmi</small>
                        <strong class="d-block">2 Tahun Jahitan</strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block">Pengiriman</small>
                        <strong class="d-block">Seluruh Indonesia</strong>
                    </div>
                </div>
            </div>

            <!-- Kanan: Hubungi Kami (Ukuran sedang & clean) -->
            <div class="col-lg-6">
                <h4 class="fw-bold mb-4" style="font-size: 1.4rem;">HUBUNGI KAMI</h4>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-whatsapp fs-4 text-success"></i>
                            </div>
                            <div>
                                <strong style="font-size: 0.95rem;">WhatsApp (Fast Response)</strong><br>
                                <a href="https://wa.me/6281234567890" target="_blank" class="text-dark text-decoration-none">
                                    +62 812-3456-7890
                                </a>
                                <small class="text-muted d-block">Senin–Minggu | 08:00–22:00 WIB</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-instagram fs-4" style="color: #E4405F;"></i>
                            </div>
                            <div>
                                <strong style="font-size: 0.95rem;">Instagram</strong><br>
                                <a href="https://instagram.com/rexbrill.official" target="_blank" class="text-dark text-decoration-none">
                                    @rexbrill.official
                                </a>
                                <small class="text-muted d-block">Update koleksi & promo setiap hari!</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-tiktok fs-4 text-dark"></i>
                            </div>
                            <div>
                                <strong style="font-size: 0.95rem;">TikTok</strong><br>
                                <a href="https://tiktok.com/@rexbrill" target="_blank" class="text-dark text-decoration-none">
                                    @rexbrill
                                </a>
                                <small class="text-muted d-block">Behind the scenes & styling tips</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-envelope fs-4 text-primary"></i>
                            </div>
                            <div>
                                <strong style="font-size: 0.95rem;">Email</strong><br>
                                <a href="mailto:cs@rexbrill.com" class="text-dark text-decoration-none">
                                    cs@rexbrill.com
                                </a>
                                <small class="text-muted d-block">Respon dalam 1x24 jam</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Marketplace (Kecil & rapi) -->
                <div class="mt-4 p-3 bg-light rounded">
                    <small class="d-block mb-2 fw-bold text-dark">Belanja juga di marketplace favoritmu:</small>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://shopee.co.id/rexbrill.official" target="_blank" class="btn btn-outline-dark btn-sm">
                            Shopee
                        </a>
                        <a href="https://tokopedia.com/rexbrill" target="_blank" class="btn btn-outline-success btn-sm">
                            Tokopedia
                        </a>
                        <a href="https://lazada.co.id/shop/rexbrill" target="_blank" class="btn btn-outline-warning btn-sm">
                            Lazada
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-top">
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <h5>Belanja</h5>
                        <ul>
                            <li><a href="<?= base_url('customer/new-arrivals') ?>">Koleksi Baru</a></li>
                            <li><a href="<?= base_url('customer/products') ?>">Best Seller</a></li>
                            <li><a href="<?= base_url('customer/products') ?>">Sale</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <h5>Pria</h5>
                        <ul>
                            <li><a href="<?= base_url('customer/pria/hoodie') ?>">Hoodie</a></li>
                            <li><a href="<?= base_url('customer/pria/t-shirt') ?>">Kaos</a></li>
                            <li><a href="<?= base_url('customer/pria/celana') ?>">Celana</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <h5>Wanita</h5>
                        <ul>
                            <li><a href="<?= base_url('customer/Wanita/hoodie') ?>">Hoodie</a></li>
                            <li><a href="<?= base_url('customer/Wanita/t-shirt') ?>">Kaos</a></li>
                            <li><a href="<?= base_url('customer/Wanita/celana') ?>">Celana</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <h5>Anak</h5>
                        <ul>
                            <li><a href="<?= base_url('customer/Anak/hoodie') ?>">Hoodie</a></li>
                            <li><a href="<?= base_url('customer/Anak/t-shirt') ?>">Kaos</a></li>
                            <li><a href="<?= base_url('customer/Anak/celana') ?>">Celana</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> BY R&B ENTERPRICE GRUB, Rexbrill. Semua hak dilindungi. </p>
                <p><a href="<?= base_url('customer/profile') ?>">Kebijakan Privasi</a> | <a href="<?= base_url('customer/profile') ?>">Syarat & Ketentuan</a> | <a href="<?= base_url('customer/profile') ?>">Tentang Kami</a></p>
            </div>
        </div>
    </footer>


    <script>
// SEARCH MOBILE - 100% SAMA DENGAN DESKTOP (AJAX ke route ajaxSearch)
const searchInputMobile = document.getElementById('searchInputMobile');
const searchResultsMobile = document.getElementById('searchResultsMobile');
const productResultsMobile = document.getElementById('productResultsMobile');

let mobileDebounce;

searchInputMobile?.addEventListener('input', function() {
    clearTimeout(mobileDebounce);
    const q = this.value.trim();

    if (q.length < 2) {
        searchResultsMobile.style.display = 'none';
        return;
    }

    mobileDebounce = setTimeout(() => {
        fetch(`<?= base_url('customer/ajaxSearch') ?>?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                if (data.products && data.products.length > 0) {
                    productResultsMobile.innerHTML = data.products.map(p => `
                        <a href="${p.url}" class="d-flex align-items-center p-3 border-bottom text-decoration-none text-dark hover-bg-light">
                            <img src="<?= base_url('Uploads/products/') ?>${p.image}" width="50" height="50" class="rounded me-3 object-fit-cover">
                            <div>
                                <div class="fw-bold small">${p.name}</div>
                                <div class="text-dark small">Rp ${new Intl.NumberFormat('id-ID').format(p.price)}</div>
                            </div>
                        </a>
                    `).join('');
                } else {
                    productResultsMobile.innerHTML = `<div class="text-center py-4 text-muted small">Tidak ada produk ditemukan</div>`;
                }
                searchResultsMobile.style.display = 'block';
            })
            .catch(() => {
                productResultsMobile.innerHTML = `<div class="text-center py-4 text-danger small">Error saat mencari</div>`;
                searchResultsMobile.style.display = 'block';
            });
    }, 350);
});

// Submit search mobile (enter atau klik tombol)
document.getElementById('searchFormMobile')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const q = searchInputMobile.value.trim();
    if (q) {
        window.location.href = `<?= base_url('customer/search') ?>?q=${encodeURIComponent(q)}`;
    }
});

// Sembunyikan hasil saat klik di luar
document.addEventListener('click', function(e) {
    if (!document.getElementById('searchFormMobile').contains(e.target)) {
        searchResultsMobile.style.display = 'none';
    }
});
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 6000);
    });

    // Highlight nav aktif
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPath || currentPath.startsWith(href.split('?')[0])) {
            link.classList.add('active');
        }
    });

    // Fungsi add to cart sederhana
    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            showNotification('success', 'Produk ditambahkan ke keranjang!');
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                let count = parseInt(badge.textContent) || 0;
                badge.textContent = count + 1;
            }
        });
    });

    // Inisialisasi Product Carousel
    var productCarousel = document.querySelector('#productCarousel');
    if (productCarousel) {
        var carouselInstance = new bootstrap.Carousel(productCarousel, {
            interval: false,
            wrap: true,
            pause: false
        });
        console.log('Product Carousel initialized');
    }

    // Fix indicators kalau perlu
    document.querySelectorAll('.carousel-indicators button').forEach((btn, index) => {
        btn.addEventListener('click', () => {
            console.log(`Slide to ${index}`); // Debug
        });
    });

function showNotification(message, type = 'success') {
    document.querySelectorAll('.rex-toast').forEach(t => t.remove());

    const toast = document.createElement('div');
    toast.className = 'rex-toast position-fixed shadow-lg';
    toast.style.cssText = `
        top: 20px; right: 20px; z-index: 9999; 
        min-width: 340px; border-radius: 16px; 
        background: #ffffff; padding: 1.2rem 1.5rem;
        border-left: 6px solid ${type === 'success' ? '#10b981' : '#ef4444'};
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        transform: translateX(400px); opacity: 0;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    `;

    toast.innerHTML = `
        <div class="d-flex align-items-start gap-3">
            <i class="bi ${type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger'} fs-3 mt-1"></i>
            <div class="flex-grow-1">
                <strong style="font-size: 1.05rem;">${type === 'success' ? 'Sukses!' : 'Gagal'}</strong>
                <p class="mb-0 mt-1 text-muted" style="font-size: 0.95rem;">${message}</p>
            </div>
            <button type="button" class="btn-close opacity-50" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;

    document.body.appendChild(toast);
    setTimeout(() => { toast.style.transform = 'translateX(0)'; toast.style.opacity = '1'; }, 100);
    setTimeout(() => { toast.style.transform = 'translateX(400px)'; toast.style.opacity = '0'; setTimeout(() => toast.remove(), 500); }, 3200);
}

    // Inisialisasi tooltip jika ada
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
// Live Search
const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');
const productResults = document.getElementById('productResults');

let debounceTimer;

searchInput?.addEventListener('input', function() {
    clearTimeout(debounceTimer);
    const q = this.value.trim();

    if (q.length < 2) {
        searchResults.style.display = 'none';
        return;
    }

    debounceTimer = setTimeout(() => {
        fetch(`<?= base_url('customer/ajaxSearch') ?>?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                if (data.products.length === 0) {
                    productResults.innerHTML = `<div class="text-center py-3 text-muted">Tidak ada produk ditemukan</div>`;
                } else {
                    productResults.innerHTML = data.products.map(p => `
                        <a href="${p.url}" class="d-flex align-items-center p-3 border-bottom text-decoration-none text-dark hover-bg-light">
                            <img src="<?= base_url('Uploads/products/') ?>${p.image}" width="50" height="50" class="rounded me-3 object-fit-cover">
                            <div>
                                <div class="fw-bold small">${p.name}</div>
                                <div class="text-dark small">Rp ${new Intl.NumberFormat('id-ID').format(p.price)}</div>
                            </div>
                        </a>
                    `).join('');
                }
                searchResults.style.display = 'block';
            });
    }, 300);
});

// Submit saat Enter
document.getElementById('searchForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const q = searchInput.value.trim();
    if (q) {
        window.location.href = `<?= base_url('customer/search') ?>?q=${encodeURIComponent(q)}`;
    }
});

// Sembunyikan dropdown saat klik di luar
document.addEventListener('click', function(e) {
    if (!searchForm.contains(e.target)) {
        searchResults.style.display = 'none';
    }
});
</script>
<script>
    function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?= csrf_hash() ?>';
        }
// Update badge cart
function updateCartBadge() {
    fetch('<?= base_url("customer/cart-count") ?>')
        .then(r => r.json())
        .then(d => {
            const badge = document.querySelector('.cart-badge');
            if (badge) badge.textContent = d.count || 0;
        });
}

// Animasi fly to cart (keren banget!)
function flyToCart(imgSrc, btn) {
    if (!imgSrc) return;

    const img = new Image();
    img.src = imgSrc;
    img.style.position = 'fixed';
    img.style.width = '80px';
    img.style.height = '80px';
    img.style.objectFit = 'cover';
    img.style.borderRadius = '12px';
    img.style.zIndex = '9999';
    img.style.pointerEvents = 'none';
    img.style.boxShadow = '0 15px 35px rgba(0,0,0,0.4)';
    img.style.transition = 'all 0.9s cubic-bezier(0.18, 0.89, 0.32, 1.28)';

    const rect = btn.getBoundingClientRect();
    img.style.left = (rect.left + rect.width/2 - 40) + 'px';
    img.style.top  = (rect.top + rect.height/2 - 40) + 'px';

    document.body.appendChild(img);

    setTimeout(() => {
        const cartIcon = document.querySelector('.cart-icon .bi-bag');
        if (cartIcon) {
            const cartRect = cartIcon.getBoundingClientRect();
            img.style.left = (cartRect.left + 15) + 'px';
            img.style.top  = (cartRect.top + 15) + 'px';
            img.style.width = '40px';
            img.style.height = '40px';
            img.style.opacity = '0.6';
        }
    }, 100);

    setTimeout(() => img.remove(), 1100);
}

// Event Add to Cart
$(document).on('click', '.add-to-cart-btn', function(e) {
    e.preventDefault();
    e.stopPropagation();

    const btn = this;
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';

    const productId = btn.dataset.id;
    const productName = btn.dataset.name || 'Produk';
    const productImage = btn.dataset.image;

    $.ajax({
        url: '<?= base_url("customer/add-to-cart") ?>',
        method: 'POST',
        data: {
            product_id: productId,
            quantity: 1,
            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
        },
        success: function(res) {
            if (res.success) {
                updateCartBadge();
                flyToCart(productImage, btn);

                Swal.fire({
                    icon: 'success',
                    title: 'Sukses!',
                    text: productName + ' ditambahkan ke keranjang',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            } else {
                Swal.fire('Oops!', res.message || 'Gagal menambah produk', 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Koneksi bermasalah, coba lagi ya!', 'error');
        },
        complete: function() {
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    });
});

// Jalankan saat halaman load
document.addEventListener('DOMContentLoaded', updateCartBadge);
</script>
</body>
</html>