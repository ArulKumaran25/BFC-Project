<?php
include 'db.php';
$id = intval($_GET['id']);
if($id){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT status FROM menu_items WHERE id=$id"));
    $newStatus = ($row['status']=='active') ? 'inactive' : 'active';
    $sql = "UPDATE menu_items SET status='$newStatus' WHERE id=$id";
    if(mysqli_query($conn,$sql)){
        echo json_encode(['success'=>true,'message'=>'Status changed to '.$newStatus]);
    } else {
        echo json_encode(['success'=>false,'message'=>'Database error']);
    }
}
?>