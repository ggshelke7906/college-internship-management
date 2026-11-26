<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Students List & View (Admin & Faculty)
 */
$page_title = "Students Directory";
require_once __DIR__ . '/../header.php';
require_role(['admin', 'faculty']);

// Handle Search and Filter
$search = sanitize($_GET['search'] ?? '');
$dept_filter = sanitize($_GET['department'] ?? '');

$sql = "
    SELECT s.student_id, s.name, s.email, s.phone, s.department, s.gpa, s.resume, s.status, s.created_at, u.user_id
    FROM students s
    LEFT JOIN users u ON s.user_id = u.user_id
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (s.name LIKE ? OR s.email LIKE ? OR s.phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($dept_filter)) {
    $sql .= " AND s.department = ?";
    $params[] = $dept_filter;
}

$sql .= " ORDER BY s.student_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

// Fetch distinct departments for filter dropdown
$dept_stmt = $pdo->query("SELECT DISTINCT department FROM students WHERE department IS NOT NULL AND department != '' ORDER BY department ASC");
$departments = $dept_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Student Management</h1>
        <p class="page-subtitle">View, filter, register, and edit college student profiles</p>
    </div>
    <?php if ($_SESSION['role'] === 'admin'): ?>
    <div>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register New Student</a>
    </div>
    <?php endif; ?>
</div>

<!-- FILTER & SEARCH BAR -->
<div class="card" style="padding: 18px; margin-bottom: 20px;">
    <form method="GET" action="index.php" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
        <div style="flex: 1; min-width: 220px;">
            <input type="text" name="search" class="form-control" placeholder="Search by name, email or phone..." value="<?php echo htmlspecialchars($search); ?>">
        </div>

        <div style="min-width: 200px;">
            <select name="department" class="form-control">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?php echo htmlspecialchars($d); ?>" <?php echo ($dept_filter === $d) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($d); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        <a href="index.php" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</a>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <th>GPA</th>
                    <th>Resume</th>
                    <th>Status</th>
                    <?php if ($_SESSION['role'] === 'admin'): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="9" style="text-align: center; color: var(--gray-500);">No student records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $stu): ?>
                        <tr>
                            <td>#<?php echo $stu['student_id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($stu['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($stu['email']); ?></td>
                            <td><?php echo htmlspecialchars($stu['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($stu['department'] ?? 'Unassigned'); ?></td>
                            <td><strong><?php echo number_format($stu['gpa'], 2); ?></strong></td>
                            <td>
                                <?php if (!empty($stu['resume'])): ?>
                                    <a href="<?php echo SITE_URL; ?>/uploads/resumes/<?php echo urlencode($stu['resume']); ?>" target="_blank" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-file-pdf"></i> View PDF
                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--gray-400);">No PDF</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo ($stu['status'] === 'active') ? 'active' : 'archived'; ?>">
                                    <?php echo ucfirst($stu['status']); ?>
                                </span>
                            </td>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                            <td>
                                <a href="edit.php?id=<?php echo $stu['student_id']; ?>" class="btn btn-secondary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <?php if ($stu['status'] === 'active'): ?>
                                    <a href="delete.php?id=<?php echo $stu['student_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deactivate this student account?');" title="Deactivate"><i class="fas fa-user-slash"></i></a>
                                <?php else: ?>
                                    <a href="delete.php?id=<?php echo $stu['student_id']; ?>&action=activate" class="btn btn-success btn-sm" title="Activate"><i class="fas fa-user-check"></i></a>
                                <?php endif; ?>
                                <a href="delete.php?id=<?php echo $stu['student_id']; ?>&action=delete"
                                 class="btn btn-danger btn-sm"
                                 onclick="return confirm('PERMANENTLY delete this student? This cannot be undone.');"
                                 title="Delete">
                                 <i class="fas fa-trash"></i>
</a>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
