<?php
require 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fn = $_POST['first_name'] ?? '';
    $ln = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $notes = $_POST['notes'] ?? null;
    if (!$fn || !$ln) {
        echo '<div class="alert alert-danger">الاسم الأول والأخير مطلوبان</div>';
    } else {
        $pdo->prepare('INSERT INTO students (first_name,last_name,email,phone,notes) VALUES (?,?,?,?,?)')->execute([$fn, $ln, $email, $phone, $notes]);
        header('Location: students_list.php?msg=تم إضافة الطالب بنجاح');
        exit;
    }
}
?>

<h3>إضافة طالب جديد</h3>

<form method="post" style="max-width: 400px;">
    <div style="margin-bottom: 15px;">
        <label for="first_name" style="display: block; margin-bottom: 5px;">الاسم الأول</label>
        <input type="text" id="first_name" name="first_name" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="last_name" style="display: block; margin-bottom: 5px;">الاسم الأخير</label>
        <input type="text" id="last_name" name="last_name" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="email" style="display: block; margin-bottom: 5px;">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="phone" style="display: block; margin-bottom: 5px;">الهاتف</label>
        <input type="text" id="phone" name="phone" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="notes" style="display: block; margin-bottom: 5px;">ملاحظات</label>
        <textarea id="notes" name="notes" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;"></textarea>
    </div>
    <button type="submit" class="btn">إضافة</button>
</form>

<?php require 'footer.php'; ?>