<?php
require_once __DIR__ . '/../../helpers/auth_helper.php';
require_once __DIR__ . '/../../config/constants.php';
?>
<div class="card main-card mb-4 border-0">
    <div class="card-body p-4 text-center border-bottom">
        <div class="avatar bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; font-size: 24px; font-weight: 700;">
            <?php echo strtoupper(substr(getLoggedInUserName(), 0, 1)); ?>
        </div>
        <h5 class="mb-1"><?php echo htmlspecialchars(getLoggedInUserName()); ?></h5>
        <p class="text-muted small mb-0"><?php echo htmlspecialchars(getLoggedInUserEmail()); ?></p>
    </div>
    <div class="list-group list-group-flush p-2">
        <?php if (getLoggedInUserRole() === 'admin'): ?>
            <a href="<?php echo baseUrl('?page=admin-dashboard'); ?>" class="list-group-item list-group-item-action border-0 rounded py-2.5 px-3 mb-1 <?php echo ($_GET['page'] === 'admin-dashboard') ? 'bg-primary-subtle text-primary fw-semibold' : ''; ?>">
                📊 Dashboard Admin
            </a>
            <a href="<?php echo baseUrl('?page=admin-users'); ?>" class="list-group-item list-group-item-action border-0 rounded py-2.5 px-3 mb-1 <?php echo ($_GET['page'] === 'admin-users') ? 'bg-primary-subtle text-primary fw-semibold' : ''; ?>">
                👥 Kelola Pengguna
            </a>
        <?php else: ?>
            <a href="<?php echo baseUrl('?page=dashboard'); ?>" class="list-group-item list-group-item-action border-0 rounded py-2.5 px-3 mb-1 <?php echo (isset($_GET['page']) && $_GET['page'] === 'dashboard') ? 'bg-primary-subtle text-primary fw-semibold' : ''; ?>">
                💻 Dashboard Saya
            </a>
            <a href="<?php echo baseUrl('?page=lost-items&action=create'); ?>" class="list-group-item list-group-item-action border-0 rounded py-2.5 px-3 mb-1">
                📢 Laporkan Barang Hilang
            </a>
            <a href="<?php echo baseUrl('?page=found-items&action=create'); ?>" class="list-group-item list-group-item-action border-0 rounded py-2.5 px-3 mb-1">
                🔍 Laporkan Penemuan Barang
            </a>
            <a href="<?php echo baseUrl('?page=claims&action=history'); ?>" class="list-group-item list-group-item-action border-0 rounded py-2.5 px-3 mb-1 <?php echo (isset($_GET['page']) && $_GET['page'] === 'claims' && $_GET['action'] === 'history') ? 'bg-primary-subtle text-primary fw-semibold' : ''; ?>">
                📁 Riwayat Klaim Saya
            </a>
        <?php endif; ?>
        <hr class="my-2 text-muted">
        <a href="<?php echo baseUrl('?page=auth&action=logout'); ?>" class="list-group-item list-group-item-action text-danger border-0 rounded py-2.5 px-3 mb-1">
            🚪 Keluar / Logout
        </a>
    </div>
</div>
