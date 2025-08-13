<?php require 'header.php'; ?>
<h3>إضافة صف</h3>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = $_POST['name'] ?? ''; $desc = $_POST['description'] ?? null;
    if (!$name) echo '<div style="color:red">الاسم required</div>';
    else { $st = $pdo->prepare('INSERT INTO classes (name,description) VALUES (?,?)'); $st->execute([$name,$desc]); header('Location: classes_list.php'); exit; }
}
?>
<form method="post">
  <label>الاسم<br><input name="name"></label><br>
  <label>Description<br><textarea name="description"></textarea></label><br>
  <button type="submit">Create</button>
</form>
<?php require 'footer.php'; ?>