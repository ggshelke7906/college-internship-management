<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Dynamic Dashboard Controller & View
 */
$page_title = "Dashboard";
require_once __DIR__ . '/header.php';

$role = $_SESSION['role'];

// Fetch real SQL COUNT Statistics
$total_students = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'active'")->fetchColumn();
$total_companies = $pdo->query("SELECT COUNT(*) FROM companies WHERE status = 'active'")->fetchColumn();
$active_internships = $pdo->query("SELECT COUNT(*) FROM internships WHERE status = 'approved'")->fetchColumn();
$total_applications = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$accepted_applications = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'accepted'")->fetchColumn();
$upcoming_interviews = $pdo->query("SELECT COUNT(*) FROM interviews WHERE status = 'scheduled'")->fetchColumn();

// Fetch role-specific data tables
if ($role === 'student') {
    $student_id = $current_user['student_id'] ?? 0;
    
    // Student stats
    $my_apps_stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ?");
    $my_apps_stmt->execute([$student_id]);
    $my_apps_count = $my_apps_stmt->fetchColumn();

    $my_accepted_stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ? AND status = 'accepted'");
    $my_accepted_stmt->execute([$student_id]);
    $my_accepted_count = $my_accepted_stmt->fetchColumn();

    // Student Applications
    $apps_stmt = $pdo->prepare("
        SELECT a.application_id, a.status, a.applied_at, i.title AS internship_title, c.name AS company_name, i.stipend, i.location
        FROM applications a
        INNER JOIN internships i ON a.internship_id = i.internship_id
        INNER JOIN companies c ON i.company_id = c.company_id
        WHERE a.student_id = ?
        ORDER BY a.applied_at DESC LIMIT 5
    ");
    $apps_stmt->execute([$student_id]);
    $recent_applications = $apps_stmt->fetchAll();

    // Recommended Internships
    $rec_stmt = $pdo->prepare("
        SELECT i.internship_id, i.title, i.domain, i.stipend, i.location, i.application_deadline, c.name AS company_name
        FROM internships i
        INNER JOIN companies c ON i.company_id = c.company_id
        WHERE i.status = 'approved' AND i.application_deadline >= CURDATE()
        AND i.internship_id NOT IN (SELECT internship_id FROM applications WHERE student_id = ?)
        ORDER BY i.created_at DESC LIMIT 5
    ");
    $rec_stmt->execute([$student_id]);
    $available_internships = $rec_stmt->fetchAll();

} else {
    // Admin / Faculty Recent Applications
    $apps_query = "
        SELECT a.application_id, a.status, a.applied_at, s.name AS student_name, i.title AS internship_title, c.name AS company_name
        FROM applications a
        INNER JOIN students s ON a.student_id = s.student_id
        INNER JOIN internships i ON a.internship_id = i.internship_id
        INNER JOIN companies c ON i.company_id = c.company_id
        ORDER BY a.applied_at DESC LIMIT 6
    ";
    $recent_applications = $pdo->query($apps_query)->fetchAll();

    // Recent Interviews
    $int_query = "
        SELECT iv.interview_id, iv.interview_date, iv.interview_time, iv.interviewer, iv.status, s.name AS student_name, i.title AS internship_title
        FROM interviews iv
        INNER JOIN applications a ON iv.application_id = a.application_id
        INNER JOIN students s ON a.student_id = s.student_id
        INNER JOIN internships i ON a.internship_id = i.internship_id
        ORDER BY iv.interview_date ASC LIMIT 5
    ";
    $recent_interviews = $pdo->query($int_query)->fetchAll();
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Welcome back, <?php echo htmlspecialchars($current_user['name'] ?? 'User'); ?>! 👋</h1>
        <p class="page-subtitle">College Internship & Campus Placement Dashboard</p>
    </div>
    <div>
        <?php if ($role === 'student'): ?>
            <a href="<?php echo SITE_URL; ?>/internships/index.php" class="btn btn-primary">
                <i class="fas fa-search"></i> Browse Internships
            </a>
        <?php elseif ($role === 'faculty' || $role === 'admin'): ?>
            <a href="<?php echo SITE_URL; ?>/internships/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Post New Internship
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- STATS GRID -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-content">
            <span class="stat-value"><?php echo number_format($total_students); ?></span>
            <span class="stat-label">Total Active Students</span>
        </div>
        <div class="stat-icon icon-blue">
            <i class="fas fa-user-graduate"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-content">
            <span class="stat-value"><?php echo number_format($total_companies); ?></span>
            <span class="stat-label">Partner Companies</span>
        </div>
        <div class="stat-icon icon-green">
            <i class="fas fa-building"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-content">
            <span class="stat-value"><?php echo number_format($active_internships); ?></span>
            <span class="stat-label">Active Internships</span>
        </div>
        <div class="stat-icon icon-amber">
            <i class="fas fa-briefcase"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-content">
            <span class="stat-value"><?php echo number_format($total_applications); ?></span>
            <span class="stat-label">Total Applications</span>
        </div>
        <div class="stat-icon icon-purple">
            <i class="fas fa-file-alt"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-content">
            <span class="stat-value"><?php echo number_format($accepted_applications); ?></span>
            <span class="stat-label">Successful Placements</span>
        </div>
        <div class="stat-icon icon-cyan">
            <i class="fas fa-check-circle"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-content">
            <span class="stat-value"><?php echo number_format($upcoming_interviews); ?></span>
            <span class="stat-label">Scheduled Interviews</span>
        </div>
        <div class="stat-icon icon-rose">
            <i class="fas fa-calendar-alt"></i>
        </div>
    </div>
</div>

<?php if ($role === 'student'): ?>
<!-- STUDENT SPECIFIC DASHBOARD VIEW -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-signature"></i> My Recent Applications</h3>
        <a href="<?php echo SITE_URL; ?>/applications/index.php" class="btn btn-secondary btn-sm">View All Applications</a>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Internship Title</th>
                    <th>Company</th>
                    <th>Location</th>
                    <th>Stipend</th>
                    <th>Applied On</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_applications)): ?>
                    <tr><td colspan="7" style="text-align: center; color: var(--gray-500);">You have not applied for any internships yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent_applications as $app): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($app['internship_title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                            <td><?php echo htmlspecialchars($app['location']); ?></td>
                            <td>₹<?php echo number_format($app['stipend'], 2); ?>/mo</td>
                            <td><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                            <td><span class="badge badge-<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></span></td>
                            <td>
                                <a href="<?php echo SITE_URL; ?>/applications/index.php" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-star"></i> Recommended Internships For You</h3>
        <a href="<?php echo SITE_URL; ?>/internships/index.php" class="btn btn-secondary btn-sm">Search All Opportunities</a>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Position Title</th>
                    <th>Company</th>
                    <th>Domain</th>
                    <th>Stipend</th>
                    <th>Deadline</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($available_internships)): ?>
                    <tr><td colspan="6" style="text-align: center; color: var(--gray-500);">No new internships available at the moment.</td></tr>
                <?php else: ?>
                    <?php foreach ($available_internships as $intern): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($intern['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($intern['company_name']); ?></td>
                            <td><span class="badge badge-shortlisted"><?php echo htmlspecialchars($intern['domain']); ?></span></td>
                            <td>₹<?php echo number_format($intern['stipend'], 2); ?>/mo</td>
                            <td><?php echo date('M d, Y', strtotime($intern['application_deadline'])); ?></td>
                            <td>
                                <a href="<?php echo SITE_URL; ?>/applications/add.php?internship_id=<?php echo $intern['internship_id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-paper-plane"></i> Apply Now
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php else: ?>
<!-- ADMIN / FACULTY DASHBOARD VIEW -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clock"></i> Recent Student Applications</h3>
        <a href="<?php echo SITE_URL; ?>/applications/index.php" class="btn btn-secondary btn-sm">Manage All Applications</a>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Internship Title</th>
                    <th>Company</th>
                    <th>Applied Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_applications as $app): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($app['student_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($app['internship_title']); ?></td>
                        <td><?php echo htmlspecialchars($app['company_name']); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($app['applied_at'])); ?></td>
                        <td><span class="badge badge-<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></span></td>
                        <td>
                            <a href="<?php echo SITE_URL; ?>/applications/edit.php?id=<?php echo $app['application_id']; ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i> Status
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar-check"></i> Upcoming Interview Schedule</h3>
        <a href="<?php echo SITE_URL; ?>/interviews/index.php" class="btn btn-secondary btn-sm">Manage Interviews</a>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Candidate</th>
                    <th>Internship</th>
                    <th>Date & Time</th>
                    <th>Interviewer</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_interviews)): ?>
                    <tr><td colspan="6" style="text-align: center; color: var(--gray-500);">No upcoming interviews scheduled.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent_interviews as $int): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($int['student_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($int['internship_title']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($int['interview_date'])) . ' at ' . date('h:i A', strtotime($int['interview_time'])); ?></td>
                            <td><?php echo htmlspecialchars($int['interviewer']); ?></td>
                            <td><span class="badge badge-<?php echo $int['status']; ?>"><?php echo ucfirst($int['status']); ?></span></td>
                            <td>
                                <a href="<?php echo SITE_URL; ?>/interviews/edit.php?id=<?php echo $int['interview_id']; ?>" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-edit"></i> Update
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
