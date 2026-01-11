<?php
include "config.php";
if(!isset($_SESSION['user_id'])){
 header("Location: login.php");
}
?>
<h2>Welcome <?= $_SESSION['username']; ?></h2>

<a href="products/index.php">Manage Products</a><br>
<a href="employees/index.php">Manage Employees</a><br>
<a href="suppliers/index.php">Manage Suppliers</a><br>
<a href="logout.php">Logout</a>
