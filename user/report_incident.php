<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/config.php';

// Secure user access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: ../auth/login.php");
    exit;
}

$message = "";

if(isset($_POST['submit'])){

    $type = mysqli_real_escape_string($conn,$_POST['incident_type']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $urgency = mysqli_real_escape_string($conn,$_POST['urgency']);
    $anonymous = isset($_POST['anonymous']) ? 1 : 0;
    $user_id = $_SESSION['user_id'];

    // GPS LOCATION
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    /* ===============================
       VIDEO UPLOAD
    =============================== */

    $video_path = "";

    if(isset($_FILES['video']) && $_FILES['video']['size'] > 0){

        $target_dir = "../uploads/";

        if(!is_dir($target_dir)){
            mkdir($target_dir,0777,true);
        }

        $video_name = time().'_'.basename($_FILES['video']['name']);

        move_uploaded_file($_FILES['video']['tmp_name'],$target_dir.$video_name);

        $video_path = $video_name;
    }

    /* ===============================
       AUTO ASSIGN AUTHORITY
    =============================== */

    $assigned_authority = "General Authority";

    if(strtolower($type) == "theft"){
        $assigned_authority = "Police";
    }
    elseif(strtolower($type) == "medical emergency"){
        $assigned_authority = "Hospital";
    }

    /* ===============================
       INSERT INCIDENT
    =============================== */

    $stmt = $conn->prepare("
        INSERT INTO incidents
        (user_id, incident_type, description, urgency, anonymous, video_path, latitude, longitude, status, assigned_authority)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)
    ");

    $stmt->bind_param("isssissss",
        $user_id,
        $type,
        $description,
        $urgency,
        $anonymous,
        $video_path,
        $latitude,
        $longitude,
        $assigned_authority
    );

    if($stmt->execute()){

        /* ===============================
           ✅ INSERT NOTIFICATION (METHOD 1)
        =============================== */

        $messageText = "New " . $type . " incident reported";

        // Map incident type to authority role (must match authority login roles)
        $role = "";

        if(strtolower($type) == "theft"){
            $role = "police";
        }
        elseif(strtolower($type) == "medical emergency"){
            $role = "medic";
        }
        else{
            $role = "admin";
        }

        // Insert into notifications table
        $notif_stmt = $conn->prepare("
            INSERT INTO notifications (message, role, status, created_at)
            VALUES (?, ?, 'unread', NOW())
        ");

        $notif_stmt->bind_param("ss", $messageText, $role);
        $notif_stmt->execute();

        // Redirect after success
        header("Location: dashboard.php");
        exit;

    }else{
        $message = "Error submitting incident: ".$stmt->error;
    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Report Incident - SafeSpace ReportHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Leaflet Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>

body{
background:linear-gradient(135deg,#141e30,#243b55);
font-family:'Segoe UI',sans-serif;
color:white;
}

.container-box{
max-width:700px;
margin:60px auto;
background:rgba(255,255,255,0.08);
padding:30px;
border-radius:20px;
backdrop-filter: blur(10px);
box-shadow:0 8px 32px rgba(0,0,0,0.3);
}

#map{
height:250px;
border-radius:10px;
margin-bottom:20px;
}

</style>

</head>

<body>

<div class="container-box">

<h3>🚨 Report Incident</h3>

<?php if($message!=""){ ?>
<div class="alert alert-danger"><?php echo $message; ?></div>
<?php } ?>

<!-- MINI MAP -->
<div id="map"></div>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Incident Type</label>
<select name="incident_type" class="form-control" required>
<option value="">Select type</option>
<option>Theft</option>
<option>Medical Emergency</option>
<option>Harassment</option>
<option>Accident</option>
</select>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control" required></textarea>
</div>

<div class="mb-3">
<label>Urgency</label>
<select name="urgency" class="form-control">
<option>Low</option>
<option>Medium</option>
<option>High</option>
</select>
</div>

<div class="mb-3">
<label>Upload Video Evidence (Optional)</label>
<input type="file" name="video" class="form-control">
</div>

<div class="mb-3 form-check">
<input type="checkbox" name="anonymous" class="form-check-input">
<label class="form-check-label">Submit anonymously</label>
</div>

<!-- GPS LOCATION -->
<input type="hidden" name="latitude" id="latitude">
<input type="hidden" name="longitude" id="longitude">

<button type="submit" name="submit" class="btn btn-primary w-100">Submit Incident</button>

</form>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView([0,0],13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
maxZoom:19
}).addTo(map);

if(navigator.geolocation){

navigator.geolocation.getCurrentPosition(function(position){

var lat = position.coords.latitude;
var lon = position.coords.longitude;

document.getElementById("latitude").value = lat;
document.getElementById("longitude").value = lon;

map.setView([lat,lon],15);

L.marker([lat,lon]).addTo(map)
.bindPopup("📍 Your current location")
.openPopup();

});

}else{

alert("Geolocation not supported by this browser");

}

</script>

</body>
</html>