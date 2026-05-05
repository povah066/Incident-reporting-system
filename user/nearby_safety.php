<?php
include '../config/config.php';

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$userQuery = mysqli_query($conn, "SELECT fullname FROM users WHERE user_id='$user_id'");
$userRow = mysqli_fetch_assoc($userQuery);
$userName = $userRow['fullname'];
$profileInitial = strtoupper(substr($userName, 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Safespace Hub | Nearest Police Station</title>

<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root{
    --bg-dark:#1e2235; 
    --sidebar-bg:#282d47; 
    --card-bg:#2b304d;
    --accent-red:#f44336; 
    --text-main:#fff; 
    --text-muted:#8b8ea3;
}
*{box-sizing:border-box;}
body{margin:0;font-family:'Inter',sans-serif;background-color:var(--bg-dark);color:var(--text-main);overflow-x:hidden;}
.sidebar{width:280px;background-color:var(--sidebar-bg);height:100vh;position:fixed;left:-280px;transition:0.3s;z-index:1000;padding:25px;box-shadow:10px 0 20px rgba(0,0,0,0.3);}
.sidebar.active{left:0;}
.sidebar-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:40px;}
.logo-brand{font-size:1.4rem;font-weight:bold;display:flex;align-items:center;gap:10px;}
.logo-brand i{background:var(--accent-red);padding:8px;border-radius:8px;}
.section-label{color:var(--text-muted);font-size:0.7rem;letter-spacing:1px;margin:25px 0 10px 10px;}
.nav-link{display:flex;align-items:center;padding:12px 16px;color:var(--text-main);text-decoration:none;border-radius:10px;margin-bottom:4px;transition:0.2s;font-size:0.95rem;}
.nav-link i{width:25px;font-size:1.1rem;margin-right:10px;}
.nav-link.active{background-color:var(--accent-red);font-weight:600;}
.nav-link:hover:not(.active){background:rgba(255,255,255,0.05);}
.main-wrapper{transition:0.3s;padding:25px;}

/* Header */
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
.profile-btn{width:35px;height:35px;background:#ff5722;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;cursor:pointer;}

/* Section Title */
h1{margin:0;font-size:1.8rem;}
.subtitle{color:var(--text-muted);margin-top:5px;}

/* Container for map and card */
.container{max-width:800px;margin:0 auto;}
.card{background:var(--card-bg);padding:20px;border-radius:12px;margin-bottom:15px;border:1px solid #334155;}
button{width:100%;padding:14px;font-size:16px;border:none;border-radius:10px;background:linear-gradient(135deg,#0ea5e9,#6366f1);color:white;cursor:pointer;font-weight:600;}
button:hover{opacity:0.95;}
#nearestCard{display:none;margin-top:15px;padding:15px;background:#022c22;border:1px solid #22c55e;border-radius:10px;}
#nearestCard .name{font-weight:600;color:#22c55e;font-size:16px;}
#nearestCard .dist{color:#94a3b8;font-size:14px;margin-top:3px;}
.dir-link{display:inline-block;margin-top:8px;color:#38bdf8;text-decoration:none;}
#map{width:100%;height:420px;border-radius:10px;border:1px solid #334155;}
.hint{font-size:13px;color:#64748b;margin-top:8px;}
</style>
</head>

<body>

<!-- Sidebar -->
<nav id="mySidebar" class="sidebar">
    <div class="sidebar-header">
        <div class="logo-brand"><i class="fas fa-shield-alt"></i> Safespace Hub</div>
        <div class="close-btn" onclick="toggleMenu()">&times;</div>
    </div>

    <div class="section-label">MENU</div>
    <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="report_incident.php" class="nav-link"><i class="fas fa-bullseye"></i> Report Incident</a>
    <a href="my_reports.php" class="nav-link"><i class="fas fa-list-ul"></i> My Reports</a>
    <a href="safety_tips.php" class="nav-link"><i class="fas fa-lightbulb"></i> Safety Tips</a>
    <a href="nearby_safety.php" class="nav-link active"><i class="fas fa-map-marker-alt"></i> Nearby Safety</a>
    <a href="chat_support.php" class="nav-link"><i class="fas fa-comment-dots"></i> Chat Support</a>

    <div class="section-label">OTHER</div>
    <a href="settings.php" class="nav-link"><i class="fas fa-cog"></i> Settings</a>
    <a href="helpcenter.php" class="nav-link"><i class="fas fa-question-circle"></i> Help Center</a>
    <a href="../auth/logout.php" style="color: var(--accent-red);" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <header>
        <i class="fas fa-bars" style="font-size:1.5rem;cursor:pointer;" onclick="toggleMenu()"></i>
        <div class="profile-btn"><?php echo $profileInitial; ?></div>
    </header>

    <section class="welcome-area mb-4">
        <h1>Nearest Police Station</h1>
        <p class="subtitle">Find the closest police station to your current location</p>
    </section>

    <div class="container">
        <div class="card">
            <button id="btnUseGps">📍 Use my location – find nearest station</button>

            <div id="nearestCard">
                <div class="name" id="nearestName"></div>
                <div class="dist" id="nearestDist"></div>
                <a id="nearestDir" href="#" target="_blank" class="dir-link">Get directions →</a>
            </div>

            <p class="hint">Allow location access to detect nearest police station.</p>
        </div>

        <div class="card">
            <div id="map"></div>
        </div>
    </div>
</div>

<script>
// Sidebar toggle
function toggleMenu(){document.getElementById('mySidebar').classList.toggle('active');}

// Leaflet map and logic
const OVERPASS_URL = "https://overpass-api.de/api/interpreter";
const map = L.map('map').setView([-1.286389,36.817223],7);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);

let stationsData=[]; let userMarker=null; let nearestMarker=null; let stationMarkers=[];

function fetchPoliceStations(){
    const query = `[out:json];node["amenity"="police"](-4.9,33.9,5.0,41.9);out;`;
    return fetch(OVERPASS_URL,{method:"POST",body:"data="+encodeURIComponent(query)})
    .then(res=>res.json())
    .then(data=>{
        stationsData=(data.elements||[]).map(el=>({name: el.tags?.name || "Police Station", lat: el.lat, lng: el.lon}));
        stationMarkers.forEach(m=>map.removeLayer(m));
        stationMarkers=[];
        stationsData.forEach(s=>{
            let m=L.marker([s.lat,s.lng]).addTo(map);
            m.bindPopup("<b>"+s.name+"</b><br><a target='_blank' href='https://www.google.com/maps/dir//"+s.lat+","+s.lng+"'>Directions</a>");
            stationMarkers.push(m);
        });
    });
}

function distance(lat1,lon1,lat2,lon2){
    const R=6371;
    const dLat=(lat2-lat1)*Math.PI/180;
    const dLon=(lon2-lon1)*Math.PI/180;
    const a=Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
    const c=2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
    return (R*c).toFixed(2);
}

function findNearest(lat,lng){
    let nearest=null; let min=999;
    stationsData.forEach(s=>{
        let d=distance(lat,lng,s.lat,s.lng);
        if(d<min){ min=d; nearest=s; }
    });
    return {station:nearest,dist:min};
}

function showNearest(userLat,userLng){
    let result=findNearest(userLat,userLng);
    if(userMarker) map.removeLayer(userMarker);
    if(nearestMarker) map.removeLayer(nearestMarker);
    userMarker=L.marker([userLat,userLng]).addTo(map).bindPopup("📍 You are here").openPopup();
    nearestMarker=L.marker([result.station.lat,result.station.lng]).addTo(map);
    document.getElementById("nearestName").innerText=result.station.name;
    document.getElementById("nearestDist").innerText=result.dist+" km away";
    document.getElementById("nearestDir").href="https://www.google.com/maps/dir/"+userLat+","+userLng+"/"+result.station.lat+","+result.station.lng;
    document.getElementById("nearestCard").style.display="block";
}

document.getElementById("btnUseGps").addEventListener("click",async function(){
    if(stationsData.length===0) await fetchPoliceStations();
    navigator.geolocation.getCurrentPosition(pos=>{showNearest(pos.coords.latitude,pos.coords.longitude);});
});

fetchPoliceStations();
</script>

</body>
</html>