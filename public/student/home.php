<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_STUDENT); $pdo = db(); ?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="grid">
  <div class="card full">
    <h2 class="card-title">My courses</h2>
    <div class="card-content">
      <?php
      $stmt = $pdo->prepare("
        SELECT c.id, c.code, c.name, g.id AS group_id, g.name AS group_name
        FROM enrollments e
        JOIN groups g ON g.id = e.group_id
        JOIN courses c ON c.id = g.course_id
        WHERE e.user_id = ?
        ORDER BY c.code, g.name
      ");
      $stmt->execute([user()['id']]);
      $rows = $stmt->fetchAll();
      if (!$rows): ?>
        <p class="muted">No enrollments yet.</p>
      <?php else: ?>
        <div class="cards">
          <?php foreach ($rows as $r): ?>
            <a class="card link-card" href="<?= BASE_URL ?>/student/course.php?course=<?= $r['id'] ?>&group=<?= $r['group_id'] ?>">
              <h3><?= htmlspecialchars($r['code']) ?> — <?= htmlspecialchars($r['name']) ?></h3>
              <p class="muted">Group: <?= htmlspecialchars($r['group_name']) ?></p>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
