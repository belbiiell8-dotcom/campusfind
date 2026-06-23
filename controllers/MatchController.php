<?php
/**
 * Match Controller
 * Manual execution hub for Smart Match calculations
 */

require_once __DIR__ . '/../models/Match.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../config/constants.php';

class MatchController {
    private Match $matchModel;

    public function __construct() {
        $this->matchModel = new Match();
    }

    /**
     * Terminate cache and trigger fresh mathematical smart calculations
     */
    public function runSmartMatch() {
        AuthMiddleware::handle();
        $lostItemId = (int)($_GET['lost_item_id'] ?? 0);
        
        if ($lostItemId > 0) {
            $this->matchModel->calculateAndSaveMatches($lostItemId);
            setFlashMessage('success', 'Rekomendasi kecocokan barang baru saja disinkronkan kembali.');
            header('Location: ' . baseUrl('?page=lost-items&action=detail&id=' . $lostItemId));
            exit();
        }
        
        header('Location: ' . baseUrl('?page=lost-items'));
        exit();
    }
}
