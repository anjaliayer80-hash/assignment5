<?php include "../config.php"; ?>
<h2>Employees</h2>

<?php if($_SESSION['role']=='admin'): ?>
<a href="create.php">Add Employee</a>
<?php endif; ?>

<table border="1">
<tr>
<th>Name</th><th>Email</th><th>Department</th><th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM employees");
while($e = mysqli_fetch_assoc($res)){
 echo "<tr>
 <td>{$e['full_name']}</td>
 <td>{$e['email']}</td>
 <td>{$e['department']}</td>
 <td>
 <a href='view.php?id={$e['emp_id']}'>View</a>";
 if($_SESSION['role']=='admin'){
  echo " | <a href='edit.php?id={$e['emp_id']}'>Edit</a>
        | <a href='delete.php?id={$e['emp_id']}'>Delete</a>";
 }
 echo "</td></tr>";
}
?>
</table>