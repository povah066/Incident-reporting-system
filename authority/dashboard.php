<?php

include '../config/config.php';

/* ACCESS CONTROL */
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['police','fire','medic'])){
    header("Location: ../auth/login.php");
    exit;
}

$role = $_SESSION['role'];

/* ROLE → INCIDENT TYPES (MATCH YOUR DATABASE VALUES) */
$roleMap = [
    'police' => ['Theft','Harassment','Accident'],
    'fire'   => ['Accident'],
    'medic'  => ['Medical Emergency','Accident']
];

$types = $roleMap[$role];
$typeList = "'" . implode("','", $types) . "'";

/* FETCH INCIDENTS */
$incidents = mysqli_query($conn, "
    SELECT * FROM incidents 
    WHERE incident_type IN ($typeList)
    ORDER BY created_at DESC
");

/* ✅ FIXED NOTIFICATION COUNT */
$notifCountQuery = mysqli_query($conn,"
SELECT COUNT(*) as total 
FROM notifications 
WHERE role='$role' AND (is_read=0 OR is_read IS NULL)
");
$notifCountRow = mysqli_fetch_assoc($notifCountQuery);
$notifCount = $notifCountRow['total'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Authority Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
    padding:30px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:20px;
    margin-bottom:20px;
}
.card{
    background:#1e293b;
    padding:20px;
    border-radius:12px;
}

/* TABLE */
.table-container{
    background:#1e293b;
    padding:20px;
    border-radius:12px;
}
table{
    width:100%;
    color:white;
}
th,td{
    padding:10px;
    border-bottom:1px solid #334155;
}

/* NOTIFICATIONS */
.notif{
    position:relative;
    cursor:pointer;
    font-size:22px;
}
.notif span{
    background:red;
    padding:3px 7px;
    border-radius:50%;
    position:absolute;
    top:-8px;
    right:-10px;
    font-size:12px;
}

.dropdown-box{
    display:none;
    position:absolute;
    right:0;
    top:30px;
    background:#1e293b;
    width:320px;
    border-radius:10px;
    padding:10px;
    max-height:300px;
    overflow-y:auto;
    z-index:999;
}
.dropdown-item{
    border-bottom:1px solid #334155;
    padding:10px;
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

<!-- MAIN -->
<div class="main">

<div class="header">
    <h2><?php echo strtoupper($role); ?> Dashboard</h2>

    <!-- NOTIFICATION ICON -->
    <div class="notif" onclick="toggleNotif()">
        🔔
        <span id="notifCount"><?php echo $notifCount; ?></span>

        <div class="dropdown-box" id="notifBox"></div>
    </div>
</div>

<!-- CARDS -->
<div class="cards">
    <div class="card">
        <h4>Total Incidents</h4>
        <h2><?php echo mysqli_num_rows($incidents); ?></h2>
    </div>

    <div class="card">
        <h4>Unread Notifications</h4>
        <h2><?php echo $notifCount; ?></h2>
    </div>
</div>

<!-- INCIDENT TABLE -->
<div class="table-container">
    <h3>Relevant Incidents</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Description</th>
            <th>Type</th>
            <th>Urgency</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($incidents)): ?>
        <tr>
            <td><?php echo $row['incident_id']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['incident_type']; ?></td>
            <td><?php echo $row['urgency']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</div>

<script>
// LOAD NOTIFICATIONS
function loadNotifications(){
    fetch("fetch_notifications.php")
    .then(res => res.json())
    .then(data => {

        let box = document.getElementById("notifBox");
        let count = document.getElementById("notifCount");

        box.innerHTML = "";
        count.innerText = data.length;

        data.forEach(n => {
            let div = document.createElement("div");
            div.classList.add("dropdown-item");

            div.innerHTML = `
                <b>${n.title}</b><br>
                ${n.message}<br>
                <small>${n.created_at}</small>
            `;

            box.appendChild(div);
        });

    });
}

// TOGGLE DROPDOWN
function toggleNotif(){
    let box = document.getElementById("notifBox");
    box.style.display = (box.style.display === "block") ? "none" : "block";
}

// AUTO LOAD + REFRESH
loadNotifications();
setInterval(loadNotifications, 5000);
</script>

</body>
</html>