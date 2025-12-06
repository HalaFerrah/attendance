<?php
require_once __DIR__.'/../includes/auth.php'; require_role(ROLE_PROFESSOR);
$pdo = db();
$course_id = (int)($_POST['course_id'] ?? 0);
$group_id  = (int)($_POST['group_id'] ?? 0);
$close_prev = (int)($_POST['close_prev'] ?? 0);

try {
    if ($close_prev) {
        $pdo->prepare("UPDATE sessions SET status='closed' WHERE course_id=? AND group_id=? AND status='open'")
            ->execute([$course_id,$group_id]);
    }
    $pdo->prepare("INSERT INTO sessions(course_id,group_id,session_date,status) VALUES (?,?,CURDATE(),'open')")
        ->execute([$course_id,$group_id]);
} catch (Throwable $e) {
    require_once __DIR__.'/../config/logger.php';
    log_error('CREATE_SESSION', $e->getMessage());
}
header('Location: '.BASE_URL."/professor/session.php?course=$course_id&group=$group_id");
