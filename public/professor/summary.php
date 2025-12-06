<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_PROFESSOR); $pdo = db();
$course_id = (int)($_GET['course'] ?? 0);
$group_id  = (int)($_GET['group'] ?? 0);
?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="card">
  <h2 class="card-title">Attendance summary</h2>
  <table class="table">
    <thead><tr><th>Student</th><th>Present</th><th>Late</th><th>Absent</th><th>Avg. Participation</th></tr></thead>
    <tbody>
    <?php
      $q = $pdo->prepare("
        SELECT u.full_name,
          SUM(a.status='present') AS present_count,
          SUM(a.status='late') AS late_count,
          SUM(a.status='absent') AS absent_count,
          ROUND(AVG(a.participation_score),2) AS avg_part
        FROM enrollments e
        JOIN users u ON u.id=e.user_id
        LEFT JOIN attendance a ON a.student_id=u.id
        LEFT JOIN sessions s ON s.id=a.session_id
        WHERE e.group_id=? AND s.course_id=? AND s.group_id=?
        GROUP BY u.id, u.full_name
        ORDER BY u.full_name
      ");
      $q->execute([$group_id, $course_id, $group_id]);
      foreach ($q as $row):
    ?>
      <tr>
        <td><?= htmlspecialchars($row['full_name']) ?></td>
        <td><?= (int)$row['present_count'] ?></td>
        <td><?= (int)$row['late_count'] ?></td>
        <td><?= (int)$row['absent_count'] ?></td>
        <td><?= is_null($row['avg_part']) ? '—' : $row['avg_part'] ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
