<?php
include '../config/config.php';

if(!isset($_SESSION['role'])){
    echo json_encode([]);
    exit;
}

$role = $_SESSION['role'];

$query = mysqli_query($conn, "
SELECT id, title, message, created_at 
FROM notifications 
WHERE role='$role' AND (is_read=0 OR is_read IS NULL)
ORDER BY created_at DESC
");

$data = [];

while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode($data);
?>