<?php
include "../config.php";
$id=$_GET['id'];
$s=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM suppliers WHERE supplier_id=$id"));
?>
<h3>Supplier Details</h3>
Name: <?= $s['supplier_name'] ?><br>
Contact Person: <?= $s['contact_person'] ?><br>
Phone: <?= $s['phone'] ?><br>
Email: <?= $s['email'] ?><br>
Address: <?= $s['address'] ?><br>
Status: <?= $s['status'] ?>