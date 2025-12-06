<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__.'/../includes/auth.php';
include __DIR__.'/../includes/header.php';
?>
<?php include __DIR__.'/../includes/header.php'; ?>
<section class="card card-center narrow">
  <h1 class="card-title">Welcome back</h1>
  <p class="muted">Sign in to manage attendance.</p>
  <?php if (!empty($_GET['err'])): ?>
    <div class="alert danger">Please log in to continue.</div>
  <?php endif; ?>
  <form class="form-grid" method="post" action="<?= BASE_URL ?>/../actions/login.php">
    <label>Username
      <input name="username" required placeholder="e.g., h.benali">
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button class="btn-primary" type="submit">Login</button>
  </form>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>
<?php
header('Location: /attendance/public/index.php');
exit;
