<?= $this->extend('layout/owner_layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h5>Edit Staff: <?= esc($staff['nama_lengkap']) ?></h5>
    </div>
    <div class="card-body">
        <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= esc($staff['nama_lengkap']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="<?= esc($staff['email']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password (kosongkan jika tidak ingin ganti)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-select" required>
                    <option value="Admin" <?= $staff['role'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="Pegawai" <?= $staff['role'] === 'Pegawai' ? 'selected' : '' ?>>Pegawai</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('owner/staff') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>