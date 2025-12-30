<?php
require 'db.php';
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Theme handling
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bg_color = ($theme === 'dark') ? 'gray' : 'white';
$text_color = ($theme === 'dark') ? 'white' : 'blue';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { background-color: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>; }
    </style>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
    <p>This is my Student Grade Portal Dashboard.</p>
    <nav>
        <a href="preference.php">Change Theme Preference</a> | 
        <a href="logout.php">Logout</a>
    </nav>
</body>
</html>