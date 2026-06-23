<?php
/**
 * Admin Controller
 * Secure administrative metrics compiler and status verifier
 */

require_once __DIR__ . '/../models/Claim.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../middleware/AdminMiddleware.php';
require_once __DIR__ . '/../config/database.php';

class AdminController {
    private Claim $claimModel;
    private User $userModel;
    private PDO $db;

    public function __construct() {
        $this->claimModel = new Claim();
        $this->userModel = new User();
        $this->db = Database::getConnection();
    }

    /**
     * Display structural statistics on system reports
     */
    public function dashboard() {
        AdminMiddleware::handle();

        // Query core system matrices
        $stats = [
            'lost_count' => (int)$this->db->query("SELECT COUNT(*) FROM lost_items WHERE status='lost'")->fetchColumn(),
            'found_count' => (int)$this->db->query("SELECT COUNT(*) FROM found_items WHERE status='secured'")->fetchColumn(),
            'claims_pending' => (int)$this->db->query("SELECT COUNT(*) FROM claims WHERE status='pending'")->fetchColumn(),
            'claims_approved' => (int)$this->db->query("SELECT COUNT(*) FROM claims WHERE status='approved'")->fetchColumn(),
            'users_count' => (int)$this->db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
        ];

        // Fetch recent claims
        $claims = $this->claimModel->getAll();

        include BASE_PATH . '/views/dashboard/admin.php';
    }

    /**
     * Process Approve / Reject Claim Command
     */
    public function verifyClaim() {
        AdminMiddleware::handle();

        $claimId = (int)($_POST['claim_id'] ?? 0);
        $action = trim($_POST['status_action'] ?? ''); // 'approved' or 'rejected'
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (!validateCSRFToken($csrfToken)) {
            setFlashMessage('danger', 'Token CSRF tidak valid.');
            header('Location: ' . baseUrl('?page=admin-dashboard'));
            exit();
        }

        if ($claimId > 0 && in_array($action, ['approved', 'rejected'])) {
            $adminUserId = getLoggedInUserId();
            $success = $this->claimModel->updateStatus($claimId, $action, $adminUserId);

            if ($success) {
                if ($action === 'approved') {
                    setFlashMessage('success', 'Klaim kepemilikan berhasil Disetujui! Status barang diubah menjadi Diambil / Selesai.');
                } else {
                    setFlashMessage('warning', 'Klaim telah Ditolak. Barang kembali berstatus Diamankan.');
                }
            } else {
                setFlashMessage('danger', 'Gagal memproses verifikasi klaim barang.');
            }
        }

        header('Location: ' . baseUrl('?page=admin-dashboard'));
        exit();
    }

    /**
     * User registry viewing
     */
    public function manageUsers() {
        AdminMiddleware::handle();
        $users = $this->userModel->getAllUsers();
        include BASE_PATH . '/views/admin/users.php';
    }
}
