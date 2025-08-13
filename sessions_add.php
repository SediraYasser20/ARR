<?php require 'header.php';
$class_id = (int)($_GET['class_id'] ?? 0);
$classes = $pdo->query('SELECT * FROM classes ORDER BY name')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST') {
    $class_id = (int)$_POST['class_id']; $date=$_POST['session_date']; $start=$_POST['start_time']; $end=$_POST['end_time']; $notes=$_POST['notes'] ?? null;
    if (!$class_id || !$date || !$start) echo '<div style="color:red">Missing</div>'; else { $pdo->prepare('INSERT INTO sessions (class_id,session_date,start_time,end_time,notes) VALUES (?,?,?,?,?)')->execute([$class_id,$date,$start,$end,$notes]); header('Location: sessions_list.php?class_id='.$class_id); exit; }
}
?>
<h3>إضافة حصة</h3>
<form method="post">
  <label>الصف<br><select name="class_id"><?php foreach($classes as $c): ?><option value="<?= $c['id'] ?>" <?= $c['id']==$class_id ? 'selected' : '' ?>><?=h($c['name'])?></option><?php endforeach; ?></select></label><br>
  <label>التاريخ<br><input type="date" name="session_date" required></label><br>
  <label>Start<br><input type="time" name="start_time" required></label><br>
  <label>End<br><input type="time" name="end_time"></label><br>
  <label>الملاحظة<br><textarea name="notes"></textarea></label><br>
  <button type="submit">Create</button>
</form>
<?php require 'footer.php'; ?>