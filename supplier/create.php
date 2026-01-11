<?php
include "../config.php";
if($_SESSION['role']!='admin') die("Access Denied");

if(isset($_POST['save'])){
 mysqli_query($conn,"INSERT INTO suppliers
 (supplier_name,contact_person,phone,email,address,status)
 VALUES('{$_POST['name']}','{$_POST['contact']}',
 '{$_POST['phone']}','{$_POST['email']}',
 '{$_POST['address']}','{$_POST['status']}')");
 header("Location: index.php");
}
?>
<form method="post">
Name <input name="name"><br>
Contact Person <input name="contact"><br>
Phone <input name="phone"><br>
Email <input name="email"><br>
Address <textarea name="address"></textarea><br>
Status <select name="status"><option>active</option><option>inactive</option></select><br>
<button name="save">Save</button>
</form>