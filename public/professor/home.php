<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_PROFESSOR); $pdo = db();
$p = user()['id'];
$stmt = $pdo->prepare("
  SELECT c.id AS course_id, c.code, c.name, g.id AS group_id, g.name AS group_name
  FROM courses c JOIN groups g ON g.course_id=c.id
  WHERE c.professor_id = ?
  ORDER BY c.code, g.name
");
$stmt->execute([$p]);
?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="grid">
  <div class="card full">
    <h2 class="card-title">My sessions</h2>
    <div class="cards">
      <?php foreach ($stmt as $row): ?>
        <div class="card">
          <h3><?= htmlspecialchars($row['code']) ?> — <?= htmlspecialchars($row['name']) ?></h3>
          <p class="muted">Group: <?= htmlspecialchars($row['group_name']) ?></p>
          <div class="actions">
            <form method="post" action="<?= BASE_URL ?>/../actions/create_session.php" class="inline">
              <input type="hidden" name="course_id" value="<?= $row['course_id'] ?>">
              <input type="hidden" name="group_id" value="<?= $row['group_id'] ?>">
              <button class="btn-primary small" type="submit">Open new session</button>
            </form>
            <a class="btn-outline small" href="<?= BASE_URL ?>/professor/session.php?course=<?= $row['course_id'] ?>&group=<?= $row['group_id'] ?>">Current/Recent</a>
            <a class="btn-outline small" href="<?= BASE_URL ?>/professor/summary.php?course=<?= $row['course_id'] ?>&group=<?= $row['group_id'] ?>">Summary</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
