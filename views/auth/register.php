<?php
$pageTitle = 'Registrasi Akun Baru';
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
                        <h3 class="fw-bold text-dark">Buat Akun Baru</h3>
                        <p class="text-muted small">Bergabung dengan Jaringan Keamanan Kampus CampusFind</p>
                    </div>
                    <form action="<?php echo baseUrl('?page=auth&action=register'); ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="full_name" class="form-label font-medium small text-secondary">Nama Lengkap</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Andi Wijaya" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label font-medium small text-secondary">Alamat Email Civitas Akademika</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="andi@student.univ.ac.id" required>
                            <div class="form-text text-muted" style="font-size: 0.75rem;">Gunakan email kampus aktif untuk mempermudah serah terima barang.</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label font-medium small text-secondary">Kata Sandi Baru</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Keamanan minimal 6 karakter" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2.5 font-semibold mb-3">Registrasi Akun Saya</button>
                    </form>
                    <div class="text-center small text-secondary">
                        Sudah punya akun? <a href="<?php echo baseUrl('?page=auth&action=login'); ?>" class="text-primary text-decoration-none">Silakan login di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
