<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $row = mysqli_fetch_assoc($res);

    if($row && password_verify($password, $row['password'])){
        $_SESSION['username'] = $row['username'];
        echo "<script>alert('Login successful!'); window.location='welcome.php';</script>";
    } else {
        echo "<script>alert('Invalid Email or Password!');</script>";
    }
}
?>
<link rel="stylesheet" href="style.css">
<form method="POST">
    <h2>🔑 Login</h2>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
    <p>New user? <a href="register.php">Register</a></p>
</form>
