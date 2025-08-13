<?php require 'header.php'; $id=(int)($_GET['id']??0); if(!$id) exit('Missing id');
if($_SERVER['REQUEST_METHOD']==='POST'){ $fn=$_POST['first_name']; $ln=$_POST['last_name']; $email=$_POST['email']; $phone=$_POST['phone']; $notes=$_POST['notes']; $pdo->prepare('UPDATE students SET first_name=?,last_name=?,email=?,phone=?,notes=? WHERE id=?')->execute([$fn,$ln,$email,$phone,$notes,$id]); header('Location: students_list.php'); exit; }
$st=$pdo->prepare('SELECT * FROM students WHERE id=?'); $st->execute([$id]); $s=$st->fetch(); if(!$s) exit('لاt found');
?>
<h3>Edit الطالب</h3>
<form method="post">
  <label>الاسم<br><input name="first_name" value="<?=h($s['first_name'])?>"></label><br>
  <label>اللقب<br><input name="last_name" value="<?=h($s['last_name'])?>"></label><br>
  <label>Email<br><input name="email" value="<?=h($s['email'])?>"></label><br>
  <label>رقم الولي<br><input name="phone" value="<?=h($s['phone'])?>"></label><br>
  <label>ملاحظة<br><textarea name="notes"><?=h($s['notes'])?></textarea></label><br>
  <button type="submit">حفظ</button>
</form>
<?php require 'footer.php'; ?>