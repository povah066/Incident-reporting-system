<?php
include '../config/config.php';

// Validate input
if(!isset($_POST['user_id']) || !is_numeric($_POST['user_id'])){
    exit("Invalid user");
}

if(!isset($_POST['message']) || empty(trim($_POST['message']))){
    exit("Empty message");
}

$user_id = intval($_POST['user_id']);
$message = mysqli_real_escape_string($conn, $_POST['message']);

// Insert message as AUTHORITY (admin)
$query = "
    INSERT INTO live_chat (user_id, sender, message) 
    VALUES ('$user_id', 'authority', '$message')
";

if(mysqli_query($conn, $query)){
    echo "success";
}else{
    echo "error: " . mysqli_error($conn);
}
?>