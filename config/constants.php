<?php
/**
 * Application Constants
 */

define('APP_NAME', 'CampusFind');
define('APP_VERSION', '1.0.0');

// Base directories
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_DIR', BASE_PATH . '/assets/uploads/');

// Base URL helper
function baseUrl(string $path = ''): string {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Find the current subfolder if hosted in a nested folder
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $dirName = rtrim(dirname($scriptName), '/\\');
    
    return $protocol . '://' . $host . $dirName . '/' . ltrim($path, '/');
}
