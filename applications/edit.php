```php
<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Update Application Status (Admin / Faculty)
 */

ob_start();

$page_title = "Review & Update Application";

require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$application_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);

if (!$application_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT a.*, 
           s.name AS student_name, 
           s.email AS student_email, 
           s.phone AS student_phone, 
           s.gpa, 
           s.department,
           i.title AS internship_title, 
           i.stipend, 
           c.name AS company_name
    FROM applications a
    INNER JOIN students s ON a.student_id = s.student_id
    INNER JOIN internships i ON a.internship_id = i.internship_id
    INNER JOIN companies c ON i.company_id = c.company_id
    WHERE a.application_id = ?
");

$stmt->execute([$application_id]);
$application = $stmt->fetch();

if (!$application) {
    set_flash_error("Application record not found.");
    header("Location: index.php");
    exit();
}

$error = '';

/* UPDATE APPLICATION STATUS */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = sanitize($_POST['status'] ?? 'pending');

    $allowed_statuses = [
        'pending',
        'shortlisted',
        'rejected',
        'accepted',
        'withdrawn'
    ];

    if (!in_array($status, $allowed_statuses)) {

        $error = "Invalid status selected.";

    } else {

        try {

            $update_stmt = $pdo->prepare("
                UPDATE applications 
                SET status = ? 
                WHERE application_id = ?
            ");

            $update_stmt->execute([
                $status,
                $application_id
            ]);

            set_flash_success(
                "Application #APP-{$application_id} status updated to '" .
                ucfirst($status) .
                "'."
            );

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
        <h1 class="page-title">
            Review Application #APP-<?php echo $application_id; ?>
        </h1>

        <p class="page-subtitle">
            Candidate:
            <?php echo htmlspecialchars($application['student_name']); ?>
            |
            Position:
            <?php echo htmlspecialchars($application['internship_title']); ?>
        </p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 340px; gap: 25px;">

    <!-- STATUS UPDATE FORM -->
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit"></i>
                Change Application Status
            </h3>
        </div>

        <form
            action="edit.php?id=<?php echo $application_id; ?>"
            method="POST"
        >

            <div class="form-group">

                <label class="form-label">
                    Application Status
                    <span class="required">*</span>
                </label>

                <select
                    name="status"
                    class="form-control"
                    style="font-weight: 600;"
                >

                    <option
                        value="pending"
                        <?php echo ($application['status'] === 'pending') ? 'selected' : ''; ?>
                    >
                        Pending Review
                    </option>

                    <option
                        value="shortlisted"
                        <?php echo ($application['status'] === 'shortlisted') ? 'selected' : ''; ?>
                    >
                        Shortlisted for Interview
                    </option>

                    <option
                        value="accepted"
                        <?php echo ($application['status'] === 'accepted') ? 'selected' : ''; ?>
                    >
                        Accepted / Selected for Offer
                    </option>

                    <option
                        value="rejected"
                        <?php echo ($application['status'] === 'rejected') ? 'selected' : ''; ?>
                    >
                        Rejected
                    </option>

                    <option
                        value="withdrawn"
                        <?php echo ($application['status'] === 'withdrawn') ? 'selected' : ''; ?>
                    >
                        Withdrawn
                    </option>

                </select>

            </div>

            <div style="margin-top: 20px; display: flex; gap: 10px;">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    <i class="fas fa-save"></i>
                    Save Application Status
                </button>

                <?php if ($application['status'] === 'shortlisted'): ?>

                    <a
                        href="<?php echo SITE_URL; ?>/interviews/add.php?application_id=<?php echo $application_id; ?>"
                        class="btn btn-success"
                    >
                        <i class="fas fa-calendar-plus"></i>
                        Schedule Interview
                    </a>

                <?php endif; ?>

                <a
                    href="index.php"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

            </div>

        </form>

        <hr style="margin: 25px 0; border: none; border-top: 1px solid var(--gray-200);">

        <h4>
            <i class="fas fa-quote-left"></i>
            Candidate Cover Letter
        </h4>

        <p
            style="background: var(--gray-50); padding: 15px; border-radius: var(--radius); color: var(--gray-700); margin-top: 10px; white-space: pre-line;"
        >
            <?php
            echo htmlspecialchars(
                $application['cover_letter'] ?? 'No cover letter submitted.'
            );
            ?>
        </p>

    </div>


    <!-- STUDENT SUMMARY CARD -->
    <div
        class="card"
        style="height: fit-content;"
    >

        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-user-graduate"></i>
                Student Profile
            </h3>

        </div>

        <div style="font-size: 14px; line-height: 1.6;">

            <p>
                <strong>Name:</strong>
                <?php echo htmlspecialchars($application['student_name']); ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo htmlspecialchars($application['student_email']); ?>
            </p>

            <p>
                <strong>Phone:</strong>
                <?php echo htmlspecialchars($application['student_phone'] ?? 'N/A'); ?>
            </p>

            <p>
                <strong>Department:</strong>
                <?php echo htmlspecialchars($application['department'] ?? 'N/A'); ?>
            </p>

            <p>
                <strong>GPA:</strong>

                <span class="badge badge-shortlisted">
                    <?php echo number_format($application['gpa'], 2); ?>
                    / 4.00
                </span>

            </p>

            <p>
                <strong>Qualifications:</strong>
                <?php echo htmlspecialchars($application['qualifications']); ?>
            </p>

            <p style="margin-top: 10px;">

                <a
                    href="<?php echo SITE_URL; ?>/uploads/resumes/<?php echo urlencode($application['resume']); ?>"
                    target="_blank"
                    class="btn btn-secondary btn-sm"
                    style="width: 100%;"
                >
                    <i class="fas fa-file-pdf"></i>
                    View Submitted Resume
                </a>

            </p>

        </div>

    </div>

</div>

<?php
require_once __DIR__ . '/../footer.php';
ob_end_flush();
?>
```
