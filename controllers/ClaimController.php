<?php
/**
 * Claim Controller
 * Authorizes, catalogs, and logs claimant assertions
 */

require_once __DIR__ . '/../models/Claim.php';
require_once __DIR__ . '/../models/FoundItem.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../config/session.php';

class ClaimController {
    private Claim $claimModel;
    private FoundItem $foundItemModel;

    public function __construct() {
        $this->claimModel = new Claim();
        $this->foundItemModel = new FoundItem();
    }

    /**
     * Launch claim draft submission
     */
    public function submitClaim() {
        AuthMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $foundItemId = (int)($_POST['found_item_id'] ?? 0);
            $claimReason = trim($_POST['claim_reason'] ?? '');
            $csrfToken = $_POST['csrf_token'] ?? '';

            if (!validateCSRFToken($csrfToken)) {
                setFlashMessage('danger', 'Token CSRF tidak valid.');
                header('Location: ' . baseUrl('?page=found-items&action=detail&id=' . $foundItemId));
                exit();
            }

            if (empty($claimReason)) {
                setFlashMessage('danger', 'Alasan pengklaiman wajib dijabarkan secara jelas sebagai bukti kuat.');
                header('Location: ' . baseUrl('?page=claims&action=create&found_item_id=' . $foundItemId));
                exit();
            }

            $item = $this->foundItemModel->getById($foundItemId);
            if (!$item) {
                setFlashMessage('danger', 'Barang temuan tersebut tidak ditemukan.');
                header('Location: ' . baseUrl('?page=found-items'));
                exit();
            }

            // Prevent claiming their own found item
            if ($item['user_id'] === getLoggedInUserId()) {
                setFlashMessage('danger', 'Anda tidak dapat mengklaim barang yang Anda laporkan sendiri.');
                header('Location: ' . baseUrl('?page=found-items&action=detail&id=' . $foundItemId));
                exit();
            }

            $userId = getLoggedInUserId();
            $success = $this->claimModel->create($userId, $foundItemId, $claimReason);

            if ($success) {
                setFlashMessage('success', 'Klaim kepemilikan berhasil diajukan. Mohon tunggu verifikasi oleh Administrator.');
                header('Location: ' . baseUrl('?page=claims&action=history'));
                exit();
            } else {
                setFlashMessage('danger', 'Terjadi kesalahan saat menyimpan klaim Anda.');
                header('Location: ' . baseUrl('?page=claims&action=create&found_item_id=' . $foundItemId));
                exit();
            }
        }

        // Render claim form page
        $foundItemId = (int)($_GET['found_item_id'] ?? 0);
        $item = $this->foundItemModel->getById($foundItemId);

        if (!$item || $item['status'] !== 'secured') {
            setFlashMessage('danger', 'Barang tidak tersedia untuk diklaim.');
            header('Location: ' . baseUrl('?page=found-items'));
            exit();
        }

        include BASE_PATH . '/views/claims/create.php';
    }

    /**
     * Render the personal claims ledger
     */
    public function history() {
        AuthMiddleware::handle();
        $claims = $this->claimModel->getByUserId(getLoggedInUserId());
        include BASE_PATH . '/views/claims/history.php';
    }
}
