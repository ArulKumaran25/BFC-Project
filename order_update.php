<?php
require_once 'db.php';
header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);
$status = $conn->real_escape_string($_GET['status'] ?? '');

$valid_statuses = ['received', 'preparing', 'ready', 'out-for-delivery', 'delivered'];
if (!in_array($status, $valid_statuses)) {
    echo json_encode(['message' => 'Invalid status']);
    exit;
}

if ($id > 0) {
    $sql = "UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['message' => 'Status updated successfully']);
        } else {
            echo json_encode(['message' => 'Order not found']);
        }
    } else {
        echo json_encode(['message' => 'Update failed: ' . $conn->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['message' => 'Invalid order ID']);
}

$conn->close();
?>