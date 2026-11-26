<?php
ob_start();
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Add Candidate Evaluation Scorecard (Faculty / Admin)
 */
$page_title = "Evaluate Candidate";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$application_id = filter_var($_GET['application_id'] ?? ($_POST['application_id'] ?? 0), FILTER_VALIDATE_INT);

// Fetch applications eligible for evaluation
$apps_stmt = $pdo->query("
    SELECT a.application_id, s.name AS student_name, i.title AS internship_title, c.name AS company_name
    FROM applications a
    INNER JOIN students s ON a.student_id = s.student_id
    INNER JOIN internships i ON a.internship_id = i.internship_id
    INNER JOIN companies c ON i.company_id = c.company_id
    ORDER BY a.application_id DESC
");
$applications = $apps_stmt->fetchAll();

$error = '';
$technical_skills = 5;
$soft_skills = 5;
$punctuality = 5;
$teamwork = 5;
$learning_ability = 5;
$overall_rating = 5;
$comments = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $application_id = filter_var($_POST['application_id'] ?? 0, FILTER_VALIDATE_INT);
    $technical_skills = filter_var($_POST['technical_skills'] ?? 0, FILTER_VALIDATE_INT);
    $soft_skills = filter_var($_POST['soft_skills'] ?? 0, FILTER_VALIDATE_INT);
    $punctuality = filter_var($_POST['punctuality'] ?? 0, FILTER_VALIDATE_INT);
    $teamwork = filter_var($_POST['teamwork'] ?? 0, FILTER_VALIDATE_INT);
    $learning_ability = filter_var($_POST['learning_ability'] ?? 0, FILTER_VALIDATE_INT);
    $overall_rating = filter_var($_POST['overall_rating'] ?? 0, FILTER_VALIDATE_INT);
    $comments = sanitize($_POST['comments'] ?? '');

    // Server-side rating validations (Must be 1 to 5)
    $ratings = [$technical_skills, $soft_skills, $punctuality, $teamwork, $learning_ability, $overall_rating];
    $invalid_rating = false;
    foreach ($ratings as $r) {
        if ($r < 1 || $r > 5) {
            $invalid_rating = true;
            break;
        }
    }

    if ($application_id <= 0) {
        $error = "Please select a student application to evaluate.";
    } elseif ($invalid_rating) {
        $error = "All evaluation ratings must be integers strictly between 1 and 5.";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO evaluations (application_id, technical_skills, soft_skills, punctuality, teamwork, learning_ability, overall_rating, comments)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$application_id, $technical_skills, $soft_skills, $punctuality, $teamwork, $learning_ability, $overall_rating, $comments]);

            set_flash_success("Evaluation scorecard submitted successfully!");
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
        <h1 class="page-title">Create Performance Evaluation</h1>
        <p class="page-subtitle">Standardized candidate assessment score card (Rating scale: 1 to 5)</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form action="add.php" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group full-width">
                <label class="form-label">Student Application <span class="required">*</span></label>
                <select name="application_id" class="form-control" required>
                    <option value="">-- Select Candidate Application --</option>
                    <?php foreach ($applications as $app): ?>
                        <option value="<?php echo $app['application_id']; ?>" <?php echo ($application_id === (int)$app['application_id']) ? 'selected' : ''; ?>>
                            #APP-<?php echo $app['application_id']; ?> | <?php echo htmlspecialchars($app['student_name']); ?> - <?php echo htmlspecialchars($app['internship_title']); ?> (<?php echo htmlspecialchars($app['company_name']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Technical Skills (1 to 5) <span class="required">*</span></label>
                <select name="technical_skills" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($technical_skills == $i) ? 'selected' : ''; ?>><?php echo $i; ?> Star<?php echo $i>1?'s':''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Soft Skills & Communication (1 to 5) <span class="required">*</span></label>
                <select name="soft_skills" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($soft_skills == $i) ? 'selected' : ''; ?>><?php echo $i; ?> Star<?php echo $i>1?'s':''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Punctuality & Discipline (1 to 5) <span class="required">*</span></label>
                <select name="punctuality" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($punctuality == $i) ? 'selected' : ''; ?>><?php echo $i; ?> Star<?php echo $i>1?'s':''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Teamwork & Collaboration (1 to 5) <span class="required">*</span></label>
                <select name="teamwork" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($teamwork == $i) ? 'selected' : ''; ?>><?php echo $i; ?> Star<?php echo $i>1?'s':''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Learning Ability & Adaptability (1 to 5) <span class="required">*</span></label>
                <select name="learning_ability" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($learning_ability == $i) ? 'selected' : ''; ?>><?php echo $i; ?> Star<?php echo $i>1?'s':''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Overall Performance Rating (1 to 5) <span class="required">*</span></label>
                <select name="overall_rating" class="form-control" required style="font-weight: 700;">
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($overall_rating == $i) ? 'selected' : ''; ?>><?php echo $i; ?> Star<?php echo $i>1?'s':''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Evaluator Remarks & Recommendations</label>
                <textarea name="comments" class="form-control" rows="4" placeholder="Detail candidate strengths, areas for technical improvement, and final placement recommendation..."><?php echo htmlspecialchars($comments); ?></textarea>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-check-circle"></i> Save Evaluation Scorecard</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../footer.php';
ob_end_flush();
?>
