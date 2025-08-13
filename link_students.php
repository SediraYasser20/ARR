<?php
require 'header.php';

$class_id = (int)($_GET['class_id'] ?? $_POST['class_id'] ?? 0);
if (!$class_id) {
    exit('معرف الفصل غير موجود');
}

$stmt = $pdo->prepare('SELECT name FROM classes WHERE id=?');
$stmt->execute([$class_id]);
$class = $stmt->fetch();
if (!$class) {
    exit('الفصل غير موجود');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    $pdo->prepare('DELETE FROM class_student WHERE class_id=?')->execute([$class_id]);
    $ins = $pdo->prepare('INSERT INTO class_student (class_id, student_id) VALUES (?, ?)');
    foreach ($_POST['students'] ?? [] as $sid) {
        $ins->execute([$class_id, (int)$sid]);
    }
    $pdo->commit();
    header('Location: classes_list.php?msg=تم تحديث قائمة الطلاب في الفصل بنجاح');
    exit;
}

$students = $pdo->query('SELECT * FROM students ORDER BY last_name, first_name')->fetchAll();
$sel = $pdo->prepare('SELECT student_id FROM class_student WHERE class_id=?');
$sel->execute([$class_id]);
$linked = array_column($sel->fetchAll(), 'student_id');
?>

<h3>ربط الطلاب بالفصل: <?=h($class['name'])?></h3>

<form method="post">
    <input type="hidden" name="class_id" value="<?=$class_id?>">
    <table>
        <thead>
            <tr>
                <th>تحديد</th>
                <th>الاسم الكامل</th>
                <th>معلومات التواصل</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><input type="checkbox" name="students[]" value="<?=$s['id']?>" <?=in_array($s['id'], $linked) ? 'checked' : ''?>></td>
                <td><?=h($s['first_name'] . ' ' . $s['last_name'])?></td>
                <td><?=h($s['email'] ?? $s['phone'])?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <button type="submit" class="btn">حفظ التغييرات</button>
</form>

<?php require 'footer.php'; ?>