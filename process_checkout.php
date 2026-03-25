<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customerPhone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $paymentMethod = mysqli_real_escape_string($conn, $_POST['payment_method'] ?? 'COD');
    $cartJson = $_POST['cart'] ?? '[]';
    
    $cart = json_decode($cartJson, true) ?? [];
    $totalAmount = 0;
    
    foreach ($cart as $item) {
        $totalAmount += (float)($item['price'] ?? 0) * (int)($item['qty'] ?? 0);
    }
    
    $orderId = 'ORD' . time() . rand(100, 999);
    $itemsJson = json_encode($cart);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (order_id, customer_name, phone, items, total_amount, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssdds", $orderId, $customerName, $customerPhone, $itemsJson, $totalAmount, $paymentMethod);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['orderId'] = $orderId;
        echo json_encode(['success' => true, 'orderId' => $orderId, 'message' => 'Order placed successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}

mysqli_close($conn);
?>