<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
}
?>
<link rel="stylesheet" href="style.css">
<div style="text-align:center;">
    <h2>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h2>
    <p>You are successfully logged in!</p>
    <a href="logout.php"><button>Logout</button></a>
</div>
