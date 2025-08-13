<?php require 'header.php'; ?>
<h3>الطلاب <a class="btn" href="students_add.php">إضافة</a></h3>
<?php
$rows = $pdo->query('SELECT * FROM students ORDER BY last_name, first_name')->fetchAll();
if ($rows):
?>
<table>
    <thead>
        <tr>
            <th>الاسم</th>
            <th>وسيلة التواصل</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
<?php foreach($rows as $r): ?>
<tr>
    <td><?=h($r['first_name'].' '.$r['last_name'])?></td>
    <td><?=h($r['email'] ?? $r['phone'])?></td>
    <td>
        <a class="btn" href="students_edit.php?id=<?= $r['id'] ?>">تعديل</a>
        <a class="btn" href="report_student.php?id=<?= $r['id'] ?>">تقرير</a>
        <a class="btn" href="student_attendance_history.php?id=<?= $r['id'] ?>">تاريخ الحضور</a>
    </td>
</tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>لا يوجد طلاب.</p>
<?php endif; ?>
<?php require 'footer.php'; ?>