<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Feedback Directory & Reviews
 */
$page_title = "Feedback & Reviews";
require_once __DIR__ . '/../header.php';

$role = $_SESSION['role'];

if ($role === 'student') {
    $student_id = $current_user['student_id'] ?? 0;
    $stmt = $pdo->prepare("
        SELECT f.*, c.name AS company_name, s.name AS student_name
        FROM feedback f
        LEFT JOIN companies c ON f.company_id = c.company_id
        LEFT JOIN students s ON f.student_id = s.student_id
        WHERE f.student_id = ? OR f.feedback_type = 'student_to_company'
        ORDER BY f.feedback_id DESC
    ");
    $stmt->execute([$student_id]);
} else {
    $stmt = $pdo->query("
        SELECT f.*, c.name AS company_name, s.name AS student_name
        FROM feedback f
        LEFT JOIN companies c ON f.company_id = c.company_id
        LEFT JOIN students s ON f.student_id = s.student_id
        ORDER BY f.feedback_id DESC
    ");
}

$feedbacks = $stmt->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Feedback & Program Reviews</h1>
        <p class="page-subtitle">Student internship reviews and recruiter feedback ratings</p>
    </div>
    <div>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-comment-medical"></i> Submit Feedback</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Submitted By / Student</th>
                    <th>Company</th>
                    <th>Rating</th>
                    <th>Review Comments</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($feedbacks)): ?>
                    <tr><td colspan="7" style="text-align: center; color: var(--gray-500);">No feedback entries submitted yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($feedbacks as $fb): ?>
                        <tr>
                            <td>#FB-<?php echo $fb['feedback_id']; ?></td>
                            <td><span class="badge badge-shortlisted"><?php echo str_replace('_', ' ', strtoupper($fb['feedback_type'])); ?></span></td>
                            <td><strong><?php echo htmlspecialchars($fb['student_name'] ?? 'Anonymous / System'); ?></strong></td>
                            <td><?php echo htmlspecialchars($fb['company_name'] ?? 'N/A'); ?></td>
                            <td>
                                <strong style="color: #d97706; font-size: 15px;">
                                    <?php echo $fb['rating']; ?> <i class="fas fa-star" style="font-size: 12px;"></i>
                                </strong>
                            </td>
                            <td><?php echo htmlspecialchars($fb['comments']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($fb['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
