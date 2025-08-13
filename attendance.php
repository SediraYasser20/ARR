<?php require 'header.php';
$id = (int)($_GET['id'] ?? 0); if (!$id) exit('Missing session id');
$st = $pdo->prepare('SELECT s.*, c.name as class_name FROM sessions s JOIN classes c ON c.id=s.class_id WHERE s.id=?'); $st->execute([$id]); $session=$st->fetch(); if(!$session) exit('لاt found');
$students = $pdo->prepare('SELECT st.* FROM students st JOIN class_student cs ON cs.student_id=st.id WHERE cs.class_id=? ORDER BY st.last_name, st.first_name'); $students->execute([$session['class_id']]); $students=$students->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->beginTransaction();
    $pdo->prepare('DELETE FROM attendance WHERE session_id=?')->execute([$id]);
    $ins = $pdo->prepare('INSERT INTO attendance (session_id,student_id,present,brought_costume,note) VALUES (?,?,?,?,?)');
    foreach($students as $s) {
        $sid = $s['id'];
        $present = isset($_POST['present'][$sid]) ? 1 : 0;
        $brought = isset($_POST['brought'][$sid]) ? 1 : 0;
        $note = $_POST['note'][$sid] ?? null;
        $ins->execute([$id,$sid,$present,$brought,$note]);
    }
    $pdo->commit();
    echo '<div style="color:green">حفظd</div>';
}
$map = []; $q=$pdo->prepare('SELECT * FROM attendance WHERE session_id=?'); $q->execute([$id]); foreach($q->fetchAll() as $a) $map[$a['student_id']] = $a;
?>
<h3>الحضور for <?=h($session['class_name'])?> on <?=h($session['session_date'])?></h3>
<form method="post"><table><thead><tr><th>الطالب</th><th>حاضر</th><th>Brought الزي الرياضي</th><th>لاte</th></tr></thead><tbody>
<?php foreach($students as $s): $mid=$map[$s['id']] ?? null; ?>
<tr>
  <td><?=h($s['first_name'].' '.$s['last_name'])?></td>
  <td><input type="checkbox" name="present[<?= $s['id'] ?>]" <?= $mid && $mid['present'] ? 'checked' : '' ?>></td>
  <td><input type="checkbox" name="brought[<?= $s['id'] ?>]" <?= $mid && $mid['brought_costume'] ? 'checked' : '' ?>></td>
  <td><input name="note[<?= $s['id'] ?>]" value="<?= h($mid['note'] ?? '') ?>"></td>
</tr>
<?php endforeach; ?></tbody></table><button type="submit">حفظ الحضور</button></form>
<?php require 'footer.php'; ?>