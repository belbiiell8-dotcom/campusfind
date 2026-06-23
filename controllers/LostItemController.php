<?php
/**
 * LostItem Controller
 * Coordinates list lookups, detail, registrations, and matching pipelines
 */

require_once __DIR__ . '/../models/LostItem.php';
require_once __DIR__ . '/../models/Match.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../helpers/upload_helper.php';
require_once __DIR__ . '/../config/database.php';

class LostItemController {
    private LostItem $lostItemModel;
    private Match $matchModel;
    private PDO $db;

    public function __construct() {
        $this->lostItemModel = new LostItem();
        $this->matchModel = new Match();
        $this->db = Database::getConnection();
    }

    /**
     * Display searchable list of lost items
     */
    public function index() {
        $search = $_GET['search'] ?? null;
        $categoryId = !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null;
        $locationId = !empty($_GET['location_id']) ? (int)$_GET['location_id'] : null;

        $items = $this->lostItemModel->getAll($search, $categoryId, $locationId);

        // Fetch categories & locations for dropdown filter menus
        $categories = $this->db->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
        $locations = $this->db->query("SELECT * FROM locations ORDER BY location_name ASC")->fetchAll();

        include BASE_PATH . '/views/lost-items/index.php';
    }

    /**
     * Create/Report a new lost item
     */
    public function create() {
        AuthMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $itemName = trim($_POST['item_name'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $locationId = (int)($_POST['location_id'] ?? 0);
            $lostDate = $_POST['lost_date'] ?? '';
            $description = trim($_POST['description'] ?? '');
            $csrfToken = $_POST['csrf_token'] ?? '';

            if (!validateCSRFToken($csrfToken)) {
                setFlashMessage('danger', 'Token CSRF tidak valid.');
                header('Location: ' . baseUrl('?page=lost-items&action=create'));
                exit();
            }

            if (empty($itemName) || empty($categoryId) || empty($locationId) || empty($lostDate) || empty($description)) {
                setFlashMessage('danger', 'Seluruh kolom wajib diisi dengan benar.');
                header('Location: ' . baseUrl('?page=lost-items&action=create'));
                exit();
            }

            // Handle file upload
            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $imagePath = uploadItemImage($_FILES['image']);
                if ($imagePath === null) {
                    setFlashMessage('danger', 'Gagal memproses unggahan gambar. Cek ekstensi file (jpg, png, webp) dan pastikan ukuran < 5MB.');
                    header('Location: ' . baseUrl('?page=lost-items&action=create'));
                    exit();
                }
            }

            // Commit lost item registration
            $userId = getLoggedInUserId();
            $newId = $this->lostItemModel->create($userId, $categoryId, $locationId, $itemName, $description, $lostDate, $imagePath);

            if ($newId > 0) {
                // RUN AUTOMATIC SIMILARITY MATH ON THE FLY!
                $this->matchModel->calculateAndSaveMatches($newId);

                setFlashMessage('success', 'Laporan barang hilang Anda berhasil didaftarkan! Smart Match langsung menyajikan rekomendasi kecocokan.');
                header('Location: ' . baseUrl('?page=lost-items&action=detail&id=' . $newId));
                exit();
            } else {
                setFlashMessage('danger', 'Terjadi kesalahan sistem saat mendaftarkan barang.');
                header('Location: ' . baseUrl('?page=lost-items&action=create'));
                exit();
            }
        }

        $categories = $this->db->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
        $locations = $this->db->query("SELECT * FROM locations ORDER BY location_name ASC")->fetchAll();
        include BASE_PATH . '/views/lost-items/create.php';
    }

    /**
     * View detailed lost item data & automatic Smart Match recommendations!
     */
    public function detail() {
        $id = (int)($_GET['id'] ?? 0);
        $item = $this->lostItemModel->getById($id);

        if (!$item) {
            setFlashMessage('danger', 'Barang hilang tidak ditemukan atau sudah dihapus.');
            header('Location: ' . baseUrl('?page=lost-items'));
            exit();
        }

        // Fetch smart matches cached rankings
        $recommendations = $this->matchModel->getRecommendations($id, 30.0); // minimum 30% score threshold

        include BASE_PATH . '/views/lost-items/detail.php';
    }

    /**
     * Delete lost reports (Creator or administrator only)
     */
    public function delete() {
        AuthMiddleware::handle();
        $id = (int)($_GET['id'] ?? 0);
        $item = $this->lostItemModel->getById($id);

        if (!$item) {
            setFlashMessage('danger', 'Barang hilang tidak ditemukan.');
            header('Location: ' . baseUrl('?page=lost-items'));
            exit();
        }

        // Validate authorship or admin role
        if ($item['user_id'] === getLoggedInUserId() || isAdmin()) {
            if ($this->lostItemModel->delete($id)) {
                setFlashMessage('success', 'Laporan barang hilang telah sukses dihapus.');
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
