<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Withdraw Application Handler (Student / Admin)
 */
require_once __DIR__ . '/../auth.php';
require_login();

$application_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);

if ($application_id) {
    $role = $_SESSION['role'];
    
    // Check permission
    if ($role === 'student') {
        $student_id = $current_user['student_id'] ?? 0;
        $check = $pdo->prepare("SELECT application_id FROM applications WHERE application_id = ? AND student_id = ?");
        $check->execute([$application_id, $student_id]);
        if ($check->rowCount() === 0) {
            set_flash_error("Unauthorized access.");
            header("Location: index.php");
            exit();
        }
    }

    try {
        $stmt = $pdo->prepare("UPDATE applications SET status = 'withdrawn' WHERE application_id = ?");
        $stmt->execute([$application_id]);

        set_flash_success("Application #APP-{$application_id} has been withdrawn.");
    } catch (Exception $e) {
        set_flash_error("Failed to withdraw application: " . $e->getMessage());
    }
}

header("Location: index.php");
exit();
