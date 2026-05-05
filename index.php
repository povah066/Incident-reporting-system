<?php
session_start();

if(isset($_SESSION['role'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: admin/dashboard.php"); exit;
    }
    if($_SESSION['role'] == 'authority'){
        header("Location: authority/dashboard.php"); exit;
    }
    if($_SESSION['role'] == 'user'){
        header("Location: user/dashboard.php"); exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SafeSpace Hub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- ✅ FIXED MAP CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>

/* DARK MODE */
body{
background:#0f172a;
color:white;
font-family:'Segoe UI';
transition:0.3s;
}

.light-mode{
background:#f5f7fa;
color:black;
}

/* NAVBAR */
.navbar{
background:rgba(0,0,0,0.8);
backdrop-filter:blur(10px);
}

.nav-link:hover{
color:#ff4b5c !important;
}

/* HERO */
.hero{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
text-align:center;
background:linear-gradient(135deg,#1e3c72,#2a5298);
}

.btn-main{
background:#ff4b5c;
border:none;
border-radius:30px;
padding:12px 25px;
}

/* COUNTERS */
.counter{
font-size:2rem;
font-weight:bold;
color:#ff4b5c;
}

/* MAP */
#map{
height:300px;
border-radius:15px;
margin-top:20px;
}

/* FLOATING BUTTON */
.chat-btn{
position:fixed;
bottom:20px;
right:20px;
background:#ff4b5c;
color:white;
padding:15px;
border-radius:50%;
font-size:20px;
cursor:pointer;
}

/* DARK TOGGLE */
.toggle-btn{
cursor:pointer;
font-size:20px;
margin-left:10px;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark px-4 fixed-top">

<a class="navbar-brand fw-bold">🛡 SafeSpace</a>

<div class="ms-auto d-flex align-items-center">

<i class="fa-solid fa-bell text-white me-3"></i>
<i class="fa-solid fa-moon toggle-btn text-white" onclick="toggleMode()"></i>

<a href="auth/login.php" class="btn btn-outline-light ms-3">Login</a>
<a href="auth/register.php" class="btn btn-main ms-2">Register</a>

</div>

</nav>

<!-- HERO -->
<section class="hero">

<div>

<h1>Your Safety, Your Voice 🛡</h1>

<p class="mt-3">
Report issues, view incidents, and help keep your community safe.
</p>

<a href="auth/register.php" class="btn btn-main m-2">Get Started</a>
<a href="auth/login.php" class="btn btn-light m-2">Login</a>

</div>

</section>

<!-- HOW IT WORKS -->
<section class="container text-center py-5">

<h2>How It Works</h2>

<div class="row mt-4">

<div class="col-md-4">
<i class="fa-solid fa-pen-to-square fa-2x mb-3 text-danger"></i>
<h5>Report</h5>
<p>Submit incidents quickly with location and details.</p>
</div>

<div class="col-md-4">
<i class="fa-solid fa-eye fa-2x mb-3 text-danger"></i>
<h5>Track</h5>
<p>View incidents and monitor updates in real-time.</p>
</div>

<div class="col-md-4">
<i class="fa-solid fa-handshake fa-2x mb-3 text-danger"></i>
<h5>Respond</h5>
<p>Authorities act fast to keep your community safe.</p>
</div>

</div>

</section>

<!-- STATS -->
<section class="container text-center py-5">

<h2>System Statistics</h2>

<div class="row mt-4">

<div class="col-md-4">
<div class="counter" id="users">0</div>
<p>Users</p>
</div>

<div class="col-md-4">
<div class="counter" id="incidents">0</div>
<p>Incidents Reported</p>
</div>

<div class="col-md-4">
<div class="counter" id="responses">0</div>
<p>Responses</p>
</div>

</div>

</section>

<!-- MAP -->
<section class="container py-5">

<h2 class="text-center mb-4">Live  Map</h2>

<div id="map"></div>

</section>

<!-- CONTACT -->
<section class="container text-center py-5">

<h2>Contact Us</h2>

<p>Connect with us</p>

<div class="mt-3">

<a href="#" class="text-danger fs-4 m-2">
<i class="fab fa-facebook"></i>
</a>

<a href="#" class="text-danger fs-4 m-2">
<i class="fab fa-instagram"></i>
</a>

<a href="#" class="text-danger fs-4 m-2">
<i class="fa-solid fa-envelope"></i>
</a>

<a href="#" class="text-danger fs-4 m-2">
<i class="fab fa-twitter"></i>
</a>

</div>

</section>

<!-- FLOATING CHAT -->
<div class="chat-btn">
💬
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

/* DARK MODE */
function toggleMode(){
document.body.classList.toggle("light-mode");
}

/* COUNTER ANIMATION */
function animateCounter(id, max){
let count = 0;
let interval = setInterval(()=>{
count++;
document.getElementById(id).innerText = count;
if(count >= max) clearInterval(interval);
},20);
}

animateCounter("users",120);
animateCounter("incidents",300);
animateCounter("responses",280);

/* MAP */
var map = L.map('map').setView([-1.286389,36.817223],6);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
maxZoom:19
}).addTo(map);

L.marker([-1.286389,36.817223]).addTo(map)
.bindPopup("Sample Incident Location");

</script>

</body>
</html>