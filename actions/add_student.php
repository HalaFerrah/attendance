<?php
require_once __DIR__.'/../includes/auth.php'; require_role(ROLE_ADMIN);
$pdo = db();
$full_name = trim($_POST['full_name'] ?? '');
$username  = trim($_POST['username'] ?? '');
$password  = trim($_POST['password'] ?? '');
if (!$full_name || !$username || !$password) {
    header('Location: '.BASE_URL.'/admin/students.php?err=missing'); exit;
}
try {
    $pdo->prepare("INSERT INTO users(full_name, username, password_hash, role) VALUES (?,?,?, 'student')")
        ->execute([$full_name, $username, password_hash($password, PASSWORD_DEFAULT)]);
} catch (Throwable $e) {
    require_once __DIR__.'/../config/logger.php';
    log_error('ADD_STUDENT', $e->getMessage());
}
header('Location: '.BASE_URL.'/admin/students.php?ok=1');
