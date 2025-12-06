<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_STUDENT); $pdo = db();
$session_id = (int)($_GET['session'] ?? 0);
$s = $pdo->prepare("SELECT s.id, s.session_date, c.code, c.name FROM sessions s JOIN courses c ON c.id=s.course_id WHERE s.id=?");
$s->execute([$session_id]);
$session = $s->fetch();
?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="card narrow">
  <h2 class="card-title">Justification — <?= htmlspecialchars($session['code'] ?? '') ?> (<?= htmlspecialchars($session['session_date'] ?? '') ?>)</h2>
  <form class="form-grid" method="post" enctype="multipart/form-data" action="<?= BASE_URL ?>/../actions/save_justification.php">
    <input type="hidden" name="session_id" value="<?= $session_id ?>">
    <label>Reason
      <textarea name="reason" required rows="4" placeholder="Explain your absence"></textarea>
    </label>
    <label>Attach proof (PDF/JPG/PNG, max 10MB)
      <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required>
    </label>
    <button class="btn-primary" type="submit">Submit</button>
  </form>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
