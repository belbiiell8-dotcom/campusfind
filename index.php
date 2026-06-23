<?php
/**
 * CampusFind - Front Controller Entry Point
 * Routes unified query parameters to appropriate OO Controllers
 */

// Load Configurations and Session parameters
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/auth_helper.php';

// Safe Session Initialization
startSecureSession();

// Simple Request Dispatcher Router
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

try {
    switch ($page) {
        case 'home':
            // Render home landing splash with latest stats and reports
            require_once __DIR__ . '/controllers/LostItemController.php';
            require_once __DIR__ . '/controllers/FoundItemController.php';
            
            $db = Database::getConnection();
            $recentLost = $db->query("SELECT l.*, c.category_name, loc.location_name FROM lost_items l JOIN categories c ON l.category_id = c.category_id JOIN locations loc ON l.location_id = loc.location_id ORDER BY l.created_at DESC LIMIT 3")->fetchAll();
            $recentFound = $db->query("SELECT f.*, c.category_name, loc.location_name FROM found_items f JOIN categories c ON f.category_id = c.category_id JOIN locations loc ON f.location_id = loc.location_id ORDER BY f.created_at DESC LIMIT 3")->fetchAll();
            $totalLost = (int)$db->query("SELECT COUNT(*) FROM lost_items WHERE status='lost'")->fetchColumn();
            $totalFound = (int)$db->query("SELECT COUNT(*) FROM found_items WHERE status='secured'")->fetchColumn();
            $totalClaims = (int)$db->query("SELECT COUNT(*) FROM claims WHERE status='approved'")->fetchColumn();

            // Include view landing directly
            include __DIR__ . '/views/home.php';
            break;

        case 'auth':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();
            if ($action === 'login') {
                $controller->login();
            } elseif ($action === 'register') {
                $controller->register();
            } elseif ($action === 'logout') {
                $controller->logout();
            } else {
                header('Location: ' . baseUrl());
            }
            break;

        case 'lost-items':
            require_once __DIR__ . '/controllers/LostItemController.php';
            $controller = new LostItemController();
            if ($action === 'index') {
                $controller->index();
            } elseif ($action === 'create') {
                $controller->create();
            } elseif ($action === 'detail') {
                $controller->detail();
            } elseif ($action === 'delete') {
                $controller->delete();
            } else {
                header('Location: ' . baseUrl('?page=lost-items'));
            }
            break;

        case 'found-items':
            require_once __DIR__ . '/controllers/FoundItemController.php';
            $controller = new FoundItemController();
            if ($action === 'index') {
                $controller->index();
            } elseif ($action === 'create') {
                $controller->create();
            } elseif ($action === 'detail') {
                $controller->detail();
            } elseif ($action === 'delete') {
                $controller->delete();
            } else {
                header('Location: ' . baseUrl('?page=found-items'));
            }
            break;

        case 'claims':
            require_once __DIR__ . '/controllers/ClaimController.php';
            $controller = new ClaimController();
            if ($action === 'create') {
                $controller->submitClaim();
            } elseif ($action === 'history') {
                $controller->history();
            } else {
                header('Location: ' . baseUrl());
            }
            break;

        case 'match':
            require_once __DIR__ . '/controllers/MatchController.php';
            $controller = new MatchController();
            if ($action === 'recalculate') {
                $controller->runSmartMatch();
            } else {
                header('Location: ' . baseUrl());
            }
            break;

        case 'dashboard':
            require_once __DIR__ . '/middleware/AuthMiddleware.php';
            AuthMiddleware::handle();
            
            if (isAdmin()) {
                header('Location: ' . baseUrl('?page=admin-dashboard'));
            } else {
                include __DIR__ . '/views/dashboard/user.php';
            }
            exit();
            break;

        case 'admin-dashboard':
            require_once __DIR__ . '/controllers/AdminController.php';
            $controller = new AdminController();
            if ($action === 'verify') {
                $controller->verifyClaim();
            } else {
                $controller->dashboard();
            }
            break;

        case 'admin-users':
            require_once __DIR__ . '/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->manageUsers();
            break;

        default:
            // Page not found error view
            http_response_code(404);
            include __DIR__ . '/views/errors/404.php';
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "<h1>Sistem Memiliki Kendala Teknis</h1><p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
