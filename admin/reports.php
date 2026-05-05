<?php
include '../config/config.php';
include '../includes/header.php';

$res = mysqli_query($conn,"SELECT * FROM incidents ORDER BY created_at DESC");

echo "<h2>Incident Reports</h2>";
echo "<table class='table table-bordered'>
<tr><th>ID</th><th>Type</th><th>Location</th><th>Urgency</th><th>Status</th><th>Date</th></tr>";

while($row = mysqli_fetch_assoc($res)){
    echo "<tr>
    <td>{$row['incident_id']}</td>
    <td>{$row['incident_type']}</td>
    <td>{$row['location']}</td>
    <td>{$row['urgency']}</td>
    <td>{$row['status']}</td>
    <td>{$row['created_at']}</td>
    </tr>";
}
echo "</table>";
?>
