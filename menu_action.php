<?php
include "db.php";

$id = $_POST['id'] ?? '';
$name = $_POST['name'];
$price = $_POST['price'];
$type = $_POST['type'];

$imagePath = "";

if(isset($_FILES['image'])){
    $folder = "images/";
    if(!is_dir($folder)) mkdir($folder);
    $fileName = time()."_".$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $folder.$fileName);
    $imagePath = $folder.$fileName;
}

if($id==""){
    $stmt=$conn->prepare(
        "INSERT INTO menu_items (name,price,image,type,status)
         VALUES (?,?,?,?, 'active')"
    );
    $stmt->bind_param("sdss",$name,$price,$imagePath,$type);
    $stmt->execute();
    echo json_encode(["message"=>"Menu Added"]);
}else{
    if($imagePath!=""){
        $stmt=$conn->prepare(
            "UPDATE menu_items SET name=?,price=?,image=?,type=? WHERE id=?"
        );
        $stmt->bind_param("sdssi",$name,$price,$imagePath,$type,$id);
    }else{
        $stmt=$conn->prepare(
            "UPDATE menu_items SET name=?,price=?,type=? WHERE id=?"
        );
        $stmt->bind_param("sdsi",$name,$price,$type,$id);
    }
    $stmt->execute();
    echo json_encode(["message"=>"Menu Updated"]);
}