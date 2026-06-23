<?php
$pageTitle = 'Laporkan Penemuan Barang Baru';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
require_once __DIR__ . '/../../config/session.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <?php displayFlashMessage(); ?>
            <div class="card main-card border-0 p-4">
                <div class="card-body">
                    <div class="mb-4">
                        <a href="<?php echo baseUrl('?page=found-items'); ?>" class="btn btn-link text-decoration-none text-muted p-0 small">← Kembali ke Galeri</a>
                        <h3 class="fw-bold text-dark mt-2">Daftarkan Penemuan Barang (Ceceran)</h3>
                        <p class="text-secondary small mb-0">Lengkapi formulir di bawah ini dengan petunjuk sedetail mungkin. Hal ini membantu mencocokkan secara otomatis koordinat barang hilang milik civitas akademika.</p>
                    </div>
                    <form action="<?php echo baseUrl('?page=found-items&action=create'); ?>" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="item_name" class="form-label small fw-bold text-secondary">Nama / Model Barang Temuan</label>
                            <input type="text" class="form-control" id="item_name" name="item_name" placeholder="Contoh: Kunci Motor Honda Vario One Heart" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="category_id" class="form-label small fw-bold text-secondary">Kategori Barang</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="" disabled selected>Pilih Kategori...</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="location_id" class="form-label small fw-bold text-secondary">Lokasi Penemuan</label>
                                <select class="form-select" id="location_id" name="location_id" required>
                                    <option value="" disabled selected>Pilih Lokasi Kejadian...</option>
                                    <?php foreach ($locations as $loc): ?>
                                        <option value="<?php echo $loc['location_id']; ?>"><?php echo htmlspecialchars($loc['location_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="found_date" class="form-label small fw-bold text-secondary">Tanggal Ditemukan</label>
                            <input type="date" class="form-control" id="found_date" name="found_date" max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="description" class="form-label small fw-bold text-secondary">Penjelasan Rinci Penemuan (Deskripsi & Pos Amankan)</label>
                            <textarea class="form-control" id="description" name="description" rows="5" placeholder="Tuliskan di mana barang diamankan sekarang (Gedung Penjagaan, loket perpus, dll) serta petunjuk fisik untuk mencocokkan..." required></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label for="image" class="form-label small fw-bold text-secondary">Unggah Contoh Foto Barang Temuan (Sangat Direkomendasikan)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/jpeg, image/png, image/jpg, image/webp">
                            <div class="form-text small text-muted">Format yang didukung: JPG, PNG, WEBP. Maksimal ukuran file 5MB.</div>
                        </div>
                        
                        <button type="submit" class="btn btn-success px-4 py-2.5 font-bold w-100 border-0" style="background-color: #198754;">🔍 Temukan & Daftarkan Barang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
