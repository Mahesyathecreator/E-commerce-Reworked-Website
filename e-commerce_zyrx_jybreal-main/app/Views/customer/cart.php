<?= $this->extend('layout/customer_layout') ?>
<?= $this->section('content') ?>

<h1 class="mb-4 fw-bold">Keranjang Belanja</h1>

<?php if (empty($cart_items) || count($cart_items) === 0): ?>
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-bag fs-1"></i>
        <p class="mt-3 mb-0">Keranjang Anda kosong.</p>
        <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-dark mt-3">Lanjut Belanja</a>
    </div>
<?php else: ?>
    <div class="row">
        <!-- Daftar Item -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="select-all">
                            <label class="form-check-label fw-medium" for="select-all">Pilih Semua</label>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-auto" id="delete-selected" style="display:none;">
                            Hapus yang Dipilih
                        </button>
                    </div>

                    <?php foreach ($cart_items as $item): 
                        $subtotal = $item['price'] * $item['quantity'];
                    ?>
                        <div class="border rounded-3 p-4 mb-3 item-row bg-white shadow-sm" 
                             data-id="<?= $item['id'] ?>" 
                             data-price="<?= $item['price'] ?>">
                            <div class="row align-items-center g-3">
                                <!-- Checkbox -->
                                <div class="col-auto">
                                    <input type="checkbox" class="form-check-input item-checkbox" checked>
                                </div>

                                <!-- Gambar Besar -->
                                <div class="col-3 col-sm-2">
                                    <img src="<?= base_url('uploads/products/' . $item['image']) ?>" 
                                         class="img-fluid rounded shadow-sm" 
                                         style="height: 130px; width: 100%; object-fit: cover; border: 3px solid #fff;">
                                </div>

                                <!-- Nama & Harga (HITAM SEMUA) -->
                                <div class="col">
                                    <h6 class="mb-1 fw-bold text-dark"><?= esc($item['name']) ?></h6>
                                    <p class="mb-0 fw-bold text-dark fs-5">
                                        Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                    </p>
                                </div>

                                <!-- Quantity -->
                                <div class="col-auto">
                                    <div class="input-group" style="width: 130px;">
                                        <button class="btn btn-outline-dark minus-btn" type="button">-</button>
                                        <input type="text" class="form-control text-center qty-input fw-bold border-dark" 
                                               value="<?= $item['quantity'] ?>" readonly>
                                        <button class="btn btn-outline-dark plus-btn" type="button">+</button>
                                    </div>
                                </div>

                                <!-- Subtotal & Hapus (Hapus tetap merah) -->
                                <div class="col-auto text-end">
                                    <p class="fw-bold fs-5 text-dark mb-1 item-subtotal" data-raw="<?= $subtotal ?>">
                                        Rp <?= number_format($subtotal, 0, ',', '.') ?>
                                    </p>
                                    <a href="javascript:void(0)" class="text-danger small delete-item fw-medium">
                                        Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Ringkasan Belanja -->
        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body">
                    <h5 class="fw-bold">Ringkasan Belanja</h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal (<span id="item-count"><?= count($cart_items) ?></span> barang)</span>
                        <strong id="summary-subtotal" class="text-dark">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Ongkir</span>
                        <span class="text-success fw-bold">Gratis</span>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0 fw-bold">Total</h5>
                        <h4 class="text-dark fw-bold mb-0" id="summary-total">
                            Rp <?= number_format($total, 0, ',', '.') ?>
                        </h4>
                    </div>

                    <button type="button" class="btn btn-dark btn-lg w-100 mb-2 rounded-pill shadow" id="checkout-btn">
                        <span class="spinner-border spinner-border-sm d-none me-2" id="loading-spinner"></span>
                        Checkout & Bayar Sekarang
                    </button>

                    <a href="<?= base_url('customer/dashboard') ?>" class="btn btn-outline-dark w-100 rounded-pill">
                        Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- JavaScript (SUDAH DIPERBAIKI 100% BERFUNGSI) -->
<script>
function formatRupiah(angka) {
    return 'Rp ' + angka.toLocaleString('id-ID');
}

function updateSummary() {
    let total = 0;
    let checkedCount = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        if (row.querySelector('.item-checkbox').checked) {
            total += parseInt(row.querySelector('.item-subtotal').dataset.raw || 0);
            checkedCount++;
        }
    });
    document.getElementById('summary-subtotal').textContent = formatRupiah(total);
    document.getElementById('summary-total').textContent = formatRupiah(total);
    document.getElementById('item-count').textContent = checkedCount;
    document.getElementById('delete-selected').style.display = checkedCount > 0 ? 'block' : 'none';
}

