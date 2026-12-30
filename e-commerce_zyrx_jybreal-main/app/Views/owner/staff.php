<?= $this->extend('layout/owner_layout') ?>

<?= $this->section('title') ?>Kelola Staff<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Kelola Staff (Admin & Pegawai)<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .staff-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    .staff-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    .avatar-md {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .status-active { background: #d1edff; color: #0d6efd; }
    .status-inactive { background: #f8d7da; color: #721c24; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- HEADER + TOMBOL TAMBAH -->
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="mb-2 fw-bold">Kelola Staff</h2>
        <p class="text-muted mb-0">
            Total: <strong class="text-primary"><?= count($staff ?? []) ?></strong> orang  
            <?php 
            $aktif = 0;
            $nonaktif = 0;
            if (!empty($staff)) {
                foreach ($staff as $s) {
                    if (isset($s['is_active']) && $s['is_active'] == 1) $aktif++;
                    else $nonaktif++;
                }
            }
            ?>
            | Aktif: <strong class="text-success"><?= $aktif ?></strong>
            | Nonaktif: <strong class="text-danger"><?= $nonaktif ?></strong>
        </p>
    </div>
    <a href="<?= base_url('owner/staff/add') ?>" class="btn btn-primary btn-lg">
        <i class="bi bi-person-plus"></i> Tambah Staff Baru
    </a>
</div>

<!-- DAFTAR STAFF -->
<div class="row g-4">
    <?php if (!empty($staff)): ?>
        <?php foreach ($staff as $s): ?>
        <div class="col-md-6 col-lg-4">
            <div class="staff-card h-100">
                <div class="d-flex align-items-center mb-3">
                    <img src="<?= $s['image'] ? base_url('uploads/users/'.$s['image']) : 'https://ui-avatars.com/api/?name='.urlencode($s['nama_lengkap']).'&background=1d4ed8&color=fff&size=128' ?>" 
                         class="rounded-circle avatar-md me-3" alt="<?= esc($s['nama_lengkap']) ?>">
                    
                    <div class="flex-grow-1">
                        <h5 class="mb-1 fw-bold"><?= esc($s['nama_lengkap']) ?></h5>
                        <span class="badge bg-info text-dark"><?= ucfirst($s['role'] ?? 'Unknown') ?></span>
                    </div>

                    <div>
                        <?php $is_active = isset($s['is_active']) ? $s['is_active'] : 0; ?>
                       <span class="badge <?= $is_active ? 'status-active' : 'status-inactive' ?> fw-bold">
                       <?= $is_active ? 'Aktif' : 'Nonaktif' ?>
                       </span>
                    </div>
                </div>

                <hr class="my-3">

                <div class="small text-muted mb-3">
                    <div><i class="bi bi-envelope"></i> <?= esc($s['email'] ?? '—') ?></div>
                    <div><i class="bi bi-telephone"></i> <?= esc($s['no_hp'] ?? '—') ?></div>
                    <div><i class="bi bi-calendar"></i> Bergabung: <?= isset($s['created_at']) ? date('d M Y', strtotime($s['created_at'])) : '—' ?></div>
                </div>

                <div class="d-flex gap-2">
                    <a href="<?= base_url('owner/staff/edit/'.$s['id']) ?>" 
                       class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
          <a href="<?= base_url('owner/staff/toggle/'.$s['id']) ?>" 
   class="btn btn-sm flex-fill <?= $is_active ? 'btn-outline-danger' : 'btn-outline-success' ?>">
    <i class="bi <?= $is_active ? 'bi-pause-circle' : 'bi-check-circle' ?>"></i>
    <?= $is_active ? 'Nonaktifkan' : 'Aktifkan' ?>
</a>
                    <?php if ($s['id'] != session()->get('user_id')): ?>
                    <button class="btn btn-sm btn-outline-danger flex-fill" 
                            onclick="confirmDelete(<?= $s['id'] ?>)">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="bi bi-person-x fs-1 text-muted d-block mb-4"></i>
                <h3 class="text-muted">Belum ada staff</h3>
                <p>Owner bisa tambah Admin atau Pegawai dari sini.</p>
                <a href="<?= base_url('owner/staff/add') ?>" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Tambah Staff Pertama
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function confirmDelete(id) {
    if (confirm('Yakin ingin menghapus staff ini? Aksi ini tidak bisa dibatalkan!')) {
        window.location.href = '<?= base_url('owner/staff/delete/') ?>' + id;
    }
}
</script>
<?= $this->endSection() ?>