<?php
require_once 'db.php';
header('Content-Type: application/json');

$status = $_GET['status'] ?? '';
$sql = "SELECT id, order_id, customer_name, phone, address, total_amount, payment_method, status, created_at 
        FROM orders WHERE 1=1";

if ($status) {
    $sql .= " AND status = '" . $conn->real_escape_string($status) . "'";
}

$sql .= " ORDER BY created_at DESC";

$result = $conn->query($sql);
$orders = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

echo json_encode($orders);
$conn->close();
?>