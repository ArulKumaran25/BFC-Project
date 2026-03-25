<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

try {
    $stmt = $pdo->query("
        SELECT * FROM offers 
        WHERE is_active = 1 
        AND end_date > NOW() 
        ORDER BY start_date DESC 
        LIMIT 5
    ");
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($offers);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>