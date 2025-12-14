<?php
// File: auth-functions.php
// Folder: grading-system/auth
// Description: Authentication functions for login system

require_once __DIR__ . '/../config/db.php';

/**
 * Authenticate user with username and password
 * @param string $username
 * @param string $password
 * @return array|false User data or false on failure
 */
function authenticateUser($username, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT user_id, username, password_hash, role, is_active FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash']) && $user['is_active']) {
            return $user;
        }
    } catch (Exception $e) {
        error_log("Authentication error: " . $e->getMessage());
    }
    
    return false;
}

/**
 * Get user by ID
 * @param int $user_id
 * @return array|false User data or false
 */
function getUserById($user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Get user error: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user has specific role
 * @param string $role
 * @return bool
 */
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Require login - redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /grading-system/auth/login.php');
        exit;
    }
}

/**
 * Require specific role - redirect if not authorized
 * @param string|array $roles Single role or array of roles
 */
function requireRole($roles) {
    requireLogin();
    
    if (is_string($roles)) {
        $roles = [$roles];
    }
    
    if (!in_array($_SESSION['role'], $roles)) {
        header('Location: /grading-system/index.php?error=unauthorized');
        exit;
    }
}
