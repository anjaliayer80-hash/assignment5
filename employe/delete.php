<?php
include "../config.php";
if($_SESSION['role']!='admin') die("Access Denied");

if(isset($_POST['save'])){
 mysqli_query($conn,"INSERT INTO employees
 (full_name,email,phone,department,salary,joining_date)
 VALUES('{$_POST['name']}','{$_POST['email']}',
 '{$_POST['phone']}','{$_POST['dept']}',
 '{$_POST['salary']}','{$_POST['date']}')");
 header("Location: index.php");
}
?>
<form method="post">
Name <input name="name"><br>
Email <input name="email"><br>
Phone <input name="phone"><br>
Department <input name="dept"><br>
Salary <input name="salary"><br>
Joining Date <input type="date" name="date"><br>
<button name="save">Save</button>
</form>