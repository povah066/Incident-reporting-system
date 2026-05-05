<?php
include '../config/config.php';

/* ACCESS CONTROL */
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['police','fire','medic'])){
    header("Location: ../auth/login.php");
    exit;
}

$role = $_SESSION['role'];

/* ROLE → INCIDENT TYPES */
$roleMap = [
    'police' => ['Theft','Harassment','Accident'],
    'fire'   => ['Accident'],
    'medic'  => ['Medical Emergency','Accident']
];

$types = $roleMap[$role];
$typeList = "'" . implode("','", $types) . "'";

/* FETCH INCIDENTS WITH LOCATION */
$incidents = mysqli_query($conn,"
    SELECT * FROM incidents 
    WHERE incident_type IN ($typeList)
    AND latitude IS NOT NULL
    AND longitude IS NOT NULL
    ORDER BY created_at DESC
");

$incidentData = [];

while($row = mysqli_fetch_assoc($incidents)){
    $incidentData[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Authority Map</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#0f172a;
    color:white;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:#020617;
    position:fixed;
    padding:20px;
}
.sidebar h2{
    color:#38bdf8;
    margin-bottom:30px;
}
.sidebar a{
    display:block;
    padding:12px;
    color:white;
    text-decoration:none;
    margin-bottom:10px;
    border-radius:8px;
}
.sidebar a:hover{
    background:#1e293b;
    color:#38bdf8;
}

/* MAIN */
.main{
    margin-left:260px;
    padding:20px;
}

/* MAP */
#map{
    height:85vh;
    border-radius:12px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🚨 Authority</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="view_incidents.php">🚨 Incidents</a>
    <a href="map.php">🗺️ Map</a>
    <a href="notifications.php">🔔 Notifications</a>
    <a href="settings.php">⚙️ Settings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">
    <h2>🗺️ Incident Map</h2>

    <div id="map"></div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
/* INIT MAP */
var map = L.map('map').setView([0.0236, 37.9062], 6); // Kenya center

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
    maxZoom: 19
}).addTo(map);

/* INCIDENT DATA FROM PHP */
let incidents = <?php echo json_encode($incidentData); ?>;

/* ADD MARKERS */
incidents.forEach(i => {

    let marker = L.marker([i.latitude, i.longitude]).addTo(map);

    marker.bindPopup(`
        <b>Type:</b> ${i.incident_type} <br>
        <b>Description:</b> ${i.description} <br>
        <b>Urgency:</b> ${i.urgency} <br>
        <b>Status:</b> ${i.status} <br>
        <b>Date:</b> ${i.created_at}
    `);

});
</script>

</body>
</html>