<?php
session_start();
require 'db.php';

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare(
        "SELECT student_id, full_name, password_hash FROM students WHERE student_id = ?"
    );
    $stmt->execute([$student_id]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['password_hash'])) {
        // Set session variables
        $_SESSION['logged_in'] = true;
        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['name'] = $student['full_name'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid Student ID or Password";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(120deg, #e0f2ff, #f6f9ff);

.card {
    width: 360px;
    margin: 90px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

h2 { text-align: center; }
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
}

button {
    width: 100%;
    padding: 10px;
    background: #007bff;
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 5px;
}

button:hover { background: #0056b3; }
a { text-decoration: none; color: #007bff; }

.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
    font-weight: bold;
}


</style>
</head>
<body>
<div class="card">
    <h2>Student Login</h2>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post">
        Student ID
        <input type="text" name="student_id" required>

        Password
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
