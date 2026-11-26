<?php
ob_start();
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Schedule Interview (Faculty / Admin)
 */
$page_title = "Schedule Interview";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$application_id = filter_var($_GET['application_id'] ?? ($_POST['application_id'] ?? 0), FILTER_VALIDATE_INT);

// Fetch shortlisted applications available for scheduling
$shortlisted_stmt = $pdo->query("
    SELECT a.application_id, s.name AS student_name, i.title AS internship_title, i.application_deadline, c.name AS company_name
    FROM applications a
    INNER JOIN students s ON a.student_id = s.student_id
    INNER JOIN internships i ON a.internship_id = i.internship_id
    INNER JOIN companies c ON i.company_id = c.company_id
    WHERE a.status IN ('shortlisted', 'pending', 'accepted')
    ORDER BY a.application_id DESC
");
$shortlisted_apps = $shortlisted_stmt->fetchAll();

$error = '';
$interview_date = date('Y-m-d', strtotime('+3 days'));
$interview_time = '10:00';
$interviewer = '';
$comments = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $application_id = filter_var($_POST['application_id'] ?? 0, FILTER_VALIDATE_INT);
    $interview_date = sanitize($_POST['interview_date'] ?? '');
    $interview_time = sanitize($_POST['interview_time'] ?? '');
    $interviewer = sanitize($_POST['interviewer'] ?? '');
    $comments = sanitize($_POST['comments'] ?? '');

    if ($application_id <= 0 || empty($interview_date) || empty($interview_time)) {
        $error = "Please select an application, date, and time.";
    } elseif (strtotime($interview_date) < strtotime(date('Y-m-d'))) {
        $error = "Interview date cannot be scheduled in the past.";
    } else {
        // Fetch selected application details
        $app_chk = $pdo->prepare("
            SELECT a.application_id, i.application_deadline, i.title
            FROM applications a
            INNER JOIN internships i ON a.internship_id = i.internship_id
            WHERE a.application_id = ?
        ");
        $app_chk->execute([$application_id]);
        $app_data = $app_chk->fetch();

        if (!$app_data) {
            $error = "Selected application record not found.";
        } else {
            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("
                    INSERT INTO interviews (application_id, interview_date, interview_time, interviewer, result, comments, status)
                    VALUES (?, ?, ?, ?, 'Under Review', ?, 'scheduled')
                ");
                $stmt->execute([$application_id, $interview_date, $interview_time, $interviewer, $comments]);

                // Auto update application status to shortlisted if pending
                $up_app = $pdo->prepare("UPDATE applications SET status = 'shortlisted' WHERE application_id = ? AND status = 'pending'");
                $up_app->execute([$application_id]);

                $pdo->commit();

                set_flash_success("Interview round scheduled successfully!");
                header("Location: index.php");
                exit();
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Schedule Candidate Interview</h1>
        <p class="page-subtitle">Set up technical interview dates, times, and evaluation details</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form action="add.php" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group full-width">
                <label class="form-label">Candidate & Application <span class="required">*</span></label>
                <select name="application_id" class="form-control" required>
                    <option value="">-- Select Candidate Application --</option>
                    <?php foreach ($shortlisted_apps as $sa): ?>
                        <option value="<?php echo $sa['application_id']; ?>" <?php echo ($application_id === (int)$sa['application_id']) ? 'selected' : ''; ?>>
                            #APP-<?php echo $sa['application_id']; ?> | <?php echo htmlspecialchars($sa['student_name']); ?> - <?php echo htmlspecialchars($sa['internship_title']); ?> (<?php echo htmlspecialchars($sa['company_name']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Interview Date <span class="required">*</span></label>
                <input type="date" name="interview_date" class="form-control" value="<?php echo $interview_date; ?>" min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Interview Time <span class="required">*</span></label>
                <input type="time" name="interview_time" class="form-control" value="<?php echo $interview_time; ?>" required>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Interviewer / Evaluation Panel</label>
                <input type="text" name="interviewer" class="form-control" value="<?php echo htmlspecialchars($interviewer); ?>" placeholder="e.g. Dr. Rajesh Kumar (CSE Dept) & HR Team">
            </div>

            <div class="form-group full-width">
                <label class="form-label">Interview Instructions / Notes</label>
                <textarea name="comments" class="form-control" rows="3" placeholder="Provide MS Teams meeting link or venue details..."><?php echo htmlspecialchars($comments); ?></textarea>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-calendar-check"></i> Schedule Interview</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../footer.php';
ob_end_flush();
?>