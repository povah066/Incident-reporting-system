<?php
include '../config/config.php';
session_start();

// Only authority/admin access
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['authority','admin'])){
    header("Location: ../auth/login.php");
    exit;
}

// Total incidents
$total_incidents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM incidents"))['total'];
$pending_incidents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM incidents WHERE status='pending'"))['total'];
$urgent_incidents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM incidents WHERE urgency='high'"))['total'];

// Incidents by urgency
$urgency_result = mysqli_query($conn, "SELECT urgency, COUNT(*) AS count FROM incidents GROUP BY urgency");
$urgency_labels = [];
$urgency_counts = [];
while($row = mysqli_fetch_assoc($urgency_result)){
    $urgency_labels[] = ucfirst($row['urgency']);
    $urgency_counts[] = $row['count'];
}

// Incidents by type
$type_result = mysqli_query($conn, "SELECT incident_type, COUNT(*) AS count FROM incidents GROUP BY incident_type");
$type_labels = [];
$type_counts = [];
while($row = mysqli_fetch_assoc($type_result)){
    $type_labels[] = $row['incident_type'];
    $type_counts[] = $row['count'];
}

// Recent incidents
$recentIncidentsQuery = mysqli_query($conn,"SELECT i.*, u.fullname FROM incidents i LEFT JOIN users u ON i.user_id=u.user_id ORDER BY i.created_at DESC LIMIT 10");

// Notifications (urgent incidents)
$notificationsQuery = mysqli_query($conn,"SELECT incident_type, description, created_at FROM incidents WHERE urgency='high' ORDER BY created_at DESC");

