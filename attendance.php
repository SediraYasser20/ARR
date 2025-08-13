<?php
require 'header.php';

$session_id = (int)($_GET['session_id'] ?? 0);
if (!$session_id) {
    // If no session is specified, show a list of recent sessions to choose from.
    echo '<h3>الرجاء اختيار جلسة لتسجيل الحضور</h3>';
    $sessions = $pdo->query('SELECT s.*, c.name as class_name FROM sessions s JOIN classes c ON c.id=s.class_id ORDER BY s.session_date DESC, s.start_time DESC LIMIT 10')->fetchAll();
    echo '<ul>';
    foreach ($sessions as $session) {
        echo '<li><a href="?session_id=' . $session['id'] . '">' . h($session['class_name']) . ' - ' . h($session['session_date']) . '</a></li>';
    }
    echo '</ul>';
    require 'footer.php';
    exit;
}

$st = $pdo->prepare('SELECT s.*, c.name as class_name FROM sessions s JOIN classes c ON c.id=s.class_id WHERE s.id=?');
$st->execute([$session_id]);
$session = $st->fetch();
if (!$session) {
    exit('الجلسة غير موجودة');
}

$students_stmt = $pdo->prepare('SELECT st.* FROM students st JOIN class_student cs ON cs.student_id=st.id WHERE cs.class_id=? ORDER BY st.last_name, st.first_name');
$students_stmt->execute([$session['class_id']]);
$students = $students_stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    $pdo->prepare('DELETE FROM attendance WHERE session_id=?')->execute([$session_id]);
    $ins = $pdo->prepare('INSERT INTO attendance (session_id, student_id, present, brought_costume, note) VALUES (?, ?, ?, ?, ?)');
    foreach ($students as $s) {
        $sid = $s['id'];
        $present = isset($_POST['present'][$sid]) ? 1 : 0;
        $brought = isset($_POST['brought_costume'][$sid]) ? 1 : 0;
        $note = $_POST['note'][$sid] ?? null;
        $ins->execute([$session_id, $sid, $present, $brought, $note]);
    }
    $pdo->commit();
    echo '<div class="alert alert-success">تم حفظ سجل الحضور بنجاح.</div>';
}

$attendance_map = [];
$q = $pdo->prepare('SELECT * FROM attendance WHERE session_id=?');
$q->execute([$session_id]);
foreach ($q->fetchAll() as $a) {
    $attendance_map[$a['student_id']] = $a;
}
?>

<h3>تسجيل الحضور لجلسة: <?=h($session['class_name'])?> بتاريخ <?=h($session['session_date'])?></h3>

<form method="post">
    <table>
        <thead>
            <tr>
                <th>الطالب</th>
                <th>حاضر</th>
                <th>أحضر الزي</th>
                <th>ملاحظات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s):
                $attendance_record = $attendance_map[$s['id']] ?? null;
            ?>
            <tr>
                <td><?=h($s['first_name'] . ' ' . $s['last_name'])?></td>
                <td><input type="checkbox" name="present[<?=$s['id']?>]" <?=($attendance_record && $attendance_record['present']) ? 'checked' : ''?>></td>
                <td><input type="checkbox" name="brought_costume[<?=$s['id']?>]" <?=($attendance_record && $attendance_record['brought_costume']) ? 'checked' : ''?>></td>
                <td><input type="text" name="note[<?=$s['id']?>]" value="<?=h($attendance_record['note'] ?? '')?>" style="width: 100%; padding: 5px; border-radius: 4px; border: 1px solid #ccc;"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <button type="submit" class="btn">حفظ سجل الحضور</button>
</form>

<?php require 'footer.php'; ?>