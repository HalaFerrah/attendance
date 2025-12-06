<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_ADMIN); ?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="grid">
  <div class="card">
    <h2 class="card-title">Admin tools</h2>
    <ul class="list">
      <li><a class="link" href="<?= BASE_URL ?>/admin/students.php">Manage students</a></li>
      <li><a class="link" href="<?= BASE_URL ?>/admin/stats.php">View statistics</a></li>
      <li><a class="link" href="<?= BASE_URL ?>/admin/import.php">Import Progres list</a></li>
      <li><a class="link" href="<?= BASE_URL ?>/admin/export.php">Export Progres list</a></li>
    </ul>
  </div>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
