<?php
require 'header.php';

$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$student_id) {
    exit('معرف الطالب غير موجود');
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    echo "<p>الطالب غير موجود.</p>";
    require 'footer.php';
    exit;
}
?>

<h3>سجل حضور الطالب: <?= h($student['first_name'] . ' ' . $student['last_name']) ?></h3>

<?php
$stmt = $pdo->prepare("
    SELECT a.*, s.session_date, s.start_time, s.end_time, c.name AS class_name
    FROM attendance a
    JOIN sessions s ON a.session_id = s.id
    JOIN classes c ON s.class_id = c.id
    WHERE a.student_id = ?
    ORDER BY s.session_date DESC
");
$stmt->execute([$student_id]);
$rows = $stmt->fetchAll();

if ($rows):
?>
<table>
    <thead>
        <tr>
            <th>الفصل</th>
            <th>تاريخ الجلسة</th>
            <th>وقت البداية</th>
            <th>وقت النهاية</th>
            <th>حاضر</th>
            <th>أحضر الزي</th>
            <th>ملاحظات</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= h($r['class_name']) ?></td>
            <td><?= h($r['session_date']) ?></td>
            <td><?= h(substr($r['start_time'], 0, 5)) ?></td>
            <td><?= $r['end_time'] ? h(substr($r['end_time'], 0, 5)) : '-' ?></td>
            <td><?= $r['present'] ? 'نعم' : 'لا' ?></td>
            <td><?= $r['brought_costume'] ? 'نعم' : 'لا' ?></td>
            <td><?= h($r['note'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>لا يوجد سجل حضور لهذا الطالب.</p>
<?php endif; ?>

<br>
<a class="btn" href="students_list.php">العودة إلى قائمة الطلاب</a>

<?php require 'footer.php'; ?>