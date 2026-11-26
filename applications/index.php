<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Applications List & Management
 */
$page_title = "Applications Directory";
require_once __DIR__ . '/../header.php';

$role = $_SESSION['role'];
$status_filter = sanitize($_GET['status'] ?? '');

$params = [];
if ($role === 'student') {
    $student_id = $current_user['student_id'] ?? 0;
    $sql = "
        SELECT a.*, i.title AS internship_title, i.stipend, i.location, c.name AS company_name
        FROM applications a
        INNER JOIN internships i ON a.internship_id = i.internship_id
        INNER JOIN companies c ON i.company_id = c.company_id
        WHERE a.student_id = ?
    ";
    $params[] = $student_id;
} else {
    $sql = "
        SELECT a.*, s.name AS student_name, s.email AS student_email, s.gpa, s.department,
               i.title AS internship_title, c.name AS company_name
        FROM applications a
        INNER JOIN students s ON a.student_id = s.student_id
        INNER JOIN internships i ON a.internship_id = i.internship_id
        INNER JOIN companies c ON i.company_id = c.company_id
        WHERE 1=1
    ";
}

if (!empty($status_filter)) {
    $sql .= " AND a.status = ?";
    $params[] = $status_filter;
}

$sql .= " ORDER BY a.applied_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Internship Applications</h1>
        <p class="page-subtitle">Track, review, and manage application submissions</p>
    </div>
</div>

<!-- STATUS FILTER BUTTONS -->
<div class="card" style="padding: 15px; margin-bottom: 20px;">
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="index.php" class="btn <?php echo empty($status_filter) ? 'btn-primary' : 'btn-secondary'; ?> btn-sm">All Applications</a>
        <a href="index.php?status=pending" class="btn <?php echo ($status_filter === 'pending') ? 'btn-warning' : 'btn-secondary'; ?> btn-sm">Pending</a>
        <a href="index.php?status=shortlisted" class="btn <?php echo ($status_filter === 'shortlisted') ? 'btn-primary' : 'btn-secondary'; ?> btn-sm">Shortlisted</a>
        <a href="index.php?status=accepted" class="btn <?php echo ($status_filter === 'accepted') ? 'btn-success' : 'btn-secondary'; ?> btn-sm">Accepted / Hired</a>
        <a href="index.php?status=rejected" class="btn <?php echo ($status_filter === 'rejected') ? 'btn-danger' : 'btn-secondary'; ?> btn-sm">Rejected</a>
        <a href="index.php?status=withdrawn" class="btn <?php echo ($status_filter === 'withdrawn') ? 'btn-secondary' : 'btn-secondary'; ?> btn-sm">Withdrawn</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>App ID</th>
                    <?php if ($role !== 'student'): ?><th>Student Name</th><th>GPA & Branch</th><?php endif; ?>
                    <th>Internship Position</th>
                    <th>Company</th>
                    <th>Applied Date</th>
                    <th>Resume</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($applications)): ?>
                    <tr><td colspan="8" style="text-align: center; color: var(--gray-500);">No applications found.</td></tr>
                <?php else: ?>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>#APP-<?php echo $app['application_id']; ?></td>
                            <?php if ($role !== 'student'): ?>
                                <td>
                                    <strong><?php echo htmlspecialchars($app['student_name']); ?></strong>
                                    <div style="font-size: 12px; color: var(--gray-500);"><?php echo htmlspecialchars($app['student_email']); ?></div>
                                </td>
                                <td><strong>GPA <?php echo number_format($app['gpa'], 2); ?></strong> (<?php echo htmlspecialchars($app['department'] ?? 'General'); ?>)</td>
                            <?php endif; ?>
                            <td><strong><?php echo htmlspecialchars($app['internship_title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($app['applied_at'])); ?></td>
                            <td>
                                <a href="<?php echo SITE_URL; ?>/uploads/resumes/<?php echo urlencode($app['resume']); ?>" target="_blank" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-file-pdf"></i> Resume
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></span>
                            </td>
                            <td>
                                <?php if ($role === 'student'): ?>
                                    <?php if ($app['status'] === 'pending' || $app['status'] === 'shortlisted'): ?>
                                        <a href="delete.php?id=<?php echo $app['application_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Withdraw your application for this internship?');">
                                            <i class="fas fa-undo"></i> Withdraw
                                        </a>
                                    <?php else: ?>
                                        <span style="font-size: 12px; color: var(--gray-400);">No actions</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="edit.php?id=<?php echo $app['application_id']; ?>" class="btn btn-primary btn-sm"><i class="fas fa-tasks"></i> Review / Update</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
