<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Entry Point / Index Redirector
 */
require_once __DIR__ . '/auth.php';

if (is_logged_in()) {
    header("Location: " . SITE_URL . "/dashboard.php");
    exit();
} else {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}
