<?php require 'header.php'; $id = (int)($_GET['id'] ?? 0); if (!$id) exit('Missing id');
if ($_SERVER['REQUEST_METHOD']==='POST'){ $name=$_POST['name']; $desc=$_POST['description']; $pdo->prepare('UPDATE classes SET name=?,description=? WHERE id=?')->execute([$name,$desc,$id]); header('Location: classes_list.php'); exit; }
$st = $pdo->prepare('SELECT * FROM classes WHERE id=?'); $st->execute([$id]); $c = $st->fetch(); if (!$c) exit('لاt found'); ?>
<h3>Edit الصف</h3>
<form method="post">
  <label>الاسم<br><input name="name" value="<?=h($c['name'])?>"></label><br>
  <label>Description<br><textarea name="description"><?=h($c['description'])?></textarea></label><br>
  <button type="submit">حفظ</button>
</form>
<?php require 'footer.php'; ?>