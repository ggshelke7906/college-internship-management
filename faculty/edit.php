<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Edit Faculty Details (Admin Only)
 */
$page_title = "Edit Faculty Profile";
require_once __DIR__ . '/../header.php';
require_role('admin');

$faculty_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$faculty_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM faculty WHERE faculty_id = ?");
$stmt->execute([$faculty_id]);
$faculty = $stmt->fetch();

if (!$faculty) {
    set_flash_error("Faculty record not found.");
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    $status = sanitize($_POST['status'] ?? 'active');

    if (empty($name)) {
        $error = "Faculty name cannot be empty.";
    } else {
        try {
            $pdo->beginTransaction();

            $update_stmt = $pdo->prepare("
                UPDATE faculty 
                SET name = ?, phone = ?, department = ?, status = ?
                WHERE faculty_id = ?
            ");
            $update_stmt->execute([$name, $phone, $department, $status, $faculty_id]);

            if ($faculty['user_id']) {
                $user_stmt = $pdo->prepare("UPDATE users SET status = ? WHERE user_id = ?");
                $user_stmt->execute([$status, $faculty['user_id']]);
            }

            $pdo->commit();

            set_flash_success("Faculty profile for '{$name}' updated successfully.");
            header("Location: index.php");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Faculty Member</h1>
        <p class="page-subtitle">Update faculty profile for #<?php echo $faculty_id; ?></p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form action="edit.php?id=<?php echo $faculty_id; ?>" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Faculty Full Name <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($faculty['name']); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email (Read-Only)</label>
                <input type="email" class="form-control" value="<?php echo htmlspecialchars($faculty['email']); ?>" readonly disabled>
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($faculty['phone'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Department</label>
                <input type="text" name="department" class="form-control" value="<?php echo htmlspecialchars($faculty['department'] ?? ''); ?>">
            </div>

            <div class="form-group full-width">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="active" <?php echo ($faculty['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo ($faculty['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
