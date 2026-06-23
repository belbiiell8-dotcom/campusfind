<?php
/**
 * Secure Session Manager with CSRF and Flash Messaging Helpers
 */

function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        // Enforce cookie secure parameters if HTTPS is active
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        
        session_set_cookie_params([
            'lifetime' => 0, // Session cookie
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
        
        session_start();
        
        // Prevent session fixation by rotating IDs periodically
        if (!isset($_SESSION['created_time'])) {
            $_SESSION['created_time'] = time();
        } elseif (time() - $_SESSION['created_time'] > 1800) { // regenerate every 30 minutes
            session_regenerate_id(true);
            $_SESSION['created_time'] = time();
        }
    }
}

/**
 * Generate a secure anti-CSRF token
 */
function generateCSRFToken(): string {
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate anti-CSRF Token
 */
function validateCSRFToken($token): bool {
    startSecureSession();
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Set flash message (persisted for one request cycle)
 */
function setFlashMessage(string $type, string $message) {
    startSecureSession();
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'danger', 'info', 'warning'
        'message' => $message
    ];
}

/**
 * Display and clear Flash Message
 */
function displayFlashMessage() {
    startSecureSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . htmlspecialchars($flash['type']) . ' alert-dismissible fade show" role="alert" id="flash-banner">';
        echo htmlspecialchars($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
    }
}
