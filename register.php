<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $full_name = trim($_POST['full_name']);  // Changed from 'name'
    $password = $_POST['password'];

    if (empty($student_id) || empty($full_name) || empty($password)) {
        echo "All fields are required.";
    } else {
        // Check if student_id already exists
        $sql = "SELECT student_id FROM students WHERE student_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id]);
        if ($stmt->rowCount() > 0) {
            echo "Student ID already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$student_id, $full_name, $hashed_password])) {
                header("Location: login.php");
                exit();
            } else {
                echo "Registration failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Student Registration</h2>
    <form method="post">
        Student ID: <input type="text" name="student_id" required><br><br>
        Full Name: <input type="text" name="full_name" required><br><br>  <!-- Changed label and name -->
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Register">
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>