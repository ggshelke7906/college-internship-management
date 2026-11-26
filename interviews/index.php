<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Interviews Schedule & Listing
 */
$page_title = "Interview Schedule";
require_once __DIR__ . '/../header.php';

$role = $_SESSION['role'];

if ($role === 'student') {
    $student_id = $current_user['student_id'] ?? 0;
    $sql = "
        SELECT iv.*, s.name AS student_name, i.title AS internship_title, c.name AS company_name
        FROM interviews iv
        INNER JOIN applications a ON iv.application_id = a.application_id
        INNER JOIN students s ON a.student_id = s.student_id
        INNER JOIN internships i ON a.internship_id = i.internship_id
        INNER JOIN companies c ON i.company_id = c.company_id
        WHERE a.student_id = ?
        ORDER BY iv.interview_date ASC, iv.interview_time ASC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$student_id]);
} else {
    $sql = "
        SELECT iv.*, s.name AS student_name, s.email AS student_email, i.title AS internship_title, c.name AS company_name
        FROM interviews iv
        INNER JOIN applications a ON iv.application_id = a.application_id
        INNER JOIN students s ON a.student_id = s.student_id
        INNER JOIN internships i ON a.internship_id = i.internship_id
        INNER JOIN companies c ON i.company_id = c.company_id
        ORDER BY iv.interview_date ASC, iv.interview_time ASC
    ";
    $stmt = $pdo->query($sql);
}

$interviews = $stmt->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Interview Schedules</h1>
        <p class="page-subtitle">Placement & internship technical interview calendar</p>
    </div>
    <?php if ($role === 'admin' || $role === 'faculty'): ?>
    <div>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-calendar-plus"></i> Schedule New Interview</a>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Candidate</th>
                    <th>Internship & Company</th>
                    <th>Date & Time</th>
                    <th>Interviewer</th>
                    <th>Result / Remark</th>
                    <th>Status</th>
                    <?php if ($role === 'admin' || $role === 'faculty'): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($interviews)): ?>
                    <tr><td colspan="8" style="text-align: center; color: var(--gray-500);">No interview rounds scheduled.</td></tr>
                <?php else: ?>
                    <?php foreach ($interviews as $int): ?>
                        <tr>
                            <td>#INT-<?php echo $int['interview_id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($int['student_name']); ?></strong></td>
                            <td>
                                <strong><?php echo htmlspecialchars($int['internship_title']); ?></strong>
                                <div style="font-size: 12px; color: var(--gray-500);"><?php echo htmlspecialchars($int['company_name']); ?></div>
                            </td>
                            <td>
                                <i class="far fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($int['interview_date'])); ?><br>
                                <i class="far fa-clock"></i> <?php echo date('h:i A', strtotime($int['interview_time'])); ?>
                            </td>
                            <td><?php echo htmlspecialchars($int['interviewer'] ?? 'Hiring Panel'); ?></td>
                            <td><?php echo htmlspecialchars($int['result'] ?? 'Pending evaluation'); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $int['status']; ?>"><?php echo ucfirst($int['status']); ?></span>
                            </td>
                            <?php if ($role === 'admin' || $role === 'faculty'): ?>
                            <td>
                                <a href="edit.php?id=<?php echo $int['interview_id']; ?>" class="btn btn-secondary btn-sm" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <?php if ($int['status'] === 'scheduled'): ?>
                                    <a href="delete.php?id=<?php echo $int['interview_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this interview?');" title="Cancel"><i class="fas fa-times-circle"></i> Cancel</a>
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
