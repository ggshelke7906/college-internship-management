<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Database Connection & Global Helper Settings
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'internship_management');
define('SITE_URL', 'http://localhost/college-internship-management');

try {
    // Attempt PDO connection to MySQL server
    $dsn = "mysql:host=" . DB_HOST . ";port=3307;charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);

    // Check if database exists, create if missing
    $stmt = $pdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("CREATE DATABASE `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `" . DB_NAME . "`");
        
        // Execute initial schema script if database was auto-created
        $sql_file = __DIR__ . '/sql/database.sql';
        if (file_exists($sql_file)) {
            $sql = file_get_contents($sql_file);
            $pdo->exec($sql);
        }
    } else {
        $pdo->exec("USE `" . DB_NAME . "`");
    }

} catch (PDOException $e) {
    die("<div style='font-family:sans-serif; padding:20px; background:#fff3f3; color:#b71c1c; border:1px solid #f5c6cb; margin:30px auto; max-width:600px; border-radius:8px;'>
        <h2>Database Connection Error</h2>
        <p>Could not connect to MySQL server. Please ensure XAMPP MySQL service is running.</p>
        <p><strong>Error Details:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
    </div>");
}
