<?php
session_start();
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once "../db.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data || empty(trim($data['phone'] ?? '')) || empty(trim($data['requested_location'] ?? ''))) {
    echo json_encode(["success" => false, "message" => "Phone and location are required"]);
    exit;
}

$phone = trim($data['phone']);
$requested_location = trim($data['requested_location']);
$user_id = $_SESSION['user_id'] ?? null;

$stmt = $conn->prepare("INSERT INTO notify_requests (user_id, phone, requested_location) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $user_id, $phone, $requested_location);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Database error"]);
}

$stmt->close();
?>
