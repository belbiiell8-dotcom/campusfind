<?php
/**
 * Image Upload Helper
 * Securely handles file uploads and sanitizes file properties
 */

require_once __DIR__ . '/../config/constants.php';

function uploadItemImage(array $file): ?string {
    $targetDir = UPLOAD_DIR;
    
    // Create directory if it does not exist
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    // Check if error occurred
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null; // No file uploaded or upload error
    }
    
    // Validate file size limit (5MB)
    $maxSize = 5 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        return null;
    }
    
    // Validate allowed mime types
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    $fileMime = mime_content_type($file['tmp_name']);
    if (!in_array($fileMime, $allowedMimeTypes)) {
        return null;
    }
    
    // Sanitize extension
    $pathInfo = pathinfo($file['name']);
    $extension = strtolower($pathInfo['extension']);
    
    // Generate unique name to prevent naming collision or traversal
    $newFileName = 'campusfind_' . uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $targetFilePath = $targetDir . $newFileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return 'assets/uploads/' . $newFileName; // Return relative path from webroot
    }
    
    return null;
}
