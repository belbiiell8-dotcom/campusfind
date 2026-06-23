<?php
$pageTitle = 'Riwayat Klaim Saya';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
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
            <div class="card main-card border-0 rounded p-4">
                <h5 class="fw-bold mb-4">Riwayat Pengajuan Klaim Kepemilikan</h5>
                
                <?php if (empty($claims)): ?>
                    <div class="text-center py-5 text-muted bg-light rounded small">
                        Anda belum pernah mengajukan klaim kepemilikan barang.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-secondary small">
                                    <th>Gambar</th>
                                    <th>Nama Barang Temuan</th>
                                    <th>Uraian Bukti Anda</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status Verifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($claims as $claim): ?>
                                    <tr class="border-bottom">
                                        <td>
                                            <?php if (!empty($claim['image_path'])): ?>
                                                <img src="<?php echo baseUrl($claim['image_path']); ?>" alt="Img" class="rounded object-fit-cover" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-secondary-subtle rounded d-flex align-items-center justify-content-center text-secondary" style="width: 50px; height: 50px;">
                                                    📷
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($claim['item_name']); ?></strong></td>
                                        <td>
                                            <p class="mb-0 text-secondary" style="font-size: 0.85rem; max-width: 250px;"><?php echo htmlspecialchars($claim['claim_reason']); ?></p>
                                        </td>
                                        <td><small><?php echo date('d M Y', strtotime($claim['created_at'])); ?></small></td>
                                        <td>
                                            <?php if ($claim['status'] === 'pending'): ?>
                                                <span class="badge bg-warning text-dark">Sedang Ditinjau Admin</span>
                                            <?php elseif ($claim['status'] === 'approved'): ?>
                                                <span class="badge bg-success">Disetujui / Selesai</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Klaim Terbuka Ditolak</span>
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

<?php include __DIR__ . '/../layouts/footer.php'; ?>
