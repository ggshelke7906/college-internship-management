<?php
ob_start();
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Reschedule / Update Interview Details (Faculty / Admin)
 */
$page_title = "Edit Interview Schedule";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$interview_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$interview_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT iv.*, s.name AS student_name, i.title AS internship_title, c.name AS company_name
    FROM interviews iv
    INNER JOIN applications a ON iv.application_id = a.application_id
    INNER JOIN students s ON a.student_id = s.student_id
    INNER JOIN internships i ON a.internship_id = i.internship_id
    INNER JOIN companies c ON i.company_id = c.company_id
    WHERE iv.interview_id = ?
");
$stmt->execute([$interview_id]);
$interview = $stmt->fetch();

if (!$interview) {
    set_flash_error("Interview record not found.");
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $interview_date = sanitize($_POST['interview_date'] ?? '');
    $interview_time = sanitize($_POST['interview_time'] ?? '');
    $interviewer = sanitize($_POST['interviewer'] ?? '');
    $result = sanitize($_POST['result'] ?? '');
    $comments = sanitize($_POST['comments'] ?? '');
    $status = sanitize($_POST['status'] ?? 'scheduled');

    if (empty($interview_date) || empty($interview_time)) {
        $error = "Date and time are required.";
    } else {
        try {
            $update_stmt = $pdo->prepare("
                UPDATE interviews
                SET interview_date = ?, interview_time = ?, interviewer = ?, result = ?, comments = ?, status = ?
                WHERE interview_id = ?
            ");
            $update_stmt->execute([$interview_date, $interview_time, $interviewer, $result, $comments, $status, $interview_id]);

            set_flash_success("Interview record #INT-{$interview_id} updated successfully.");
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
        <h1 class="page-title">Update Interview Schedule</h1>
        <p class="page-subtitle">Candidate: <?php echo htmlspecialchars($interview['student_name']); ?> (<?php echo htmlspecialchars($interview['internship_title']); ?>)</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form action="edit.php?id=<?php echo $interview_id; ?>" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Interview Date <span class="required">*</span></label>
                <input type="date" name="interview_date" class="form-control" value="<?php echo $interview['interview_date']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Interview Time <span class="required">*</span></label>
                <input type="time" name="interview_time" class="form-control" value="<?php echo $interview['interview_time']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Interviewer / Panel</label>
                <input type="text" name="interviewer" class="form-control" value="<?php echo htmlspecialchars($interview['interviewer'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="scheduled" <?php echo ($interview['status'] === 'scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                    <option value="completed" <?php echo ($interview['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo ($interview['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Interview Outcome / Decision Result</label>
                <input type="text" name="result" class="form-control" value="<?php echo htmlspecialchars($interview['result'] ?? ''); ?>" placeholder="Selected for Offer, Rejected, Recommended for 2nd Round">
            </div>

            <div class="form-group full-width">
                <label class="form-label">Interviewer Comments & Feedback</label>
                <textarea name="comments" class="form-control" rows="3"><?php echo htmlspecialchars($interview['comments'] ?? ''); ?></textarea>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Interview Record</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../footer.php';
ob_end_flush();
?>
