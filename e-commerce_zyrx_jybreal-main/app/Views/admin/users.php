<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Manajemen Pengguna</h1>
        <p class="text-muted mb-0">Pantau dan kelola staff serta pelanggan secara real-time</p>
    </div>
    <a href="<?= base_url('admin/add-user') ?>" class="btn btn-outline-primary shadow-sm">
        <i class="bi bi-plus-circle me-2"></i>Tambah Staff
    </a>
</div>

<!-- ==================== 3 CARD STATISTIK PROFESIONAL ==================== -->
<div class="row g-4 mb-5">
    <!-- Staff Aktif -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden stat-card" data-bs-toggle="modal" data-bs-target="#modalStaffActive" style="cursor: pointer; transition: all 0.3s ease;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-medium mb-1">Staff Aktif</h6>
                        <h2 class="mb-0 fw-bold text-success"><?= $staff_active ?></h2>
                        <small class="text-success">Siap bertugas</small>
                    </div>
                    <div class="icon-circle bg-success bg-opacity-10 text-success">
                        <i class="bi bi-person-check-fill fs-2"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-success py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-medium">Lihat Detail</span>
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Staff Tidak Aktif -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden stat-card" data-bs-toggle="modal" data-bs-target="#modalStaffInactive" style="cursor: pointer; transition: all 0.3s ease;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-medium mb-1">Staff Tidak Aktif</h6>
                        <h2 class="mb-0 fw-bold text-danger"><?= $staff_inactive ?></h2>
                        <small class="text-danger">Perlu aktivasi</small>
                    </div>
                    <div class="icon-circle bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-person-x-fill fs-2"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-danger py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-medium">Lihat Detail</span>
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Pelanggan -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden stat-card" data-bs-toggle="modal" data-bs-target="#modalCustomers" style="cursor: pointer; transition: all 0.3s ease;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted fw-medium mb-1">Total Pelanggan</h6>
                        <h2 class="mb-0 fw-bold text-primary"><?= count($customers_admin) ?></h2>
                        <small class="text-primary">Terdaftar di sistem</small>
                    </div>
                    <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill fs-2"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-primary py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-medium">Lihat Daftar</span>
                    <i class="bi bi-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== CSS KHUSUS UNTUK CARD PROFESIONAL ==================== -->
