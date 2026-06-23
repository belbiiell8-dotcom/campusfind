<?php
$pageTitle = 'Detail Laporan: ' . htmlspecialchars($item['item_name']);
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
require_once __DIR__ . '/../../helpers/auth_helper.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Main Item Details Column -->
        <div class="col-lg-7 mb-4">
            <?php displayFlashMessage(); ?>
            <div class="card main-card border-0 p-4 mb-4">
                <a href="<?php echo baseUrl('?page=lost-items'); ?>" class="btn-link text-muted small text-decoration-none">← Kembali ke Galeri</a>
                <div class="d-flex align-items-center justify-content-between mt-3 mb-2">
                    <span class="badge bg-danger-subtle text-danger fw-bold"><?php echo htmlspecialchars($item['category_name']); ?></span>
                    <span class="text-xs text-muted">Dilaporkan oleh <strong><?php echo htmlspecialchars($item['reporter_name']); ?></strong></span>
                </div>
                <h3 class="fw-bold text-dark mb-3"><?php echo htmlspecialchars($item['item_name']); ?></h3>
                
                <?php if (!empty($item['image_path'])): ?>
                    <div class="bg-light p-2 rounded mb-4 text-center">
                        <img src="<?php echo baseUrl($item['image_path']); ?>" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: contain;" alt="Foto Barang">
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <h5 class="fw-semibold text-secondary small text-uppercase">Ciri-Ciri & Deskripsi Kejadian</h5>
                    <p class="text-dark bg-light p-3 rounded" style="white-space: pre-line; line-height: 1.6;"><?php echo htmlspecialchars($item['description']); ?></p>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded text-center">
                            <span class="small text-muted d-block uppercase mb-1">📅 Tanggal Kehilangan</span>
                            <strong class="text-dark"><?php echo date('d M Y', strtotime($item['lost_date'])); ?></strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded text-center">
                            <span class="small text-muted d-block uppercase mb-1">📍 Dugaan Lokasi</span>
                            <strong class="text-danger"><?php echo htmlspecialchars($item['location_name']); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Delete Option if they created it -->
                <?php if (isLoggedIn() && ($item['user_id'] === getLoggedInUserId() || isAdmin())): ?>
                    <hr class="text-muted my-4">
                    <div class="d-flex justify-content-end">
                        <a href="<?php echo baseUrl('?page=lost-items&action=delete&id=' . $item['lost_item_id']); ?>" class="btn btn-outline-danger btn-sm rounded px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan kehilangan barang ini?')">🗑️ Hapus Laporan Saya</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Smart Match Core Recommendations Column -->
        <div class="col-lg-5">
            <div class="card main-card border-0 p-4" style="background-color: #ffffff;">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark d-flex align-items-center">
                            💡 Smart Match Engine
                            <span class="badge bg-primary ms-2" style="font-size: 0.7rem;">Rekomendasi</span>
                        </h5>
                        <p class="text-secondary small m-0">Menemukan barang serupa di database penemuan</p>
                    </div>
                    <a href="<?php echo baseUrl('?page=match&action=recalculate&lost_item_id=' . $item['lost_item_id']); ?>" class="btn btn-light btn-sm rounded px-3 shadow-none border" title="Sinkron ulang data">🔄 Segarkan</a>
                </div>

                <?php if (empty($recommendations)): ?>
                    <div class="text-center py-5 text-muted bg-light rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" class="bi bi-shield-alert mb-2" viewBox="0 0 16 16">
                          <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.155.718 7.075 2.24 8.769A9.765 9.765 0 0 0 8 13.58a9.765 9.765 0 0 0 3.588-1.975c1.522-1.694 2.794-4.614 2.24-8.77a.48.48 0 0 0-.328-.39 61.44 61.44 0 0 0-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.66a11.775 11.775 0 0 1-4.017 2.453l-.377.106a.5.5 0 0 1-.354 0l-.377-.106a11.775 11.775 0 0 1-4.017-2.453C2.187 9.517.804 6.2.14 1.724a1.54 1.54 0 0 1 1.044-1.262 4.1 4.1 0 0 1 2.888-.87z"/>
                        </svg>
                        <p class="small mb-1 fw-bold">Belum ada barang cocok</p>
                        <p class="small mb-0">Algoritma belum mendeteksi barang temuan yang mirip. Kami akan menotifikasi jika ditemukan barang sejenis.</p>
                    </div>
                <?php else: ?>
                    <p class="small text-secondary mb-3">Berikut adalah barang yang ditemukan dengan tingkat kecocokan tertinggi:</p>
                    
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($recommendations as $rec): ?>
                            <?php 
                            $score = (float)$rec['match_score'];
                            $badgeClass = 'bg-secondary';
                            if ($score >= 80.0) {
                                $badgeClass = 'bg-success';
                            } elseif ($score >= 50.0) {
                                $badgeClass = 'bg-warning text-dark';
                            } else {
                                $badgeClass = 'bg-primary';
                            }
                            ?>
                            <div class="p-3 bg-light border rounded position-relative">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge <?php echo $badgeClass; ?> similarity-badge fw-bold">🔥 <?php echo $score; ?>% Cocok</span>
                                    <span class="small text-muted" style="font-size:0.7rem;"><?php echo date('d M Y', strtotime($rec['found_date'])); ?></span>
                                </div>
                                <h6 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($rec['item_name']); ?></h6>
                                <p class="text-xs text-secondary mb-2 text-truncate" style="font-size:0.8rem;"><?php echo htmlspecialchars($rec['description']); ?></p>
                                
                                <div class="row align-items-center g-2 mt-2">
                                    <div class="col-6">
                                        <small class="text-muted d-block" style="font-size: 0.72em;">📍 Tempat ditemukan:</small>
                                        <strong class="text-secondary small"><?php echo htmlspecialchars($rec['location_name']); ?></strong>
                                    </div>
                                    <div class="col-6 text-end">
                                        <a href="<?php echo baseUrl('?page=found-items&action=detail&id=' . $rec['found_item_id']); ?>" class="btn btn-primary btn-sm px-3 rounded text-xs" style="font-size:0.75rem;">
                                            Hubungi Penemu / Klaim
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
