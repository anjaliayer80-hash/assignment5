<?php
include "../config.php";
$id=$_GET['id'];
$e=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM employees WHERE emp_id=$id"));
?>
<h3>Employee Details</h3>
Name: <?= $e['full_name'] ?><br>
Email: <?= $e['email'] ?><br>
Phone: <?= $e['phone'] ?><br>
Department: <?= $e['department'] ?><br>
Salary: <?= $e['salary'] ?><br>
Joining Date: <?= $e['joining_date'] ?>