// Messages safely
$messagesQuery = null;
$messagesExist = mysqli_query($conn,"SHOW TABLES LIKE 'messages'");
if(mysqli_num_rows($messagesExist) > 0){
    $messagesQuery = mysqli_query($conn,"SELECT m.*, u.fullname FROM messages m LEFT JOIN users u ON m.user_id=u.user_id ORDER BY m.created_at DESC LIMIT 5");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Authority Reports | SafeSpace Hub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{
    --bg-dark:#0f172a;
    --sidebar-bg:#020617;
    --card-bg:#1e293b;
    --accent:#38bdf8;
    --accent-red:#f44336;
    --text-main:#fff;
    --text-muted:#8b8ea3;
}
body{margin:0;font-family:'Segoe UI',sans-serif;background:var(--bg-dark);color:var(--text-main);}
.sidebar{width:240px;background:var(--sidebar-bg);height:100vh;position:fixed;padding:20px;}
.sidebar h2{color:var(--accent);margin-bottom:30px;}
.sidebar a{display:block;padding:12px;color:var(--text-main);text-decoration:none;margin-bottom:10px;border-radius:6px;}
.sidebar a:hover{background:#1e293b;color:var(--accent);}
.main{margin-left:260px;padding:30px;}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px;margin-bottom:30px;}
.card{background:var(--card-bg);padding:20px;border-radius:12px;}
.card h3{color:var(--text-muted);margin-bottom:10px;}
.card h1{font-size:28px;color:var(--accent);}
.notification-area{position:relative;display:inline-block;margin-left:20px;cursor:pointer;}
.bell{font-size:22px;position:relative;}
.bell span{background:var(--accent-red);color:white;font-size:12px;padding:3px 6px;border-radius:50%;position:absolute;top:-8px;right:-10px;}
.dropdown{display:none;position:absolute;right:0;top:35px;background:var(--card-bg);width:300px;border-radius:8px;padding:10px;max-height:300px;overflow-y:auto;box-shadow:0 2px 8px rgba(0,0,0,0.4);}
.dropdown-item{padding:10px;border-bottom:1px solid rgba(255,255,255,0.1);}
.dropdown-item b{color:white;}
.dropdown-item small{color:var(--text-muted);}
.card-chart{background:var(--card-bg);padding:20px;border-radius:12px;margin-bottom:20px;}
.table-responsive{background:var(--card-bg);padding:20px;border-radius:12px;margin-top:20px;}
table th, table td{color:var(--text-main);}
.badge-pending{background:#facc15;color:black;}
.badge-inprogress{background:#38bdf8;color:black;}
.badge-resolved{background:#22c55e;color:black;}
.badge-low{background:#22c55e;}
.badge-medium{background:#facc15;color:black;}
.badge-high{background:#ef4444;}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
<h2>🛡️ SafeSpace Authority</h2>
<a href="authority_dashboard.php">🏠 Dashboard</a>
<a href="authority_incidents.php">📄 All Incidents</a>
<a href="authority_reports.php">📊 Reports/Analytics</a>
<a href="settings.php">⚙️ Settings</a>
<a href="../auth/logout.php">🚪 Logout</a>
</div>

<div class="main">
<header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;">
<h1>📊 Incident Reports</h1>

<div style="display:flex;gap:20px;">
<!-- Notifications -->
<div class="notification-area" id="notifIcon">
<i class="fas fa-bell bell">🔔</i>
<span id="notifCount"><?php echo mysqli_num_rows($notificationsQuery); ?></span>
<div class="dropdown" id="notifDropdown">
<?php while($note=mysqli_fetch_assoc($notificationsQuery)): ?>
<div class="dropdown-item">
<b><?php echo $note['incident_type']; ?></b><br>
<?php echo $note['description']; ?><br>
<small><?php echo date('d M Y H:i', strtotime($note['created_at'])); ?></small>
</div>
<?php endwhile; ?>
</div>
</div>

<!-- Messages -->
<?php if($messagesQuery): ?>
<div class="notification-area" id="msgIcon">
<i class="fas fa-envelope bell">✉️</i>
<span id="msgCount"><?php echo mysqli_num_rows($messagesQuery); ?></span>
<div class="dropdown" id="msgDropdown">
<?php while($msg=mysqli_fetch_assoc($messagesQuery)): ?>
<div class="dropdown-item">
<b><?php echo $msg['fullname'] ?? 'Unknown'; ?></b><br>
<?php echo $msg['message']; ?><br>
<small><?php echo date('d M Y H:i', strtotime($msg['created_at'])); ?></small>
</div>
<?php endwhile; ?>
</div>
</div>
<?php endif; ?>
</div>
</header>

<!-- Cards -->
<div class="cards">
<div class="card">
<h3>Total Incidents</h3>
<h1><?php echo $total_incidents; ?></h1>
</div>
<div class="card">
<h3>Pending</h3>
<h1><?php echo $pending_incidents; ?></h1>
</div>
<div class="card">
<h3>Urgent</h3>
<h1><?php echo $urgent_incidents; ?></h1>
</div>
</div>

<!-- Charts -->
<div class="card-chart">
<h5>Incidents by Urgency</h5>
<canvas id="urgencyChart"></canvas>
</div>

<div class="card-chart">
<h5>Incidents by Type</h5>
<canvas id="typeChart"></canvas>
</div>

<!-- Recent incidents table -->
<div class="table-responsive">
<h5>Recent Incidents</h5>
<table class="table table-bordered table-hover text-white">
<thead>
<tr>
<th>ID</th>
<th>Type</th>
<th>Description</th>
<th>Reported By</th>
<th>Status</th>
<th>Urgency</th>
<th>Date</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($recentIncidentsQuery)): ?>
<tr>
<td><?php echo $row['incident_id']; ?></td>
<td><?php echo $row['incident_type']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['fullname'] ?? 'Unknown'; ?></td>
<td><?php echo ucfirst($row['status']); ?></td>
<td><?php echo ucfirst($row['urgency']); ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Charts
const urgencyCtx = document.getElementById('urgencyChart').getContext('2d');
new Chart(urgencyCtx, {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($urgency_labels); ?>,
        datasets: [{ data: <?php echo json_encode($urgency_counts); ?>, backgroundColor: ['#ef4444','#facc15','#22c55e','#0d6efd'] }]
    }
});

const typeCtx = document.getElementById('typeChart').getContext('2d');
new Chart(typeCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($type_labels); ?>,
        datasets: [{ label:'Incidents by Type', data: <?php echo json_encode($type_counts); ?>, backgroundColor:'#38bdf8' }]
    },
    options:{ scales:{ y:{ beginAtZero:true } } }
});

// Notification toggle
document.getElementById('notifIcon').addEventListener('click', e=>{
    e.stopPropagation();
    const dropdown = document.getElementById('notifDropdown');
    dropdown.style.display = dropdown.style.display==='block'?'none':'block';
});
document.addEventListener('click', ()=>{document.getElementById('notifDropdown').style.display='none';});

// Messages toggle
<?php if($messagesQuery): ?>
document.getElementById('msgIcon').addEventListener('click', e=>{
    e.stopPropagation();
    const dropdown = document.getElementById('msgDropdown');
    dropdown.style.display = dropdown.style.display==='block'?'none':'block';
});
document.addEventListener('click', ()=>{document.getElementById('msgDropdown').style.display='none';});
<?php endif; ?>
</script>
</body>
</html>