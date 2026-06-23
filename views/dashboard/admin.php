<?php
$pageTitle = 'Panel Administrator';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../helpers/auth_helper.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar Menu -->
        <div class="col-lg-3">
            <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
        </div>
        
        <!-- Main Panel -->
        <div class="col-lg-9">
            <?php displayFlashMessage(); ?>
            <div class="p-4 bg-white rounded main-card d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Pusat Kendali Administrasi</h4>
                    <p class="text-secondary small mb-0">Monitor pergerakan statistik barang hilang dan verifikasi klaim sah civitas akademika.</p>
                </div>
            </div>

            <!-- Stats Metrics -->
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card main-card border-0 p-3 bg-danger-subtle text-danger">
                        <div class="card-body py-2">
                            <h6 class="text-uppercase fw-bold small opacity-75">Barang Hilang Aktif</h6>
                            <h2 class="fw-bold mb-0"><?php echo $stats['lost_count'] ?? 0; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card main-card border-0 p-3 bg-success-subtle text-success">
                        <div class="card-body py-2">
                            <h6 class="text-uppercase fw-bold small opacity-75">Amankan / Temuan</h6>
                            <h2 class="fw-bold mb-0"><?php echo $stats['found_count'] ?? 0; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card main-card border-0 p-3 bg-warning-subtle text-warning-emphasis">
                        <div class="card-body py-2">
                            <h6 class="text-uppercase fw-bold small opacity-75">Klaim Pending</h6>
                            <h2 class="fw-bold mb-0"><?php echo $stats['claims_pending'] ?? 0; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card main-card border-0 p-3 bg-dark-subtle text-dark-emphasis">
                        <div class="card-body py-2">
                            <h6 class="text-uppercase fw-bold small opacity-75">Total Pengguna</h6>
                            <h2 class="fw-bold mb-0"><?php echo $stats['users_count'] ?? 0; ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Claims and Verification Section -->
            <div class="card main-card border-0 rounded">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="fw-bold mb-0 text-dark">Daftar Klaim Masuk & Pengajuan Bukti</h5>
                </div>
                <div class="card-body px-4 pb-4 pt-0">
                    <?php if (empty($claims)): ?>
                        <div class="text-center py-4 bg-light rounded text-muted small">Belum ada pengajuan klaim penemuan barang dari pengguna saat ini.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-secondary small">
                                        <th>Nama Pengklaim</th>
                                        <th>Barang Temuan</th>
                                        <th>Tanggal Penemuan</th>
                                        <th>Alasan Kepemilikan (Bukti)</th>
                                        <th>Status Klaim</th>
                                        <th class="text-end">Aksi Verifikasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($claims as $claim): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($claim['claimant_name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($claim['item_name']); ?></td>
                                            <td><small><?php echo date('d M Y', strtotime($claim['found_date'])); ?></small></td>
                                            <td>
                                                <p class="mb-0 text-secondary" style="font-size: 0.85rem; max-width: 200px;"><?php echo htmlspecialchars($claim['claim_reason']); ?></p>
                                            </td>
                                            <td>
                                                <?php if ($claim['status'] === 'pending'): ?>
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                <?php elseif ($claim['status'] === 'approved'): ?>
                                                    <span class="badge bg-success">Disetujui</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Ditolak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <?php if ($claim['status'] === 'pending'): ?>
                                                    <div class="d-flex justify-content-end gap-1">
                                                        <!-- Approve Form -->
                                                        <form action="<?php echo baseUrl('?page=admin-dashboard&action=verify'); ?>" method="POST">
                                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                            <input type="hidden" name="claim_id" value="<?php echo $claim['claim_id']; ?>">
                                                            <input type="hidden" name="status_action" value="approved">
                                                            <button type="submit" class="btn btn-success btn-sm px-2">Setuju</button>
                                                        </form>
                                                        
                                                        <!-- Reject Form -->
                                                        <form action="<?php echo baseUrl('?page=admin-dashboard&action=verify'); ?>" method="POST">
                                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                            <input type="hidden" name="claim_id" value="<?php echo $claim['claim_id']; ?>">
                                                            <input type="hidden" name="status_action" value="rejected">
                                                            <button type="submit" class="btn btn-danger btn-sm px-2">Tolak</button>
                                                        </form>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted small">Selesai Diverifikasi</span>
                                                <?php endif; ?>
                                            </td>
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
