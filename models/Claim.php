<?php
/**
 * Claim Model (Data Access Object for Claims)
 */

require_once __DIR__ . '/../config/database.php';

class Claim {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Submit a new item ownership claim
     */
    public function create(int $userId, int $foundItemId, string $claimReason): bool {
        $sql = "INSERT INTO claims (user_id, found_item_id, claim_reason, status) 
                VALUES (:user_id, :found_item_id, :claim_reason, 'pending')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $userId,
            ':found_item_id' => $foundItemId,
            ':claim_reason' => htmlspecialchars($claimReason)
        ]);
    }

    /**
     * Get details of a single claim with user/item aggregates
     */
    public function getById(int $claimId): ?array {
        $sql = "SELECT c.*, u.full_name as claimant_name, u.email as claimant_email, 
                       f.item_name, f.description as item_desc, f.found_date, f.status as item_status
                FROM claims c
                JOIN users u ON c.user_id = u.user_id
                JOIN found_items f ON c.found_item_id = f.found_item_id
                WHERE c.claim_id = :claim_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':claim_id' => $claimId]);
        $claim = $stmt->fetch();
        return $claim ?: null;
    }

    /**
     * Get claims filed by a specific user
     */
    public function getByUserId(int $userId): array {
        $sql = "SELECT c.*, f.item_name, f.image_path, f.found_date, f.status as item_status 
                FROM claims c
                JOIN found_items f ON c.found_item_id = f.found_item_id
                WHERE c.user_id = :user_id
                ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Get all claims in the system (Admin dashboard query)
     */
    public function getAll(?string $status = null): array {
        $sql = "SELECT c.*, u.full_name as claimant_name, f.item_name, f.status as item_status, f.found_date 
                FROM claims c
                JOIN users u ON c.user_id = u.user_id
                JOIN found_items f ON c.found_item_id = f.found_item_id";
        
        $params = [];
        if ($status) {
            $sql .= " WHERE c.status = :status";
            $params[':status'] = $status;
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Update claim status (Admin validation action)
     */
    public function updateStatus(int $claimId, string $status, int $adminUserId): bool {
        try {
            $this->db->beginTransaction();

            // 1. Update the claim status
            $sql = "UPDATE claims 
                    SET status = :status, verified_by = :admin_id, verified_at = CURRENT_TIMESTAMP 
                    WHERE claim_id = :claim_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':claim_id' => $claimId,
                ':status' => $status,
                ':admin_id' => $adminUserId
            ]);

            // 2. If approved, change the corresponding item status to 'returned'
            if ($status === 'approved') {
                // Fetch the found_item_id
                $getClaimSql = "SELECT found_item_id FROM claims WHERE claim_id = :claim_id LIMIT 1";
                $claimStmt = $this->db->prepare($getClaimSql);
                $claimStmt->execute([':claim_id' => $claimId]);
                $foundItemId = $claimStmt->fetchColumn();

                if ($foundItemId) {
                    $updateItemSql = "UPDATE found_items SET status = 'returned' WHERE found_item_id = :found_item_id";
                    $itemStmt = $this->db->prepare($updateItemSql);
                    $itemStmt->execute([':found_item_id' => $foundItemId]);
                    
                    // Also reject all other pending claims for this item
                    $rejectOtherSql = "UPDATE claims SET status = 'rejected', verified_by = :admin_id, verified_at = CURRENT_TIMESTAMP 
                                       WHERE found_item_id = :found_item_id AND claim_id != :claim_id AND status = 'pending'";
                    $rejectStmt = $this->db->prepare($rejectOtherSql);
                    $rejectStmt->execute([
                        ':found_item_id' => $foundItemId,
                        ':claim_id' => $claimId,
                        ':admin_id' => $adminUserId
                    ]);
                }
            }

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Get count of pending claims
     */
    public function getPendingCount(): int {
        $sql = "SELECT COUNT(*) FROM claims WHERE status = 'pending'";
        return (int)$this->db->query($sql)->fetchColumn();
    }
}
