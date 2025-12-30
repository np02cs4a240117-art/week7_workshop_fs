<?php
session_start();
session_destroy();
setcookie('theme', '', time() - 3600, "/"); // Optional: clear theme cookie
header("Location: login.php");
exit();
?>