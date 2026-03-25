<?php
header('Content-Type: application/json');
require_once 'db.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    echo json_encode(['success' => false, 'message' => '❌ Valid ID required']);
    exit;
}

$stmt = $conn->prepare("DELETE FROM offers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

echo json_encode([
    'success' => $stmt->affected_rows > 0,
    'message' => $stmt->affected_rows > 0 ? '✅ Offer deleted!' : '❌ Offer not found'
]);
?>