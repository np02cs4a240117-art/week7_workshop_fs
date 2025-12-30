<?php
require 'db.php';
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + (86400 * 30), "/"); // 30 days
    // Refresh to apply immediately
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$current_theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bg_color = ($current_theme === 'dark') ? 'gray' : 'white';
$text_color = ($current_theme === 'dark') ? 'white' : 'blue';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Preferences</title>
    <style>
        body { background-color: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>; }
    </style>
</head>
<body>
    <h2>Theme Preference</h2>
    <form method="post">
        <select name="theme">
            <option value="light" <?php if($current_theme=='light') echo 'selected'; ?>>Light Mode</option>
            <option value="dark" <?php if($current_theme=='dark') echo 'selected'; ?>>Dark Mode</option>
        </select>
        <input type="submit" value="Save Preference">
    </form>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>