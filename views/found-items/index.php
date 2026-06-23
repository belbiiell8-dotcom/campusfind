<?php
$pageTitle = 'Galeri Laporan Penemuan Barang';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
?>

<div class="container my-5">
    <!-- Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-6 mb-3 mb-md-0">
            <h3 class="fw-bold text-dark m-0">Laporan Penemuan Barang</h3>
            <p class="text-secondary small m-0">Daftar barang tercecer di lingkungan kampus yang telah diamankan di pos penjagaan atau finder terkait.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="<?php echo baseUrl('?page=found-items&action=create'); ?>" class="btn btn-emerald btn-primary px-4 py-2 border-0" style="background-color: #198754;">
                🔍 Serahkan Penemuan Barang
            </a>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card main-card mb-4 border-0 p-3">
        <form action="<?php echo baseUrl(); ?>" method="GET">
            <input type="hidden" name="page" value="found-items">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Cari nama barang..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="category_id">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['category_id']; ?>" <?php echo (isset($_GET['category_id']) && (int)$_GET['category_id'] === (int)$cat['category_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="location_id">
                        <option value="">Semua Lokasi</option>
                        <?php foreach ($locations as $loc): ?>
                            <option value="<?php echo $loc['location_id']; ?>" <?php echo (isset($_GET['location_id']) && (int)$_GET['location_id'] === (int)$loc['location_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($loc['location_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-success w-100 font-semibold text-center text-success border-success hover:bg-success">Terapkan Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Display items -->
    <?php displayFlashMessage(); ?>
    <div class="row g-4">
        <?php if (empty($items)): ?>
            <div class="col-12 text-center py-5">
                <img src="https://images.unsplash.com/photo-1594322436404-5a0526db4d13?auto=format&fit=crop&q=80&w=400" alt="Belum ada barang" class="img-fluid rounded mb-3" style="max-width: 200px;">
                <h5 class="fw-bold text-secondary">Tidak ada penemuan barang terdaftar</h5>
                <p class="text-xs text-muted">Belum ada barang temuan baru yang diumumkan hari ini.</p>
            </div>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <div class="col-md-4">
                    <div class="card main-card border-0 h-100 overflow-hidden d-flex flex-column">
                        <?php if (!empty($item['image_path'])): ?>
                            <img src="<?php echo baseUrl($item['image_path']); ?>" class="card-img-top object-fit-cover" alt="Gambar Barang" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-secondary" style="height: 200px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 16 16">
                                  <path d="M15 12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h1.172a3 3 0 0 0 2.12-.879l.83-.828A1 1 0 0 1 6.827 3h2.344a1 1 0 0 1 .707.293l.828.828A3 3 0 0 0 12.828 5H14a1 1 0 0 1 1 1v6zM2 4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-1.172a2 2 0 0 1-1.414-.586l-.828-.828A2 2 0 0 0 9.172 2H6.828a2 2 0 0 0-1.414.586l-.828.828A2 2 0 0 1 3.172 4H2z"/>
                                  <path d="M8 11a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm0 1a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM3 6.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0z"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            <span class="badge bg-success-subtle text-success mb-2 align-self-start fw-bold"><?php echo htmlspecialchars($item['category_name']); ?></span>
                            <h5 class="fw-bold mb-2 text-dark text-truncate"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                            <p class="text-secondary small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($item['description']); ?>
                            </p>
                            <hr class="text-muted my-3">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="small">
                                    <div class="text-dark">📍 <strong><?php echo htmlspecialchars($item['location_name']); ?></strong></div>
                                    <div class="text-muted" style="font-size: 0.75rem;">📅 Ditemukan: <?php echo date('d M Y', strtotime($item['found_date'])); ?></div>
                                </div>
                                <span class="badge <?php echo ($item['status'] === 'secured') ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo ($item['status'] === 'secured') ? 'Diamankan' : 'Sudah Diambil'; ?>
                                </span>
                            </div>
                            <a href="<?php echo baseUrl('?page=found-items&action=detail&id=' . $item['found_item_id']); ?>" class="btn btn-success w-100 rounded border-0" style="background-color: #198754;">
                                Detail & Ajukan Klaim
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
