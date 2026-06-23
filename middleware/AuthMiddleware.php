<?php
/**
 * Auth Middleware
 * Restricts access to logged-in users only. Redirection handler.
 */

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';

class AuthMiddleware {
    public static function handle() {
        startSecureSession();
        if (!isset($_SESSION['user_id'])) {
            setFlashMessage('warning', 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
            header('Location: ' . baseUrl('?page=auth&action=login'));
            exit();
        }
    }
}
