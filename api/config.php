<?php
$host = "127.0.0.1:3306";

$user = "u927875049_Flytowards";

$pass = "Flytowardsadmin26";

$db = "u927875049_Flytowards";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die(json_encode(['error' => 'Connection failed: ' . $e->getMessage()]));
}
?>