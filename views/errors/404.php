<?php
$pageTitle = 'Halaman Tidak Ditemukan - 404';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
?>

<div class="container my-5 text-center">
    <div class="row justify-content-center py-5">
        <div class="col-md-6 bg-white p-5 rounded main-card">
            <h1 class="display-1 fw-bold text-danger">404</h1>
            <h3 class="fw-bold text-dark mb-3">Halaman Tidak Ditemukan</h3>
            <p class="text-secondary mb-4 small">Mohon dimaafkan, rute halaman atau data informasi barang yang dicari sedang tidak aktif, dipindahkan, atau belum didaftarkan di sistem keamanan kami.</p>
            <a href="<?php echo baseUrl(); ?>" class="btn btn-primary px-4">Kembali ke Beranda Utama</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
