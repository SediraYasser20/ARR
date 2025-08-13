<?php
require 'header.php';

$class_id = (int)($_GET['class_id'] ?? 0);
$class_name = '';

if ($class_id) {
    $stmt = $pdo->prepare('SELECT name FROM classes WHERE id=?');
    $stmt->execute([$class_id]);
    $class = $stmt->fetch();
    if ($class) {
        $class_name = $class['name'];
        echo '<h3>جلسات فصل: ' . h($class_name) . ' <a class="btn" href="sessions_add.php?class_id=' . $class_id . '">إضافة جلسة</a></h3>';
        $stmt = $pdo->prepare('SELECT s.*, c.name as class_name FROM sessions s JOIN classes c ON c.id=s.class_id WHERE s.class_id=? ORDER BY s.session_date DESC');
        $stmt->execute([$class_id]);
        $rows = $stmt->fetchAll();
    } else {
        echo '<div class="alert alert-danger">الفصل غير موجود.</div>';
        $rows = [];
    }
} else {
    echo '<h3>كل الجلسات <a class="btn" href="sessions_add.php">إضافة جلسة</a></h3>';
    $rows = $pdo->query('SELECT s.*, c.name as class_name FROM sessions s JOIN classes c ON c.id=s.class_id ORDER BY s.session_date DESC')->fetchAll();
}

if (isset($_GET['msg'])) {
    echo '<div class="alert alert-success">' . htmlspecialchars($_GET['msg']) . '</div>';
}
?>
<table>
    <thead>
        <tr>
            <th>التاريخ</th>
            <th>الوقت</th>
            <th>الفصل</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?=h($r['session_date'])?></td>
            <td><?=h(substr($r['start_time'], 0, 5))?> - <?= $r['end_time'] ? h(substr($r['end_time'], 0, 5)) : '' ?></td>
            <td><?=h($r['class_name'])?></td>
            <td>
                <a class="btn" href="attendance.php?session_id=<?= $r['id'] ?>">تسجيل الحضور</a>
                <a class="btn btn-danger" href="sessions_delete.php?id=<?= $r['id'] ?>" onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذه الجلسة؟')">حذف</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php if (empty($rows)): ?>
<p>لم يتم إضافة أي جلسات بعد.</p>
<?php endif; ?>

<?php require 'footer.php'; ?>