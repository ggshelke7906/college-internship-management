<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Create / Post Internship Opportunity (Admin / Faculty)
 */
$page_title = "Post New Internship";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$error = '';
$company_id = 0;
$faculty_id = 0;
$title = '';
$description = '';
$domain = '';
$duration_weeks = 12;
$stipend = 20000.00;
$location = '';
$start_date = date('Y-m-d', strtotime('+30 days'));
$end_date = date('Y-m-d', strtotime('+120 days'));
$application_deadline = date('Y-m-d', strtotime('+20 days'));

// Get list of active companies
$companies = $pdo->query("SELECT company_id, name FROM companies WHERE status = 'active' ORDER BY name ASC")->fetchAll();
$faculty_members = $pdo->query("SELECT faculty_id, name FROM faculty WHERE status = 'active' ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = filter_var($_POST['company_id'] ?? 0, FILTER_VALIDATE_INT);
    $faculty_id = filter_var($_POST['faculty_id'] ?? 0, FILTER_VALIDATE_INT);
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $domain = sanitize($_POST['domain'] ?? '');
    $duration_weeks = filter_var($_POST['duration_weeks'] ?? 0, FILTER_VALIDATE_INT);
    $stipend = filter_var($_POST['stipend'] ?? 0, FILTER_VALIDATE_FLOAT);
    $location = sanitize($_POST['location'] ?? '');
    $start_date = sanitize($_POST['start_date'] ?? '');
    $end_date = sanitize($_POST['end_date'] ?? '');
    $application_deadline = sanitize($_POST['application_deadline'] ?? '');

    // Validations
    if (empty($title) || $company_id <= 0 || empty($start_date) || empty($end_date) || empty($application_deadline)) {
        $error = "Title, company, start date, end date, and deadline are required.";
    } elseif ($duration_weeks < 4 || $duration_weeks > 26) {
        $error = "Internship duration must be between 4 and 26 weeks.";
    } elseif (strtotime($start_date) >= strtotime($end_date)) {
        $error = "Internship start date must be strictly before end date.";
    } elseif (strtotime($application_deadline) > strtotime($start_date)) {
        $error = "Application deadline cannot be after the internship start date.";
    } else {
        // Automatically link current faculty member if applicable
        if ($_SESSION['role'] === 'faculty' && $faculty_id <= 0) {
            $fac_stmt = $pdo->prepare("SELECT faculty_id FROM faculty WHERE user_id = ?");
            $fac_stmt->execute([$_SESSION['user_id']]);
            $faculty_id = $fac_stmt->fetchColumn() ?: null;
        }

        try {
            $status = ($_SESSION['role'] === 'admin') ? 'approved' : 'approved';
            
            $stmt = $pdo->prepare("
                INSERT INTO internships (company_id, faculty_id, title, description, domain, duration_weeks, stipend, location, start_date, end_date, application_deadline, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $company_id,
                $faculty_id ?: null,
                $title,
                $description,
                $domain,
                $duration_weeks,
                $stipend,
                $location,
                $start_date,
                $end_date,
                $application_deadline,
                $status
            ]);

            set_flash_success("Internship opportunity '{$title}' posted successfully!");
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
        <h1 class="page-title">Post New Internship</h1>
        <p class="page-subtitle">Publish a new internship posting for student applications</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 900px;">
    <form action="add.php" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group full-width">
                <label class="form-label">Internship Title <span class="required">*</span></label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required placeholder="e.g. Full Stack Web Developer Intern">
            </div>

            <div class="form-group">
                <label class="form-label">Host Company <span class="required">*</span></label>
                <select name="company_id" class="form-control" required>
                    <option value="">-- Select Company --</option>
                    <?php foreach ($companies as $c): ?>
                        <option value="<?php echo $c['company_id']; ?>" <?php echo ($company_id === (int)$c['company_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Domain / Discipline</label>
                <input type="text" name="domain" class="form-control" value="<?php echo htmlspecialchars($domain); ?>" placeholder="Software Engineering, Data Science, IoT">
            </div>

            <div class="form-group">
                <label class="form-label">Duration in Weeks (4 to 26) <span class="required">*</span></label>
                <input type="number" min="4" max="26" name="duration_weeks" class="form-control" value="<?php echo $duration_weeks; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Monthly Stipend (₹ INR)</label>
                <input type="number" step="1000" name="stipend" class="form-control" value="<?php echo $stipend; ?>" placeholder="20000">
            </div>

            <div class="form-group">
                <label class="form-label">Work Location</label>
                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($location); ?>" placeholder="Bengaluru, Pune, or Remote">
            </div>

            <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="form-group">
                <label class="form-label">Assigned Faculty Coordinator</label>
                <select name="faculty_id" class="form-control">
                    <option value="0">-- None / Unassigned --</option>
                    <?php foreach ($faculty_members as $fm): ?>
                        <option value="<?php echo $fm['faculty_id']; ?>" <?php echo ($faculty_id === (int)$fm['faculty_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($fm['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label">Start Date <span class="required">*</span></label>
                <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">End Date <span class="required">*</span></label>
                <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Application Deadline <span class="required">*</span></label>
                <input type="date" name="application_deadline" class="form-control" value="<?php echo $application_deadline; ?>" required>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Description & Key Responsibilities</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Detail project responsibilities, required skills, and learning outcomes..."><?php echo htmlspecialchars($description); ?></textarea>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Publish Internship Posting</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
