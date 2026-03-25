<?php
include 'db.php';
$id = intval($_GET['id']);
if($id){
    $sql = "DELETE FROM menu_items WHERE id=$id";
    if(mysqli_query($conn,$sql)){
        echo json_encode(['success'=>true,'message'=>'Menu deleted!']);
    } else {
        echo json_encode(['success'=>false,'message'=>'Database error']);
    }
}
?>