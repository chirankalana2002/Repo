<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit(); // ✅ important
}
?>

<h2>Welcome!</h2>
<a href="logout.php">Logout</a>