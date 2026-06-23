<?php
/**
 * Auth Session Helpers
 */

require_once __DIR__ . '/../config/session.php';

function isLoggedIn(): bool {
    startSecureSession();
    return isset($_SESSION['user_id']);
}

function getLoggedInUserId(): ?int {
    startSecureSession();
    return $_SESSION['user_id'] ?? null;
}

function getLoggedInUserName(): string {
    startSecureSession();
    return $_SESSION['user_name'] ?? 'User';
}

function getLoggedInUserEmail(): string {
    startSecureSession();
    return $_SESSION['user_email'] ?? '';
}

function isAdmin(): bool {
    startSecureSession();
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function getLoggedInUserRole(): string {
    startSecureSession();
    return $_SESSION['user_role'] ?? 'user';
}
