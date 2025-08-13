<?php
require 'header.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    exit('معرف غير موجود');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? null;
    if (!$name) {
        echo '<div class="alert alert-danger">اسم الفصل مطلوب</div>';
    } else {
        $pdo->prepare('UPDATE classes SET name=?, description=? WHERE id=?')->execute([$name, $desc, $id]);
        header('Location: classes_list.php?msg=تم تحديث الفصل بنجاح');
        exit;
    }
}

$st = $pdo->prepare('SELECT * FROM classes WHERE id=?');
$st->execute([$id]);
$c = $st->fetch();
if (!$c) {
    exit('الفصل غير موجود');
}
?>

<h3>تعديل بيانات الفصل</h3>

<form method="post" style="max-width: 400px;">
    <div style="margin-bottom: 15px;">
        <label for="name" style="display: block; margin-bottom: 5px;">اسم الفصل</label>
        <input type="text" id="name" name="name" value="<?=h($c['name'])?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="description" style="display: block; margin-bottom: 5px;">الوصف</label>
        <textarea id="description" name="description" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;"><?=h($c['description'])?></textarea>
    </div>
    <button type="submit" class="btn">حفظ التغييرات</button>
</form>

<?php require 'footer.php'; ?>