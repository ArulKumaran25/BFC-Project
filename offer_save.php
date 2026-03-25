<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => '❌ Only POST allowed']);
    exit;
}

$id          = trim($_POST['id'] ?? '');
$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$discount    = intval($_POST['discount_percentage'] ?? 0);
$image       = trim($_POST['image'] ?? '');
$start_date  = trim($_POST['start_date'] ?? '');
$end_date    = trim($_POST['end_date'] ?? '');
$is_active   = ($_POST['is_active'] ?? '1') === '1' ? 1 : 0;

if (empty($title)) {
    echo json_encode(['success' => false, 'message' => '❌ Title is required']);
    exit;
}

if ($id) {
    // UPDATE existing offer
    $sql  = "UPDATE offers SET title=?, description=?, discount_percentage=?, image=?, start_date=?, end_date=?, is_active=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param("ssissssi", $title, $description, $discount, $image, $start_date, $end_date, $is_active, $id);
    $stmt->execute();
    echo json_encode([
        'success' => $stmt->affected_rows >= 0,
        'message' => $stmt->affected_rows > 0 ? '✅ Offer updated!' : '⚠️ No changes made'
    ]);
} else {
    // INSERT new offer
    $sql  = "INSERT INTO offers (title, description, discount_percentage, image, start_date, end_date, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param("ssisssi", $title, $description, $discount, $image, $start_date, $end_date, $is_active);
    $stmt->execute();
    echo json_encode([
        'success' => true,
        'message' => '✅ Offer added! ID: ' . $conn->insert_id,
        'id'      => $conn->insert_id
    ]);
}
?>