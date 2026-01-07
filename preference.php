<?php
session_start();

// Make sure user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Handle theme change
if (isset($_POST['theme'])) {
    $theme = $_POST['theme'];
    // Save theme in a cookie for 30 days
    setcookie('theme', $theme, time() + (86400 * 30), "/"); 
    // Refresh page to apply theme
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Theme</title>
</head>
<body>
<h2>Change Theme</h2>

<form method="post" action="">
    <label>
        <input type="radio" name="theme" value="light" <?php if(($_COOKIE['theme'] ?? '') === 'light') echo 'checked'; ?>> Light
    </label><br>
    <label>
        <input type="radio" name="theme" value="dark" <?php if(($_COOKIE['theme'] ?? '') === 'dark') echo 'checked'; ?>> Dark
    </label><br><br>
    <button type="submit">Save Theme</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>







