<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_STUDENT); $pdo = db();
$course_id = (int)($_GET['course'] ?? 0);
$group_id  = (int)($_GET['group'] ?? 0);
// Course header
$c = $pdo->prepare("SELECT c.code,c.name,g.name AS group_name FROM courses c JOIN groups g ON g.course_id=c.id WHERE c.id=? AND g.id=?");
$c->execute([$course_id,$group_id]);
$meta = $c->fetch();
?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="card">
  <h2 class="card-title"><?= htmlspecialchars($meta['code'] ?? 'Course') ?> — <?= htmlspecialchars($meta['name'] ?? '') ?></h2>
  <p class="muted">Group: <?= htmlspecialchars($meta['group_name'] ?? '') ?></p>

  <h3>Attendance history</h3>
  <table class="table">
    <thead>
      <tr><th>Date</th><th>Status</th><th>Participation</th><th>Justification</th></tr>
    </thead>
    <tbody>
      <?php
      $stmt = $pdo->prepare("
        SELECT s.id AS session_id, s.session_date, a.status, a.participation_score, j.status AS justify_status
        FROM sessions s
        LEFT JOIN attendance a ON a.session_id = s.id AND a.student_id = ?
        LEFT JOIN justifications j ON j.session_id = s.id AND j.student_id = ?
        WHERE s.course_id = ? AND s.group_id = ?
        ORDER BY s.session_date DESC
      ");
      $stmt->execute([user()['id'], user()['id'], $course_id, $group_id]);
      foreach ($stmt as $row):
      ?>
        <tr>
          <td><?= htmlspecialchars($row['session_date']) ?></td>
          <td><span class="pill <?= $row['status'] ?>"><?= $row['status'] ?: '—' ?></span></td>
          <td><?= is_null($row['participation_score']) ? '—' : (int)$row['participation_score'] ?></td>
          <td>
            <?php if ($row['status'] === ATT_ABSENT): ?>
              <a class="btn-outline small" href="<?= BASE_URL ?>/student/submit_justification.php?session=<?= $row['session_id'] ?>">Submit</a>
            <?php else: ?>
              <?= $row['justify_status'] ?: '—' ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
