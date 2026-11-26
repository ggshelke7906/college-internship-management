<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Submit Internship Feedback Form
 */
$page_title = "Submit Internship Feedback";
require_once __DIR__ . '/../header.php';

$role = $_SESSION['role'];
$error = '';

$companies = $pdo->query("SELECT company_id, name FROM companies WHERE status='active' ORDER BY name ASC")->fetchAll();
$students = $pdo->query("SELECT student_id, name FROM students WHERE status='active' ORDER BY name ASC")->fetchAll();

$rating = 5;
$comments = '';
$feedback_type = ($role === 'student') ? 'student_to_company' : (($role === 'faculty') ? 'faculty' : 'company_to_student');
$company_id = 0;
$student_id_target = ($role === 'student') ? ($current_user['student_id'] ?? 0) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $feedback_type = sanitize($_POST['feedback_type'] ?? 'student_to_company');
    $rating = filter_var($_POST['rating'] ?? 0, FILTER_VALIDATE_INT);
    $comments = sanitize($_POST['comments'] ?? '');
    $company_id = filter_var($_POST['company_id'] ?? 0, FILTER_VALIDATE_INT);
    $student_id_input = filter_var($_POST['student_id'] ?? 0, FILTER_VALIDATE_INT);

    // Structure survey answers if student survey fields filled
    $survey_culture = filter_var($_POST['survey_culture'] ?? 5, FILTER_VALIDATE_INT);
    $survey_mentorship = filter_var($_POST['survey_mentorship'] ?? 5, FILTER_VALIDATE_INT);
    $survey_tech = filter_var($_POST['survey_tech'] ?? 5, FILTER_VALIDATE_INT);
    $survey_env = filter_var($_POST['survey_env'] ?? 5, FILTER_VALIDATE_INT);

    if ($rating < 1 || $rating > 5) {
        $error = "Rating score must be between 1 and 5.";
    } elseif (empty($comments)) {
        $error = "Please provide feedback comments.";
    } else {
        $final_student_id = ($role === 'student') ? ($current_user['student_id'] ?? null) : ($student_id_input ?: null);

        // Append structured survey breakdown into comments for archival
        $full_comments = "Overall Rating: {$rating}/5 Stars.\n";
        $full_comments .= "Company Culture: {$survey_culture}/5 | Mentorship: {$survey_mentorship}/5 | Tech Learning: {$survey_tech}/5 | Work Environment: {$survey_env}/5\n\n";
        $full_comments .= "Comments: " . $comments;

        try {
            $stmt = $pdo->prepare("
                INSERT INTO feedback (student_id, company_id, feedback_type, rating, comments)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $final_student_id,
                $company_id ?: null,
                $feedback_type,
                $rating,
                $full_comments
            ]);

            set_flash_success("Thank you! Your feedback review has been recorded.");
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
        <h1 class="page-title">Submit Internship Feedback & Review</h1>
        <p class="page-subtitle">Rate work culture, mentorship quality, technical learning, and environment</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form action="add.php" method="POST" class="needs-validation">
        <input type="hidden" name="feedback_type" value="<?php echo htmlspecialchars($feedback_type); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Target Host Company</label>
                <select name="company_id" class="form-control">
                    <option value="0">-- Select Company --</option>
                    <?php foreach ($companies as $c): ?>
                        <option value="<?php echo $c['company_id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($role !== 'student'): ?>
            <div class="form-group">
                <label class="form-label">Target Student</label>
                <select name="student_id" class="form-control">
                    <option value="0">-- Select Student --</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?php echo $s['student_id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label">1. Company Culture (1 to 5 Stars)</label>
                <select name="survey_culture" class="form-control">
                    <option value="5">5 - Excellent & Inclusive</option>
                    <option value="4">4 - Very Good</option>
                    <option value="3">3 - Average</option>
                    <option value="2">2 - Needs Improvement</option>
                    <option value="1">1 - Poor</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">2. Mentorship Quality (1 to 5 Stars)</label>
                <select name="survey_mentorship" class="form-control">
                    <option value="5">5 - Highly Supportive Mentors</option>
                    <option value="4">4 - Good Guidance</option>
                    <option value="3">3 - Moderate</option>
                    <option value="2">2 - Minimal Guidance</option>
                    <option value="1">1 - No Support</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">3. Technical Learning & Growth (1 to 5 Stars)</label>
                <select name="survey_tech" class="form-control">
                    <option value="5">5 - Outstanding Real-World Projects</option>
                    <option value="4">4 - Good Hands-on Exposure</option>
                    <option value="3">3 - Moderate Learning</option>
                    <option value="2">2 - Basic Tasks</option>
                    <option value="1">1 - No Learning</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">4. Work Environment & Facilities (1 to 5 Stars)</label>
                <select name="survey_env" class="form-control">
                    <option value="5">5 - Great Infrastructure & Work-Life Balance</option>
                    <option value="4">4 - Good Facilities</option>
                    <option value="3">3 - Satisfactory</option>
                    <option value="2">2 - Subpar</option>
                    <option value="1">1 - Poor</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Overall Rating Score (1 to 5 Stars) <span class="required">*</span></label>
                <select name="rating" class="form-control" style="font-weight: 700; font-size: 16px;" required>
                    <option value="5">5 Stars - Outstanding Experience</option>
                    <option value="4">4 Stars - Very Good</option>
                    <option value="3">3 Stars - Average / Satisfactory</option>
                    <option value="2">2 Stars - Disappointing</option>
                    <option value="1">1 Star - Poor</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Detailed Review & Experience Comments <span class="required">*</span></label>
                <textarea name="comments" class="form-control" rows="5" required placeholder="Write a brief review of your internship experience, key learnings, and advice for future students..."><?php echo htmlspecialchars($comments); ?></textarea>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Post Feedback Review</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
