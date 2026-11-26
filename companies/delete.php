<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Archive Company Handler (Admin Only)
 */
require_once __DIR__ . '/../auth.php';
require_role('admin');

$company_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$action = sanitize($_GET['action'] ?? 'archive');

if ($company_id) {
    $new_status = ($action === 'activate') ? 'active' : 'archived';

    try {
        $stmt = $pdo->prepare("UPDATE companies SET status = ? WHERE company_id = ?");
        $stmt->execute([$new_status, $company_id]);

        $msg = ($new_status === 'archived') ? "Company record archived." : "Company record reactivated.";
        set_flash_success($msg);
    } catch (Exception $e) {
        set_flash_error("Failed to archive company: " . $e->getMessage());
    }
}

header("Location: index.php");
exit();
