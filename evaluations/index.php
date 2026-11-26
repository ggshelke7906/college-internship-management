<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Performance Evaluations Directory
 */
$page_title = "Performance Evaluations";
require_once __DIR__ . '/../header.php';

$role = $_SESSION['role'];

if ($role === 'student') {
    $student_id = $current_user['student_id'] ?? 0;
    $sql = "
        SELECT e.*, s.name AS student_name, i.title AS internship_title, c.name AS company_name
        FROM evaluations e
        INNER JOIN applications a ON e.application_id = a.application_id
        INNER JOIN students s ON a.student_id = s.student_id
        INNER JOIN internships i ON a.internship_id = i.internship_id
        INNER JOIN companies c ON i.company_id = c.company_id
        WHERE a.student_id = ?
        ORDER BY e.evaluation_id DESC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$student_id]);
} else {
    $sql = "
        SELECT e.*, s.name AS student_name, s.department, i.title AS internship_title, c.name AS company_name
        FROM evaluations e
        INNER JOIN applications a ON e.application_id = a.application_id
        INNER JOIN students s ON a.student_id = s.student_id
        INNER JOIN internships i ON a.internship_id = i.internship_id
        INNER JOIN companies c ON i.company_id = c.company_id
        ORDER BY e.evaluation_id DESC
    ";
    $stmt = $pdo->query($sql);
}

$evaluations = $stmt->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Candidate Evaluations</h1>
        <p class="page-subtitle">Standardized scorecards evaluating technical & soft skills (1 to 5 Scale)</p>
    </div>
    <?php if ($role === 'admin' || $role === 'faculty'): ?>
    <div>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-star-half-alt"></i> Create Scorecard</a>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Eval ID</th>
                    <th>Candidate</th>
                    <th>Internship & Company</th>
                    <th>Tech Skills</th>
                    <th>Soft Skills</th>
                    <th>Teamwork</th>
                    <th>Overall Rating</th>
                    <th>Comments</th>
                    <?php if ($role === 'admin' || $role === 'faculty'): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($evaluations)): ?>
                    <tr><td colspan="9" style="text-align: center; color: var(--gray-500);">No evaluation scorecards submitted yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($evaluations as $ev): ?>
                        <tr>
                            <td>#EVAL-<?php echo $ev['evaluation_id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($ev['student_name']); ?></strong></td>
                            <td>
                                <strong><?php echo htmlspecialchars($ev['internship_title']); ?></strong>
                                <div style="font-size: 12px; color: var(--gray-500);"><?php echo htmlspecialchars($ev['company_name']); ?></div>
                            </td>
                            <td><span class="badge badge-shortlisted"><?php echo $ev['technical_skills']; ?> / 5</span></td>
                            <td><span class="badge badge-shortlisted"><?php echo $ev['soft_skills']; ?> / 5</span></td>
                            <td><span class="badge badge-shortlisted"><?php echo $ev['teamwork']; ?> / 5</span></td>
                            <td>
                                <strong style="color: #d97706; font-size: 16px;">
                                    <?php echo $ev['overall_rating']; ?> <i class="fas fa-star" style="font-size: 13px;"></i>
                                </strong>
                            </td>
                            <td><small><?php echo htmlspecialchars($ev['comments'] ?? 'No notes'); ?></small></td>
                            <?php if ($role === 'admin' || $role === 'faculty'): ?>
                            <td>
                                <a href="edit.php?id=<?php echo $ev['evaluation_id']; ?>" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                <?php if ($role === 'admin'): ?>
                                    <a href="delete.php?id=<?php echo $ev['evaluation_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this evaluation record?');"><i class="fas fa-trash"></i> Delete</a>
                                <?php endif; ?>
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
