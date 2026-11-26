<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Global Page Header Component
 */
require_once __DIR__ . '/auth.php';
require_login();
$current_user = get_current_user_profile($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " - " : ""; ?>College Internship Management System</title>
    
    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
</head>
<body>
<div class="app-container">
    <?php include __DIR__ . '/sidebar.php'; ?>
    
    <div class="main-wrapper">
        <!-- TOP HEADER -->
        <header class="top-header">
            <button class="header-toggle" id="sidebarToggle" aria-label="Toggle Navigation Menu">
                <i class="fas fa-bars"></i>
            </button>

            <div class="header-search">
                <i class="fas fa-search"></i>
                <input type="text" id="tableSearch" placeholder="Search internships, students, records...">
            </div>

            <div class="header-user">
                <?php 
                $role = $_SESSION['role'];
                $badge_class = 'badge-student';
                if ($role === 'admin') $badge_class = 'badge-admin';
                if ($role === 'faculty') $badge_class = 'badge-faculty';
                ?>
                <span class="user-badge <?php echo $badge_class; ?>"><?php echo strtoupper($role); ?></span>
                
                <a href="<?php echo SITE_URL; ?>/profile.php" class="user-profile">
                    <div class="avatar">
                        <?php echo strtoupper(substr($current_user['name'] ?? 'U', 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <span class="user-name"><?php echo htmlspecialchars($current_user['name'] ?? 'User'); ?></span>
                        <span class="user-email"><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></span>
                    </div>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-secondary btn-sm" title="Logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </header>

        <!-- MAIN CONTENT CONTAINER -->
        <main class="content-body">
            <?php echo display_flash_messages(); ?>
