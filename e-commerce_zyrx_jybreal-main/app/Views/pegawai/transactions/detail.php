<!-- pegawai/transactions/detail.php -->
<?= $this->extend('layout/pegawai_layout') ?>
<?= $this->section('page_title') ?>Detail Pesanan #<?= esc($order['order_id']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <h5>Pesanan #<?= esc($order['order_id']) ?></h5>
                <span class="badge bg-success fs-6">LUNAS</span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 fw-bold">Tanggal</div>
                    <div class="col-sm-8"><?= date('d F Y H:i', strtotime($order['created_at'])) ?></div>
                </div>
              <div class="row mb-3">
    <div class="col-sm-4 fw-bold">Email</div>
    <div class="col-sm-8">
        <strong><?= esc($customer['email'] ?? 'email@tidakada.com') ?></strong><br>
        <?= esc($customer['phone'] ?? $customer['no_hp'] ?? '-') ?>
    </div>
</div>
        <!-- TAMBAHKAN CARD ALAMAT INI -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    Alamat Pengiriman
                </h5>
                <?php if (!empty($address)): ?>
                    <button onclick="copyAddress()" class="btn btn-sm btn-outline-secondary">
                        Copy Alamat
                    </button>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!empty($address)): ?>
                    <div class="mb-3">
                        <strong class="d-block"><?= esc($address['recipient_name'] ?? $customer['nama_lengkap']) ?></strong>
                        <?= esc($address['phone'] ?? $customer['phone'] ?? $customer['no_hp'] ?? '-') ?>
                    </div>
                    <div class="lh-lg">
                        <?= esc($address['address'] ?? $address['alamat'] ?? '') ?><br>
                        <?php if (!empty($address['district'])): ?>
                            <?= esc($address['district']) ?>, 
                        <?php endif; ?>
                        <?= esc($address['city'] ?? $address['kota'] ?? '') ?>, 
                        <?= esc($address['province'] ?? $address['provinsi'] ?? '') ?><br>
                        <?= esc($address['postal_code'] ?? $address['kode_pos'] ?? '') ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Alamat pengiriman belum tersedia</p>
                <?php endif; ?>
            </div>
        </div>
        <!-- AKHIR CARD ALAMAT -->
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Item Pesanan</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td><?= esc($item['name']) ?></td>
                        <td class="text-end"><?= $item['quantity'] ?> × Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                        <td class="text-end fw-bold">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="table">
                        <td colspan="2" class="text-end fw-bold">Total</td>
                        <td class="text-end fw-bold">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5>Status Pengiriman</h5>
            </div>
            <div class="card-body text-center">
                <?php
                $current = $order['delivery_status'] ?? 'processing';
                $options = [
                    'processing' => ['text' => 'Sedang Diproses', 'color' => 'dark'],
                    'shipped'    => ['text' => 'Sudah Dikirim', 'color' => 'dark'],
                    'delivered'  => ['text' => 'Sampai Tujuan', 'color' => 'dark'],
                ];
                ?>
                <div class="mb-4">
                    <h4>
                        <span class="badge bg-<?= $options[$current]['color'] ?> fs-5">
                            <?= $options[$current]['text'] ?>
                        </span>
                    </h4>
                </div>

                <?php if ($current !== 'delivered'): ?>
                <div class="d-grid gap-2">
                    <?php if ($current === 'processing'): ?>
                        <button class="btn btn-dark" onclick="updateStatus('shipped')">
                            <i class="bi bi-truck"></i> Tandai Sudah Dikirim
                        </button>
                    <?php endif; ?>
                    <?php if ($current === 'shipped'): ?>
                        <button class="btn btn-outline-success" onclick="updateStatus('delivered')">
                            <i class="bi bi-check-circle"></i> Tandai Sampai Tujuan
                        </button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(status) {
    if (!confirm('Yakin ubah status pengiriman menjadi ' + 
        (status === 'shipped' ? 'Sudah Dikirim' : 'Sampai Tujuan') + '?')) {
        return;
    }

    // Ambil CSRF token terbaru dari hidden input yang selalu ada di halaman
    const csrfName = '<?= csrf_token() ?>';
    const csrfHash = document.querySelector('[name="' + csrfName + '"]')?.value || '<?= csrf_hash() ?>';

    const formData = new FormData();
    formData.append('status', status);
    formData.append(csrfName, csrfHash);

    fetch('<?= base_url('pegawai/transactions/update-delivery/' . $order['order_id']) ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Status berhasil diubah!');
            location.reload();
        } else {
            alert(data.message || 'Gagal update status');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Gagal! Coba refresh halaman.');
    });
}
</script>
<script>
function copyAddress() {
    const text = `<?= esc($address['recipient_name'] ?? $customer['nama_lengkap']) ?>

<?= esc($address['phone'] ?? $customer['phone'] ?? $customer['no_hp'] ?? '-') ?>

<?= esc($address['address'] ?? $address['alamat'] ?? '') ?>
<?= !empty($address['district']) ? esc($address['district']) . ', ' : '' ?><?= esc($address['city'] ?? $address['kota'] ?? '') ?>, <?= esc($address['province'] ?? $address['provinsi'] ?? '') ?>
<?= esc($address['postal_code'] ?? $address['kode_pos'] ?? '') ?>`;

    navigator.clipboard.writeText(text.trim()).then(() => {
        alert('Alamat berhasil disalin ke clipboard!');
    }).catch(() => {
        alert('Gagal copy, silakan copy manual');
    });
}
</script>

<?= $this->endSection() ?>