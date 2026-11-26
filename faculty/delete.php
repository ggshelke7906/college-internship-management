```php
<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Activate / Deactivate / Delete Faculty Handler (Admin Only)
 */

require_once __DIR__ . '/../auth.php';
require_role('admin');

$faculty_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$action = sanitize($_GET['action'] ?? 'deactivate');

if ($faculty_id) {
    try {

        // DELETE FACULTY
        if ($action === 'delete') {

            $pdo->beginTransaction();

            // Get linked user ID
            $stmt = $pdo->prepare(
                "SELECT user_id FROM faculty WHERE faculty_id = ?"
            );
            $stmt->execute([$faculty_id]);
            $user_id = $stmt->fetchColumn();

            if (!$user_id) {
                throw new Exception("Faculty member not found.");
            }

            // Delete faculty record
            $stmt = $pdo->prepare(
                "DELETE FROM faculty WHERE faculty_id = ?"
            );
            $stmt->execute([$faculty_id]);

            // Delete linked user account
            $stmt = $pdo->prepare(
                "DELETE FROM users WHERE user_id = ?"
            );
            $stmt->execute([$user_id]);

            $pdo->commit();

            set_flash_success("Faculty member permanently deleted.");

        } else {

            // ACTIVATE / DEACTIVATE
            $new_status = ($action === 'activate')
                ? 'active'
                : 'inactive';

            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "UPDATE faculty SET status = ? WHERE faculty_id = ?"
            );
            $stmt->execute([$new_status, $faculty_id]);

            $user_id_stmt = $pdo->prepare(
                "SELECT user_id FROM faculty WHERE faculty_id = ?"
            );
            $user_id_stmt->execute([$faculty_id]);
            $user_id = $user_id_stmt->fetchColumn();

            if ($user_id) {
                $user_stmt = $pdo->prepare(
                    "UPDATE users SET status = ? WHERE user_id = ?"
                );
                $user_stmt->execute([$new_status, $user_id]);
            }

            $pdo->commit();

            $msg = ($new_status === 'inactive')
                ? "Faculty account deactivated."
                : "Faculty account reactivated.";

            set_flash_success($msg);
        }

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        set_flash_error(
            "Failed to update faculty: " . $e->getMessage()
        );
    }
}

header("Location: index.php");
exit();
```
