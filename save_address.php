<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

if ($_POST['action'] === 'save_address' && (defined('DB_CONNECTED') && DB_CONNECTED)) {
    try {
        $city = $_POST['city'];
        $address1 = $_POST['address1'];
        $locality = $_POST['locality'];
        $phone = $_POST['phone'];
        $instructions = $_POST['instructions'];
        $lat = $_POST['lat'] ?? null;
        $lng = $_POST['lng'] ?? null;

        // Save to addresses table (create if doesn't exist)
        $stmt = $pdo->prepare("
            INSERT INTO addresses (user_phone, city, address1, locality, instructions, lat, lng, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE 
            address1=VALUES(address1), locality=VALUES(locality), instructions=VALUES(instructions), lat=VALUES(lat), lng=VALUES(lng)
        ");
        
        $stmt->execute([$phone, $city, $address1, $locality, $instructions, $lat, $lng]);
        
        $_SESSION['user_location'] = $city;
        $_SESSION['user_phone'] = $phone;
        
        echo json_encode(['success' => true, 'location' => "$city ($locality)"]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>