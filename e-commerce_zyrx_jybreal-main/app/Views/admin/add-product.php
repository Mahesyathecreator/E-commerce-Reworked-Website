<?= $this->extend('layout/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-3 px-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Tambah Produk Baru</h1>
            <p class="text-muted mb-0">Isi semua kolom dengan benar sesuai panduan</p>
        </div>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary w-100 w-md-auto">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Alert -->
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p class="mb-0"><?= esc($error) ?></p>
            <?php endforeach; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- FORM TAMBAH -->
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">

                    <form action="<?= base_url('admin/store-product') ?>" method="POST" id="product-form">
                        <?= csrf_field() ?>

                        <!-- HIDDEN: GAMBAR CROP (HAPUS `required`) -->
                        <input type="hidden" name="image" id="cropped-image-data" value="">

                        <!-- GAMBAR PRODUK -->
                        <div class="p-3 pb-0">
                            <div class="position-relative bg-light rounded mx-auto" style="width: 280px; height: 280px;">
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted rounded bg-white shadow-sm" id="image-placeholder">
                                    <i class="bi bi-image fs-1"></i>
                                </div>

                                <!-- Tombol Pilih & Crop -->
                                <button type="button" 
                                        class="btn btn-dark position-absolute start-50 translate-middle-x bottom-0 mb-3 shadow-sm"
                                        data-bs-toggle="modal" data-bs-target="#cropModal"
                                        style="z-index: 10; border-radius: 50px; font-size: 0.875rem; padding: 0.4rem 1.2rem;">
                                    <i class="bi bi-camera"></i> Pilih & Crop
                                </button>
                            </div>

                            <!-- Preview Crop -->
                            <div id="image-preview" class="mt-3 text-center" style="display: none;">
                                <p class="mb-1 text-muted small">Preview:</p>
                                <img id="cropped-preview" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                        </div>

                        <!-- FORM BODY -->
                        <div class="p-4 pt-3">
                            <!-- ... semua input lain (name, price, dll) ... -->
                            <!-- Nama Produk -->
                            <div class="mb-4">
                                <label for="name" class="form-label fw-bold">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg <?= session('errors.name') ? 'is-invalid' : '' ?>" 
                                       id="name" name="name" required minlength="3" maxlength="255"
                                       value="<?= old('name') ?>" placeholder="Hoodie RL Zipper Abu Misty">
                                <div class="form-text">Minimal 3 karakter</div>
                                <?php if (session('errors.name')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.name')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">Deskripsi</label>
                                <textarea class="form-control <?= session('errors.description') ? 'is-invalid' : '' ?>" 
                                          id="description" name="description" rows="3" maxlength="2000"
                                          placeholder="Resleting YKK, 2 kantong depan, daleman bulu"><?= old('description') ?></textarea>
                                <div class="form-text">Opsional, maks 2000 karakter</div>
                                <?php if (session('errors.description')): ?>
                                    <div class="invalid-feedback"><?= esc(session('errors.description')) ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Harga & Stok -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                <label for="price" class="form-label fw-bold">Harga <span class="text-danger">*</span></label>
    <div class="input-group input-group-lg">
        <span class="input-group-text">Rp</span>
        <input type="text"
               class="form-control <?= session('errors.price') ? 'is-invalid' : '' ?>"
               id="price"
               name="price"
               required
               autocomplete="off"
               placeholder="179.000"
               value="<?= old('price') ?>">
        <span class="input-group-text">,00</span>
    </div>
    <div class="form-text">Ketik angka → otomatis jadi ribuan (contoh: 179000 → 179.000)</div>
    <?php if (session('errors.price')): ?>
        <div class="invalid-feedback"><?= esc(session('errors.price')) ?></div>
    <?php endif; ?>
                                </div>
                                <div class="col-6">
                                    <label for="stock" class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control <?= session('errors.stock') ? 'is-invalid' : '' ?>" 
                                           id="stock" name="stock" required min="0"
                                           value="<?= old('stock') ?>" placeholder="35">
                                    <?php if (session('errors.stock')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.stock')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Kategori & Kondisi -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label for="category" class="form-label">Category</label>
                                    <select class="form-select <?= session('errors.category') ? 'is-invalid' : '' ?>" 
                                            id="category" name="category">
                                        <option value="">Pilih</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat['id'] ?>" 
                                                    <?= old('category') == $cat['id'] ? 'selected' : '' ?>>
                                                <?= esc($cat['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (session('errors.category')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.category')) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6">
                                    <label for="condition" class="form-label">Kondisi</label>
                                    <select class="form-select <?= session('errors.condition') ? 'is-invalid' : '' ?>" 
                                            id="condition" name="condition">
                                        <option value="like_new" <?= old('condition') == 'like_new' ? 'selected' : '' ?>>Seperti Baru</option>
                                        <option value="excellent" <?= old('condition') == 'excellent' ? 'selected' : '' ?>>Sangat Baik</option>
                                        <option value="good" <?= old('condition') == 'good' ? 'selected' : '' ?>>Baik</option>
                                        <option value="fair" <?= old('condition') == 'fair' ? 'selected' : '' ?>>Layak Pakai</option>
                                    </select>
                                    <?php if (session('errors.condition')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.condition')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Ukuran & Warna -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label for="size" class="form-label">Ukuran</label>
                                    <input type="text" class="form-control <?= session('errors.size') ? 'is-invalid' : '' ?>" 
                                           id="size" name="size" placeholder="L"
                                           value="<?= old('size') ?>">
                                    <?php if (session('errors.size')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.size')) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6">
                                    <label for="color" class="form-label">Warna</label>
                                    <input type="text" class="form-control <?= session('errors.color') ? 'is-invalid' : '' ?>" 
                                           id="color" name="color" placeholder="Abu Misty"
                                           value="<?= old('color') ?>">
                                    <?php if (session('errors.color')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.color')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Gender & SKU -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label for="gender" class="form-label">Gender<span class="text-danger">*</span></label>
                                    <select class="form-select <?= session('errors.gender') ? 'is-invalid' : '' ?>" 
                                            id="gender" name="gender" required>
                                        <option value="Pria" <?= old('gender', 'Pria') == 'Pria' ? 'selected' : '' ?>>Pria</option>
                                        <option value="Wanita" <?= old('gender') == 'Wanita' ? 'selected' : '' ?>>Wanita</option>
                                        <option value="Unisex" <?= old('gender') == 'Unisex' ? 'selected' : '' ?>>Unisex</option>
                                    </select>
                                    <?php if (session('errors.gender')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.gender')) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6">
                                    <label for="sku" class="form-label">SKU <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?= session('errors.sku') ? 'is-invalid' : '' ?>" 
                                           id="sku" name="sku" required minlength="3" maxlength="50"
                                           value="<?= old('sku') ?>" placeholder="HOOD002">
                                    <div class="form-text">Minimal 3 karakter. Harus unik.</div>
                                    <?php if (session('errors.sku')): ?>
                                        <div class="invalid-feedback"><?= esc(session('errors.sku')) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-grid d-md-flex gap-2 mt-4">
                                <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-danger order-2 order-md-1">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-success order-1 order-md-2 flex-fill flex-md-grow-0">
                                    <i class="bi bi-check-lg"></i> Simpan Produk
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

             <!-- CARD PANDUAN RESMI -->
<div class="col-lg-4 order-1 order-lg-2">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg- text-dark">
            <h6 class="mb-0 fw-bold">CATATAN RESMI: PROSEDUR PENGISIAN PRODUK</h6>
        </div>
        <div class="card-body small text-muted" style="font-size: 0.875rem; line-height: 1.6;">
            
            <!-- 1. Ketentuan Umum -->
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-2">1. Ketentuan Umum</h6>
                <p class="mb-0">
                    Admin <strong>wajib memastikan</strong> bahwa seluruh data yang diinput <strong>akurat</strong>, sesuai kondisi fisik produk, dan memenuhi standar penulisan sistem. Kesalahan input akan menyebabkan penolakan dari sistem atau ketidaksesuaian data pada laporan.
                </p>
            </div>
            <hr class="my-3">

            <!-- 2. Hal yang Wajib Dilakukan -->
            <div class="mb-3">
                <h6 class="fw-bold text-success mb-2">2. Hal yang Wajib Dilakukan (Allowed)</h6>
                <ol class="ps-3 mb-0" style="font-size: 0.82rem;">
                    <li class="mb-2">
                        <strong>Mengisi Nama Produk secara lengkap</strong><br>
                        Nama harus berisi minimal 3 karakter dan maksimal 100 karakter.<br>
                        <em>Contoh benar: Hoodie RL Zipper Abu Misty.</em>
                    </li>
                    <li class="mb-2">
                        <strong>Menuliskan Deskripsi Produk secara informatif</strong><br>
                        Boleh dikosongkan, namun jika diisi panjang maksimal 2000 karakter.<br>
                        Isian harus menggambarkan kondisi produk apa adanya.
                    </li>
                    <li class="mb-2">
                        <strong>Menginput Harga Produk sesuai format angka</strong><br>
                        Nilai harus numerik dan lebih besar dari nol.<br>
                        Batas maksimal sistem adalah <strong>dua puluh milyar</strong>.
                    </li>
                    <li class="mb-2">
                        <strong>Mengisi Stok Produk</strong><br>
                        Stok harus berupa angka bulat, tidak boleh negatif, dan tidak melebihi <strong>seratus ribu</strong>.
                    </li>
                    <li class="mb-2">
                        <strong>Mengisi SKU Produk</strong><br>
                        SKU harus unik, minimal 3 karakter, dan tidak melebihi 500 karakter.<br>
                        Gunakan format yang konsisten sesuai standar kerja.
                    </li>
                    <li class="mb-2">
                        <strong>Menentukan Gender Produk</strong><br>
                        Sistem hanya menerima <strong>Pria, Wanita, atau Unisex</strong>.<br>
                        Pilihan di luar itu akan ditolak.
                    </li>
                    <li class="mb-2">
                        <strong>Menentukan Kategori Produk</strong><br>
                        Pastikan kategori menggunakan ID kategori yang valid.
                    </li>
                    <li class="mb-2">
                        <strong>Mengunggah Foto Produk (opsional)</strong><br>
                        Jika foto diunggah, pastikan memilih file yang benar.<br>
                        Walaupun bersifat opsional, <strong>disarankan tetap mengunggah foto</strong> untuk kejelasan visual.
                    </li>
                    <li class="mb-2">
                        <strong>Memastikan data konsisten sebelum menyimpan</strong><br>
                        Name, SKU, harga, stok, kategori, dan gender wajib diperiksa sebelum menekan tombol simpan.
                    </li>
                </ol>
            </div>
            <hr class="my-3">

            <!-- 3. Hal yang Tidak Boleh Dilakukan -->
            <div class="mb-3">
                <h6 class="fw-bold text-danger mb-2">3. Hal yang Tidak Boleh Dilakukan (Not Allowed)</h6>
                <ol class="ps-3 mb-0" style="font-size: 0.82rem;">
                    <li class="mb-2"><strong>Mengosongkan nama produk</strong> — Sistem otomatis akan menolak.</li>
                    <li class="mb-2"><strong>Menggunakan karakter acak, berlebihan, atau tidak relevan pada nama produk</strong> — Nama produk harus tetap profesional dan mudah dipahami.</li>
                    <li class="mb-2"><strong>Menginput harga dengan format selain angka</strong> — Tidak dapat menggunakan koma, titik dalam format yang salah, atau simbol non numerik.<br><em>Contoh salah: “Rp 150.000”, “150rb”.</em></li>
                    <li class="mb-2"><strong>Mengisi stok dengan bilangan desimal atau teks</strong> — Sistem hanya menerima angka bulat.</li>
                    <li class="mb-2"><strong>Menggunakan SKU yang sudah dipakai oleh produk lain</strong> — Sistem akan menolak jika SKU tidak unik.</li>
                    <li class="mb-2"><strong>Mengisi gender di luar pilihan sistem</strong> — Misalnya: Pria, Unisex, Semua Usia. Hanya tiga pilihan yang diizinkan.</li>
                    <li class="mb-2"><strong>Memberikan nilai kategori yang tidak valid</strong> — Mengisi ID kategori yang tidak terdaftar atau kosong tanpa validasi.</li>
                    <li class="mb-2"><strong>Mengunggah file foto yang tidak sesuai</strong> — Meskipun foto tidak wajib, jika diunggah produk harus berupa file gambar. Hindari mengunggah file selain gambar atau ukuran file terlalu besar.</li>
                    <li class="mb-2"><strong>Menambah produk tanpa pengecekan kondisi fisik</strong> — Terutama untuk produk pakaian second, admin wajib memastikan data sesuai realita.</li>
                </ol>
            </div>
            <hr class="my-3">

            <!-- 4. Catatan Profesional untuk Produk Pakaian Second -->
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-2">4. Catatan Profesional untuk Produk Pakaian Second</h6>
                <ol class="ps-3 mb-0" style="font-size: 0.82rem;">
                    <li class="mb-2">Informasikan kondisi fisik dengan jujur, termasuk detail kecil seperti bulu halus, bercak, resleting, atau stitching.</li>
                    <li class="mb-2">Hindari penggunaan istilah hiperbolik seperti “sempurna” jika tidak sesuai kondisi.</li>
                    <li class="mb-2">SKU harus tetap konsisten walaupun produk adalah barang bekas.</li>
                    <li class="mb-2">Gunakan kategori dan ukuran yang sesuai standar fashion agar pelanggan mudah memahami.</li>
                    <li class="mb-2">Tuliskan warna dan ukuran sesuai kondisi produk, bukan berdasarkan asumsi.</li>
                </ol>
            </div>
            <hr class="my-3">

            <!-- 5. Penegasan Standar Kualitas Admin -->
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-2">5. Penegasan Standar Kualitas Admin</h6>
                <p class="mb-0">
                    Untuk memastikan alur data tetap rapi dan sistem berjalan stabil, <strong>admin wajib mengikuti seluruh pedoman di atas</strong>. Ketelitian dalam pengisian data merupakan bagian dari profesionalisme kerja dan berpengaruh langsung terhadap kualitas toko, layanan pelanggan, dan kepercayaan pengguna.<br><br>
                    <strong>Jika dalam proses penambahan produk ditemukan keraguan, admin wajib melakukan verifikasi ulang, bukan menebak atau memasukkan data sembarangan.</strong>
                </p>
            </div>

            <!-- Footer Card -->
            <div class="mt-3 pt-3 border-top text-center">
                <p class="mb-0 small text-danger fw-bold">
                    <i class="bi bi-shield-check"></i> Cek ulang sebelum simpan!
                </p>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CROP (TAMBAHKAN INI!) -->
<div class="modal fade" id="cropModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Gambar Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <input type="file" id="image-input" accept="image/jpeg,image/png" class="d-none">

                <!-- TOMBOL PILIH GAMBAR -->
                <button type="button" class="btn btn-outline-secondary mb-3" id="select-image-btn">
                    <i class="bi bi-upload"></i> Pilih Gambar
                </button>

                <!-- CONTAINER CROP -->
                <div id="cropper-container" class="mx-auto" style="max-height: 400px; display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="crop-btn" class="btn btn-success" disabled>
                    <i class="bi bi-check"></i> Gunakan Gambar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Cropper.js -->
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.js"></script>

<script>
let cropper = null;

// 1. Pilih gambar
document.getElementById('select-image-btn').addEventListener('click', () => {
    document.getElementById('image-input').click();
});

// 2. Proses file
document.getElementById('image-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
        alert('Hanya JPG/PNG!');
        e.target.value = '';
        return;
    }
    if (file.size > 2 * 1024 * 1024) {
        alert('Maks 2MB!');
        e.target.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function(ev) {
        const img = document.createElement('img');
        img.src = ev.target.result;

        const container = document.getElementById('cropper-container');
        container.innerHTML = '';
        container.appendChild(img);
        container.style.display = 'block';

        if (cropper) cropper.destroy();
        cropper = new Cropper(img, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 0.8,
            responsive: true,
            minCropBoxWidth: 100,
            minCropBoxHeight: 100
        });

        document.getElementById('crop-btn').disabled = false;
    };
    reader.readAsDataURL(file);
});

// 3. Crop & simpan
document.getElementById('crop-btn').addEventListener('click', function() {
    if (!cropper) return;

    const canvas = cropper.getCroppedCanvas({ width: 800, height: 800 });
    const base64 = canvas.toDataURL('image/jpeg', 0.9);

    // Simpan ke hidden input
    document.getElementById('cropped-image-data').value = base64;

    // Update preview
    document.getElementById('cropped-preview').src = base64;
    document.getElementById('image-preview').style.display = 'block';

    // Ganti placeholder
    const placeholder = document.getElementById('image-placeholder');
    placeholder.innerHTML = `<img src="${base64}" class="w-100 h-100 rounded shadow-sm" style="object-fit: cover;">`;

    // Tutup modal
    bootstrap.Modal.getInstance(document.getElementById('cropModal')).hide();
});

// 4. Reset modal
document.getElementById('cropModal').addEventListener('hidden.bs.modal', function() {
    if (cropper) cropper.destroy();
    cropper = null;
    document.getElementById('cropper-container').innerHTML = '';
    document.getElementById('cropper-container').style.display = 'none';
    document.getElementById('crop-btn').disabled = true;
    document.getElementById('image-input').value = '';
});

// 5. Validasi sebelum submit
document.getElementById('product-form').addEventListener('submit', function(e) {
    const imageData = document.getElementById('cropped-image-data').value;
    if (!imageData || imageData.length < 1000) {
        e.preventDefault();
        alert('Silakan pilih dan crop gambar terlebih dahulu!');
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const priceInput = document.getElementById('price');

    function formatRupiah(angka) {
        if (!angka) return '';
        let number = angka.toString().replace(/[^0-9]/g, '');
        if (!number) return '';
        return number.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Format saat mengetik
    priceInput.addEventListener('input', function () {
        let value = this.value.replace(/[^0-9]/g, '');
        this.value = formatRupiah(value);
    });

    // Sebelum submit: bersihkan titik
    const form = priceInput.closest('form');
    form.addEventListener('submit', function () {
        let clean = priceInput.value.replace(/\./g, '');
        priceInput.value = clean || '0';
    });

    // Jika ada old('price') → format otomatis saat load
    if (priceInput.value && !isNaN(priceInput.value)) {
        priceInput.value = formatRupiah(priceInput.value);
    }
});
</script>

<?= $this->endSection() ?>