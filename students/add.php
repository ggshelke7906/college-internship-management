```php
<?php
ob_start();

/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Register/Add Student (Admin Only)
 */

$page_title = "Register Student";
require_once __DIR__ . '/../header.php';
require_role('admin');

$error = '';
$name = '';
$email = '';
$phone = '';
$department = '';
$gpa = '3.50';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    $gpa = filter_var($_POST['gpa'] ?? 0, FILTER_VALIDATE_FLOAT);
    $password = $_POST['password'] ?? '';

    // Validations
    if (empty($name) || empty($email) || empty($password)) {

        $error = "Name, email, and initial password are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif ($gpa < 0.0 || $gpa > 4.0) {

        $error = "GPA must be between 0.00 and 4.00.";

    } elseif (!preg_match('/^\+91[6-9][0-9]{9}$/', $phone)) {

        $error = "Please enter a valid Indian mobile number in the format +919876543210.";

    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {

        $error = "Password must be at least 8 characters long and contain uppercase, lowercase, and a number.";

    } else {

        // Check for existing email
        $check_stmt = $pdo->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );

        $check_stmt->execute([$email]);

        if ($check_stmt->rowCount() > 0) {

            $error = "Email address is already registered in the system.";

        } else {

            // Handle optional initial resume upload
            $resume_filename = 'sample_resume.pdf';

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
                        time() .
                        '_' .
                        rand(1000, 9999) .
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

                // 1. Insert into users table
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_BCRYPT
                );

                $user_stmt = $pdo->prepare("
                    INSERT INTO users
                    (email, password, role, status)
                    VALUES (?, ?, 'student', 'active')
                ");

                $user_stmt->execute([
                    $email,
                    $hashed_password
                ]);

                $user_id = $pdo->lastInsertId();

                // 2. Insert into students table
                $stu_stmt = $pdo->prepare("
                    INSERT INTO students
                    (user_id, name, email, phone, department, gpa, resume, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'active')
                ");

                $stu_stmt->execute([
                    $user_id,
                    $name,
                    $email,
                    $phone,
                    $department,
                    $gpa,
                    $resume_filename
                ]);

                $pdo->commit();

                set_flash_success(
                    "Student profile for '{$name}' created successfully!"
                );

                header("Location: index.php");
                exit();

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Register New Student</h1>

        <p class="page-subtitle">
            Create a student user account and academic profile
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
        action="add.php"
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
                    value="<?php echo htmlspecialchars($name); ?>"
                    required
                    placeholder="e.g. Aarav Sharma"
                >

            </div>


            <!-- Email -->
            <div class="form-group">

                <label class="form-label">
                    College Email Address
                    <span class="required">*</span>
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                    placeholder="student@college.com"
                >

            </div>


            <!-- Password -->
            <div class="form-group">

                <label class="form-label">
                    Initial Login Password
                    <span class="required">*</span>
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                    placeholder="Min 8 chars, 1 Upper, 1 Lower, 1 Num"
                >

                <small class="form-text">
                    Must be at least 8 chars with uppercase, lowercase & digit.
                </small>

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
                    value="<?php echo htmlspecialchars($phone); ?>"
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
                    value="<?php echo htmlspecialchars($department); ?>"
                    placeholder="Computer Science & Engineering"
                >

            </div>


            <!-- GPA -->
            <div class="form-group">

                <label class="form-label">
                    Cumulative GPA (0.00 to 4.00)
                </label>

                <input
                    type="number"
                    step="0.01"
                    min="0.00"
                    max="4.00"
                    name="gpa"
                    class="form-control"
                    value="<?php echo htmlspecialchars($gpa); ?>"
                    required
                >

            </div>


            <!-- Resume -->
            <div class="form-group full-width">

                <label class="form-label">
                    Upload Resume (PDF Only, Max 5MB)
                </label>

                <input
                    type="file"
                    name="resume"
                    accept=".pdf"
                    class="form-control"
                >

            </div>

        </div>


        <!-- Buttons -->
        <div style="margin-top: 20px;">

            <button
                type="submit"
                class="btn btn-primary"
            >
                <i class="fas fa-plus-circle"></i>
                Create Student Account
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

