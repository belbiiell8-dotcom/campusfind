<?php
$pageTitle = 'Sistem Informasi Barang Hilang Kampus';
include __DIR__ . '/layouts/header.php';
include __DIR__ . '/layouts/navbar.php';
?>

<!-- Splash Segment -->
<div class="bg-primary text-white py-5 mb-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="container py-4 position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <span class="badge bg-light text-primary mb-3 px-3 py-2 fw-bold text-uppercase small">💡 Solusi Pintar Civitas Akademika</span>
                <h1 class="display-4 fw-extrabold text-white mb-3" style="font-weight: 800;">Barang Hilang atau Ditemukan? Temukan di CampusFind</h1>
                <p class="lead text-white-50 mb-4" style="line-height: 1.6;">Platform penemu barang tercecer terdepan yang terintegrasi dengan algoritma Smart Match otomatis berdasarkan Nama Barang, Kategori, serta Lokasi kejadian.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo baseUrl('?page=lost-items&action=create'); ?>" class="btn btn-warning text-dark px-4 py-3 fw-bold shadow">📢 Laporkan Barang Hilang</a>
                    <a href="<?php echo baseUrl('?page=found-items&action=create'); ?>" class="btn btn-light px-4 py-3 fw-bold border-0 text-success shadow">🔍 Serahkan Barang Temu</a>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=600" alt="Illustration" class="img-fluid rounded-4 shadow-lg" style="transform: rotate(2deg);">
            </div>
        </div>
    </div>
</div>

<!-- Metrics Summary -->
<div class="container mb-5">
    <?php displayFlashMessage(); ?>
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="p-4 bg-white rounded main-card border-0">
                <div class="text-secondary small fw-bold text-uppercase">🔴 Kasus Kehilangan</div>
                <h1 class="fw-bold mb-1 text-danger"><?php echo $totalLost; ?></h1>
                <p class="small text-muted mb-0">Barang masih aktif dicari oleh pemilik asli</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded main-card border-0">
                <div class="text-secondary small fw-bold text-uppercase">🟢 Pengamanan Temuan</div>
                <h1 class="fw-bold mb-1 text-success"><?php echo $totalFound; ?></h1>
                <p class="small text-muted mb-0">Barang aman disimpan di posko / finder kampus</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded main-card border-0">
                <div class="text-secondary small fw-bold text-uppercase">🤝 Kasus Terselesaikan (Klaim)</div>
                <h1 class="fw-bold mb-1 text-primary"><?php echo $totalClaims; ?></h1>
                <p class="small text-muted mb-0">Barang sukses diserahterimakan kembali</p>
            </div>
        </div>
    </div>
</div>

<!-- Dynamic Grid Content -->
<div class="container my-5">
    <div class="row g-5">
        <!-- Recent Lost Segment -->
        <div class="col-lg-6">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="fw-bold text-dark m-0">🚨 Laporan Kehilangan Terbaru</h4>
                <a href="<?php echo baseUrl('?page=lost-items'); ?>" class="small text-primary text-decoration-none fw-bold">Lihat Semua →</a>
            </div>
            
            <div class="d-flex flex-column gap-3">
                <?php if (empty($recentLost)): ?>
                    <div class="p-4 rounded bg-white text-center text-muted small main-card">Belum ada laporan kehilangan barang baru dideklarasikan.</div>
                <?php else: ?>
                    <?php foreach ($recentLost as $rl): ?>
                        <div class="card main-card border-0 p-3 h-100">
                            <div class="d-flex gap-3 align-items-center">
                                <?php if (!empty($rl['image_path'])): ?>
                                    <img src="<?php echo baseUrl($rl['image_path']); ?>" alt="Img" class="rounded object-fit-cover" style="width: 80px; height: 80px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-danger-subtle text-danger rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 24px;">📢</div>
                                <?php endif; ?>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="badge bg-danger-subtle text-danger small mb-1"><?php echo htmlspecialchars($rl['category_name']); ?></span>
                                        <small class="text-muted" style="font-size:0.75rem;">📅 <?php echo date('d M Y', strtotime($rl['lost_date'])); ?></small>
                                    </div>
                                    <h6 class="fw-bold text-dark text-truncate mb-1"><?php echo htmlspecialchars($rl['item_name']); ?></h6>
                                    <div class="small text-secondary text-truncate">📍 Dugaan: <strong><?php echo htmlspecialchars($rl['location_name']); ?></strong></div>
                                </div>
                                <a href="<?php echo baseUrl('?page=lost-items&action=detail&id=' . $rl['lost_item_id']); ?>" class="btn btn-primary btn-sm rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <span style="font-size: 0.8rem;">🎯</span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Found Segment -->
        <div class="col-lg-6">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="fw-bold text-dark m-0">📦 Pengumuman Penemuan Terbaru</h4>
                <a href="<?php echo baseUrl('?page=found-items'); ?>" class="small text-success text-decoration-none fw-bold">Lihat Semua →</a>
            </div>
            
            <div class="d-flex flex-column gap-3">
                <?php if (empty($recentFound)): ?>
                    <div class="p-4 rounded bg-white text-center text-muted small main-card">Belum ada pengumuman penemuan barang baru didaftarkan.</div>
                <?php else: ?>
                    <?php foreach ($recentFound as $rf): ?>
                        <div class="card main-card border-0 p-3 h-100">
                            <div class="d-flex gap-3 align-items-center">
                                <?php if (!empty($rf['image_path'])): ?>
                                    <img src="<?php echo baseUrl($rf['image_path']); ?>" alt="Img" class="rounded object-fit-cover" style="width: 80px; height: 80px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-success-subtle text-success rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 24px;">🔍</div>
                                <?php endif; ?>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="badge bg-success-subtle text-success small mb-1"><?php echo htmlspecialchars($rf['category_name']); ?></span>
                                        <small class="text-muted" style="font-size:0.75rem;">📅 <?php echo date('d M Y', strtotime($rf['found_date'])); ?></small>
                                    </div>
                                    <h6 class="fw-bold text-dark text-truncate mb-1"><?php echo htmlspecialchars($rf['item_name']); ?></h6>
                                    <div class="small text-secondary text-truncate">📍 Penemuan: <strong><?php echo htmlspecialchars($rf['location_name']); ?></strong></div>
                                </div>
                                <a href="<?php echo baseUrl('?page=found-items&action=detail&id=' . $rf['found_item_id']); ?>" class="btn btn-success btn-sm rounded-circle p-2 d-flex align-items-center justify-content-center border-0 text-white" style="width: 36px; height: 36px; background-color: #198754;">
                                    <span style="font-size: 0.8rem;">📦</span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>
