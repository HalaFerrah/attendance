<?php
require_once __DIR__.'/../includes/auth.php'; require_role(ROLE_ADMIN);
$pdo = db();
$id = (int)($_POST['id'] ?? 0);
try {
    $pdo->prepare("DELETE FROM users WHERE id=? AND role='student'")->execute([$id]);
} catch (Throwable $e) {
    require_once __DIR__.'/../config/logger.php';
    log_error('DEL_STUDENT', $e->getMessage());
}
header('Location: '.BASE_URL.'/admin/students.php');
