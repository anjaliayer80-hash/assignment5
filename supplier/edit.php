<?php
include "../config.php";
$id=$_GET['id'];
$s=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM suppliers WHERE supplier_id=$id"));

if(isset($_POST['update'])){
 mysqli_query($conn,"UPDATE suppliers SET
 supplier_name='{$_POST['name']}',
 contact_person='{$_POST['contact']}',
 phone='{$_POST['phone']}',
 email='{$_POST['email']}',
 address='{$_POST['address']}',
 status='{$_POST['status']}'
 WHERE supplier_id=$id");
 header("Location: index.php");
}
?>
<form method="post">
Name <input name="name" value="<?= $s['supplier_name'] ?>"><br>
Contact <input name="contact" value="<?= $s['contact_person'] ?>"><br>
Phone <input name="phone" value="<?= $s['phone'] ?>"><br>
Email <input name="email" value="<?= $s['email'] ?>"><br>
Address <textarea name="address"><?= $s['address'] ?></textarea><br>
Status <select name="status">
<option <?= $s['status']=="active"?"selected":"" ?>>active</option>
<option <?= $s['status']=="inactive"?"selected":"" ?>>inactive</option>
</select><br>
<button name="update">Update</button>
</form>
