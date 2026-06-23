<?php
$pageTitle = 'Dashboard Saya';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/auth_helper.php';

// Safe queries to fetch reported items by logged in user
$db = Database::getConnection();
$userId = getLoggedInUserId();

// 1. My Lost Items
$lostStmt = $db->prepare("SELECT l.*, c.category_name, loc.location_name FROM lost_items l JOIN categories c ON l.category_id = c.category_id JOIN locations loc ON l.location_id = loc.location_id WHERE l.user_id = :uid ORDER BY l.created_at DESC");
$lostStmt->execute([':uid' => $userId]);
$myLost = $lostStmt->fetchAll();

// 2. My Found Items
$foundStmt = $db->prepare("SELECT f.*, c.category_name, loc.location_name FROM found_items f JOIN categories c ON f.category_id = c.category_id JOIN locations loc ON f.location_id = loc.location_id WHERE f.user_id = :uid ORDER BY f.created_at DESC");
$foundStmt->execute([':uid' => $userId]);
$myFound = $foundStmt->fetchAll();

// 3. My Claims Status
$claimsStmt = $db->prepare("SELECT c.*, f.item_name, f.found_date FROM claims c JOIN found_items f ON c.found_item_id = f.found_item_id WHERE c.user_id = :uid ORDER BY c.created_at DESC");
$claimsStmt->execute([':uid' => $userId]);
$myClaims = $claimsStmt->fetchAll();
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar Navigation Shortcut Panel -->
        <div class="col-lg-3">
            <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
        </div>
        
        <!-- Main Dashboard Modules -->
        <div class="col-lg-9">
            <?php displayFlashMessage(); ?>
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="p-4 bg-white rounded main-card d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="fw-bold mb-1">Selamat datang kembali, <?php echo htmlspecialchars(getLoggedInUserName()); ?>!</h4>
                            <p class="text-secondary small mb-0">Halaman panel mandiri Anda untuk memantau status pencarian barang milik Anda.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bento Stats Grid -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card main-card border-0 p-3 bg-danger-subtle text-danger">
                        <div class="card-body">
                            <h6 class="text-uppercase fw-bold small opacity-75">Kehilangan Dilaporkan</h6>
                            <h2 class="fw-bold mb-1"><?php echo count($myLost); ?></h2>
                            <p class="small mb-0">Laporan barang hilang Anda</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card main-card border-0 p-3 bg-success-subtle text-success">
                        <div class="card-body">
                            <h6 class="text-uppercase fw-bold small opacity-75">Temuan Dilaporkan</h6>
                            <h2 class="fw-bold mb-1"><?php echo count($myFound); ?></h2>
                            <p class="small mb-0">Laporan penemuan Anda</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card main-card border-0 p-3 bg-primary-subtle text-primary">
                        <div class="card-body">
                            <h6 class="text-uppercase fw-bold small opacity-75">Klaim Kepemilikan</h6>
                            <h2 class="fw-bold mb-1"><?php echo count($myClaims); ?></h2>
                            <p class="small mb-0">Pengajuan bukti hak milik</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Tables -->
            <div class="card main-card mb-5 border-0 rounded">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0 text-dark">Barang Hilang Milik Saya</h5>
                    <a href="<?php echo baseUrl('?page=lost-items&action=create'); ?>" class="btn btn-primary btn-sm px-3 shadow-none">📢 Lapor Baru</a>
                </div>
                <div class="card-body px-4 pb-4 pt-0">
                    <?php if (empty($myLost)): ?>
                        <div class="text-center py-4 bg-light rounded text-muted small">Anda belum mendaftarkan laporan barang hilang saat ini.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-secondary small">
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Wilayah Hilang</th>
                                        <th>Tanggal Hilang</th>
                                        <th>Status Laporan</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($myLost as $item): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($item['item_name']); ?></strong></td>
                                            <td><span class="badge bg-secondary-subtle text-secondary"><?php echo htmlspecialchars($item['category_name']); ?></span></td>
                                            <td><?php echo htmlspecialchars($item['location_name']); ?></td>
                                            <td><small><?php echo date('d M Y', strtotime($item['lost_date'])); ?></small></td>
                                            <td>
                                                <?php if ($item['status'] === 'lost'): ?>
                                                    <span class="badge bg-danger">Mencari / Hilang</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Selesai / Ditemukan</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="<?php echo baseUrl('?page=lost-items&action=detail&id=' . $item['lost_item_id']); ?>" class="btn btn-outline-primary btn-sm rounded px-3">
                                                    🎯 Cocokkan / Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Claims History -->
            <div class="card main-card border-0 rounded">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="fw-bold mb-0 text-dark">Status Klaim Saya</h5>
                </div>
                <div class="card-body px-4 pb-4 pt-0">
                    <?php if (empty($myClaims)): ?>
                        <div class="text-center py-4 bg-light rounded text-muted small">Anda tidak memiliki klaim kepemilikan barang aktif saat ini.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-secondary small">
                                        <th>Barang Temuan Terkait</th>
                                        <th>Tanggal Penemuan</th>
                                        <th>Alasan / Pengajuan</th>
                                        <th>Status Klaim</th>
                                        <th>Tanggal Pengajuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($myClaims as $claim): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($claim['item_name']); ?></strong></td>
                                            <td><small><?php echo date('d M Y', strtotime($claim['found_date'])); ?></small></td>
                                            <td><p class="mb-0 small text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($claim['claim_reason']); ?></p></td>
                                            <td>
                                                <?php if ($claim['status'] === 'pending'): ?>
                                                    <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                                <?php elseif ($claim['status'] === 'approved'): ?>
                                                    <span class="badge bg-success">Disetujui / Selesai</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Klaim Ditolak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><small><?php echo date('d M Y', strtotime($claim['created_at'])); ?></small></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
