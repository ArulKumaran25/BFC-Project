<?php
include 'db.php';

$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$price = $_POST['price'] ?? '';
$type = $_POST['type'] ?? '';
$description = $_POST['description'] ?? '';

$imagePath = '';

if (!empty($_FILES['image']['name'])) {
    $folder = "uploads/";
    if (!is_dir($folder)) mkdir($folder);

    $fileName = time() . "_" . basename($_FILES['image']['name']);
    $target = $folder . $fileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $imagePath = $target;
    }
}

if ($id) {
    // UPDATE
    if ($imagePath) {
        $stmt = $conn->prepare(
            "UPDATE menu_items 
             SET name=?, price=?, type=?, description=?, image=? 
             WHERE id=?"
        );
        $stmt->bind_param("sdsssi", $name, $price, $type, $description, $imagePath, $id);
    } else {
        $stmt = $conn->prepare(
            "UPDATE menu_items 
             SET name=?, price=?, type=?, description=? 
             WHERE id=?"
        );
        $stmt->bind_param("sdssi", $name, $price, $type, $description, $id);
    }
    $stmt->execute();
    echo json_encode(["message"=>"Menu updated successfully"]);
} else {
    // INSERT
    $stmt = $conn->prepare(
        "INSERT INTO menu_items (name, price, type, description, image) 
         VALUES (?,?,?,?,?)"
    );
    $stmt->bind_param("sdsss", $name, $price, $type, $description, $imagePath);
    $stmt->execute();
    echo json_encode(["message"=>"Menu added successfully"]);
}