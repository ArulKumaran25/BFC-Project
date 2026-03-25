<?php
header('Content-Type: application/json');
$host = "127.0.0.1:3306"; 
$user = "u927875049_Flytowards"; 
$pass = "Flytowardsadmin26"; 
$db = "u927875049_Flytowards";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    
    $orderId = $_POST['order_id'] ?? '';
    $status = $_POST['status'] ?? '';
    
    if(empty($orderId) || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'Missing data']);
        exit;
    }
    
    $valid = ['received', 'preparing', 'ready', 'out-for-delivery', 'delivered'];
    if(!in_array($status, $valid)) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        exit;
    }
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE order_id = ?");
    $stmt->execute([$status, $orderId]);
    
    echo json_encode([
        'success' => $stmt->rowCount() > 0,
        'message' => $stmt->rowCount() > 0 ? '✅ Status updated! Customer sees LIVE.' : '❌ Order not found'
    ]);
    
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: '.$e->getMessage()]);
}
?>
