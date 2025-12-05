<?php
include 'db.php';

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email already exists!');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO users (username,email,password) VALUES('$username','$email','$password')");
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    }
}
?>
<link rel="stylesheet" href="style.css">
<form method="POST">
    <h2>📝 Register</h2>
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Register</button>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</form>
