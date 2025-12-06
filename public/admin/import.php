<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_ADMIN); ?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="card narrow">
  <h2 class="card-title">Import student list (Progres CSV)</h2>
  <p class="muted">CSV columns: code;group;full_name;username;password</p>
  <form method="post" enctype="multipart/form-data" action="<?= BASE_URL ?>/../actions/upload_import.php" class="form-grid">
    <label>Course code <input name="course_code" required></label>
    <label>Group name <input name="group_name" required></label>
    <label>CSV file <input type="file" name="file" accept=".csv" required></label>
    <button class="btn-primary" type="submit">Import</button>
  </form>
</section>
<?php include __DIR__.'/../../includes/footer.php'; ?>
