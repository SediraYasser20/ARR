<?php
require 'header.php';
$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$student = $pdo->query("SELECT * FROM students WHERE id = $student_id")->fetch();
if (!$student) {
    echo "<p>الطالب غير موجود.</p>";
    require 'footer.php';
    exit;
}
?>
<h3>تاريخ حضور الطالب: <?= h($student['first_name'] . ' ' . $student['last_name']) ?></h3>
<?php
$rows = $pdo->query("
    SELECT a.*, s.session_date, s.start_time, s.end_time, c.name AS class_name
    FROM attendance a
    JOIN sessions s ON a.session_id = s.id
    JOIN classes c ON s.class_id = c.id
    WHERE a.student_id = $student_id
    ORDER BY s.session_date DESC
")->fetchAll();
if ($rows):
?>
<table>
    <thead>
        <tr>
            <th>الصف</th>
            <th>تاريخ الحصة</th>
            <th>وقت البدء</th>
            <th>وقت الانتهاء</th>
            <th>حاضر</th>
            <th>جلب الزي</th>
            <th>ملاحظات</th>
        </tr>
    </thead>
    <tbody>
<?php foreach ($rows as $r): ?>
        <tr>
            <td><?= h($r['class_name']) ?></td>
            <td><?= h($r['session_date']) ?></td>
            <td><?= h($r['start_time']) ?></td>
            <td><?= h($r['end_time'] ?? '-') ?></td>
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
<a class="btn" href="students_list.php">رجوع إلى قائمة الطلاب</a>
<?php require 'footer.php'; ?>