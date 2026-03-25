<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$host = "127.0.0.1:3306";
$user = "u927875049_Flytowards";
$pass = "Flytowardsadmin26";
$db = "u927875049_Flytowards";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch ALL menu items
    $stmt = $pdo->prepare("SELECT id, name, price, image, type, category, status 
                          FROM menu_items WHERE status = 'active' ORDER BY created_at DESC");
    $stmt->execute();
    $menu = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch UNIQUE categories for dropdown
    $catStmt = $pdo->query("SELECT DISTINCT category FROM menu_items WHERE status = 'active' AND category IS NOT NULL AND category != '' ORDER BY category");
    $categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo json_encode([
        'success' => true,
        'menu' => $menu,
        'categories' => array_unique(array_merge(['all', 'main'], $categories))
    ]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'menu' => [], 'categories' => ['all', 'main']]);
}
?>