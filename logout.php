<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    log_audit($pdo, current_user_id(), 'USER_LOGOUT', 'users', current_user_id(), 'User logged out');
}
$_SESSION = [];
session_destroy();
header('Location: ' . BASE_URL . '/index.php');
exit;
