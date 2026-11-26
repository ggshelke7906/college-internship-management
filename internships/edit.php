<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Edit Internship Details & Change Status (Admin / Faculty)
 */
$page_title = "Edit Internship";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$internship_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$internship_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM internships WHERE internship_id = ?");
$stmt->execute([$internship_id]);
$internship = $stmt->fetch();

if (!$internship) {
    set_flash_error("Internship posting not found.");
    header("Location: index.php");
    exit();
}

$error = '';
$companies = $pdo->query("SELECT company_id, name FROM companies WHERE status = 'active' ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = filter_var($_POST['company_id'] ?? 0, FILTER_VALIDATE_INT);
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $domain = sanitize($_POST['domain'] ?? '');
    $duration_weeks = filter_var($_POST['duration_weeks'] ?? 0, FILTER_VALIDATE_INT);
    $stipend = filter_var($_POST['stipend'] ?? 0, FILTER_VALIDATE_FLOAT);
    $location = sanitize($_POST['location'] ?? '');
    $start_date = sanitize($_POST['start_date'] ?? '');
    $end_date = sanitize($_POST['end_date'] ?? '');
    $application_deadline = sanitize($_POST['application_deadline'] ?? '');
    $status = sanitize($_POST['status'] ?? 'pending');

    if (empty($title) || $company_id <= 0) {
        $error = "Title and company are required fields.";
    } elseif ($duration_weeks < 4 || $duration_weeks > 26) {
        $error = "Duration must be between 4 and 26 weeks.";
    } elseif (strtotime($start_date) >= strtotime($end_date)) {
        $error = "Start date must be before end date.";
    } elseif (strtotime($application_deadline) > strtotime($start_date)) {
        $error = "Deadline cannot be after start date.";
    } else {
        try {
            $update_stmt = $pdo->prepare("
                UPDATE internships
                SET company_id = ?, title = ?, description = ?, domain = ?, duration_weeks = ?, stipend = ?, location = ?, start_date = ?, end_date = ?, application_deadline = ?, status = ?
                WHERE internship_id = ?
            ");
            $update_stmt->execute([
                $company_id, $title, $description, $domain, $duration_weeks, $stipend, $location, $start_date, $end_date, $application_deadline, $status, $internship_id
            ]);

            set_flash_success("Internship '{$title}' updated successfully.");
            header("Location: index.php");
            exit();
        } catch (Exception $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Internship Posting</h1>
        <p class="page-subtitle">Update details or change approval status for posting #<?php echo $internship_id; ?></p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 900px;">
    <form action="edit.php?id=<?php echo $internship_id; ?>" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group full-width">
                <label class="form-label">Title <span class="required">*</span></label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($internship['title']); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Host Company <span class="required">*</span></label>
                <select name="company_id" class="form-control" required>
                    <?php foreach ($companies as $c): ?>
                        <option value="<?php echo $c['company_id']; ?>" <?php echo ($internship['company_id'] == $c['company_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Domain / Discipline</label>
                <input type="text" name="domain" class="form-control" value="<?php echo htmlspecialchars($internship['domain'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Duration in Weeks (4 to 26)</label>
                <input type="number" min="4" max="26" name="duration_weeks" class="form-control" value="<?php echo $internship['duration_weeks']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Monthly Stipend (₹ INR)</label>
                <input type="number" step="1000" name="stipend" class="form-control" value="<?php echo $internship['stipend']; ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Work Location</label>
                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($internship['location'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="pending" <?php echo ($internship['status'] === 'pending') ? 'selected' : ''; ?>>Pending Approval</option>
                    <option value="approved" <?php echo ($internship['status'] === 'approved') ? 'selected' : ''; ?>>Approved / Active</option>
                    <option value="closed" <?php echo ($internship['status'] === 'closed') ? 'selected' : ''; ?>>Closed</option>
                    <option value="archived" <?php echo ($internship['status'] === 'archived') ? 'selected' : ''; ?>>Archived</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo $internship['start_date']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo $internship['end_date']; ?>" required>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Application Deadline</label>
                <input type="date" name="application_deadline" class="form-control" value="<?php echo $internship['application_deadline']; ?>" required>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($internship['description'] ?? ''); ?></textarea>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
