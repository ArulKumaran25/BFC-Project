<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 0);

include("db.php"); // This must provide $conn (mysqli)

try {

    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);

    if (!$data) {
        echo json_encode([
            "success" => false,
            "message" => "Invalid JSON received",
            "raw" => $raw
        ]);
        exit;
    }

    $order_id = trim($data['order_id'] ?? "");
    $customer_name = trim($data['customer_name'] ?? "");
    $phone = trim($data['phone'] ?? "");
    $address = trim($data['address'] ?? "");
    $total_amount = floatval($data['total_amount'] ?? 0);
    $payment_method = strtoupper(trim($data['payment_method'] ?? "COD"));
    $items = $data['items'] ?? [];

    if ($order_id == "" || $customer_name == "" || $phone == "" || $address == "" || $total_amount <= 0 || empty($items)) {
        echo json_encode([
            "success" => false,
            "message" => "Missing required fields",
            "debug" => [
                "order_id" => $order_id,
                "customer_name" => $customer_name,
                "phone" => $phone,
                "address" => $address,
                "total_amount" => $total_amount,
                "items_count" => count($items)
            ]
        ]);
        exit;
    }

    // Insert order into orders table
    // ── BACKEND SERVICEABILITY HARD CHECK ──
    $delivery_city = trim($data['delivery_location'] ?? $address);
    $locStmt = $conn->prepare("SELECT is_active FROM serviceable_locations WHERE LOWER(city_name) = LOWER(?)");
    $locStmt->bind_param("s", $delivery_city);
    $locStmt->execute();
    $locResult = $locStmt->get_result();
    $locRow = $locResult->fetch_assoc();
    $locStmt->close();

    if (!$locRow || $locRow['is_active'] != 1) {
        echo json_encode([
            "success" => false,
            "message" => "Sorry, we do not deliver to '{$delivery_city}' yet. Please select a serviceable location."
        ]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO orders 
        (order_id, customer_name, phone, address, total_amount, payment_method, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, 'received', NOW())");

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Prepare failed (orders): " . $conn->error
        ]);
        exit;
    }

    $stmt->bind_param("ssssid", $order_id, $customer_name, $phone, $address, $total_amount, $payment_method);

    if (!$stmt->execute()) {
        echo json_encode([
            "success" => false,
            "message" => "Order insert failed: " . $stmt->error
        ]);
        exit;
    }

    $stmt->close();

    // Insert items into order_items table
    $stmtItem = $conn->prepare("INSERT INTO order_items 
        (order_id, item_name, price, quantity) 
        VALUES (?, ?, ?, ?)");

    if (!$stmtItem) {
        echo json_encode([
            "success" => false,
            "message" => "Prepare failed (order_items): " . $conn->error
        ]);
        exit;
    }

    foreach ($items as $item) {

        $item_name = trim($item['name'] ?? "");
        $price = floatval($item['price'] ?? 0);
        $qty = intval($item['qty'] ?? 1);

        if ($item_name == "" || $price <= 0 || $qty <= 0) {
            continue;
        }

        $stmtItem->bind_param("ssdi", $order_id, $item_name, $price, $qty);
        $stmtItem->execute();
    }

    $stmtItem->close();

    echo json_encode([
        "success" => true,
        "message" => "Order saved successfully",
        "order_id" => $order_id
    ]);
    exit;

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Server Error: " . $e->getMessage()
    ]);
    exit;
}
?>
