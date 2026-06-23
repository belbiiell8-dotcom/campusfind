<?php
$pageTitle = 'Masuk Portal';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
require_once __DIR__ . '/../../config/session.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <?php displayFlashMessage(); ?>
            <div class="card main-card border-0 py-4 px-3">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark">Selamat Datang</h3>
                        <p class="text-muted small">Masuk ke Sistem Informasi CampusFind</p>
                    </div>
                    <form action="<?php echo baseUrl('?page=auth&action=login'); ?>" method="POST">
                        <!-- Protection CSRF Token -->
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label font-medium small text-secondary">Alamat Email Kampus</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="contoh@student.univ.ac.id" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label font-medium small text-secondary">Kata Sandi</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-full py-2.5 w-100 font-semibold mb-3">Asosiasikan Akun & Masuk</button>
                    </form>
                    <div class="text-center small text-secondary">
                        Belum memiliki akun? <a href="<?php echo baseUrl('?page=auth&action=register'); ?>" class="text-primary text-decoration-none">Daftar sekarang</a>
                    </div>
                    <hr class="text-muted my-4">
                    <div class="bg-light p-3 rounded">
                        <p class="small text-muted mb-1 fw-bold">Akun Demo untuk Reviewer / Penguji:</p>
                        <p class="small text-muted mb-1">🔑 <strong>Admin:</strong> admin@campusfind.id (password123)</p>
                        <p class="small text-muted mb-0">🔑 <strong>User:</strong> andi@student.univ.ac.id (password123)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
