```php
<?php
ob_start();

/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Add Faculty Member (Admin Only)
 */

$page_title = "Add Faculty Member";
require_once __DIR__ . '/../header.php';
require_role('admin');

$error = '';
$name = '';
$email = '';
$phone = '';
$department = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {

        $error = "Name, email, and password are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (!preg_match('/^\+91[6-9][0-9]{9}$/', $phone)) {

        $error = "Please enter a valid Indian mobile number in the format +919876543210.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 characters long.";

    } else {

        $check_stmt = $pdo->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );

        $check_stmt->execute([$email]);

        if ($check_stmt->rowCount() > 0) {

            $error = "An account with this email already exists.";

        } else {

            try {

                $pdo->beginTransaction();

                // Hash password
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_BCRYPT
                );

                // Create user account
                $user_stmt = $pdo->prepare("
                    INSERT INTO users
                    (email, password, role, status)
                    VALUES (?, ?, 'faculty', 'active')
                ");

                $user_stmt->execute([
                    $email,
                    $hashed_password
                ]);

                $user_id = $pdo->lastInsertId();

                // Create faculty record
                $fac_stmt = $pdo->prepare("
                    INSERT INTO faculty
                    (user_id, name, department, phone, email, status)
                    VALUES (?, ?, ?, ?, ?, 'active')
                ");

                $fac_stmt->execute([
                    $user_id,
                    $name,
                    $department,
                    $phone,
                    $email
                ]);

                $pdo->commit();

                set_flash_success(
                    "Faculty member '{$name}' created successfully!"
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
        <h1 class="page-title">Add Faculty Coordinator</h1>

        <p class="page-subtitle">
            Register a new faculty account for managing internships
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

    <form action="add.php" method="POST" class="needs-validation">

        <div class="form-grid">

            <!-- Faculty Name -->
            <div class="form-group">

                <label class="form-label">
                    Faculty Full Name
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($name); ?>"
                    required
                    placeholder="e.g. Dr. Rajesh Kumar"
                >

            </div>


            <!-- Email -->
            <div class="form-group">

                <label class="form-label">
                    Email Address
                    <span class="required">*</span>
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                    placeholder="faculty@college.com"
                >

            </div>


            <!-- Password -->
            <div class="form-group">

                <label class="form-label">
                    Initial Password
                    <span class="required">*</span>
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                    placeholder="Minimum 8 characters"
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
            <div class="form-group full-width">

                <label class="form-label">
                    Department
                </label>

                <input
                    type="text"
                    name="department"
                    class="form-control"
                    value="<?php echo htmlspecialchars($department); ?>"
                    placeholder="e.g. Computer Science & Engineering"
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
                Create Faculty Account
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
