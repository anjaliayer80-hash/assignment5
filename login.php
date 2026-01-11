<?php
include "config.php";
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $pass = $_POST['password'];

    $res = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");
    $row = mysqli_fetch_assoc($res);

    if($row && password_verify($pass, $row['password'])){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
    } else {
        echo "Invalid Login";
    }
}
?>
<form method="post">
Username <input name="username"><br>
Password <input type="password" name="password"><br>
<button name="login">Login</button>
</form>
