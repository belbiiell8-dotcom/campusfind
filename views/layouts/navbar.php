<?php
require_once __DIR__ . '/../../helpers/auth_helper.php';
require_once __DIR__ . '/../../config/constants.php';
?>
<nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo baseUrl('?page=home'); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-2 text-primary" viewBox="0 0 24 24"><path d="M2 12a10 10 0 1 0 20 0 10 10 0 1 0-20 0ZM12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10ZM2 12h20"/></svg>
            <span>CampusFind</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo (!isset($_GET['page']) || $_GET['page'] === 'home') ? 'active' : ''; ?>" href="<?php echo baseUrl('?page=home'); ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] === 'lost-items') ? 'active' : ''; ?>" href="<?php echo baseUrl('?page=lost-items'); ?>">Barang Hilang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] === 'found-items') ? 'active' : ''; ?>" href="<?php echo baseUrl('?page=found-items'); ?>">Barang Ditemukan</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <?php if (isLoggedIn()): ?>
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle font-medium text-dark" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Halo, <strong><?php echo htmlspecialchars(getLoggedInUserName()); ?></strong>
                                <span class="badge bg-secondary-subtle text-secondary ms-1"><?php echo ucfirst(getLoggedInUserRole()); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="navbarDropdown">
                                <?php if (isAdmin()): ?>
                                    <li><a class="dropdown-item py-2" href="<?php echo baseUrl('?page=admin-dashboard'); ?>">Panel Admin</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item py-2" href="<?php echo baseUrl('?page=dashboard'); ?>">Dashboard Saya</a></li>
                                    <li><a class="dropdown-item py-2" href="<?php echo baseUrl('?page=claims&action=history'); ?>">Klaim Saya</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?php echo baseUrl('?page=auth&action=logout'); ?>">Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                <?php else: ?>
                    <a href="<?php echo baseUrl('?page=auth&action=login'); ?>" class="btn btn-outline-primary me-2 px-4">Masuk</a>
                    <a href="<?php echo baseUrl('?page=auth&action=register'); ?>" class="btn btn-primary px-4">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
