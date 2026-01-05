<?php 

// $server = 'localhost';
// $username = 'root';
// $password = '';
// $database = 'herald_db';

// Update these variables with your ONLINE server credentials if needed
$server = 'localhost';
$username = 'np03cs4a240029';
$password = '32X0mtKUE8';
$database = 'np03cs4a240029';

try {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];

    $pdo = new PDO(
        "mysql:host=$server;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        $options
    );
    

} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}

?>