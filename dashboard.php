<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body {
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: <?= $theme === "dark" ? "black" : "linear-gradient(120deg, #e0f2ff, #f6f9ff);" ?>;
    color: <?= $theme === "dark" ? "white" : "black" ?>;
    margin: 0;
    min-height: 100vh;
}
.box {
    width: 500px;
    margin: 80px auto;
    background: <?= $theme === "dark" ? "#1e1e1e" : "#fff" ?>;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
a {
    margin: 10px;
    text-decoration: none;
    color: #007bff;
    font-weight: bold;
}

</style>
</head>

<body>
<div class="box">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['name']);?>!</h2>

    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="preference.php">Theme</a> |
        <a href="logout.php">Logout</a>
    </p>

    <p>This is your student dashboard.</p>
</div>
</body>
</html>
