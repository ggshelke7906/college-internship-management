<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Sidebar Navigation Component
 */
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$role = $_SESSION['role'] ?? '';
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="sidebar-title">
            INTERN PORTAL
            <span>College Management</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="sidebar-label">Navigation</li>
        
        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/dashboard.php" class="sidebar-link <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <?php if ($role === 'admin' || $role === 'faculty'): ?>
        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/students/index.php" class="sidebar-link <?php echo ($current_dir === 'students') ? 'active' : ''; ?>">
                <i class="fas fa-user-graduate"></i>
                <span>Students</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if ($role === 'admin'): ?>
        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/faculty/index.php" class="sidebar-link <?php echo ($current_dir === 'faculty') ? 'active' : ''; ?>">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Faculty</span>
            </a>
        </li>
        <?php endif; ?>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/companies/index.php" class="sidebar-link <?php echo ($current_dir === 'companies') ? 'active' : ''; ?>">
                <i class="fas fa-building"></i>
                <span>Companies</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/internships/index.php" class="sidebar-link <?php echo ($current_dir === 'internships') ? 'active' : ''; ?>">
                <i class="fas fa-briefcase"></i>
                <span>Internships</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/applications/index.php" class="sidebar-link <?php echo ($current_dir === 'applications') ? 'active' : ''; ?>">
                <i class="fas fa-file-alt"></i>
                <span>Applications</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/interviews/index.php" class="sidebar-link <?php echo ($current_dir === 'interviews') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i>
                <span>Interviews</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/evaluations/index.php" class="sidebar-link <?php echo ($current_dir === 'evaluations') ? 'active' : ''; ?>">
                <i class="fas fa-star-half-alt"></i>
                <span>Evaluations</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/feedback/index.php" class="sidebar-link <?php echo ($current_dir === 'feedback') ? 'active' : ''; ?>">
                <i class="fas fa-comments"></i>
                <span>Feedback</span>
            </a>
        </li>

        <li class="sidebar-label">Analytics</li>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/reports/index.php" class="sidebar-link <?php echo ($current_dir === 'reports') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Reports</span>
            </a>
        </li>

        <li class="sidebar-label">Account</li>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/profile.php" class="sidebar-link <?php echo ($current_page === 'profile.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-cog"></i>
                <span>My Profile</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="<?php echo SITE_URL; ?>/logout.php" class="sidebar-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        College Internship Management v1.0
    </div>
</aside>
