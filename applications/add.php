```php
<?php
ob_start();

/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Student Application Submission Form
 */

$page_title = "Submit Internship Application";
require_once __DIR__ . '/../header.php';
require_role('student');

$student_id = $current_user['student_id'] ?? 0;

$internship_id = filter_var(
    $_GET['internship_id'] ?? ($_POST['internship_id'] ?? 0),
    FILTER_VALIDATE_INT
);

if (!$student_id) {
    set_flash_error("Please complete your student profile before applying.");
    header("Location: " . SITE_URL . "/profile.php");
    exit();
}

if (!$internship_id) {
    set_flash_error("No internship selected.");
    header("Location: " . SITE_URL . "/internships/index.php");
    exit();
}


// Fetch Internship details with validation checks
$stmt = $pdo->prepare("
    SELECT 
        i.*,
        c.name AS company_name,
        c.location AS company_location
    FROM internships i
    INNER JOIN companies c 
        ON i.company_id = c.company_id
    WHERE i.internship_id = ?
");

$stmt->execute([$internship_id]);
$internship = $stmt->fetch();

if (!$internship) {
    set_flash_error("Selected internship not found.");
    header("Location: " . SITE_URL . "/internships/index.php");
    exit();
}

$error = '';

$is_expired = (
    strtotime($internship['application_deadline']) <
    strtotime(date('Y-m-d'))
);


// 1. Check if Internship is approved
if ($internship['status'] !== 'approved') {
    $error = "This internship posting is currently closed or pending approval.";
}


// 2. Check if Application Deadline has passed
if ($is_expired) {
    $error = "The application deadline for this internship has passed ({$internship['application_deadline']}).";
}


// 3. Check if Student has already applied
$check_app = $pdo->prepare("
    SELECT application_id
    FROM applications
    WHERE student_id = ?
    AND internship_id = ?
");

$check_app->execute([
    $student_id,
    $internship_id
]);

if ($check_app->rowCount() > 0) {
    $error = "You have already submitted an application for this internship.";
}


$cover_letter = '';

$qualifications =
    "B.Tech " .
    ($current_user['department'] ?? 'Engineering') .
    ", GPA: " .
    number_format($current_user['gpa'] ?? 0, 2);


// Process application submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {

    $cover_letter = sanitize(
        $_POST['cover_letter'] ?? ''
    );

    $qualifications = sanitize(
        $_POST['qualifications'] ?? ''
    );


    // Default to student's profile resume
    $resume_filename =
        $current_user['resume'] ?? 'sample_resume.pdf';


    // Handle uploaded resume
    if (
        isset($_FILES['resume']) &&
        $_FILES['resume']['error'] === UPLOAD_ERR_OK
    ) {

        $file_tmp = $_FILES['resume']['tmp_name'];
        $file_name = $_FILES['resume']['name'];
        $file_size = $_FILES['resume']['size'];

        $file_ext = strtolower(
            pathinfo($file_name, PATHINFO_EXTENSION)
        );


        if ($file_ext !== 'pdf') {

            $error =
                "Invalid file format. Resume must be a PDF document.";

        } elseif ($file_size > 5 * 1024 * 1024) {

            $error =
                "Resume file size exceeds the 5 MB limit.";

        } else {

            $upload_dir =
                __DIR__ . '/../uploads/resumes/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }


            $new_filename =
                'app_resume_' .
                $student_id .
                '_' .
                time() .
                '.pdf';


            if (
                move_uploaded_file(
                    $file_tmp,
                    $upload_dir . $new_filename
                )
            ) {

                $resume_filename = $new_filename;
            }
        }
    }


    // Insert application
    if (empty($error)) {

        try {

            $insert_stmt = $pdo->prepare("
                INSERT INTO applications
                (
                    student_id,
                    internship_id,
                    resume,
                    cover_letter,
                    qualifications,
                    status
                )
                VALUES (?, ?, ?, ?, ?, 'pending')
            ");


            $insert_stmt->execute([
                $student_id,
                $internship_id,
                $resume_filename,
                $cover_letter,
                $qualifications
            ]);


            set_flash_success(
                "Application for '{$internship['title']}' submitted successfully!"
            );


            header("Location: index.php");
            exit();


        } catch (PDOException $e) {

            if ($e->getCode() == '23000') {

                $error =
                    "Duplicate Application: You have already applied for this internship.";

            } else {

                $error =
                    "Database Error: " .
                    $e->getMessage();
            }
        }
    }
}
?>

<div class="page-header">

    <div>

        <h1 class="page-title">
            Apply for Internship
        </h1>

        <p class="page-subtitle">
            Submit your application to
            <?php echo htmlspecialchars($internship['company_name']); ?>
        </p>

    </div>

</div>


<?php if (!empty($error)): ?>

    <div class="alert alert-danger">

        <i class="fas fa-exclamation-triangle"></i>

        <?php echo htmlspecialchars($error); ?>

    </div>

<?php endif; ?>


<div style="display: grid; grid-template-columns: 1fr 340px; gap: 25px;">

    <!-- APPLICATION FORM -->

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-paper-plane"></i>
                Application Form
            </h3>

        </div>


        <?php
        if (
            $error &&
            (
                $is_expired ||
                $internship['status'] !== 'approved' ||
                $check_app->rowCount() > 0
            )
        ):
        ?>

            <div style="padding: 20px; text-align: center;">

                <a
                    href="<?php echo SITE_URL; ?>/internships/index.php"
                    class="btn btn-secondary"
                >
                    <i class="fas fa-arrow-left"></i>
                    Back to Internships
                </a>

            </div>

        <?php else: ?>

            <form
                action="add.php?internship_id=<?php echo $internship_id; ?>"
                method="POST"
                enctype="multipart/form-data"
                class="needs-validation"
            >

                <input
                    type="hidden"
                    name="internship_id"
                    value="<?php echo $internship_id; ?>"
                >


                <!-- Applicant Name -->

                <div class="form-group">

                    <label class="form-label">
                        Applicant Name (Read-Only)
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?php echo htmlspecialchars($current_user['name']); ?>"
                        readonly
                        disabled
                    >

                </div>


                <!-- Qualifications -->

                <div class="form-group">

                    <label class="form-label">
                        Academic Qualifications & Background
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="qualifications"
                        class="form-control"
                        value="<?php echo htmlspecialchars($qualifications); ?>"
                        required
                    >

                </div>


                <!-- Resume -->

                <div class="form-group">

                    <label class="form-label">
                        Upload Resume PDF
                        (Mandatory, Max 5MB)
                        <span class="required">*</span>
                    </label>

                    <input
                        type="file"
                        name="resume"
                        accept=".pdf"
                        class="form-control"
                        <?php echo empty($current_user['resume']) ? 'required' : ''; ?>
                    >


                    <?php if (!empty($current_user['resume'])): ?>

                        <small class="form-text">

                            Defaulting to profile resume:
                            <strong>
                                <?php echo htmlspecialchars($current_user['resume']); ?>
                            </strong>

                            (Upload a file above to replace).

                        </small>

                    <?php endif; ?>

                </div>


                <!-- Cover Letter -->

                <div class="form-group">

                    <label class="form-label">
                        Cover Letter / Statement of Purpose
                    </label>

                    <textarea
                        name="cover_letter"
                        class="form-control"
                        rows="5"
                        placeholder="Explain why you are interested in this internship role and highlight relevant projects..."
                    ><?php echo htmlspecialchars($cover_letter); ?></textarea>

                </div>


                <!-- Buttons -->

                <div style="margin-top: 20px;">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <i class="fas fa-check-circle"></i>
                        Submit Application
                    </button>

                    <a
                        href="<?php echo SITE_URL; ?>/internships/index.php"
                        class="btn btn-secondary"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        <?php endif; ?>

    </div>


    <!-- POSITION DETAILS CARD -->

    <div
        class="card"
        style="height: fit-content;"
    >

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-briefcase"></i>

                Position Summary

            </h3>

        </div>


        <div style="font-size: 14px; line-height: 1.6;">

            <p>
                <strong>Title:</strong>
                <?php echo htmlspecialchars($internship['title']); ?>
            </p>

            <p>
                <strong>Company:</strong>
                <?php echo htmlspecialchars($internship['company_name']); ?>
            </p>

            <p>
                <strong>Domain:</strong>
                <?php echo htmlspecialchars($internship['domain']); ?>
            </p>

            <p>
                <strong>Stipend:</strong>
                ₹<?php echo number_format($internship['stipend'], 2); ?>
                / month
            </p>

            <p>
                <strong>Duration:</strong>
                <?php echo $internship['duration_weeks']; ?>
                Weeks
            </p>

            <p>
                <strong>Location:</strong>
                <?php echo htmlspecialchars($internship['location']); ?>
            </p>

            <p>

                <strong>Deadline:</strong>

                <span class="badge badge-warning">

                    <?php
                    echo date(
                        'M d, Y',
                        strtotime($internship['application_deadline'])
                    );
                    ?>

                </span>

            </p>


            <hr
                style="
                    margin: 15px 0;
                    border: none;
                    border-top: 1px solid var(--gray-200);
                "
            >


            <p>

                <strong>Description:</strong>
                <br>

                <small style="color: var(--gray-600);">

                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $internship['description'] ?? ''
                        )
                    );
                    ?>

                </small>

            </p>

        </div>

    </div>

</div>


<?php
require_once __DIR__ . '/../footer.php';
ob_end_flush();
?>
```


