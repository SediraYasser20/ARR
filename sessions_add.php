<?php
require 'header.php';

$class_id = (int)($_GET['class_id'] ?? 0);
$classes = $pdo->query('SELECT * FROM classes ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = (int)$_POST['class_id'];
    $date = $_POST['session_date'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'] ?: null;
    $notes = $_POST['notes'] ?? null;

    if (!$class_id || !$date || !$start) {
        echo '<div class="alert alert-danger">الفصل، التاريخ، ووقت البداية حقول مطلوبة.</div>';
    } else {
        $pdo->prepare('INSERT INTO sessions (class_id, session_date, start_time, end_time, notes) VALUES (?, ?, ?, ?, ?)')->execute([$class_id, $date, $start, $end, $notes]);
        header('Location: sessions_list.php?class_id=' . $class_id . '&msg=تمت إضافة الجلسة بنجاح');
        exit;
    }
}
?>

<h3>إضافة جلسة جديدة</h3>

<form method="post" style="max-width: 400px;">
    <div style="margin-bottom: 15px;">
        <label for="class_id" style="display: block; margin-bottom: 5px;">الفصل</label>
        <select id="class_id" name="class_id" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
            <?php foreach ($classes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id'] == $class_id ? 'selected' : '' ?>><?=h($c['name'])?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div style="margin-bottom: 15px;">
        <label for="session_date" style="display: block; margin-bottom: 5px;">التاريخ</label>
        <input type="date" id="session_date" name="session_date" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="start_time" style="display: block; margin-bottom: 5px;">وقت البداية</label>
        <input type="time" id="start_time" name="start_time" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="end_time" style="display: block; margin-bottom: 5px;">وقت النهاية</label>
        <input type="time" id="end_time" name="end_time" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="notes" style="display: block; margin-bottom: 5px;">ملاحظات</label>
        <textarea id="notes" name="notes" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;"></textarea>
    </div>
    <button type="submit" class="btn">إضافة</button>
</form>

<?php require 'footer.php'; ?>