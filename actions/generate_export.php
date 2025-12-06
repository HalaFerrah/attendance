<?php
require_once __DIR__.'/../includes/auth.php'; require_role(ROLE_ADMIN);
$pdo = db();
$course_id = (int)($_POST['course_id'] ?? 0);
$group_name = trim($_POST['group_name'] ?? '');

$g = $pdo->prepare("SELECT id FROM groups WHERE course_id=? AND name=?");
$g->execute([$course_id,$group_name]);
$gr = $g->fetch();
if (!$gr) { header('Location: '.BASE_URL.'/admin/export.php?err=group'); exit; }

$group_id = (int)$gr['id'];

$rows = $pdo->prepare("
  SELECT c.code AS course_code, g.name AS group_name, u.full_name, u.username
  FROM enrollments e
  JOIN users u ON u.id=e.user_id
  JOIN groups g ON g.id=e.group_id
  JOIN courses c ON c.id=g.course_id
  WHERE g.id=?
  ORDER BY u.full_name
");
$rows->execute([$group_id]);

$fname = 'exports/progres_'.time().'.csv';
$dir = __DIR__.'/../storage';
if (!is_dir($dir.'/exports')) @mkdir($dir.'/exports', 0775, true);
$fp = fopen($dir.'/'.$fname, 'w');
foreach ($rows as $r) {
    // code;group;full_name;username;password(blank)
    fputcsv($fp, [$r['course_code'], $r['group_name'], $r['full_name'], $r['username'], ''], ';');
}
fclose($fp);

// Download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="progres_export.csv"');
readfile($dir.'/'.$fname);
