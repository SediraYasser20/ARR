<?php require 'header.php';
$class_id = (int)($_GET['class_id'] ?? 0);
if ($class_id) {
  $class = $pdo->prepare('SELECT * FROM classes WHERE id=?'); $class->execute([$class_id]); $class = $class->fetch();
  echo '<h3>Sessions for '.h($class['name']).' <a class="btn" href="sessions_add.php?class_id='.$class_id.'">Add</a></h3>';
  $rows = $pdo->prepare('SELECT * FROM sessions WHERE class_id=? ORDER BY session_date DESC'); $rows->execute([$class_id]); $rows = $rows->fetchAll();
} else {
  echo '<h3>All Sessions <a class="btn" href="sessions_add.php">Add</a></h3>';
  $rows = $pdo->query('SELECT s.*, c.name as class_name FROM sessions s JOIN classes c ON c.id=s.class_id ORDER BY s.session_date DESC')->fetchAll();
}
?>
<table><thead><tr><th>التاريخ</th><th>الوقت</th><th>الصف</th><th>الإجراءات</th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr>
  <td><?=h($r['session_date'])?></td>
  <td><?=h(substr($r['start_time'],0,5))?> - <?= $r['end_time'] ? h(substr($r['end_time'],0,5)) : '' ?></td>
  <td><?=h($r['class_name'] ?? '')?></td>
  <td><a class="btn" href="attendance.php?id=<?= $r['id'] ?>">الحضور</a></td>
</tr>
<?php endforeach; ?></tbody></table>
<?php require 'footer.php'; ?>