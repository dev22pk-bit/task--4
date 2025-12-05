<?php
session_start();
include 'db.php';
if(!isset($_SESSION['username'])){ header("Location: login.php"); }

$id = $_GET['id'];
$q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM posts WHERE id='$id'"));

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $content = $_POST['content'];
    mysqli_query($conn, "UPDATE posts SET title='$title', content='$content' WHERE id='$id'");
    header("Location: welcome.php");
}
?>
<link rel="stylesheet" href="style.css">
<form method="POST">
  <h2>🖋 Edit Post</h2>
  <input type="text" name="title" value="<?= $q['title'] ?>" required><br>
  <textarea name="content" rows="5"><?= $q['content'] ?></textarea><br>
  <button name="update">Update</button>
</form>
