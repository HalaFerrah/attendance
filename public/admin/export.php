<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_ADMIN); $pdo = db();
$courses = $pdo->query("SELECT id, code, name FROM courses ORDER BY code")->fetchAll();
?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="card narrow">
  <h2 class="card-title">Export student list</h2>
  <form method="post" action="<?= BASE_URL ?>/../actions/generate_export.php" class="form-grid">
    <label>Course
      <select name="course_id" required>
        <?php foreach ($courses as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['code'].' — '.$c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Group name <input name="group_name" required></label>
    <button class="btn-primary" type="submit">Download CSV</button>
  </form>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
