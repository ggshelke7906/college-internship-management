<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Add New Company (Admin / Faculty)
 */
$page_title = "Add Partner Company";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

$error = '';
$name = '';
$registration_number = '';
$location = '';
$contact_person = '';
$contact_email = '';
$contact_phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $registration_number = sanitize($_POST['registration_number'] ?? '');
    $location = sanitize($_POST['location'] ?? '');
    $contact_person = sanitize($_POST['contact_person'] ?? '');
    $contact_email = sanitize($_POST['contact_email'] ?? '');
    $contact_phone = sanitize($_POST['contact_phone'] ?? '');

    if (empty($name) || empty($registration_number)) {
        $error = "Company name and unique registration number are mandatory.";
    } else {
        // Validate uniqueness of registration_number
        $reg_stmt = $pdo->prepare("SELECT company_id FROM companies WHERE registration_number = ?");
        $reg_stmt->execute([$registration_number]);
        if ($reg_stmt->rowCount() > 0) {
            $error = "Company registration number must be unique. A company with this registration number already exists.";
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO companies (name, registration_number, location, contact_person, contact_email, contact_phone, status)
                    VALUES (?, ?, ?, ?, ?, ?, 'active')
                ");
                $stmt->execute([$name, $registration_number, $location, $contact_person, $contact_email, $contact_phone]);

                set_flash_success("Company '{$name}' registered successfully!");
                header("Location: index.php");
                exit();
            } catch (Exception $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Add Partner Company</h1>
        <p class="page-subtitle">Register a company profile for posting internships</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form action="add.php" method="POST" class="needs-validation">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Company Name <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required placeholder="e.g. Tata Consultancy Services">
            </div>

            <div class="form-group">
                <label class="form-label">Registration Number (CIN / GST / Reg. No) <span class="required">*</span></label>
                <input type="text" name="registration_number" class="form-control" value="<?php echo htmlspecialchars($registration_number); ?>" required placeholder="CIN-L72200MH1995PLC085601">
            </div>

            <div class="form-group">
                <label class="form-label">Location / Corporate HQ</label>
                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($location); ?>" placeholder="e.g. Mumbai / Bengaluru / Remote">
            </div>

            <div class="form-group">
                <label class="form-label">Contact Person Name</label>
                <input type="text" name="contact_person" class="form-control" value="<?php echo htmlspecialchars($contact_person); ?>" placeholder="e.g. Sanjay Deshmukh">
            </div>

            <div class="form-group">
                <label class="form-label">Contact Email Address</label>
                <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($contact_email); ?>" placeholder="hr@company.com">
            </div>

            <div class="form-group">
                <label class="form-label">Contact Phone Number</label>
                <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($contact_phone); ?>" placeholder="02267789000">
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Save Company Record</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
