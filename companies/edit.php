<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Edit Company Details (Admin / Faculty)
 */
$page_title = "Edit Company Details";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$company_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$company_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM companies WHERE company_id = ?");
$stmt->execute([$company_id]);
$company = $stmt->fetch();

if (!$company) {
    set_flash_error("Company record not found.");
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $registration_number = sanitize($_POST['registration_number'] ?? '');
    $location = sanitize($_POST['location'] ?? '');
    $contact_person = sanitize($_POST['contact_person'] ?? '');
    $contact_email = sanitize($_POST['contact_email'] ?? '');
    $contact_phone = sanitize($_POST['contact_phone'] ?? '');
    $status = sanitize($_POST['status'] ?? 'active');

    if (empty($name) || empty($registration_number)) {
        $error = "Company name and registration number are mandatory.";
    } else {
        // Check uniqueness for registration number if changed
        if ($registration_number !== $company['registration_number']) {
            $reg_stmt = $pdo->prepare("SELECT company_id FROM companies WHERE registration_number = ? AND company_id != ?");
            $reg_stmt->execute([$registration_number, $company_id]);
            if ($reg_stmt->rowCount() > 0) {
                $error = "Another company with this registration number already exists.";
            }
        }

        if (empty($error)) {
            try {
                $update_stmt = $pdo->prepare("
                    UPDATE companies 
                    SET name = ?, registration_number = ?, location = ?, contact_person = ?, contact_email = ?, contact_phone = ?, status = ?
                    WHERE company_id = ?
                ");
                $update_stmt->execute([$name, $registration_number, $location, $contact_person, $contact_email, $contact_phone, $status, $company_id]);

                set_flash_success("Company '{$name}' updated successfully.");
                header("Location: index.php");
                exit();
            } catch (Exception $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Partner Company</h1>
        <p class="page-subtitle">Update company details for #<?php echo $company_id; ?></p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form action="edit.php?id=<?php echo $company_id; ?>" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Company Name <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($company['name']); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Registration Number <span class="required">*</span></label>
                <input type="text" name="registration_number" class="form-control" value="<?php echo htmlspecialchars($company['registration_number']); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Location / Corporate HQ</label>
                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($company['location'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Contact Person Name</label>
                <input type="text" name="contact_person" class="form-control" value="<?php echo htmlspecialchars($company['contact_person'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Contact Email Address</label>
                <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($company['contact_email'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Contact Phone Number</label>
                <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($company['contact_phone'] ?? ''); ?>">
            </div>

            <div class="form-group full-width">
                <label class="form-label">Company Status</label>
                <select name="status" class="form-control">
                    <option value="active" <?php echo ($company['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="archived" <?php echo ($company['status'] === 'archived') ? 'selected' : ''; ?>>Archived</option>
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
