<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Authentication & Authorization Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

/**
 * Check if a user is currently logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require user to be logged in; redirect to login page if not
 */
function require_login() {
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = "Please log in to access this page.";
        header("Location: " . SITE_URL . "/login.php");
        exit();
    }
}

/**
 * Require user to have specific role(s); redirect if unauthorized
 */
function require_role($roles) {
    require_login();
    if (is_string($roles)) {
        $roles = [$roles];
    }
    if (!in_array($_SESSION['role'], $roles)) {
        $_SESSION['flash_error'] = "Access Denied: You do not have permission to view that page.";
        header("Location: " . SITE_URL . "/dashboard.php");
        exit();
    }
}

/**
 * Get full profile array of currently logged in user
 */
function get_current_user_profile($pdo) {
    if (!is_logged_in()) return null;
    
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];
    
    if ($role === 'student') {
        $stmt = $pdo->prepare("
            SELECT u.user_id, u.email AS account_email, u.role, u.status AS user_status,
                   s.student_id, s.name, s.email, s.phone, s.department, s.gpa, s.resume, s.status AS student_status
            FROM users u
            LEFT JOIN students s ON u.user_id = s.user_id
            WHERE u.user_id = ?
        ");
    } else if ($role === 'faculty') {
        $stmt = $pdo->prepare("
            SELECT u.user_id, u.email AS account_email, u.role, u.status AS user_status,
                   f.faculty_id, f.name, f.email, f.phone, f.department, f.status AS faculty_status
            FROM users u
            LEFT JOIN faculty f ON u.user_id = f.user_id
            WHERE u.user_id = ?
        ");
    } else { // admin
        $stmt = $pdo->prepare("
            SELECT u.user_id, u.email AS account_email, u.role, u.status AS user_status,
                   'Administrator' AS name, u.email
            FROM users u
            WHERE u.user_id = ?
        ");
    }
    
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

/**
 * Clean & sanitize user text input
 */
function sanitize($data) {
    if ($data === null) return '';
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Flash message helpers
 */
function set_flash_success($message) {
    $_SESSION['flash_success'] = $message;
}

function set_flash_error($message) {
    $_SESSION['flash_error'] = $message;
}

function display_flash_messages() {
    $html = '';
    if (isset($_SESSION['flash_success'])) {
        $html .= '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ' . htmlspecialchars($_SESSION['flash_success']) . '</div>';
        unset($_SESSION['flash_success']);
    }
    if (isset($_SESSION['flash_error'])) {
        $html .= '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> ' . htmlspecialchars($_SESSION['flash_error']) . '</div>';
        unset($_SESSION['flash_error']);
    }
    return $html;
}
