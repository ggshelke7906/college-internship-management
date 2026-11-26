<?php
ob_start();
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Modify Candidate Evaluation Scorecard (Faculty / Admin)
 */
$page_title = "Edit Evaluation";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$evaluation_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$evaluation_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT e.*, s.name AS student_name, i.title AS internship_title, c.name AS company_name
    FROM evaluations e
    INNER JOIN applications a ON e.application_id = a.application_id
    INNER JOIN students s ON a.student_id = s.student_id
    INNER JOIN internships i ON a.internship_id = i.internship_id
    INNER JOIN companies c ON i.company_id = c.company_id
    WHERE e.evaluation_id = ?
");
$stmt->execute([$evaluation_id]);
$eval = $stmt->fetch();

if (!$eval) {
    set_flash_error("Evaluation record not found.");
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $technical_skills = filter_var($_POST['technical_skills'] ?? 0, FILTER_VALIDATE_INT);
    $soft_skills = filter_var($_POST['soft_skills'] ?? 0, FILTER_VALIDATE_INT);
    $punctuality = filter_var($_POST['punctuality'] ?? 0, FILTER_VALIDATE_INT);
    $teamwork = filter_var($_POST['teamwork'] ?? 0, FILTER_VALIDATE_INT);
    $learning_ability = filter_var($_POST['learning_ability'] ?? 0, FILTER_VALIDATE_INT);
    $overall_rating = filter_var($_POST['overall_rating'] ?? 0, FILTER_VALIDATE_INT);
    $comments = sanitize($_POST['comments'] ?? '');

    $ratings = [$technical_skills, $soft_skills, $punctuality, $teamwork, $learning_ability, $overall_rating];
    $invalid_rating = false;
    foreach ($ratings as $r) {
        if ($r < 1 || $r > 5) {
            $invalid_rating = true;
            break;
        }
    }

    if ($invalid_rating) {
        $error = "Ratings must be integers strictly between 1 and 5.";
    } else {
        try {
            $update_stmt = $pdo->prepare("
                UPDATE evaluations
                SET technical_skills = ?, soft_skills = ?, punctuality = ?, teamwork = ?, learning_ability = ?, overall_rating = ?, comments = ?
                WHERE evaluation_id = ?
            ");
            $update_stmt->execute([$technical_skills, $soft_skills, $punctuality, $teamwork, $learning_ability, $overall_rating, $comments, $evaluation_id]);

            set_flash_success("Evaluation scorecard #EVAL-{$evaluation_id} updated.");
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
        <h1 class="page-title">Edit Performance Scorecard</h1>
        <p class="page-subtitle">Candidate: <?php echo htmlspecialchars($eval['student_name']); ?> | Position: <?php echo htmlspecialchars($eval['internship_title']); ?></p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form action="edit.php?id=<?php echo $evaluation_id; ?>" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Technical Skills (1-5)</label>
                <select name="technical_skills" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($eval['technical_skills'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Soft Skills (1-5)</label>
                <select name="soft_skills" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($eval['soft_skills'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Punctuality (1-5)</label>
                <select name="punctuality" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($eval['punctuality'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Teamwork (1-5)</label>
                <select name="teamwork" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($eval['teamwork'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Learning Ability (1-5)</label>
                <select name="learning_ability" class="form-control" required>
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($eval['learning_ability'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Overall Rating (1-5)</label>
                <select name="overall_rating" class="form-control" required style="font-weight: 700;">
                    <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($eval['overall_rating'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Evaluator Comments</label>
                <textarea name="comments" class="form-control" rows="4"><?php echo htmlspecialchars($eval['comments'] ?? ''); ?></textarea>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Scorecard Changes</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . '/../footer.php';
ob_end_flush();
?>
