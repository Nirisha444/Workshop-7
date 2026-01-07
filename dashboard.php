<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Optional theme
$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    background-color: <?= $theme === "dark" ? "#111" : "#fff" ?>;
    color: <?= $theme === "dark" ? "#fff" : "#000" ?>;
}
</style>
</head>
<body>

<h3>Welcome to Student Database!</h3>
<h4>Welcome, <?= htmlspecialchars($_SESSION['user']); ?></h4>

<a href="preference.php">Change Theme</a> | 
<a href="logout.php">Logout</a>

</body>
</html>






