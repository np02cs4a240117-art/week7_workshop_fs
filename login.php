<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE student_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$student_id]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {  // Changed column name
        $_SESSION['logged_in'] = true;
        $_SESSION['student_id'] = $user['student_id'];
        $_SESSION['name'] = $user['full_name'];  // Store full_name as name for display
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid Student ID or Password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Student Login</h2>
    <form method="post">
        Student ID: <input type="text" name="student_id" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
    <p>New user? <a href="register.php">Register here</a></p>
</body>
</html>