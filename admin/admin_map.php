<?php
include '../config/config.php';


// Secure admin access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Incident Map | Safespace Hub</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
:root{
    --bg-dark:#1e2235;
    --sidebar-bg:#282d47;
    --card-bg:#2b304d;
    --accent-red:#f44336;
    --text-main:#fff;
}

/* General */
body{
    margin:0;
    font-family:'Inter',sans-serif;
    background-color:var(--bg-dark);
    color:var(--text-main);
}

/* Sidebar */
.sidebar{
    width:220px;
    background-color:var(--sidebar-bg);
    height:100vh;
    position:fixed;
    left:0;
    padding:25px;
    overflow-y:auto;
}

.sidebar h2{
    color:var(--accent-red);
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    padding:14px;
    color:white;
    text-decoration:none;
    border-radius:12px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.05);
}

/* Main */
.main-wrapper{
    margin-left:220px;
    padding:25px;
}

/* Map Card */
.map-card{
    background:var(--card-bg);
    padding:15px;
    border-radius:15px;
}

/* Map */
#map{
    height:600px;
    border-radius:12px;
}

/* Responsive */
@media(max-width:768px){
    .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }
    .main-wrapper{
        margin-left:0;
    }
}
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
<h2>Admin Hub</h2>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="users.php">👥 Manage Users</a>
<a href="view_incidents.php">🚨 View Incidents</a>
<a href="admin_map.php">🗺 Emergency Map</a>
<a href="settings.php">⚙ Settings</a>
<a href="../auth/logout.php" style="color:var(--accent-red);">🚪 Logout</a>
</div>

<!-- Main -->
<div class="main-wrapper">

<h2>🗺 Incident Monitoring Dashboard </h2>

<div class="map-card">
    <div id="map"></div>
</div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

// ✅ Default map center → MERU COUNTY
var map = L.map('map').setView([0.0470, 37.6496], 11);

// Map tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Layer group (prevents duplication)
let markersLayer = L.layerGroup().addTo(map);

// Load incidents
function loadIncidents(){

    fetch("../api/fetch_incidents.php")
    .then(response => response.json())
    .then(data => {

        markersLayer.clearLayers();

        let bounds = [];

        data.forEach(function(incident){

            if(!incident.latitude || !incident.longitude) return;

            let lat = parseFloat(incident.latitude);
            let lng = parseFloat(incident.longitude);

            bounds.push([lat, lng]);

            let color = "blue";

            // Status colors
            if(incident.status.toLowerCase() === "pending"){
                color = "red";
            } else if(incident.status.toLowerCase() === "resolved"){
                color = "green";
            }

            // High urgency override
            if(incident.urgency && incident.urgency.toLowerCase() === "high"){
                color = "orange";
            }

            let marker = L.circleMarker([lat, lng], {
                color: color,
                radius: 8
            }).addTo(markersLayer);

            marker.bindPopup(
                "<b>Type:</b> " + incident.incident_type + "<br>" +
                "<b>Description:</b> " + incident.description + "<br>" +
                "<b>Status:</b> " + incident.status + "<br>" +
                "<b>Urgency:</b> " + incident.urgency
            );

        });

        // ✅ Auto zoom to incidents
        if(bounds.length > 0){
            map.fitBounds(bounds);
        }

    })
    .catch(error => {
        console.error("Error loading incidents:", error);
    });
}

// Initial load
loadIncidents();

// Refresh every 5 seconds
setInterval(loadIncidents, 5000);

</script>

</body>
</html>