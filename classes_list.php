<?php require 'header.php'; ?>

<h3>الفصول الدراسية <a class="btn" href="classes_add.php">إضافة فصل جديد</a></h3>

<?php
if (isset($_GET['msg'])) {
    echo '<div class="alert alert-success">' . htmlspecialchars($_GET['msg']) . '</div>';
}
$stmt = $pdo->query("SELECT * FROM classes ORDER BY name");
$rows = $stmt->fetchAll();
if ($rows):
?>
<table>
    <thead>
        <tr>
            <th>اسم الفصل</th>
            <th>الوصف</th>
            <th>عدد الطلاب</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($rows as $r): ?>
    <tr>
        <td><?=h($r['name'])?></td>
        <td><?=h($r['description'])?></td>
        <td>
            <?php
            $c = $pdo->prepare('SELECT COUNT(*) FROM class_student WHERE class_id=?');
            $c->execute([$r['id']]);
            echo (int)$c->fetchColumn();
            ?>
        </td>
        <td>
            <a class="btn" href="classes_edit.php?id=<?= $r['id'] ?>">تعديل</a>
            <a class="btn" href="sessions_list.php?class_id=<?= $r['id'] ?>">الجلسات</a>
            <a class="btn" href="link_students.php?class_id=<?= $r['id'] ?>">ربط الطلاب</a>
            <a class="btn" href="report_class.php?class_id=<?= $r['id'] ?>">تقرير</a>
            <a class="btn btn-danger" href="classes_delete.php?id=<?= $r['id'] ?>" onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذا الفصل؟')">حذف</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>لم يتم إضافة أي فصول دراسية بعد.</p>
<?php endif; ?>

<?php require 'footer.php'; ?>