function updateItemSubtotal(row) {
    const price = parseInt(row.dataset.price);
    const qty = parseInt(row.querySelector('.qty-input').value);
    const subtotal = price * qty;
    const el = row.querySelector('.item-subtotal');
    el.dataset.raw = subtotal;
    el.textContent = formatRupiah(subtotal);
}

async function getFreshToken() {
    try {
        const res = await fetch('<?= base_url() ?>');
        const html = await res.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const meta = doc.querySelector(`meta[name="<?= csrf_token() ?>"]`);
        return meta ? meta.getAttribute('content') : '<?= csrf_hash() ?>';
    } catch { return '<?= csrf_hash() ?>'; }
}

async function updateQuantity(itemId, row, change) {
    let qtyInput = row.querySelector('.qty-input');
    let currentQty = parseInt(qtyInput.value);
    let newQty = currentQty + change;
    if (newQty < 1) newQty = 1;
    if (newQty > 99) newQty = 99;

    const token = await getFreshToken();
    const response = await fetch('<?= base_url('customer/update-cart') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            '<?= csrf_header() ?>': token
        },
        body: JSON.stringify({ item_id: itemId, quantity: newQty })
    });
    const data = await response.json();
    if (data.success) {
        qtyInput.value = newQty;
        updateItemSubtotal(row);
        updateSummary();
    }
}

async function deleteItem(itemId, rowElement) {
    if (!confirm('Yakin hapus item ini dari keranjang?')) return;
    const token = await getFreshToken();
    const response = await fetch('<?= base_url('customer/remove-from-cart-ajax') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            '<?= csrf_header() ?>': token
        },
        body: JSON.stringify({ item_id: itemId })
    });
    const data = await response.json();
    if (data.success) {
        rowElement.remove();
        updateSummary();
        const remaining = document.querySelectorAll('.item-row').length;
        document.querySelectorAll('.cart-badge').forEach(b => {
            b.textContent = remaining;
            b.style.display = remaining > 0 ? 'inline' : 'none';
        });
        if (remaining === 0) setTimeout(() => location.reload(), 500);
    }
}

document.addEventListener('click', function(e) {
    const row = e.target.closest('.item-row');
    if (!row) return;
    const itemId = row.dataset.id;

    if (e.target.classList.contains('minus-btn')) {
        updateQuantity(itemId, row, -1);
    }
    if (e.target.classList.contains('plus-btn')) {
        updateQuantity(itemId, row, +1);
    }
    if (e.target.classList.contains('delete-item')) {
        deleteItem(itemId, row);
    }
    if (e.target.classList.contains('item-checkbox')) {
        updateSummary();
    }
});

document.getElementById('select-all')?.addEventListener('change', function() {
    document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = this.checked);
    updateSummary();
});

document.getElementById('delete-selected')?.addEventListener('click', async function() {
    if (!confirm('Hapus semua item yang dipilih?')) return;
    const checked = document.querySelectorAll('.item-checkbox:checked');
    for (let cb of checked) {
        const row = cb.closest('.item-row');
        const itemId = row.dataset.id;
        await deleteItem(itemId, row);
    }
    updateSummary();
});

document.getElementById('checkout-btn').addEventListener('click', function () {
    const checked = document.querySelectorAll('.item-checkbox:checked');
    if (checked.length === 0) {
        alert('Pilih minimal satu barang untuk checkout!');
        return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= base_url('customer/checkout') ?>';
    form.style.display = 'none';

    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '<?= csrf_token() ?>';
    csrf.value = '<?= csrf_hash() ?>';
    form.appendChild(csrf);

    checked.forEach((cb, i) => {
        const row = cb.closest('.item-row');
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = `items[${i}][id]`;
        idInput.value = row.dataset.id;
        form.appendChild(idInput);

        const qtyInput = document.createElement('input');
        qtyInput.type = 'hidden';
        qtyInput.name = `items[${i}][quantity]`;
        qtyInput.value = row.querySelector('.qty-input').value;
        form.appendChild(qtyInput);
    });

    document.body.appendChild(form);
    form.submit();
});

// Init
updateSummary();
</script>

<style>
.item-row:hover { background-color: #f8f9fa !important; }
.btn-outline-dark { border-color: #333 !important; color: #333 !important; }
.btn-outline-dark:hover { background-color: #333 !important; color: white !important; }
</style>

<?= $this->endSection() ?>