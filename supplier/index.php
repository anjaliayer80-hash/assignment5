<?php include "../config.php"; ?>
<h2>Suppliers</h2>

<?php if($_SESSION['role']=='admin'): ?>
<a href="create.php">Add Supplier</a>
<?php endif; ?>

<table border="1">
<tr>
<th>Name</th><th>Contact</th><th>Status</th><th>Action</th>
</tr>

<?php
$res=mysqli_query($conn,"SELECT * FROM suppliers");
while($s=mysqli_fetch_assoc($res)){
 echo "<tr>
 <td>{$s['supplier_name']}</td>
 <td>{$s['contact_person']}</td>
 <td>{$s['status']}</td>
 <td>
 <a href='view.php?id={$s['supplier_id']}'>View</a>";
 if($_SESSION['role']=='admin'){
  echo " | <a href='edit.php?id={$s['supplier_id']}'>Edit</a>
        | <a href='delete.php?id={$s['supplier_id']}'>Delete</a>";
 }
 echo "</td></tr>";
}
?>
</table>
