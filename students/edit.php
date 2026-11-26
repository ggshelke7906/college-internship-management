```php id="9wq2af"
<?php
ob_start();

/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Edit Student Details (Admin Only)
 */

$page_title = "Edit Student Profile";
require_once __DIR__ . '/../header.php';
require_role('admin');

$student_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);

if (!$student_id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    set_flash_error("Student record not found.");
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    $gpa = filter_var($_POST['gpa'] ?? 0, FILTER_VALIDATE_FLOAT);
    $status = sanitize($_POST['status'] ?? 'active');

    if (empty($name)) {

        $error = "Student name cannot be empty.";

    } elseif (!preg_match('/^\+91[6-9][0-9]{9}$/', $phone)) {

        $error = "Please enter a valid Indian mobile number in the format +919876543210.";

    } elseif ($gpa < 0.0 || $gpa > 4.0) {

        $error = "GPA must be between 0.00 and 4.00.";

    } else {

        $resume_filename = $student['resume'];

        // Handle optional file update
        if (
            isset($_FILES['resume']) &&
            $_FILES['resume']['error'] === UPLOAD_ERR_OK
        ) {

            $file_tmp = $_FILES['resume']['tmp_name'];
            $file_name = $_FILES['resume']['name'];
            $file_ext = strtolower(
                pathinfo($file_name, PATHINFO_EXTENSION)
            );

            if (
                $file_ext === 'pdf' &&
                $_FILES['resume']['size'] <= 5 * 1024 * 1024
            ) {

                $new_filename =
                    'resume_' .
                    $student_id .
                    '_' .
                    time() .
                    '.pdf';

                if (
                    move_uploaded_file(
                        $file_tmp,
                        __DIR__ . '/../uploads/resumes/' . $new_filename
                    )
                ) {
                    $resume_filename = $new_filename;
                }
            }
        }

        try {

            $pdo->beginTransaction();

            $update_stmt = $pdo->prepare("
                UPDATE students
                SET
                    name = ?,
                    phone = ?,
                    department = ?,
                    gpa = ?,
                    resume = ?,
                    status = ?
                WHERE student_id = ?
            ");

            $update_stmt->execute([
                $name,
                $phone,
                $department,
                $gpa,
                $resume_filename,
                $status,
                $student_id
            ]);

            // Update user status as well
            if ($student['user_id']) {

                $user_stmt = $pdo->prepare(
                    "UPDATE users SET status = ? WHERE user_id = ?"
                );

                $user_stmt->execute([
                    $status,
                    $student['user_id']
                ]);
            }

            $pdo->commit();

            set_flash_success(
                "Student profile for '{$name}' updated successfully."
            );

            header("Location: index.php");
            exit();

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<div class="page-header">

    <div>

        <h1 class="page-title">
            Edit Student Profile
        </h1>

        <p class="page-subtitle">
            Update student information for #<?php echo $student_id; ?>
        </p>

    </div>

</div>

<?php if (!empty($error)): ?>

    <div class="alert alert-danger">

        <i class="fas fa-exclamation-circle"></i>

        <?php echo htmlspecialchars($error); ?>

    </div>

<?php endif; ?>

<div class="card" style="max-width: 800px;">

    <form
        action="edit.php?id=<?php echo $student_id; ?>"
        method="POST"
        enctype="multipart/form-data"
        class="needs-validation"
    >

        <div class="form-grid">

            <!-- Full Name -->
            <div class="form-group">

                <label class="form-label">
                    Full Name
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($student['name']); ?>"
                    required
                >

            </div>


            <!-- Email -->
            <div class="form-group">

                <label class="form-label">
                    Email (Read-Only)
                </label>

                <input
                    type="email"
                    class="form-control"
                    value="<?php echo htmlspecialchars($student['email']); ?>"
                    readonly
                    disabled
                >

            </div>


            <!-- Phone -->
            <div class="form-group">

                <label class="form-label">
                    Phone Number
                    <span class="required">*</span>
                </label>

                <input
                    type="tel"
                    name="phone"
                    class="form-control"
                    value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>"
                    pattern="\+91[6-9][0-9]{9}"
                    minlength="13"
                    maxlength="13"
                    inputmode="tel"
                    required
                    placeholder="+919876543210"
                    title="Enter a valid Indian mobile number in the format +919876543210"
                >

                <small style="color: var(--gray-500);">
                    Format: +91 followed by 10-digit Indian mobile number
                </small>

            </div>


            <!-- Department -->
            <div class="form-group">

                <label class="form-label">
                    Department / Branch
                </label>

                <input
                    type="text"
                    name="department"
                    class="form-control"
                    value="<?php echo htmlspecialchars($student['department'] ?? ''); ?>"
                >

            </div>


            <!-- GPA -->
            <div class="form-group">

                <label class="form-label">
                    GPA (0.00 - 4.00)
                </label>

                <input
                    type="number"
                    step="0.01"
                    min="0.00"
                    max="4.00"
                    name="gpa"
                    class="form-control"
                    value="<?php echo htmlspecialchars($student['gpa'] ?? '0.00'); ?>"
                    required
                >

            </div>


            <!-- Account Status -->
            <div class="form-group">

                <label class="form-label">
                    Account Status
                </label>

                <select name="status" class="form-control">

                    <option
                        value="active"
                        <?php echo ($student['status'] === 'active') ? 'selected' : ''; ?>
                    >
                        Active
                    </option>

                    <option
                        value="inactive"
                        <?php echo ($student['status'] === 'inactive') ? 'selected' : ''; ?>
                    >
                        Inactive
                    </option>

                </select>

            </div>


            <!-- Resume -->
            <div class="form-group full-width">

                <label class="form-label">
                    Replace Resume PDF (Optional)
                </label>

                <input
                    type="file"
                    name="resume"
                    accept=".pdf"
                    class="form-control"
                >

                <?php if (!empty($student['resume'])): ?>

                    <small class="form-text">
                        Current File:
                        <?php echo htmlspecialchars($student['resume']); ?>
                    </small>

                <?php endif; ?>

            </div>

        </div>


        <!-- Buttons -->
        <div style="margin-top: 20px;">

            <button
                type="submit"
                class="btn btn-primary"
            >
                <i class="fas fa-save"></i>
                Save Changes
            </button>

            <a
                href="index.php"
                class="btn btn-secondary"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

<?php
require_once __DIR__ . '/../footer.php';
ob_end_flush();
?>
```

