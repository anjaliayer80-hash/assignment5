<?php
include "../config.php";
$id = $_GET['id'];
$e = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM employees WHERE emp_id=$id"));

if(isset($_POST['update'])){
 mysqli_query($conn,"UPDATE employees SET
 full_name='{$_POST['name']}',
 email='{$_POST['email']}',
 phone='{$_POST['phone']}',
 department='{$_POST['dept']}',
 salary='{$_POST['salary']}',
 joining_date='{$_POST['date']}'
 WHERE emp_id=$id");
 header("Location: index.php");
}
?>
<form method="post">
Name <input name="name" value="<?= $e['full_name'] ?>"><br>
Email <input name="email" value="<?= $e['email'] ?>"><br>
Phone <input name="phone" value="<?= $e['phone'] ?>"><br>
Department <input name="dept" value="<?= $e['department'] ?>"><br>
Salary <input name="salary" value="<?= $e['salary'] ?>"><br>
Joining Date <input type="date" name="date" value="<?= $e['joining_date'] ?>"><br>
<button name="update">Update</button>
</form>
