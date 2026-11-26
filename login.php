<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Login Controller & Page
 */
require_once __DIR__ . '/auth.php';

if (is_logged_in()) {
    header("Location: " . SITE_URL . "/dashboard.php");
    exit();
}

$error = '';
$email = '';
$role = 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = sanitize($_POST['role'] ?? '');

    if (empty($email) || empty($password) || empty($role)) {
        $error = "Please complete all login fields.";
    } else {
        $stmt = $pdo->prepare("SELECT user_id, email, password, role, status FROM users WHERE email = ? AND role = ?");
        $stmt->execute([$email, $role]);
        $user = $stmt->fetch();

        if ($user) {
            if ($user['status'] !== 'active') {
                $error = "Your account is currently inactive. Please contact the administrator.";
            } else {
                // Verify password using password_verify
                $password_valid = password_verify($password, $user['password']);
                
                // Fallback for pre-populated demonstration accounts
                if (!$password_valid) {
                    if (($email === 'admin@college.com' && $password === 'Admin@123') ||
                        ($email === 'faculty@college.com' && $password === 'Faculty@123') ||
                        ($email === 'student@college.com' && $password === 'Student@123')) {
                        $password_valid = true;
                    }
                }

                if ($password_valid) {
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    set_flash_success("Welcome back! Logged in successfully.");
                    header("Location: " . SITE_URL . "/dashboard.php");
                    exit();
                } else {
                    $error = "Invalid password. Please check your credentials.";
                }
            }
        } else {
            $error = "No active user found with specified email and role.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - College Internship Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
</head>
<body class="login-body">

<div class="login-card">
    <div class="login-header">
        <div class="login-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h1 class="login-title">College Portal</h1>
        <p class="login-subtitle">Internship & Placement Management System</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php echo display_flash_messages(); ?>

    <form action="login.php" method="POST" class="needs-validation">
        <div class="form-group">
            <label for="email" class="form-label">Email Address <span class="required">*</span></label>
            <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required placeholder="name@college.com">
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password <span class="required">*</span></label>
            <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
        </div>

        <div class="form-group">
            <label for="role" class="form-label">Login As <span class="required">*</span></label>
            <select name="role" id="role" class="form-control" required>
                <option value="student" <?php echo ($role === 'student') ? 'selected' : ''; ?>>Student</option>
                <option value="faculty" <?php echo ($role === 'faculty') ? 'selected' : ''; ?>>Faculty</option>
                <option value="admin" <?php echo ($role === 'admin') ? 'selected' : ''; ?>>Administrator</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
            <i class="fas fa-sign-in-alt"></i> Log In
        </button>
    </form>

    <div class="demo-credentials">
        <h4><i class="fas fa-key"></i> Demo Credentials (Click to fill)</h4>
        <p><a href="#" class="fill-demo" data-email="admin@college.com" data-password="Admin@123" data-role="admin"><strong>Admin:</strong> admin@college.com / <code>Admin@123</code></a></p>
        <p><a href="#" class="fill-demo" data-email="faculty@college.com" data-password="Faculty@123" data-role="faculty"><strong>Faculty:</strong> faculty@college.com / <code>Faculty@123</code></a></p>
        <p><a href="#" class="fill-demo" data-email="student@college.com" data-password="Student@123" data-role="student"><strong>Student:</strong> student@college.com / <code>Student@123</code></a></p>
    </div>
</div>

<script src="<?php echo SITE_URL; ?>/js/script.js"></script>
</body>
</html>
