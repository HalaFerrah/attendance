<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_ADMIN); $pdo = db();
$summary = $pdo->query("
  SELECT c.code, COUNT(s.id) AS sessions, SUM(a.status='present') AS total_present, SUM(a.status='absent') AS total_absent
  FROM courses c
  LEFT JOIN sessions s ON s.course_id=c.id
  LEFT JOIN attendance a ON a.session_id=s.id
  GROUP BY c.id, c.code
  ORDER BY c.code
")->fetchAll();
?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="card">
  <h2 class="card-title">Global statistics</h2>
  <div class="grid two">
    <div>
      <canvas id="courseChart" height="160"></canvas>
    </div>
    <div>
      <table class="table">
        <thead><tr><th>Course</th><th>Sessions</th><th>Present</th><th>Absent</th></tr></thead>
        <tbody>
          <?php foreach ($summary as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['code']) ?></td>
              <td><?= (int)$row['sessions'] ?></td>
              <td><?= (int)$row['total_present'] ?></td>
              <td><?= (int)$row['total_absent'] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= BASE_URL ?>/assets/js/charts.js"></script>
<script>
  const data = <?= json_encode($summary) ?>;
  renderCourseChart('courseChart', data);
</script>
<?php include __DIR__.'/../../includes/footer.php'; ?>
