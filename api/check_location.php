<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once "../db.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data || empty(trim($data['city_name'] ?? ''))) {
    echo json_encode(["success" => false, "message" => "City name is required"]);
    exit;
}

$city_name = trim($data['city_name']);

$stmt = $conn->prepare("SELECT is_active FROM serviceable_locations WHERE LOWER(city_name) = LOWER(?)");
$stmt->bind_param("s", $city_name);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($row['is_active'] == 1) {
        echo json_encode(["success" => true, "serviceable" => true, "city" => $city_name]);
    } else {
        echo json_encode(["success" => true, "serviceable" => false, "city" => $city_name, "message" => "Temporarily disabled"]);
    }
} else {
    echo json_encode(["success" => true, "serviceable" => false, "city" => $city_name, "message" => "Not found"]);
}

$stmt->close();
?>
