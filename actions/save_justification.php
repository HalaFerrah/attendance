<?php
require_once __DIR__.'/../includes/auth.php'; require_role(ROLE_STUDENT);
require_once __DIR__.'/../config/logger.php';
$pdo = db();

$session_id = (int)($_POST['session_id'] ?? 0);
$reason = trim($_POST['reason'] ?? '');
if (!$session_id || !$reason) {
    header('Location: '.BASE_URL.'/student/home.php?err=missing');
    exit;
}

$file_path = null;
if (!empty($_FILES['file']['name'])) {
    $f = $_FILES['file'];
    if ($f['size'] > UPLOAD_MAX_SIZE) {
        header('Location: '.BASE_URL."/student/submit_justification.php?session=$session_id&err=size");
        exit;
    }
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['pdf','jpg','jpeg','png'])) {
        header('Location: '.BASE_URL."/student/submit_justification.php?session=$session_id&err=type");
        exit;
    }
    $dir = __DIR__ . '/../storage/justifications';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $fname = 'J'.user()['id'].'_S'.$session_id.'_'.time().'.'.$ext;
    $dest = $dir.'/'.$fname;
    if (!move_uploaded_file($f['tmp_name'], $dest)) {
        log_error('JUSTIFY_UPLOAD', 'Failed to move uploaded file.');
    } else {
        $file_path = 'storage/justifications/'.$fname;
    }
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO justifications(student_id, session_id, status, reason_text, file_path, submitted_at)
        VALUES (?, ?, 'pending', ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
          status='pending', reason_text=VALUES(reason_text), file_path=VALUES(file_path), submitted_at=NOW()
    ");
    $stmt->execute([user()['id'], $session_id, $reason, $file_path]);
} catch (Throwable $e) {
    log_error('JUSTIFY_SAVE', $e->getMessage());
}
header('Location: '.BASE_URL.'/student/home.php?ok=1');
