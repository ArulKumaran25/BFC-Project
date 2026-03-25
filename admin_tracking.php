<?php
header("Content-Type: application/json");

$host = "127.0.0.1:3306";
$user = "u927875049_Flytowards";
$pass = "Flytowardsadmin26";
$db   = "u927875049_Flytowards";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
        echo json_encode(["success" => false, "message" => "Order ID missing"]);
        exit;
    }

    $order_id = $_GET['order_id'];

    $stmt = $pdo->prepare("SELECT order_id, status, updated_at FROM orders WHERE order_id = :order_id LIMIT 1");
    $stmt->execute(["order_id" => $order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo json_encode(["success" => false, "message" => "Order not found"]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "order" => $order
    ]);

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Server Error: ".$e->getMessage()]);
}
?>
