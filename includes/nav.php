<?php require_once __DIR__.'/auth.php'; $u = user(); ?>
<nav class="app-nav">
  <ul>
    <li><a href="<?= BASE_URL ?>/dashboard.php">Dashboard</a></li>
    <?php if ($u && $u['role']==='student'): ?>
      <li><a href="<?= BASE_URL ?>/student/home.php">My Courses</a></li>
    <?php endif; ?>
    <?php if ($u && $u['role']==='professor'): ?>
      <li><a href="<?= BASE_URL ?>/professor/home.php">Sessions</a></li>
    <?php endif; ?>
    <?php if ($u && $u['role']==='admin'): ?>
      <li><a href="<?= BASE_URL ?>/admin/home.php">Admin</a></li>
      <li><a href="<?= BASE_URL ?>/admin/stats.php">Statistics</a></li>
      <li><a href="<?= BASE_URL ?>/admin/students.php">Students</a></li>
    <?php endif; ?>
    <?php if ($u): ?>
      <li class="right"><span class="user-pill"><?= htmlspecialchars($u['full_name']) ?> (<?= $u['role'] ?>)</span></li>
      <li class="right"><a class="btn-outline" href="<?= BASE_URL ?>/logout.php">Logout</a></li>
    <?php else: ?>
      <li class="right"><a class="btn-outline" href="<?= BASE_URL ?>/index.php">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>
