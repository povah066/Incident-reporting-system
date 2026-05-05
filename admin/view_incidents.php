<?php
include '../config/config.php';



// Secure admin access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

/* FILTER SUPPORT */
$where = [];

if(isset($_GET['status'])){
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where[] = "i.status='$status'";
}

if(isset($_GET['urgency'])){
    $urgency = mysqli_real_escape_string($conn, $_GET['urgency']);
    $where[] = "i.urgency='$urgency'";
}

$query = "
SELECT i.*, u.fullname 
FROM incidents i
LEFT JOIN users u ON i.user_id = u.user_id
";

if(count($where) > 0){
    $query .= " WHERE " . implode(" AND ", $where);
}

$query .= " ORDER BY i.created_at DESC";

$incidentsQuery = mysqli_query($conn, $query);
$totalIncidents = mysqli_num_rows($incidentsQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | View Incidents</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --bg-dark:#1e2235;
    --sidebar-bg:#282d47;
    --card-bg:#2b304d;
    --accent-red:#f44336;
    --text-main:#fff;
}

body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background-color:var(--bg-dark);
    color:var(--text-main);
}

.sidebar{
    width:220px;
    background-color:var(--sidebar-bg);
    height:100vh;
    position:fixed;
    left:0;
    padding:25px;
}

.sidebar h2{
    color:var(--accent-red);
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    padding:12px;
    color:white;
    text-decoration:none;
    border-radius:12px;
    margin-bottom:5px;
}

.sidebar a:hover, .sidebar a.active{
    background:#38bdf8;
    color:black;
}

.main-wrapper{
    margin-left:220px;
    padding:25px;
}

.card{
    background:var(--card-bg);
    border-radius:15px;
    padding:20px;
}

.table{
    background:var(--card-bg);
}

th, td{
    color:white;
}

tr:hover{
    background:#334155;
}

.badge-low{background:#22c55e;}
.badge-medium{background:#facc15;color:black;}
.badge-high{background:#ef4444;}

.btn-map{background:#38bdf8;color:black;}
.btn-delete{background:#ef4444;color:white;}
</style>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
<h2>Admin Hub</h2>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="users.php">👥 Manage Users</a>
<a href="view_incidents.php" class="active">🚨 View Incidents</a>
<a href="admin_map.php">🗺 Emergency Map</a>
<a href="settings.php">⚙ Settings</a>
<a href="../auth/logout.php" style="color:var(--accent-red);">🚪 Logout</a>
</div>

<!-- Main -->
<div class="main-wrapper">

<h2 class="mb-3">All Reported Incidents</h2>
<p>Total Incidents: <strong><?php echo $totalIncidents; ?></strong></p>

<div class="card">
<table class="table table-hover table-bordered text-white">

<thead>
<tr>
<th>ID</th>
<th>Type</th>
<th>Description</th>
<th>Reported By</th>
<th>Status</th>
<th>Urgency</th>
<th>Date</th>
<th>Location</th>
<th>Responder</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php if($totalIncidents > 0){ ?>
<?php while($row = mysqli_fetch_assoc($incidentsQuery)){ ?>

<tr>

<td><?php echo $row['incident_id']; ?></td>
<td><?php echo htmlspecialchars($row['incident_type']); ?></td>
<td><?php echo htmlspecialchars($row['description']); ?></td>
<td><?php echo !empty($row['fullname']) ? htmlspecialchars($row['fullname']) : "Unknown User"; ?></td>

<td>
<?php 
$status = $row['status'];
if($status == "pending"){
    echo "<span class='badge bg-warning text-dark'>Pending</span>";
}elseif($status == "resolved"){
    echo "<span class='badge bg-success'>Resolved</span>";
}else{
    echo "<span class='badge bg-secondary'>$status</span>";
}
?>
</td>

<td>
<?php
$urgency = strtolower($row['urgency']);
if($urgency == "low"){
    echo "<span class='badge badge-low'>Low</span>";
}elseif($urgency == "medium"){
    echo "<span class='badge badge-medium'>Medium</span>";
}elseif($urgency == "high"){
    echo "<span class='badge badge-high'>High</span>";
}else{
    echo htmlspecialchars($row['urgency']);
}
?>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>
<?php if(!empty($row['latitude']) && !empty($row['longitude'])){ ?>
<a href="admin_map.php?lat=<?php echo $row['latitude']; ?>&lng=<?php echo $row['longitude']; ?>" class="btn btn-sm btn-map">View Map</a>
<?php } else { echo "<span class='text-muted'>No Location</span>"; } ?>
</td>

<!-- ✅ RESPONDER FIXED -->
<td>
<?php
$incident_id = $row['incident_id'];

$responses = mysqli_query($conn,"
SELECT 
    ar.response,
    ar.created_at,
    u.fullname,
    u.role
FROM authority_responses ar
LEFT JOIN users u ON ar.user_id = u.user_id
WHERE ar.report_id='$incident_id'
ORDER BY ar.created_at DESC
");

if(mysqli_num_rows($responses) > 0){
    while($resp = mysqli_fetch_assoc($responses)){
        echo "<div style='margin-bottom:10px;'>
            <strong>".htmlspecialchars($resp['fullname'])."</strong>
            <br>
            <small style='color:#38bdf8;'>Role: ".htmlspecialchars($resp['role'])."</small>
            <br>
            ".htmlspecialchars($resp['response'])."
            <br>
            <small style='color:#94a3b8;'>".$resp['created_at']."</small>
        </div><hr>";
    }
}else{
    echo "<span class='text-muted'>No response</span>";
}
?>
</td>

<td>
<a href="delete_incident.php?id=<?php echo $row['incident_id']; ?>" 
class="btn btn-sm btn-delete"
onclick="return confirm('Delete this incident?');">
Delete
</a>
</td>

</tr>

<?php } ?>
<?php } else { ?>

<tr>
<td colspan="10" class="text-center">No incidents reported yet</td>
</tr>

<?php } ?>

</tbody>
</table>
</div>

</div>

</body>
</html>