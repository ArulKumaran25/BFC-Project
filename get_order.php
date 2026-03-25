<?php
include 'db.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

$orderId = $_GET['id'] ?? '';

if (empty($orderId)) {
    echo json_encode(['success' => false, 'error' => 'No order ID provided']);
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE order_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $orderId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if ($order) {
    echo json_encode(['success' => true, 'order' => $order]);
} else {
    echo json_encode(['success' => false, 'error' => 'Order not found']);
}

mysqli_close($conn);
?>