<?php
header('Content-Type: application/json');
require_once 'db.php';

$result = $conn->query("SELECT id, title, description, discount_percentage, image, start_date, end_date, is_active, created_at FROM offers ORDER BY created_at DESC");

if (!$result) {
    echo json_encode(['error' => 'Query failed: ' . $conn->error]);
    exit;
}

$offers = [];
while ($row = $result->fetch_assoc()) {
    $offers[] = [
        'id'                  => $row['id'],
        'title'               => $row['title'],
        'description'         => $row['description'],
        'discount_percentage' => $row['discount_percentage'],
        'image'               => $row['image'],
        'start_date'          => $row['start_date'] ? date('Y-m-d', strtotime($row['start_date'])) : '',
        'end_date'            => $row['end_date'] ? date('Y-m-d', strtotime($row['end_date'])) : '',
        'is_active'           => (int)$row['is_active'],
        'created_at'          => $row['created_at'],
    ];
}

echo json_encode($offers);
?>