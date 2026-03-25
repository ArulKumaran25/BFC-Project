<?php
$host = "127.0.0.1:3306";  // Fixed: removed port from host
$user = "u927875049_Flytowards";
$pass = "Flytowardsadmin26";
$db = "u927875049_Flytowards";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>