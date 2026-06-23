<?php
/**
 * FoundItem Model (Data Access Object for Found Items)
 */

require_once __DIR__ . '/../config/database.php';

class FoundItem {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Create a new found item entry
     */
    public function create(int $userId, int $categoryId, int $locationId, string $itemName, string $description, string $foundDate, ?string $imagePath): int {
        $sql = "INSERT INTO found_items (user_id, category_id, location_id, item_name, description, found_date, image_path, status) 
                VALUES (:user_id, :category_id, :location_id, :item_name, :description, :found_date, :image_path, 'secured')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId,
            ':category_id' => $categoryId,
            ':location_id' => $locationId,
            ':item_name' => htmlspecialchars($itemName),
            ':description' => htmlspecialchars($description),
            ':found_date' => $foundDate,
            ':image_path' => $imagePath
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Fetch found item details by ID
     */
    public function getById(int $id): ?array {
        $sql = "SELECT f.*, c.category_name, loc.location_name, u.full_name as finder_name, u.email as finder_email 
                FROM found_items f
                JOIN categories c ON f.category_id = c.category_id
                JOIN locations loc ON f.location_id = loc.location_id
                JOIN users u ON f.user_id = u.user_id
                WHERE f.found_item_id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $item = $stmt->fetch();
        return $item ?: null;
    }

    /**
     * Fetch found items with optional category, location, and search filters
     */
    public function getAll(?string $search = null, ?int $categoryId = null, ?int $locationId = null): array {
        $sql = "SELECT f.*, c.category_name, loc.location_name, u.full_name as finder_name 
                FROM found_items f
                JOIN categories c ON f.category_id = c.category_id
                JOIN locations loc ON f.location_id = loc.location_id
                JOIN users u ON f.user_id = u.user_id
                WHERE 1=1";
        
        $params = [];
        if ($search) {
            $sql .= " AND (f.item_name LIKE :search OR f.description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }
        if ($categoryId) {
            $sql .= " AND f.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }
        if ($locationId) {
            $sql .= " AND f.location_id = :location_id";
            $params[':location_id'] = $locationId;
        }
        
        $sql .= " ORDER BY f.found_date DESC, f.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get found reports submitted by a specific user
     */
    public function getByUserId(int $userId): array {
        $sql = "SELECT f.*, c.category_name, loc.location_name 
                FROM found_items f
                JOIN categories c ON f.category_id = c.category_id
                JOIN locations loc ON f.location_id = loc.location_id
                WHERE f.user_id = :user_id 
                ORDER BY f.found_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Update found item details or status
     */
    public function update(int $foundItemId, int $categoryId, int $locationId, string $itemName, string $description, string $foundDate, ?string $imagePath, string $status): bool {
        $sql = "UPDATE found_items 
                SET category_id = :category_id, location_id = :location_id, item_name = :item_name, 
                    description = :description, found_date = :found_date, status = :status";
        
        $params = [
            ':found_item_id' => $foundItemId,
            ':category_id' => $categoryId,
            ':location_id' => $locationId,
            ':item_name' => htmlspecialchars($itemName),
            ':description' => htmlspecialchars($description),
            ':found_date' => $foundDate,
            ':status' => $status
        ];
        
        if ($imagePath !== null) {
            $sql .= ", image_path = :image_path";
            $params[':image_path'] = $imagePath;
        }
        
        $sql .= " WHERE found_item_id = :found_item_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete found item
     */
    public function delete(int $id): bool {
        $sql = "DELETE FROM found_items WHERE found_item_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Get count of found items based on status
     */
    public function getCount(string $status = 'secured'): int {
        $sql = "SELECT COUNT(*) FROM found_items WHERE status = :status";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':status' => $status]);
        return (int)$stmt->fetchColumn();
    }
}
