<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Delete Evaluation Handler (Admin Only)
 */
require_once __DIR__ . '/../auth.php';
require_role('admin');

$evaluation_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);

if ($evaluation_id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM evaluations WHERE evaluation_id = ?");
        $stmt->execute([$evaluation_id]);

        set_flash_success("Evaluation record #EVAL-{$evaluation_id} deleted.");
    } catch (Exception $e) {
        set_flash_error("Failed to delete evaluation: " . $e->getMessage());
    }
}

header("Location: index.php");
exit();
