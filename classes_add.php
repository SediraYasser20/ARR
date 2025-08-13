<?php require 'header.php'; ?>

<h3>إضافة فصل دراسي جديد</h3>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? null;
    if (!$name) {
        echo '<div class="alert alert-danger">اسم الفصل مطلوب</div>';
    } else {
        $st = $pdo->prepare('INSERT INTO classes (name,description) VALUES (?,?)');
        $st->execute([$name, $desc]);
        header('Location: classes_list.php?msg=تم إضافة الفصل بنجاح');
        exit;
    }
}
?>

<form method="post" style="max-width: 400px;">
    <div style="margin-bottom: 15px;">
        <label for="name" style="display: block; margin-bottom: 5px;">اسم الفصل</label>
        <input type="text" id="name" name="name" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="description" style="display: block; margin-bottom: 5px;">الوصف</label>
        <textarea id="description" name="description" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;"></textarea>
    </div>
    <button type="submit" class="btn">إضافة</button>
</form>

<?php require 'footer.php'; ?>