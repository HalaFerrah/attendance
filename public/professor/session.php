<?php require_once __DIR__.'/../../includes/auth.php'; require_role(ROLE_PROFESSOR); $pdo = db();
$course_id = (int)($_GET['course'] ?? 0);
$group_id  = (int)($_GET['group'] ?? 0);

// Find latest open session (or last one)
$cur = $pdo->prepare("SELECT * FROM sessions WHERE course_id=? AND group_id=? ORDER BY session_date DESC LIMIT 1");
$cur->execute([$course_id,$group_id]);
$session = $cur->fetch();

if (!$session) {
  // auto-create session if none exists
  $ins = $pdo->prepare("INSERT INTO sessions(course_id,group_id,session_date,status) VALUES (?,?,CURDATE(),'open')");
  $ins->execute([$course_id,$group_id]);
  $cur->execute([$course_id,$group_id]);
  $session = $cur->fetch();
}

// Load students
$st = $pdo->prepare("
  SELECT u.id, u.full_name, u.username
  FROM enrollments e JOIN users u ON u.id=e.user_id
  WHERE e.group_id = ?
  ORDER BY u.full_name
");
$st->execute([$group_id]);
$students = $st->fetchAll();
?>
<?php include __DIR__.'/../../includes/header.php'; ?>
<section class="card">
  <h2 class="card-title">Session on <?= htmlspecialchars($session['session_date']) ?> — Status: <span class="pill <?= $session['status'] ?>"><?= $session['status'] ?></span></h2>

  <table class="table">
    <thead><tr><th>Student</th><th>Mark</th><th>Participation</th><th>Behavior</th></tr></thead>
    <tbody>
      <?php foreach ($students as $s): ?>
      <tr data-student="<?= $s['id'] ?>">
        <td><?= htmlspecialchars($s['full_name']) ?></td>
        <td>
          <div class="btn-group">
            <button class="btn-outline mark" data-status="present">Present</button>
            <button class="btn-outline mark" data-status="late">Late</button>
            <button class="btn-outline mark" data-status="absent">Absent</button>
          </div>
        </td>
        <td><input type="number" class="part" min="0" max="10" placeholder="0-10"></td>
        <td><input type="text" class="behav" placeholder="Notes"></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="actions">
    <button class="btn-primary" id="saveAll">Save attendance</button>
    <form method="post" action="<?= BASE_URL ?>/../actions/create_session.php" class="inline">
      <input type="hidden" name="course_id" value="<?= $course_id ?>">
      <input type="hidden" name="group_id" value="<?= $group_id ?>">
      <input type="hidden" name="close_prev" value="1">
      <button class="btn-outline" type="submit">Close session</button>
    </form>
  </div>
</section>

<script>
$(function(){
  $('.mark').on('click', function(){
    const row = $(this).closest('tr');
    row.find('.mark').removeClass('active');
    $(this).addClass('active');
  });
  $('#saveAll').on('click', function(){
    const sessionId = <?= (int)$session['id'] ?>;
    const payload = [];
    $('tbody tr').each(function(){
      const sid = $(this).data('student');
      const status = $(this).find('.mark.active').data('status') || null;
      const part = $(this).find('.part').val() || null;
      const behav = $(this).find('.behav').val() || null;
      if (status) {
        payload.push({student_id: sid, status, participation_score: part, behavior_notes: behav});
      }
    });
    $.ajax({
      url: '<?= BASE_URL ?>/../actions/mark_attendance.php',
      method: 'POST',
      data: { session_id: sessionId, rows: JSON.stringify(payload) }
    }).done(function(){
      alert('Saved!');
      location.reload();
    }).fail(function(){
      alert('Error saving. Try again.');
    });
  });
});
</script>
<?php include __DIR__.'/../../includes/footer.php'; ?>
