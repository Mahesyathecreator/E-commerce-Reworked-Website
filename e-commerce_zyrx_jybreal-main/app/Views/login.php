<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login • REXBRILL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #000000;
            --secondary: #111111;
            --accent: #ffffff;
            --gray: #f8f9fa;
        }
        body {
            background: var(--gray);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-login {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .card-form {
            background: white;
            padding: 3rem 2.5rem;
        }
        .card-image {
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        .card-image::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.7), rgba(0,0,0,0.4));
        }
        .logo-text {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            letter-spacing: -2px;
            z-index: 2;
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }
        .logo-sub {
            font-size: 1rem;
            font-weight: 300;
            letter-spacing: 4px;
            color: rgba(255,255,255,0.8);
            z-index: 2;
        }
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1.5px solid #dee2e6;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            background: #222;
        }
        .input-group-text {
            background: transparent;
            border-right: none;
        }
        .form-control-border-left-none {
            border-left: none !important;
        }
        .password-toggle {
            cursor: pointer;
            color: #666;
        }
        .password-toggle:hover {
            color: #000;
        }
        @media (max-width: 992px) {
            .card-image { min-height: 300px; }
            .logo-text { font-size: 2.8rem; }
        }
        @media (max-width: 768px) {
            .card-form { padding: 2.5rem 2rem; }
            .card-image { min-height: 250px; }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container login-container">
    <div class="row justify-content-center w-100">
        <div class="col-lg-10 col-xl-9">
            <div class="card-login shadow-lg">
                <div class="row g-0">

                    <!-- KIRI: FORM LOGIN -->
                    <div class="col-lg-6 order-2 order-lg-1">
                        <div class="card-form">

                            <div class="text-center mb-4">
                                <h2 class="fw-bold text-dark">REXBRILL</h2>
                                <p class="text-muted small">"REXBRILL — Power in Every Thread. Rule the Streets. Own the Style. Strength. Style. Brilliance."</p>
                            </div>

                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <?= esc(session()->getFlashdata('error')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <?= esc(session()->getFlashdata('success')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <form action="<?= base_url('login') ?>" method="post" class="needs-validation" novalidate>
                                <?= csrf_field() ?>

                                <!-- Email -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input type="email" name="email" class="form-control <?= session()->getFlashdata('error') ? 'is-invalid' : '' ?>"
                                               placeholder="masukkan email" value="<?= old('email') ?>" required>
                                        <div class="invalid-feedback">
                                            Email wajib diisi dengan benar.
                                        </div>
                                    </div>
                                </div>

                                <!-- Password + Show/Hide -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" name="password" id="password" 
                                               class="form-control <?= session()->getFlashdata('error') ? 'is-invalid' : '' ?>"
                                               placeholder="masukkan password" required>
                                        <span class="input-group-text password-toggle" onclick="togglePassword()">
                                            <i class="fas fa-eye" id="toggleIcon"></i>
                                        </span>
                                        <div class="invalid-feedback">
                                            Password tidak boleh kosong.
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                        <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 text-white">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    MASUK
                                </button>

                                <div class="text-center mt-4 text-muted small">
                                    Belum punya akun?
                                    <a href="<?= base_url('register') ?>" class="fw-semibold">Daftar di sini</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- KANAN: GAMBAR + LOGO BESAR -->
                    <div class="col-lg-6 order-1 order-lg-2">
                        <div class="card-image text-center">
                            <div style="position: relative; z-index: 2;">
                                <h1 class="logo-text mb-0">REXBRILL</h1>
                                <p class="logo-sub">SIMPLE • MODERN • EXCLUSIVE</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Show/Hide Password
    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Bootstrap validation
    (() => {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
</body>
</html>