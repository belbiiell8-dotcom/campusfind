<?php
$pageTitle = 'Ajukan Klaim: ' . htmlspecialchars($item['item_name']);
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
require_once __DIR__ . '/../../config/session.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <?php displayFlashMessage(); ?>
            <div class="card main-card border-0 p-4">
                <div class="card-body">
                    <div class="mb-4">
                        <a href="<?php echo baseUrl('?page=found-items&action=detail&id=' . $item['found_item_id']); ?>" class="btn-link text-muted small text-decoration-none">← Kembali ke Detail Barang</a>
                        <h4 class="fw-bold text-dark mt-2">Formulir Klaim Kepemilikan</h4>
                        <p class="text-secondary small mb-0">Ajukan gugatan kepemilikan atas barang: <strong><?php echo htmlspecialchars($item['item_name']); ?></strong></p>
                    </div>

                    <div class="alert alert-info border-0 p-3 small mb-4">
                        💡 <strong>Pemberitahuan Keamanan:</strong> Demi menghindari pemalsuan klaim, mohon jabarkan bukti kepemilikan berupa sandi kunci, detail fisik spesifik di dalam saku, stiker tersembunyi, atau nomor seri barang yang hanya diketahui oleh pemilik aslinya.
                    </div>

                    <form action="<?php echo baseUrl('?page=claims&action=create'); ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="found_item_id" value="<?php echo $item['found_item_id']; ?>">
                        
                        <div class="mb-4">
                            <label for="claim_reason" class="form-label small fw-bold text-secondary">Uraian Bukti Sah & Alasan Klaim</label>
                            <textarea class="form-control" id="claim_reason" name="claim_reason" rows="6" placeholder="Contoh: 'Saya adalah pemilik iPhone tersebut. Casing bagian dalam bermotif gambar kucing hitam, retak halus sudut kanan atas. Wallpaper layar saya dalah foto kucing kesayangan berwarna oren. Saya bersedia membuka sandi kunci layar dihadapan admin untuk verifikasi.'" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success px-4 py-2.5 font-bold w-100 border-0" style="background-color: #198754;">🔒 Submit Klaim Kepemilikan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
