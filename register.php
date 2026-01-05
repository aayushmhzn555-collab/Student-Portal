<?php
require 'db.php';

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare(
        "INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)"
    );
    $stmt->execute([$student_id, $name, $hashedPassword]);

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(120deg, #e0f2ff, #f6f9ff);
}

.card {
    width: 380px;
    margin: 80px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

h2 { text-align: center; }

input {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    margin-bottom: 15px;
    
    /* THIS FIXES THE BOX OVERFLOW ISSUE */
    box-sizing: border-box; 
    
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    width: 100%;
    padding: 10px;
    background: #007bff;
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}

button:hover { background: #0056b3; }
a { text-decoration: none; color: #007bff; }

</style>
</head>
<body>
<div class="card">
    <h2>Student Registration</h2>
    <form method="post">
        Student ID
        <input type="text" name="student_id" required>

        Name
        <input type="text" name="name" required>

        Password
        <input type="password" name="password" required>

        <button type="submit" name="register">Register</button>
    </form>
    <p style="text-align:center;margin-top:10px;">
        <a href="login.php">Already registered? Login</a>
    </p>
</div>
</body>
</html>