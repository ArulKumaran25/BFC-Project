<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Include your existing db.php from public_html
require_once '../db.php';  // Adjust path based on your api folder location

try {
    // Use your existing $pdo or $conn from db.php
    if (isset($pdo)) {
        $stmt = $pdo->prepare("SELECT * FROM offers WHERE status = 'active' ORDER BY created_at DESC LIMIT 10");
    } elseif (isset($conn)) {
        $stmt = $conn->prepare("SELECT * FROM offers WHERE status = 'active' ORDER BY created_at DESC LIMIT 10");
    } else {
        throw new Exception("Database connection not found in db.php");
    }
    
    $stmt->execute();
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($offers);
    
} catch(Exception $e) {
    error_log("Offers API Error: " . $e->getMessage());
    echo json_encode([]);
}
?>