<?php
$host     = 'localhost';
$dbname   = 'student_management';
$username = 'root';
$password = ''; // Default XAMPP/WAMP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    if ($e->getCode() == 1049) {
        die("Database 'student_management' not found. Please run <a href='install.php'>install.php</a> first.");
    } else {
        die("Connection failed: " . $e->getMessage());
    }
}

?>