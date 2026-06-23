<?php
/**
 * Auth Controller
 * Handles user logging, account registrations, and session terminations
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constants.php';

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Process User Registration Post Request
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $csrfToken = $_POST['csrf_token'] ?? '';

            // Verify CSRF Token protection
            if (!validateCSRFToken($csrfToken)) {
                setFlashMessage('danger', 'Token CSRF tidak valid. Keamanan request gagal.');
                header('Location: ' . baseUrl('?page=auth&action=register'));
                exit();
            }

            // Input Validations
            if (empty($fullName) || empty($email) || empty($password)) {
                setFlashMessage('danger', 'Semua data form registrasi wajib diisi.');
                header('Location: ' . baseUrl('?page=auth&action=register'));
                exit();
            }

            // Enforce password length
            if (strlen($password) < 6) {
                setFlashMessage('danger', 'Password minimal terdiri dari 6 karakter.');
                header('Location: ' . baseUrl('?page=auth&action=register'));
                exit();
            }

            // Database insertion
            $isSuccess = $this->userModel->register($fullName, $email, $password);
            if ($isSuccess) {
                setFlashMessage('success', 'Registrasi berhasil! Silakan masuk menggunakan akun baru Anda.');
                header('Location: ' . baseUrl('?page=auth&action=login'));
                exit();
            } else {
                setFlashMessage('danger', 'Email sudah terdaftar di sistem. Gunakan email lainnya.');
                header('Location: ' . baseUrl('?page=auth&action=register'));
                exit();
            }
        }
        
        // Render register form
        include BASE_PATH . '/views/auth/register.php';
    }

    /**
     * Process User Login Post Request
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $csrfToken = $_POST['csrf_token'] ?? '';

            if (!validateCSRFToken($csrfToken)) {
                setFlashMessage('danger', 'Token CSRF tidak valid.');
                header('Location: ' . baseUrl('?page=auth&action=login'));
                exit();
            }

            if (empty($email) || empty($password)) {
                setFlashMessage('danger', 'Email dan password wajib diisi.');
                header('Location: ' . baseUrl('?page=auth&action=login'));
                exit();
            }

            $user = $this->userModel->login($email, $password);
            if ($user) {
                startSecureSession();
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                setFlashMessage('success', 'Selamat datang kembali, ' . htmlspecialchars($user['full_name']) . '!');
                
                if ($user['role'] === 'admin') {
                    header('Location: ' . baseUrl('?page=admin-dashboard'));
                } else {
                    header('Location: ' . baseUrl('?page=dashboard'));
                }
                exit();
            } else {
                setFlashMessage('danger', 'Kombinasi email atau password salah.');
                header('Location: ' . baseUrl('?page=auth&action=login'));
                exit();
            }
        }

        // Render login form
        include BASE_PATH . '/views/auth/login.php';
    }

    /**
     * Complete Session Termination
     */
    public function logout() {
        startSecureSession();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        // Re-initialize session to give success flash message
        startSecureSession();
        setFlashMessage('success', 'Anda telah berhasil keluar dari sistem.');
        header('Location: ' . baseUrl('?page=auth&action=login'));
        exit();
    }
}
