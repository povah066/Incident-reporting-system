<?php
include '../config/config.php';

session_start();

$user_id = $_SESSION['user_id'];

$lat = $_POST['lat'];
$lng = $_POST['lng'];

$location = $lat . "," . $lng;

mysqli_query($conn,"INSERT INTO panic_alerts
(user_id,latitude,longitude,location_text)
VALUES
('$user_id','$lat','$lng','$location')");

echo "Alert Sent";
?>