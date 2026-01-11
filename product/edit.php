<?php
include "../config.php";
$id=$_GET['id'];
$p=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE product_id=$id"));

if(isset($_POST['update'])){
 mysqli_query($conn,"UPDATE products SET
 name='{$_POST['name']}',
 category='{$_POST['category']}',
 price='{$_POST['price']}',
 stock_qty='{$_POST['stock']}',
 status='{$_POST['status']}'
 WHERE product_id=$id");
 header("Location: index.php");
}
?>
<form method="post">
Name <input name="name" value="<?= $p['name'] ?>"><br>
Category <input name="category" value="<?= $p['category'] ?>"><br>
Price <input name="price" value="<?= $p['price'] ?>"><br>
Stock <input name="stock" value="<?= $p['stock_qty'] ?>"><br>
Status <select name="status">
<option <?= $p['status']=="active"?"selected":"" ?>>active</option>
<option <?= $p['status']=="inactive"?"selected":"" ?>>inactive</option>
</select><br>
<button name="update">Update</button>
</form>