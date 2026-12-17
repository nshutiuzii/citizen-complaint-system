<?php
declare(strict_types=1);

define('APP_NAME', 'Citizen Complaint & Public Service Accountability System');
define('APP_SHORT_NAME', 'CCPS Rwanda');
define('BASE_URL', '/citizen-complaint-system');

define('DB_HOST', 'localhost');
define('DB_NAME', 'citizen_complaint_system');
define('DB_USER', 'root');
define('DB_PASS', '');

define('UPLOAD_DIR', __DIR__ . '/../uploads/complaints/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed. Ensure MySQL is running in XAMPP and database.sql is imported.');
}
