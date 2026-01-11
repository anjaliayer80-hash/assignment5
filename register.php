<?php
include "config.php";
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    mysqli_query($conn,
    "INSERT INTO users(username,email,password,role)
     VALUES('$username','$email','$password','$role')");
    header("Location: login.php");
}
?>
<form method="post">
Username <input name="username"><br>
Email <input name="email"><br>
Password <input type="password" name="password"><br>
Role <select name="role">
<option value="admin">Admin</option>
<option value="user">User</option>
</select><br>
<button name="register">Register</button>
</form>