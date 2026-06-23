<?php
/**
 * Admin Middleware
 * Access restriction limited exclusively to admin accounts.
 */

require_once __DIR__ . '/AuthMiddleware.php';

class AdminMiddleware {
    public static function handle() {
        // Must be authenticated first
        AuthMiddleware::handle();
        
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            setFlashMessage('danger', 'Halaman khusus Administrator! Anda tidak memiliki izin untuk melihat halaman tersebut.');
            header('Location: ' . baseUrl('?page=dashboard'));
            exit();
        }
    }
}
