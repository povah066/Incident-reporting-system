<?php
include '../config/config.php';

// CHECK IF ID IS SENT
if(isset($_POST['id'])){
    $id = $_POST['id'];

    mysqli_query($conn,"
    UPDATE notifications 
    SET is_read = 1 
    WHERE notification_id = '$id'
    ");
}
?>