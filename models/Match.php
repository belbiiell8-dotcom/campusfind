<?php
/**
 * Smart Match Model (Durable matching and recommendations engine cache)
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/match_helper.php';

class Match {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Save/upsert calculated match score
     */
    public function saveMatch(int $lostItemId, int $foundItemId, float $score): bool {
        $sql = "INSERT INTO item_matches (lost_item_id, found_item_id, match_score) 
                VALUES (:lost_item, :found_item, :score) 
                ON DUPLICATE KEY UPDATE match_score = VALUES(match_score)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':lost_item' => $lostItemId,
            ':found_item' => $foundItemId,
            ':score' => $score
        ]);
    }

    /**
     * Fetch matching recommendations for a specific Lost Item
     */
    public function getRecommendations(int $lostItemId, float $minScore = 30.0): array {
        $sql = "SELECT im.*, f.item_name, f.description, f.image_path, f.found_date, f.status as found_status,
                       c.category_name, loc.location_name
                FROM item_matches im
                JOIN found_items f ON im.found_item_id = f.found_item_id
                JOIN categories c ON f.category_id = c.category_id
                JOIN locations loc ON f.location_id = loc.location_id
                WHERE im.lost_item_id = :lost_item_id AND im.match_score >= :min_score AND f.status = 'secured'
                ORDER BY im.match_score DESC, f.found_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':lost_item_id' => $lostItemId,
            ':min_score' => $minScore
        ]);
        return $stmt->fetchAll();
    }

    /**
     * Rebuild and execute matching engine scores for a given lost item
     */
    public function calculateAndSaveMatches(int $lostItemId): array {
        // Fetch current lost item detailed fields
        $sql = "SELECT lost_item_id, category_id, location_id, item_name FROM lost_items WHERE lost_item_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $lostItemId]);
        $lostItem = $stmt->fetch();
        
        if (!$lostItem) {
            return [];
        }

        // Fetch all currently 'secured' found items
        $foundSql = "SELECT found_item_id, category_id, location_id, item_name FROM found_items WHERE status = 'secured'";
        $foundStmt = $this->db->query($foundSql);
        $foundItems = $foundStmt->fetchAll();
        
        $results = [];
        foreach ($foundItems as $foundItem) {
            $score = calculateSimilarity($lostItem, $foundItem);
            
            // Persist the match in the database for tracking
            $this->saveMatch($lostItemId, (int)$foundItem['found_item_id'], $score);
            
            $results[] = [
                'found_item_id' => $foundItem['found_item_id'],
                'score' => $score
            ];
        }
        
        return $results;
    }
}
