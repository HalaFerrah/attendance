<?php
require_once __DIR__.'/../includes/auth.php'; require_role(ROLE_PROFESSOR);
$pdo = db();
$session_id = (int)($_POST['session_id'] ?? 0);
$rows = json_decode($_POST['rows'] ?? '[]', true);
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("
        INSERT INTO attendance(session_id, student_id, status, participation_score, behavior_notes, marked_at)
        VALUES (?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
          status=VALUES(status),
          participation_score=VALUES(participation_score),
          behavior_notes=VALUES(behavior_notes),
          marked_at=NOW()
    ");
    foreach ($rows as $r) {
        $stmt->execute([$session_id, (int)$r['student_id'], $r['status'], ($r['participation_score']!==null ? (int)$r['participation_score'] : null), $r['behavior_notes']]);
    }
    $pdo->commit();
    http_response_code(200);
} catch (Throwable $e) {
    $pdo->rollBack();
    require_once __DIR__.'/../config/logger.php';
    log_error('MARK_ATTEND', $e->getMessage());
    http_response_code(500);
}
