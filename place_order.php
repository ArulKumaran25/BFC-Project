<?php
header("Content-Type: application/json");

$host = "127.0.0.1:3306";
$user = "u927875049_Flytowards";
$pass = "Flytowardsadmin26";
$db   = "u927875049_Flytowards";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $data = json_decode(file_get_contents("php://input"), true);

    if(!$data){
        echo json_encode(["success"=>false, "message"=>"Invalid data"]);
        exit;
    }

    $order_id = $data['order_id'] ?? '';
    $customer_name = $data['customer_name'] ?? '';
    $phone = $data['phone'] ?? '';
    $address = $data['address'] ?? '';
    $total_amount = $data['total_amount'] ?? 0;
    $payment_method = $data['payment_method'] ?? 'COD';
    $items = $data['items'] ?? [];

    if(empty($order_id) || empty($customer_name) || empty($phone) || empty($address)){
        echo json_encode(["success"=>false, "message"=>"Missing required fields"]);
        exit;
    }

    // Insert order
    $stmt = $pdo->prepare("INSERT INTO orders 
        (order_id, customer_name, phone, address, total_amount, payment_method, status, created_at, updated_at)
        VALUES 
        (:order_id, :customer_name, :phone, :address, :total_amount, :payment_method, 'received', NOW(), NOW())
    ");

    $stmt->execute([
        "order_id" => $order_id,
        "customer_name" => $customer_name,
        "phone" => $phone,
        "address" => $address,
        "total_amount" => $total_amount,
        "payment_method" => $payment_method
    ]);

    // Insert order items
    foreach($items as $item){
        $item_name = $item['name'] ?? '';
        $qty = $item['qty'] ?? 1;
        $price = $item['price'] ?? 0;

        if($item_name != ""){
            $stmt2 = $pdo->prepare("INSERT INTO order_items 
                (order_id, item_name, quantity, price)
                VALUES (:order_id, :item_name, :quantity, :price)
            ");
            $stmt2->execute([
                "order_id" => $order_id,
                "item_name" => $item_name,
                "quantity" => $qty,
                "price" => $price
            ]);
        }
    }

    // Insert tracking table (optional)
    $stmt3 = $pdo->prepare("INSERT INTO order_tracking (order_id, status, updated_at)
        VALUES (:order_id, 'received', NOW())
    ");
    $stmt3->execute(["order_id"=>$order_id]);

    echo json_encode([
        "success" => true,
        "message" => "Order saved successfully!",
        "order_id" => $order_id
    ]);
    exit;

} catch(Exception $e){
    echo json_encode([
        "success"=>false,
        "message"=>"Server Error: ".$e->getMessage()
    ]);
    exit;
}
?>
