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
                    <img src="<?= $imagePath ?>" 
                         class="rounded-circle mb-3" width="120" height="120" 
                         style="object-fit: cover; border: 5px solid #fff; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
                    <h5 class="mb-1"><?= esc($user['nama_lengkap'] ?? session()->get('nama_lengkap')) ?></h5>
                    <small class="text-muted"><?= esc($user['email'] ?? session()->get('email')) ?></small>
                </div>
                <div class="list-group list-group-flush">
                    <a href="<?= base_url('customer/profile') ?>" class="list-group-item list-group-item-action">
                        <i class="bi bi-person me-2"></i> Profil Saya
                    </a>
                    <a href="<?= base_url('customer/profile/addresses') ?>" class="list-group-item list-group-item-action active bg-dark text-white">
                        <i class="bi bi-house-door me-2"></i> Alamat Pengiriman
                    </a>
                    <a href="<?= base_url('customer/orders') ?>" class="list-group-item list-group-item-action">
                        <i class="bi bi-bag me-2"></i> Pesanan Saya
                    </a>
                    <a href="<?= base_url('customer/profile/wishlist') ?>" class="list-group-item list-group-item-action">
                        <i class="bi bi-heart me-2"></i> Wishlist
                    </a>
                </div>
            </div>
        </div>

        <!-- Konten Utama -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><i class="bi bi-house-door me-2"></i> Daftar Alamat Pengiriman</h4>
                
                <button class="btn btn-primary rounded-circle shadow-lg d-flex align-items-center justify-content-center" 
                        style="width: 56px; height: 56px;" 
                        data-bs-toggle="modal" data-bs-target="#addressModal" 
                        onclick="openAddAddress()">
                    <i class="bi bi-plus-lg fs-3"></i>
                </button>
            </div>

            <?php if (empty($addresses)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-house fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">Belum ada alamat tersimpan</p>
                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addressModal" onclick="openAddAddress()">
                        <i class="bi bi-plus me-2"></i>Tambah Alamat Baru
                    </button>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($addresses as $addr): ?>
                    <div class="col-12">
                        <div class="border rounded-3 p-4 position-relative hover-shadow <?= $addr['is_primary'] ? 'border-primary bg-light' : 'bg-white' ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 d-flex align-items-center gap-2">
                                        <strong><?= esc($addr['recipient_name']) ?></strong>
                                        <?= $addr['is_primary'] ? '<span class="badge bg-primary">Utama</span>' : '' ?>
                                    </h6>
                                    <p class="mb-1 text-muted small">
                                        <i class="bi bi-telephone"></i> <?= esc($addr['phone']) ?><br>
                                        <i class="bi bi-geo-alt"></i> <?= esc($addr['full_address']) ?>, <?= esc($addr['district']) ?><br>
                                        <i class="bi bi-pin-map"></i> <?= esc($addr['postal_code']) ?>
                                    </p>
                                </div>

                                <div class="dropdown">
                                    <button class="btn btn-sm btn-link text-muted" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical fs-4"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow">
                                        <li>
                                            <button class="dropdown-item text-dark" 
                                                    onclick="openEditAddress(<?= $addr['id'] ?>, <?= htmlspecialchars(json_encode($addr), ENT_QUOTES) ?>)">
                                                <i class="bi bi-pencil me-2"></i> Edit Alamat
                                            </button>
                                        </li>
                                        <?php if (!$addr['is_primary']): ?>
<li>
    <form action="<?= base_url('customer/profile/address/update-primary') ?>" method="post" class="d-inline" onsubmit="event.preventDefault(); makePrimary(this, <?= $addr['id'] ?>);">
        <?= csrf_field() ?>
        <input type="hidden" name="address_id" value="<?= $addr['id'] ?>">
        <button type="submit" class="dropdown-item text-success">
            <i class="bi bi-check-circle me-2"></i> Jadikan Utama
        </button>
    </form>
</li>
<?php endif; ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item text-danger" 
                                                    onclick="deleteAddress(<?= $addr['id'] ?>)">
                                                <i class="bi bi-trash me-2"></i> Hapus Alamat
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="mt-4">
                <small class="text-muted">
                    Alamat utama akan digunakan otomatis saat checkout.<br>
                    Kamu bisa menambah, mengedit, atau menghapus alamat kapan saja.
                </small>
            </div>
        </div>
    </div>
</div>
<!-- Modal Tambah/Edit Alamat -->
<div class="modal fade" id="addressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="modalTitle">Tambah Alamat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- FORM DENGAN CSRF TOKEN FRESH -->
            <form id="addressForm" method="post">
                <!-- Token CSRF akan di-inject via JavaScript -->
                <div id="csrfContainer"></div>
                
                <input type="hidden" name="address_id" id="address_id">
                <input type="hidden" name="province_id" value="1">
                <input type="hidden" name="city_id" value="1">

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Nama Penerima</label>
                            <input type="text" name="recipient_name" id="recipient_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">No. Telepon</label>
                            <input type="text" name="phone" id="phone" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kode Pos</label>
                            <input type="text" name="postal_code" id="postal_code" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Kecamatan</label>
                            <input type="text" name="district" id="district" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="full_address" id="full_address" rows="3" class="form-control" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-outline-dark">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.hover-shadow:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important; transition: all 0.3s; }
.btn-primary.rounded-circle { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
.btn-primary.rounded-circle:hover { transform: scale(1.1); }
</style>
<script>
// Inject CSRF token segar setiap kali modal dibuka
function injectCSRF() {
    const container = document.getElementById('csrfContainer');
    container.innerHTML = `
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
    `;
}

// Tambah Alamat
function openAddAddress() {
    document.getElementById('modalTitle').textContent = 'Tambah Alamat Baru';
    document.getElementById('addressForm').action = '<?= base_url('customer/profile/address/store') ?>';
    document.getElementById('addressForm').reset();
    document.getElementById('address_id').value = '';
    document.querySelector('[name="province_id"]').value = '1';
    document.querySelector('[name="city_id"]').value = '1';
    
    injectCSRF(); // Token fresh!
    new bootstrap.Modal(document.getElementById('addressModal')).show();
}

// Edit Alamat
function openEditAddress(id, data) {
    document.getElementById('modalTitle').textContent = 'Edit Alamat';
    document.getElementById('addressForm').action = '<?= base_url('customer/profile/address/update') ?>';
    
    document.getElementById('address_id').value = id;
    document.getElementById('recipient_name').value = data.recipient_name;
    document.getElementById('phone').value = data.phone;
    document.getElementById('postal_code').value = data.postal_code;
    document.getElementById('district').value = data.district;
    document.getElementById('full_address').value = data.full_address;
    document.querySelector('[name="province_id"]').value = data.province_id || 1;
    document.querySelector('[name="city_id"]').value = data.city_id || 1;

    injectCSRF(); // Token fresh!
    new bootstrap.Modal(document.getElementById('addressModal')).show();
}

// Jadikan Utama
function makePrimary(form, id) {
    const formData = new FormData(form);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(() => location.reload())
    .catch(() => alert('Gagal mengubah alamat utama'));
}

// Hapus Alamat
function deleteAddress(id, isPrimary) {
    if (isPrimary) {
        alert('Alamat utama tidak dapat dihapus! Silakan pilih alamat lain sebagai utama terlebih dahulu.');
        return;
    }

    if (!confirm('Yakin ingin menghapus alamat ini?')) return;

    const formData = new FormData();
    formData.append('address_id', id);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    fetch('<?= base_url('customer/profile/address/delete') ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            location.reload();
        } else {
            alert(res.message || 'Gagal menghapus alamat');
        }
    })
    .catch(() => alert('Koneksi error'));
}
</script>

<?= $this->endSection() ?>