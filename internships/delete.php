<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Archive Internship Handler (Admin / Faculty)
 */
require_once __DIR__ . '/../auth.php';
require_role(['admin', 'faculty']);

$internship_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$action = sanitize($_GET['action'] ?? 'archive');

if ($internship_id) {
    $new_status = ($action === 'activate') ? 'approved' : 'archived';

    try {
        $stmt = $pdo->prepare("UPDATE internships SET status = ? WHERE internship_id = ?");
        $stmt->execute([$new_status, $internship_id]);

        $msg = ($new_status === 'archived') ? "Internship posting archived." : "Internship posting reactivated.";
        set_flash_success($msg);
    } catch (Exception $e) {
        set_flash_error("Failed to update internship status: " . $e->getMessage());
    }
}

header("Location: index.php");
exit();
