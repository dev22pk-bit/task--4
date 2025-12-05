<?php
session_start();
include 'db.php';
if(!isset($_SESSION['username'])){ header("Location: login.php"); }

if(isset($_POST['save'])){
    $title = $_POST['title'];
    $content = $_POST['content'];
    $uid = $_SESSION['uid'];
    mysqli_query($conn, "INSERT INTO posts (title, content, user_id) VALUES('$title','$content','$uid')");
    header("Location: welcome.php");
}
?>
<link rel="stylesheet" href="style.css">
<form method="POST">
  <h2>✏️ Add New Post</h2>
  <input type="text" name="title" placeholder="Title" required><br>
  <textarea name="content" placeholder="Write your content..." rows="5"></textarea><br>
  <button name="save">Save Post</button>
</form>
