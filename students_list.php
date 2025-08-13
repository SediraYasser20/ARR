<?php require 'header.php'; ?>

<h3>الطلاب <a class="btn" href="students_add.php">إضافة طالب جديد</a></h3>

<?php
if (isset($_GET['msg'])) {
    echo '<div class="alert alert-success">' . htmlspecialchars($_GET['msg']) . '</div>';
}
$rows = $pdo->query('SELECT * FROM students ORDER BY last_name, first_name')->fetchAll();
if ($rows):
?>
<table>
    <thead>
        <tr>
            <th>الاسم الأول</th>
            <th>الاسم الأخير</th>
            <th>البريد الإلكتروني</th>
            <th>الهاتف</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($rows as $r): ?>
    <tr>
        <td><?=h($r['first_name'])?></td>
        <td><?=h($r['last_name'])?></td>
        <td><?=h($r['email'])?></td>
        <td><?=h($r['phone'])?></td>
        <td>
            <a class="btn" href="students_edit.php?id=<?= $r['id'] ?>">تعديل</a>
            <a class="btn" href="report_student.php?id=<?= $r['id'] ?>">تقرير</a>
            <a class="btn" href="student_attendance_history.php?id=<?= $r['id'] ?>">تاريخ الحضور</a>
            <a class="btn btn-danger" href="students_delete.php?id=<?= $r['id'] ?>" onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذا الطالب؟')">حذف</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>لم يتم إضافة أي طلاب بعد.</p>
<?php endif; ?>

<?php require 'footer.php'; ?>