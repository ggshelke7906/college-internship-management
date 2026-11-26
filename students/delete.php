<?php

require_once __DIR__ . '/../auth.php';
require_role('admin');

$student_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$action = sanitize($_GET['action'] ?? 'deactivate');

if ($student_id) {

    try {

        $pdo->beginTransaction();

        // Get user ID and resume before deleting
        $stmt = $pdo->prepare("SELECT user_id, resume FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();

        if (!$student) {
            throw new Exception("Student record not found.");
        }

        // DELETE = permanently remove student
        if ($action === 'delete') {

            // Delete student record first
            $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
            $stmt->execute([$student_id]);

            // Delete corresponding user account
            if ($student['user_id']) {
                $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
                $stmt->execute([$student['user_id']]);
            }

            $pdo->commit();

            set_flash_success("Student permanently deleted.");

        } else {

            // Existing deactivate / activate functionality
            $new_status = ($action === 'activate') ? 'active' : 'inactive';

            $stmt = $pdo->prepare(
                "UPDATE students SET status = ? WHERE student_id = ?"
            );
            $stmt->execute([$new_status, $student_id]);

            if ($student['user_id']) {
                $stmt = $pdo->prepare(
                    "UPDATE users SET status = ? WHERE user_id = ?"
                );
                $stmt->execute([$new_status, $student['user_id']]);
            }

            $pdo->commit();

            $msg = ($new_status === 'inactive')
                ? "Student account deactivated."
                : "Student account reactivated.";

            set_flash_success($msg);
        }

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        set_flash_error("Operation failed: " . $e->getMessage());
    }
}

header("Location: index.php");
exit();