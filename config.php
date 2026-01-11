<?php
session_start();
$conn = mysqli_connect("localhost", "root", "anjali@57", "assignment5");
if(!$conn){
    die("Database Connection Failed");
}
?>
