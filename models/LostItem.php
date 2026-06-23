<?php
/**
 * LostItem Model (Data Access Object for Lost Items)
 */

require_once __DIR__ . '/../config/database.php';

class LostItem {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Create a new lost item entry
     */
    public function create(int $userId, int $categoryId, int $locationId, string $itemName, string $description, string $lostDate, ?string $imagePath): int {
        $sql = "INSERT INTO lost_items (user_id, category_id, location_id, item_name, description, lost_date, image_path, status) 
                VALUES (:user_id, :category_id, :location_id, :item_name, :description, :lost_date, :image_path, 'lost')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId,
            ':category_id' => $categoryId,
            ':location_id' => $locationId,
            ':item_name' => htmlspecialchars($itemName),
            ':description' => htmlspecialchars($description),
            ':lost_date' => $lostDate,
            ':image_path' => $imagePath
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Fetch lost item with category and location joins by ID
     */
    public function getById(int $id): ?array {
        $sql = "SELECT l.*, c.category_name, loc.location_name, u.full_name as reporter_name, u.email as reporter_email 
                FROM lost_items l
                JOIN categories c ON l.category_id = c.category_id
                JOIN locations loc ON l.location_id = loc.location_id
                JOIN users u ON l.user_id = u.user_id
                WHERE l.lost_item_id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $item = $stmt->fetch();
        return $item ?: null;
    }

    /**
     * Fetch all lost items with search filters
     */
    public function getAll(?string $search = null, ?int $categoryId = null, ?int $locationId = null): array {
        $sql = "SELECT l.*, c.category_name, loc.location_name, u.full_name as reporter_name 
                FROM lost_items l
                JOIN categories c ON l.category_id = c.category_id
                JOIN locations loc ON l.location_id = loc.location_id
                JOIN users u ON l.user_id = u.user_id
                WHERE 1=1";
        
        $params = [];
        if ($search) {
            $sql .= " AND (l.item_name LIKE :search OR l.description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }
        if ($categoryId) {
            $sql .= " AND l.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }
        if ($locationId) {
            $sql .= " AND l.location_id = :location_id";
            $params[':location_id'] = $locationId;
        }
        
        $sql .= " ORDER BY l.lost_date DESC, l.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Fetch lost items reported by a specific user
     */
    public function getByUserId(int $userId): array {
        $sql = "SELECT l.*, c.category_name, loc.location_name 
                FROM lost_items l
                JOIN categories c ON l.category_id = c.category_id
                JOIN locations loc ON l.location_id = loc.location_id
                WHERE l.user_id = :user_id 
                ORDER BY l.lost_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Update lost item details
     */
    public function update(int $lostItemId, int $categoryId, int $locationId, string $itemName, string $description, string $lostDate, ?string $imagePath, string $status): bool {
        $sql = "UPDATE lost_items 
                SET category_id = :category_id, location_id = :location_id, item_name = :item_name, 
                    description = :description, lost_date = :lost_date, status = :status";
        
        $params = [
            ':lost_item_id' => $lostItemId,
            ':category_id' => $categoryId,
            ':location_id' => $locationId,
            ':item_name' => htmlspecialchars($itemName),
            ':description' => htmlspecialchars($description),
            ':lost_date' => $lostDate,
            ':status' => $status
        ];
        
        if ($imagePath !== null) {
            $sql .= ", image_path = :image_path";
            $params[':image_path'] = $imagePath;
        }
        
        $sql .= " WHERE lost_item_id = :lost_item_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete a lost item entry
     */
    public function delete(int $id): bool {
        $sql = "DELETE FROM lost_items WHERE lost_item_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Get count of lost items
     */
    public function getCount(string $status = 'lost'): int {
        $sql = "SELECT COUNT(*) FROM lost_items WHERE status = :status";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':status' => $status]);
        return (int)$stmt->fetchColumn();
    }
}
