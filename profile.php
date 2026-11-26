<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * User Profile & Resume Upload Controller
 */
$page_title = "My Profile";
require_once __DIR__ . '/header.php';

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$error = '';
$profile = get_current_user_profile($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    
    if ($role === 'student') {
        $gpa = filter_var($_POST['gpa'] ?? 0, FILTER_VALIDATE_FLOAT);
        
        // Resume upload handling
        $resume_filename = $profile['resume'] ?? 'sample_resume.pdf';
        
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['resume']['tmp_name'];
            $file_name = $_FILES['resume']['name'];
            $file_size = $_FILES['resume']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if ($file_ext !== 'pdf') {
                $error = "Invalid file type. Only PDF documents are allowed for resumes.";
            } elseif ($file_size > 5 * 1024 * 1024) {
                $error = "Resume file size exceeds the 5 MB limit.";
            } else {
                $upload_dir = __DIR__ . '/uploads/resumes/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $new_filename = 'resume_' . ($profile['student_id'] ?? $user_id) . '_' . time() . '.pdf';
                $dest_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($file_tmp, $dest_path)) {
                    $resume_filename = $new_filename;
                } else {
                    $error = "Failed to save uploaded resume file.";
                }
            }
        }

        if (empty($error)) {
            if ($gpa < 0.0 || $gpa > 4.0) {
                $error = "GPA must be between 0.00 and 4.00.";
            } else {
                $update_stmt = $pdo->prepare("
                    UPDATE students 
                    SET name = ?, phone = ?, department = ?, gpa = ?, resume = ? 
                    WHERE user_id = ?
                ");
                $update_stmt->execute([$name, $phone, $department, $gpa, $resume_filename, $user_id]);
                set_flash_success("Profile updated successfully!");
                header("Location: profile.php");
                exit();
            }
        }
    } elseif ($role === 'faculty') {
        $update_stmt = $pdo->prepare("
            UPDATE faculty 
            SET name = ?, phone = ?, department = ? 
            WHERE user_id = ?
        ");
        $update_stmt->execute([$name, $phone, $department, $user_id]);
        set_flash_success("Faculty profile updated successfully!");
        header("Location: profile.php");
        exit();
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">My User Profile</h1>
        <p class="page-subtitle">Manage your personal information, contact details, and documents</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-edit"></i> Edit Profile Details</h3>
    </div>

    <form action="profile.php" method="POST" enctype="multipart/form-data" class="needs-validation">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Full Name <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($profile['name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address (Read-Only)</label>
                <input type="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly disabled>
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>" placeholder="9876543210">
            </div>

            <div class="form-group">
                <label class="form-label">Department / Branch</label>
                <input type="text" name="department" class="form-control" value="<?php echo htmlspecialchars($profile['department'] ?? ''); ?>" placeholder="e.g. Computer Science & Engineering">
            </div>

            <?php if ($role === 'student'): ?>
            <div class="form-group">
                <label class="form-label">Cumulative GPA (0.00 - 4.00)</label>
                <input type="number" step="0.01" min="0.00" max="4.00" name="gpa" class="form-control" value="<?php echo htmlspecialchars($profile['gpa'] ?? '0.00'); ?>" required>
            </div>

            <div class="form-group full-width">
                <label class="form-label">Upload / Update Resume (PDF Only, Max 5MB)</label>
                <input type="file" name="resume" accept=".pdf" class="form-control">
                <?php if (!empty($profile['resume'])): ?>
                    <p class="form-text">
                        Current Resume: <a href="<?php echo SITE_URL; ?>/uploads/resumes/<?php echo urlencode($profile['resume']); ?>" target="_blank"><i class="fas fa-file-pdf"></i> <?php echo htmlspecialchars($profile['resume']); ?></a>
                    </p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Profile Changes</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
