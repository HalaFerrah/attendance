<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_ADMIN); $pdo = db();
$students = $pdo->query("SELECT id, full_name, username FROM users WHERE role='student' ORDER BY full_name")->fetchAll();
?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="card">
  <h2 class="card-title">Students</h2>
  <form class="form-grid" method="post" action="<?= BASE_URL ?>/../actions/add_student.php">
    <label>Full name <input name="full_name" required></label>
    <label>Username <input name="username" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn-primary" type="submit">Add student</button>
  </form>

  <table class="table">
    <thead><tr><th>Name</th><th>Username</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($students as $s): ?>
        <tr>
          <td><?= htmlspecialchars($s['full_name']) ?></td>
          <td><?= htmlspecialchars($s['username']) ?></td>
          <td>
            <form method="post" action="<?= BASE_URL ?>/../actions/remove_student.php" class="inline">
              <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
              <button class="btn-outline danger small" type="submit">Remove</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
