<?php
include '../config/config.php';

session_start();

$user_id = $_SESSION['user_id'];
$message = $_POST['message'];
$role = $_POST['role'];

mysqli_query($conn, "
INSERT INTO chats (user_id, support_role, sender, message)
VALUES ('$user_id','$role','user','$message')
");
?>