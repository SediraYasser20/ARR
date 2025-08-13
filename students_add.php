<?php require 'header.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $fn = $_POST['first_name'] ?? ''; $ln = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? null; $phone = $_POST['phone'] ?? null; $notes = $_POST['notes'] ?? null;
    if (!$fn || !$ln) echo '<div style="color:red">First and last name required</div>';
    else { $pdo->prepare('INSERT INTO students (first_name,last_name,email,phone,notes) VALUES (?,?,?,?,?)')->execute([$fn,$ln,$email,$phone,$notes]); header('Location: students_list.php'); exit; }
}
?>
<h3>إضافة طالب</h3>
<form method="post">
  <label>First name<br><input name="first_name"></label><br>
  <label>Last name<br><input name="last_name"></label><br>
  <label>Email<br><input name="email"></label><br>
  <label>Phone<br><input name="phone"></label><br>
  <label>لاtes<br><textarea name="notes"></textarea></label><br>
  <button type="submit">Create</button>
</form>
<?php require 'footer.php'; ?>