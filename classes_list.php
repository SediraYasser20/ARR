<?php require 'header.php'; ?>
<h3>الصفوف <a class="btn" href="classes_add.php">إضافة</a></h3>
<?php
$stmt = $pdo->query("SELECT * FROM classes ORDER BY name");
$rows = $stmt->fetchAll();
if ($rows):
?>
<table>
  <thead>
    <tr>
      <th>الاسم</th>
      <th>الوصف</th>
      <th>الطلاب</th>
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
    <a class="btn" href="sessions_list.php?class_id=<?= $r['id'] ?>">الحصص</a>
    <a class="btn" href="link_students.php?class_id=<?= $r['id'] ?>">ربط الطلاب</a>
    <a class="btn" href="report_class.php?class_id=<?= $r['id'] ?>">تقرير</a>
  </td>
</tr>
<?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
<p>لا يوجد صفوف بعد.</p>
<?php endif; ?>
<?php require 'footer.php'; ?>
