<?php
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('Access-Control-Allow-Origin: *');

$host = "127.0.0.1:3306";


$user = "u927875049_Flytowards";

$pass = "Flytowardsadmin26";

$db = "u927875049_Flytowards";
$lastEventId = isset($_SERVER['HTTP_LAST_EVENT_ID']) ? $_SERVER['HTTP_LAST_EVENT_ID'] : 0;

while (true) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Check if offers table changed (simple polling)
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM offers WHERE status='active'");
        $currentCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        if ($currentCount != $lastEventId) {
            echo "data: " . json_encode(['type' => 'offers_update']) . "

";
            ob_flush();
            flush();
            $lastEventId = $currentCount;
        }
        
    } catch(Exception $e) {
        echo "data: " . json_encode(['type' => 'error', 'message' => 'Stream error']) . "

";
        ob_flush();
        flush();
    }
    
    sleep(2); // Check every 2 seconds
}
?>