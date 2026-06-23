<?php
/**
 * FoundItem Controller
 * Handles reporting, searching, and viewing detailed reports of found items.
 */

require_once __DIR__ . '/../models/FoundItem.php';
require_once __DIR__ . '/../models/Match.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../helpers/upload_helper.php';
require_once __DIR__ . '/../config/database.php';

class FoundItemController {
    private FoundItem $foundItemModel;
    private PDO $db;

    public function __construct() {
        $this->foundItemModel = new FoundItem();
        $this->db = Database::getConnection();
    }

    /**
     * Search and view found items list
     */
    public function index() {
        $search = $_GET['search'] ?? null;
        $categoryId = !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null;
        $locationId = !empty($_GET['location_id']) ? (int)$_GET['location_id'] : null;

        $items = $this->foundItemModel->getAll($search, $categoryId, $locationId);

        $categories = $this->db->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
        $locations = $this->db->query("SELECT * FROM locations ORDER BY location_name ASC")->fetchAll();

        include BASE_PATH . '/views/found-items/index.php';
    }

    /**
     * Report an item found on campus yards
     */
    public function create() {
        AuthMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $itemName = trim($_POST['item_name'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $locationId = (int)($_POST['location_id'] ?? 0);
            $foundDate = $_POST['found_date'] ?? '';
            $description = trim($_POST['description'] ?? '');
            $csrfToken = $_POST['csrf_token'] ?? '';

            if (!validateCSRFToken($csrfToken)) {
                setFlashMessage('danger', 'Token CSRF tidak valid.');
                header('Location: ' . baseUrl('?page=found-items&action=create'));
                exit();
            }

            if (empty($itemName) || empty($categoryId) || empty($locationId) || empty($foundDate) || empty($description)) {
                setFlashMessage('danger', 'Seluruh kolom wajib diisi dengan benar.');
                header('Location: ' . baseUrl('?page=found-items&action=create'));
                exit();
            }

            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $imagePath = uploadItemImage($_FILES['image']);
                if ($imagePath === null) {
                    setFlashMessage('danger', 'Gagal memproses unggahan gambar.');
                    header('Location: ' . baseUrl('?page=found-items&action=create'));
                    exit();
                }
            }

            $userId = getLoggedInUserId();
            $newId = $this->foundItemModel->create($userId, $categoryId, $locationId, $itemName, $description, $foundDate, $imagePath);

            if ($newId > 0) {
                // RUN UPDATE FOR MATHEMATICAL INDEX OVER ALL ACTIVE LOST ITEMS
                // Fetch all lost items to sync scores
                $lostItems = $this->db->query("SELECT lost_item_id FROM lost_items WHERE status = 'lost'")->fetchAll();
                $matchModel = new Match();
                foreach ($lostItems as $li) {
                    $matchModel->calculateAndSaveMatches((int)$li['lost_item_id']);
                }

                setFlashMessage('success', 'Laporan barang ditemukan berhasil disimpan. Amankan barang hilangnya!');
                header('Location: ' . baseUrl('?page=found-items&action=detail&id=' . $newId));
                exit();
            } else {
                setFlashMessage('danger', 'Terjadi kesalahan sistem internal.');
                header('Location: ' . baseUrl('?page=found-items&action=create'));
                exit();
            }
        }

        $categories = $this->db->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
        $locations = $this->db->query("SELECT * FROM locations ORDER BY location_name ASC")->fetchAll();
        include BASE_PATH . '/views/found-items/create.php';
    }

    /**
     * Show detailed found item view and file claimant button
     */
    public function detail() {
        $id = (int)($_GET['id'] ?? 0);
        $item = $this->foundItemModel->getById($id);

        if (!$item) {
            setFlashMessage('danger', 'Laporan penemuan barang tidak ditemukan.');
            header('Location: ' . baseUrl('?page=found-items'));
            exit();
        }

        // Check if current user has already submitted a claim on this item
        $hasClaimed = false;
        if (isLoggedIn()) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM claims WHERE user_id = :uid AND found_item_id = :fid");
            $stmt->execute([':uid' => getLoggedInUserId(), ':fid' => $id]);
            $hasClaimed = ((int)$stmt->fetchColumn() > 0);
        }

        include BASE_PATH . '/views/found-items/detail.php';
    }

    /**
     * Delete found reports
     */
    public function delete() {
        AuthMiddleware::handle();
        $id = (int)($_GET['id'] ?? 0);
        $item = $this->foundItemModel->getById($id);

        if (!$item) {
            setFlashMessage('danger', 'Barang tidak ditemukan.');
            header('Location: ' . baseUrl('?page=found-items'));
            exit();
        }

        if ($item['user_id'] === getLoggedInUserId() || isAdmin()) {
            if ($this->foundItemModel->delete($id)) {
                setFlashMessage('success', 'Laporan penemuan barang berhasil dihapus.');
            } else {
                setFlashMessage('danger', 'Gagal mendelegasikan penghapusan laporan.');
            }
        } else {
            setFlashMessage('danger', 'Anda tidak mempunyai otoritas untuk menghapus laporan tersebut.');
        }

        header('Location: ' . baseUrl('?page=dashboard'));
        exit();
    }
}
