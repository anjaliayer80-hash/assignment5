<?php
include "../config.php";
$id=$_GET['id'];

if(isset($_POST['yes'])){
 mysqli_query($conn,"DELETE FROM products WHERE product_id=$id");
 header("Location: index.php");
}
?>
<form method="post">
Are you sure?
<button name="yes">Yes</button>
<a href="index.php">Cancel</a>
</form>