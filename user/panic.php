<?php
include '../config/config.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Emergency Panic</title>

<style>

body{
font-family:Segoe UI;
background:#0f172a;
color:white;
text-align:center;
}

.container{
margin-top:80px;
}

.panic-btn{
background:red;
color:white;
border:none;
padding:25px 50px;
font-size:28px;
border-radius:50px;
cursor:pointer;
box-shadow:0 0 20px red;
}

.panic-btn:hover{
background:#ff2e2e;
}

.status{
margin-top:20px;
font-size:18px;
}

.contacts{
margin-top:40px;
}

.card{
background:#1e293b;
padding:15px;
margin:10px auto;
width:300px;
border-radius:10px;
}

.call{
background:red;
padding:8px 14px;
border-radius:6px;
color:white;
text-decoration:none;
}

</style>
</head>

<body>

<h1>🚨 Emergency Help</h1>

<div class="container">

<button class="panic-btn" onclick="sendAlert()">
SEND PANIC ALERT
</button>

<div class="status" id="status"></div>

</div>

<div class="contacts">

<h3>Emergency Contacts</h3>

<?php
$contacts = mysqli_query($conn,"SELECT * FROM emergency_contacts");

while($row = mysqli_fetch_assoc($contacts)){
?>

<div class="card">

<b><?php echo $row['name']; ?></b><br>
<?php echo $row['station']; ?><br><br>

<a class="call" href="tel:<?php echo $row['phone']; ?>">
Call <?php echo $row['phone']; ?>
</a>

</div>

<?php } ?>

</div>

<script>

function sendAlert(){

document.getElementById("status").innerHTML="Getting your location...";

navigator.geolocation.getCurrentPosition(function(pos){

let lat = pos.coords.latitude;
let lng = pos.coords.longitude;

fetch("save_alert.php",{
method:"POST",
headers:{
"Content-Type":"application/x-www-form-urlencoded"
},
body:`lat=${lat}&lng=${lng}`
})
.then(res=>res.text())
.then(data=>{

document.getElementById("status").innerHTML =
"🚨 Alert sent to authorities";

});

});

}

</script>

</body>
</html>