<?php
/**
 * User Model (Data access for users)
 */

require_once __DIR__ . '/../config/database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Register a new user
     */
    public function register(string $fullName, string $email, string $password, string $role = 'user'): bool {
        // Enforce password hashing
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        $sql = "INSERT INTO users (full_name, email, password_hash, role) VALUES (:full_name, :email, :password_hash, :role)";
        $stmt = $this->db->prepare($sql);
        
        try {
            return $stmt->execute([
                ':full_name' => htmlspecialchars($fullName),
                ':email' => htmlspecialchars($email),
                ':password_hash' => $passwordHash,
                ':role' => $role
            ]);
        } catch (PDOException $e) {
            // Usually returns false on unique key violations (already registered email)
            return false;
        }
    }

    /**
     * Authenticate user credentials
     */
    public function login(string $email, string $password): ?array {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Remove sensitive fields from stored response
            unset($user['password_hash']);
            return $user;
        }
        
        return null;
    }

    /**
     * Fetch user profile by ID
     */
    public function getUserById(int $userId): ?array {
        $sql = "SELECT user_id, full_name, email, role, created_at FROM users WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Get all users (Admin view)
     */
    public function getAllUsers(): array {
        $sql = "SELECT user_id, full_name, email, role, created_at FROM users ORDER BY created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
