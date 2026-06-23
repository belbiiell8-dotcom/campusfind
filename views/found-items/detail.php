<?php
$pageTitle = 'Detail Penemuan: ' . htmlspecialchars($item['item_name']);
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
require_once __DIR__ . '/../../helpers/auth_helper.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php displayFlashMessage(); ?>
            <div class="card main-card border-0 p-4">
                <a href="<?php echo baseUrl('?page=found-items'); ?>" class="btn-link text-muted small text-decoration-none">← Kembali ke Galeri</a>
                <div class="d-flex align-items-center justify-content-between mt-3 mb-2">
                    <span class="badge bg-success-subtle text-success fw-bold"><?php echo htmlspecialchars($item['category_name']); ?></span>
                    <span class="badge <?php echo ($item['status'] === 'secured') ? 'bg-success' : 'bg-secondary'; ?>">
                        <?php echo ($item['status'] === 'secured') ? 'Status: Diamankan' : 'Status: Sudah Diambil'; ?>
                    </span>
                </div>
                <h3 class="fw-bold text-dark mb-3"><?php echo htmlspecialchars($item['item_name']); ?></h3>
                
                <?php if (!empty($item['image_path'])): ?>
                    <div class="bg-light p-2 rounded mb-4 text-center">
                        <img src="<?php echo baseUrl($item['image_path']); ?>" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: contain;" alt="Foto Barang">
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <h5 class="fw-semibold text-secondary small text-uppercase">Posisi Pengamanan & Validasi Fisik</h5>
                    <p class="text-dark bg-light p-3 rounded" style="white-space: pre-line; line-height: 1.6;"><?php echo htmlspecialchars($item['description']); ?></p>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4 col-6">
                        <div class="p-3 bg-light rounded text-center">
                            <span class="small text-muted d-block uppercase mb-1">📅 Tanggal Ditemukan</span>
                            <strong class="text-dark"><?php echo date('d M Y', strtotime($item['found_date'])); ?></strong>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="p-3 bg-light rounded text-center">
                            <span class="small text-muted d-block uppercase mb-1">📍 Lokasi Penemuan</span>
                            <strong class="text-success"><?php echo htmlspecialchars($item['location_name']); ?></strong>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="p-3 bg-light rounded text-center">
                            <span class="small text-muted d-block uppercase mb-1">👤 Dilaporkan Oleh</span>
                            <strong class="text-dark"><?php echo htmlspecialchars($item['finder_name']); ?></strong>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center bg-light p-4 rounded border">
                    <div class="mb-3 mb-sm-0 text-center text-sm-start">
                        <h6 class="fw-bold mb-1 text-dark">Apakah ini barang milik Anda?</h6>
                        <p class="text-secondary small mb-0">Klik tombol di samping untuk menyatakan kepemilikan dan menyertakan bukti kepemilikan sah.</p>
                    </div>

                    <?php if (isLoggedIn()): ?>
                        <?php if ($item['user_id'] === getLoggedInUserId()): ?>
                            <button class="btn btn-secondary px-4 py-2" disabled>Laporan Anda Sendiri</button>
                        <?php elseif ($item['status'] !== 'secured'): ?>
                            <button class="btn btn-secondary px-4 py-2" disabled>Sudah Diambil Pemilik</button>
                        <?php elseif ($hasClaimed): ?>
                            <button class="btn btn-warning text-dark px-4 py-2" disabled>Klaim Sedang Diproses</button>
                        <?php else: ?>
                            <a href="<?php echo baseUrl('?page=claims&action=create&found_item_id=' . $item['found_item_id']); ?>" class="btn btn-success px-4 py-2 border-0" style="background-color: #198754;">
                                Ajukan Klaim Sekarang
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo baseUrl('?page=auth&action=login'); ?>" class="btn btn-primary px-4 py-2">
                            Masuk untuk Mengklaim
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Delete Option if they created it -->
                <?php if (isLoggedIn() && ($item['user_id'] === getLoggedInUserId() || isAdmin())): ?>
                    <hr class="text-muted my-4">
                    <div class="d-flex justify-content-end">
                        <a href="<?php echo baseUrl('?page=found-items&action=delete&id=' . $item['found_item_id']); ?>" class="btn btn-outline-danger btn-sm rounded px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan penemuan barang ini?')">🗑️ Hapus Laporan Penemuan</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