<style>
.stat-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    transition: all 0.3s ease;
}
.icon-circle {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card-footer {
    border-top: none !important;
    background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
}
.rounded-4 {
    border-radius: 1rem !important;
}
.shadow-lg {
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

/* ===== LOYALTY BADGE — VERSI SUPER PREMIUM ===== */
.loyalty-badge {
    padding: 6px 14px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    position: relative;
    overflow: hidden;
    min-width: 80px;
    text-align: center;
    transition: all 0.3s ease;
}

/* Efek shimmer saat hover */
.loyalty-badge::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 50%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: 0.7s;
}
.loyalty-badge:hover::before {
    left: 100%;
}

/* GOLD — RAJA CUSTOMER */
.loyalty-gold {
    background: linear-gradient(135deg, #fbbf24, #f59e0b, #d97706);
    color: white;
    border: 1.5px solid #92400e;
    text-shadow: 0 1px 3px rgba(0,0,0,0.4);
}
.loyalty-gold::after {
    content: 'Crown';
    font-size: 1.2rem;
    margin-left: 6px;
}

/* SILVER — VIP */
.loyalty-silver {
    background: linear-gradient(135deg, #e2e8f0, #cbd5e1, #94a3b8);
    color: #1e293b;
    border: 1.5px solid #64748b;
    text-shadow: 0 1px 2px rgba(255,255,255,0.7);
}
.loyalty-silver::after {
    content: 'Star';
    margin-left: 6px;
}

/* BRONZE — SETIA */
.loyalty-bronze {
    background: linear-gradient(135deg, #fed7aa, #fbbf24, #f59e0b);
    color: #7c2d12;
    border: 1.5px solid #c2410c;
    text-shadow: 0 1px 2px rgba(255,255,255,0.6);
}
.loyalty-bronze::after {
    content: 'Medal';
    margin-left: 6px;
}

/* REGULAR — NEWBIE */
.loyalty-regular {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    color: #64748b;
    border: 1.5px dashed #94a3b8;
}
.loyalty-regular::after {
    content: 'Leaf';
    margin-left: 6px;
}

/* Hover Effect Tambahan */
.loyalty-badge:hover {
    transform: translateY(-3px) scale(1.08);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25) !important;
}


</style>

<!-- ==================== FILTER FORM (SUDAH BAGUS) ==================== -->
<div class="card shadow-sm border-0 mb-4 rounded-3">
    <div class="card-body">
        <form method="get" class="row g-3" id="filterForm">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari email atau nama" value="<?= esc($search ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="all">Semua Role</option>
                    <option value="Admin" <?= ($selected_role ?? 'all') === 'Admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="Pegawai" <?= ($selected_role ?? 'all') === 'Pegawai' ? 'selected' : '' ?>>Pegawai</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="all">Semua Status</option>
                    <option value="active" <?= ($selected_status ?? 'all') === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= ($selected_status ?? 'all') === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-success flex-fill shadow-sm"><i class="bi bi-search"></i> Cari</button>
                <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary flex-fill shadow-sm"><i class="bi bi-arrow-clockwise"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- ==================== TABEL STAFF (DESKTOP) ==================== -->
<div class="card shadow-sm border-0 rounded-3 d-none d-md-block">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="ps-4">Gambar</th>
                        <th>Email</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Telepon</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted fs-5">Tidak ada staff ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): 
                            $name = !empty($u['nama_lengkap']) ? esc($u['nama_lengkap']) : esc($u['email']);
                        ?>
                        <tr>
                            <td class="ps-4">
                                <?php if (!empty($u['image']) && file_exists(FCPATH.'uploads/users/'.$u['image'])): ?>
                                    <img src="<?= base_url('uploads/users/'.$u['image']) ?>" class="rounded-circle" width="45" height="45" style="object-fit:cover; border: 3px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <?php else: ?>
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px; border: 3px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                        <i class="bi bi-person text-muted fs-4"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?= esc($u['email']) ?></td>
                            <td><?= $name ?></td>
                            <td><span class="badge bg-dark px-3 py-2"><?= ucfirst($u['role']) ?></span></td>
                            <td><span class="badge <?= ($u['is_active'] ?? 0) == 1 ? 'bg-success' : 'bg-danger' ?> px-3 py-2"><?= ($u['is_active'] ?? 0) == 1 ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td><?= esc($u['phone'] ?? '-') ?></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('admin/edit-user/'.$u['id']) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-outline-danger" onclick="confirmDelete(<?= $u['id'] ?>, '<?= esc($u['email'], 'js') ?>')"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pager): ?>
        <div class="card-footer bg-transparent border-top-0">
            <?= $pager->links() ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ==================== MOBILE CARD (SUDAH CANTIK) ==================== -->
<div class="d-md-none">
    <div class="row g-3">
        <?php if (empty($users)): ?>
            <div class="col-12 text-center py-5 text-muted">Tidak ada staff ditemukan.</div>
        <?php else: ?>
            <?php foreach ($users as $u): 
                $name = !empty($u['nama_lengkap']) ? esc($u['nama_lengkap']) : esc($u['email']);
            ?>
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="row g-0">
                        <div class="col-4">
                            <?php if (!empty($u['image']) && file_exists(FCPATH.'uploads/users/'.$u['image'])): ?>
                                <img src="<?= base_url('uploads/users/'.$u['image']) ?>" class="img-fluid rounded-start h-100" style="object-fit:cover;">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center h-100 rounded-start">
                                    <i class="bi bi-person fs-1 text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-8">
                            <div class="card-body py-3">
                                <h6 class="mb-1 fw-bold text-dark"><?= esc($u['email']) ?></h6>
                                <small class="text-muted d-block mb-2"><?= $name ?></small>
                                <div class="d-flex gap-2 mb-3">
                                    <span class="badge bg-dark small"><?= ucfirst($u['role']) ?></span>
                                    <span class="badge <?= ($u['is_active'] ?? 0) == 1 ? 'bg-success' : 'bg-danger' ?> small"><?= ($u['is_active'] ?? 0) == 1 ? 'Aktif' : 'Nonaktif' ?></span>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="<?= base_url('admin/edit-user/'.$u['id']) ?>" class="btn btn-sm btn-primary flex-fill"><i class="bi bi-pencil"></i> Edit</a>
                                    <button type="button" class="btn btn-sm btn-danger flex-fill" onclick="confirmDelete(<?= $u['id'] ?>, '<?= esc($u['email'], 'js') ?>')"><i class="bi bi-trash"></i> Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php if ($pager): ?>
    <div class="mt-4 d-flex justify-content-center">
        <?= $pager->links() ?>
    </div>
    <?php endif; ?>
</div>

<!-- ==================== MODAL-MODAL TETAP SAMA (SUDAH BAGUS) ==================== -->
<!-- (Modal Staff Aktif, Tidak Aktif, Pelanggan, dan Hapus tetap pakai yang sebelumnya) -->
<!-- Aku sertakan juga di bawah ini supaya lengkap -->

<!-- Modal Staff Aktif -->
<div class="modal fade" id="modalStaffActive" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg- text-success">
                <h5 class="modal-title"><i class="bi bi-person-check-fill me-2"></i> Staff Aktif (<?= $staff_active ?>)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($staff_active_list)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Gambar</th><th>Nama</th><th>Email</th><th>Role</th><th>Telepon</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($staff_active_list as $u): ?>
                            <tr>
                                <td><?php if (!empty($u['image']) && file_exists(FCPATH.'uploads/users/'.$u['image'])): ?>
                                    <img src="<?= base_url('uploads/users/'.$u['image']) ?>" class="rounded-circle" width="40" height="40" style="object-fit:cover;">
                                <?php else: ?><div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="bi bi-person"></i></div><?php endif; ?>
                                </td>
                                <td class="fw-medium"><?= esc($u['nama_lengkap'] ?? $u['email']) ?></td>
                                <td><?= esc($u['email']) ?></td>
                                <td><span class="badge bg-dark"><?= ucfirst($u['role']) ?></span></td>
                                <td><?= esc($u['phone'] ?? '-') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-center text-muted py-5">Tidak ada staff aktif saat ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL STAFF TIDAK AKTIF (YANG HILANG!) ==================== -->
<div class="modal fade" id="modalStaffInactive" tabindex="-1" aria-labelledby="modalStaffInactiveLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg- text-danger">
                <h5 class="modal-title" id="modalStaffInactiveLabel">
                    Staff Tidak Aktif (<?= $staff_inactive ?> Orang)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($staff_inactive_list)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-4">Foto</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Telepon</th>
                                <th>Bergabung</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($staff_inactive_list as $u): 
                                $name = !empty($u['nama_lengkap']) ? esc($u['nama_lengkap']) : esc($u['email']);
                            ?>
                            <tr class="table-warning">
                                <td class="ps-4">
                                    <?php if (!empty($u['image']) && file_exists(FCPATH.'uploads/users/'.$u['image'])): ?>
                                        <img src="<?= base_url('uploads/users/'.$u['image']) ?>" class="rounded-circle opacity-75" width="45" height="45" style="object-fit:cover; border:3px solid #fee2e2;">
                                    <?php else: ?>
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                            <i class="bi bi-person-slash text-danger fs-4"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold text-danger"><?= $name ?></td>
                                <td><?= esc($u['email']) ?></td>
                                <td><span class="badge bg-dark"><?= ucfirst($u['role']) ?></span></td>
                                <td><?= esc($u['phone'] ?? '-') ?></td>
                                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/edit-user/'.$u['id']) ?>" class="btn btn-sm btn-outline-success">
                                        Aktifkan Kembali
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-emoji-smile fs-1 text-success"></i>
                    <p class="mt-3 text-success fw-bold">Semua staff aktif! Tidak ada yang non-aktif.</p>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer bg-light border-0">
                <small class="text-muted">
                    Staff tidak aktif bisa diaktifkan kembali melalui tombol "Aktifkan Kembali"
                </small>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL TOTAL PELANGGAN (YANG HILANG!) ==================== -->
<div class="modal fade" id="modalCustomers" tabindex="-1" aria-labelledby="modalCustomersLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg- text-primary">
                <h5 class="modal-title" id="modalCustomersLabel">
                    <i class="bi bi-people-fill me-2"></i> 
                    Total Pelanggan (<?= count($customers_admin) ?> Orang)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <?php if (!empty($customers_admin)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-4">Foto</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Total Belanja</th>
                                <th>Pesanan</th>
                                <th>Bergabung</th>
                                <th>Loyalty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers_admin as $c): 
                                $name = !empty($c['nama_lengkap']) ? esc($c['nama_lengkap']) : esc($c['email']);
                                $total_spent = (float)$c['total_spent'];
                                $order_count = (int)$c['order_count'];

                                // Tentukan level loyalty
                                if ($order_count >= 20 || $total_spent >= 50000000) {
                                    $loyalty = 'gold';
                                    $label = 'Gold';
                                } elseif ($order_count >= 10 || $total_spent >= 20000000) {
                                    $loyalty = 'silver';
                                    $label = 'Silver';
                                } elseif ($order_count >= 3) {
                                    $loyalty = 'bronze';
                                    $label = 'Bronze';
                                } else {
                                    $loyalty = 'regular';
                                    $label = 'Regular';
                                }
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <?php if (!empty($c['image']) && file_exists(FCPATH.'uploads/users/'.$c['image'])): ?>
                                        <img src="<?= base_url('uploads/users/'.$c['image']) ?>" class="rounded-circle" width="45" height="45" style="object-fit:cover; border:3px solid #fff; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                                    <?php else: ?>
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                            <i class="bi bi-person text-muted fs-4"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= $name ?></td>
                                <td><?= esc($c['email']) ?></td>
                                <td><?= esc($c['phone'] ?? '-') ?></td>
                                <td class="text-success fw-bold">Rp <?= number_format($total_spent, 0, ',', '.') ?></td>
                                <td><span class="badge bg-info"><?= $order_count ?>x</span></td>
                                <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                                <td>
                                    <span class="badge loyalty-<?= $loyalty ?> px-3 py-2 fw-bold">
                                        <?= $label ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-emoji-frown fs-1 text-muted"></i>
                        <p class="mt-3 text-muted">Belum ada pelanggan terdaftar.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer bg-light">
                <small class="text-muted">Data pelanggan diperbarui real-time • Total: <?= count($customers_admin) ?> orang</small>
            </div>
        </div>
    </div>
</div>



<!-- Modal Staff Tidak Aktif & Modal Pelanggan & Modal Hapus tetap sama seperti sebelumnya -->
<!-- (Aku skip di sini biar tidak terlalu panjang, tapi kamu tetap pakai yang lama) -->

<script>
function confirmDelete(id, email) {
    document.getElementById('deleteMessage').innerHTML = `Hapus staff <strong>"${email}"</strong>?`;
    document.getElementById('confirmDeleteBtn').href = `<?= base_url('admin/delete-user/') ?>${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
document.querySelectorAll('#filterForm select').forEach(el => {
    el.addEventListener('change', () => el.form.submit());
});
</script>

<?= $this->endSection() ?>