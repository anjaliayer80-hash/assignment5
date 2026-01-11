<?php include "../config.php"; ?>
<h2>Products</h2>

<?php if($_SESSION['role']=='admin'): ?>
<a href="create.php">Add Product</a>
<?php endif; ?>

<table border="1">
<tr><th>Name</th><th>Category</th><th>Price</th><th>Action</th></tr>
<?php
$res=mysqli_query($conn,"SELECT * FROM products");
while($p=mysqli_fetch_assoc($res)){
 echo "<tr>
 <td>{$p['name']}</td>
 <td>{$p['category']}</td>
 <td>{$p['price']}</td>
 <td>
 <a href='view.php?id={$p['product_id']}'>View</a>";
 if($_SESSION['role']=='admin'){
  echo " | <a href='edit.php?id={$p['product_id']}'>Edit</a>
        | <a href='delete.php?id={$p['product_id']}'>Delete</a>";
 }
 echo "</td></tr>";
}
?>
</table>