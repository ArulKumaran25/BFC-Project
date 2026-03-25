<?php
session_start();
include "db.php";

if ($_POST['location']) {
    $_SESSION['user_location'] = $_POST['location'];
    echo json_encode(['success' => true]);
}
?>