<?php
require_once __DIR__.'/../includes/auth.php'; require_role(ROLE_ADMIN);
require_once __DIR__.'/../config/logger.php';
$pdo = db();

$course_code = trim($_POST['course_code'] ?? '');
$group_name  = trim($_POST['group_name'] ?? '');
if (!$course_code || !$group_name || empty($_FILES['file']['name'])) {
    header('Location: '.BASE_URL.'/admin/import.php?err=missing'); exit;
}

// store file
$dir = __DIR__ . '/../storage/imports';
if (!is_dir($dir)) @mkdir($dir, 0775, true);
$dest = $dir.'/import_'.time().'.csv';
if (!move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
    log_error('IMPORT_MOVE', 'Cannot move import file.');
    header('Location: '.BASE_URL.'/admin/import.php?err=upload'); exit;
}

// find or create course
$c = $pdo->prepare("SELECT id FROM courses WHERE code=?");
$c->execute([$course_code]);
$course_id = ($r = $c->fetch()) ? (int)$r['id'] : null;
if (!$course_id) {
    $pdo->prepare("INSERT INTO courses(code,name,professor_id) VALUES (?,?,NULL)")
        ->execute([$course_code, $course_code]);
    $course_id = (int)$pdo->lastInsertId();
}
// find or create group
$g = $pdo->prepare("SELECT id FROM groups WHERE course_id=? AND name=?");
$g->execute([$course_id,$group_name]);
$group_id = ($gr = $g->fetch()) ? (int)$gr['id'] : null;
if (!$group_id) {
    $pdo->prepare("INSERT INTO groups(course_id,name) VALUES (?,?)")->execute([$course_id,$group_name]);
    $group_id = (int)$pdo->lastInsertId();
}

// parse CSV
$h = fopen($dest, 'r');
$pdo->beginTransaction();
try {
    while (($line = fgetcsv($h, 0, ';')) !== false) {
        // Expected: code;group;full_name;username;password
        if (count($line) < 5) continue;
        [$codeCsv, $groupCsv, $full_name, $username, $password] = $line;
        // create user if not exists
        $u = $pdo->prepare("SELECT id FROM users WHERE username=?");
        $u->execute([$username]);
        $uid = ($ur = $u->fetch()) ? (int)$ur['id'] : null;
        if (!$uid) {
            $pdo->prepare("INSERT INTO users(full_name,username,password_hash,role) VALUES (?,?,?, 'student')")
                ->execute([$full_name, $username, password_hash($password, PASSWORD_DEFAULT)]);
            $uid = (int)$pdo->lastInsertId();
        }
        // enroll
        $pdo->prepare("INSERT IGNORE INTO enrollments(user_id, group_id) VALUES (?,?)")->execute([$uid, $group_id]);
    }
    $pdo->commit();
    fclose($h);
} catch (Throwable $e) {
    $pdo->rollBack();
    fclose($h);
    require_once __DIR__.'/../config/logger.php';
    log_error('IMPORT_PARSE', $e->getMessage());
}
header('Location: '.BASE_URL.'/admin/home.php?ok=import');
