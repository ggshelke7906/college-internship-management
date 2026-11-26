<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Cancel Interview Handler (Faculty / Admin)
 */
require_once __DIR__ . '/../auth.php';
require_role(['admin', 'faculty']);

$interview_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);

if ($interview_id) {
    try {
        $stmt = $pdo->prepare("UPDATE interviews SET status = 'cancelled' WHERE interview_id = ?");
        $stmt->execute([$interview_id]);

        set_flash_success("Interview round #INT-{$interview_id} cancelled.");
    } catch (Exception $e) {
        set_flash_error("Failed to cancel interview: " . $e->getMessage());
    }
}

header("Location: index.php");
exit();
