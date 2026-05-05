<?php

include '../config/config.php';


/* ACCESS CONTROL */
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['police','fire','medic'])){
    header("Location: ../auth/login.php");
    exit;
}

/* MARK INCIDENT AS RESOLVED */
if(isset($_GET['resolve'])){
    $id = $_GET['resolve'];
    mysqli_query($conn,"UPDATE incidents SET status='Resolved' WHERE incident_id='$id'");
    header("Location:view_incidents.php");
    exit;
}

/* MARK INCIDENT AS IN PROGRESS */
if(isset($_GET['inprogress'])){
    $id = $_GET['inprogress'];
    mysqli_query($conn,"UPDATE incidents SET status='In Progress' WHERE incident_id='$id'");
    header("Location:view_incidents.php");
    exit;
}

/* SAVE AUTHORITY RESPONSE */
if(isset($_POST['respond'])){
    $incident_id = $_POST['incident_id'];
    $response = mysqli_real_escape_string($conn, $_POST['response']);

    mysqli_query($conn,"
        INSERT INTO authority_responses (report_id, response, created_at)
        VALUES ('$incident_id', '$response', NOW())
    ");

    header("Location:view_incidents.php");
    exit;
}

/* ================= ROLE FILTER LOGIC ================= */

$role = $_SESSION['role'];

if($role == 'police'){
    $incidents = mysqli_query($conn,"
        SELECT * FROM incidents
        WHERE incident_type IN ('Theft','Harassment','Accident')
        ORDER BY created_at DESC
    ");
}
elseif($role == 'medic'){
    $incidents = mysqli_query($conn,"
        SELECT * FROM incidents
        WHERE incident_type IN ('Medical Emergency','Harassment','Accident')
        ORDER BY created_at DESC
    ");
}
elseif($role == 'fire'){
    $incidents = mysqli_query($conn,"
        SELECT * FROM incidents
        WHERE incident_type IN ('Fire','Accident')
        ORDER BY created_at DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Incident Response Center</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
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
    padding:30px;
}

/* TABLE STYLE (UNCHANGED) */
h1{
    margin-bottom:20px;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
    border-radius:10px;
    overflow:hidden;
}
th,td{
    padding:12px;
    border-bottom:1px solid #334155;
}
th{
    background:#020617;
}
tr:hover{
    background:#334155;
}
button{
    padding:6px 12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
.resolve{
    background:green;
    color:white;
}
.inprogress{
    background:orange;
    color:white;
}
.respond{
    background:#38bdf8;
    color:white;
}
textarea{
    width:100%;
    height:60px;
    border-radius:6px;
    border:none;
    padding:8px;
    margin-top:5px;
}
.response-box{
    background:#334155;
    border-radius:6px;
    padding:8px;
    margin-top:5px;
    font-size:0.9rem;
}
.response-header{
    color:#38bdf8;
    font-weight:600;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🚨 Authority</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="view_incidents.php">🚨 Incidents</a>
    <a href="notifications.php">🔔 Notifications</a>
    <a href="map.php">🗺️ Map</a>
    <a href="settings.php">⚙️ Settings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<h1>🚨 Response Center</h1>

<table>
<tr>
<th>Incident ID</th>
<th>User ID</th>
<th>Type</th>
<th>Description</th>
<th>Status</th>
<th>Date</th>
<th>Actions</th>
<th>Response</th>
</tr>

<?php while($row=mysqli_fetch_assoc($incidents)){ ?>
<tr>
<td><?php echo $row['incident_id']; ?></td>
<td><?php echo $row['user_id']; ?></td>
<td><?php echo $row['incident_type']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['created_at']; ?></td>

<td>
<a href="?resolve=<?php echo $row['incident_id']; ?>">
<button class="resolve">Resolve</button>
</a>

<a href="?inprogress=<?php echo $row['incident_id']; ?>">
<button class="inprogress">In Progress</button>
</a>
</td>

<td>
<?php
$responses = mysqli_query($conn,"
SELECT * FROM authority_responses 
WHERE report_id='{$row['incident_id']}'
ORDER BY created_at ASC
");

while($resp=mysqli_fetch_assoc($responses)){
    echo "<div class='response-box'>
    <span class='response-header'>Response:</span> "
    .htmlspecialchars($resp['response'])."
    <br><small style='color:#94a3b8'>{$resp['created_at']}</small>
    </div>";
}
?>

<form method="POST">
<input type="hidden" name="incident_id" value="<?php echo $row['incident_id']; ?>">
<textarea name="response" placeholder="Write response..."></textarea>
<button class="respond" name="respond">Send</button>
</form>

</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>