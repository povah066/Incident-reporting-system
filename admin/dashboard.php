<?php
include '../config/config.php'; // Your DB connection

// Ensure admin access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Fetch metrics
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$totalAuthorities = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM authorities"))['total'];
$totalIncidents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM incidents"))['total'];
$pendingIncidents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM incidents WHERE status='pending'"))['total'];
$urgentIncidents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM incidents WHERE urgency='high'"))['total'];

// Recent incidents
$recentIncidents = mysqli_query($conn, "SELECT i.incident_id, u.fullname, i.incident_type, i.description, i.status, i.urgency, i.created_at 
                                       FROM incidents i 
                                       JOIN users u ON i.user_id = u.user_id 
                                       ORDER BY i.created_at DESC 
                                       LIMIT 5");

// Notifications
$notificationsQuery = mysqli_query($conn, "SELECT i.incident_type, i.description, i.created_at 
                                          FROM incidents i 
                                          WHERE i.urgency='high' 
                                          ORDER BY i.created_at DESC");
$unreadNotifications = mysqli_num_rows($notificationsQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Safespace Hub</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
:root{
    --bg-dark:#1e2235;
    --sidebar-bg:#282d47;
    --card-bg:#2b304d;
    --accent-red:#f44336;
    --text-main:#fff;
    --text-muted:#8b8ea3;
    --green-glow:#4ade80;
    --highlight-bg:#3a4160;
}
*{box-sizing:border-box;}
body{margin:0;font-family:'Inter',sans-serif;background-color:var(--bg-dark);color:var(--text-main);overflow-x:hidden;}

.sidebar{
    width:280px;
    background-color:var(--sidebar-bg);
    height:100vh;
    position:fixed;
    left:0;
    z-index:1000;
    padding:25px;
}
.sidebar h2{color:var(--accent-red);margin-bottom:30px;}
.sidebar a{display:block;padding:14px;color:var(--text-main);text-decoration:none;margin-bottom:4px;border-radius:12px;}
.sidebar a:hover{background:rgba(255,255,255,0.05);}

.main-wrapper{margin-left:280px;padding:25px;}
h1{margin:0;font-size:1.8rem;}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:20px;
    margin-bottom:30px;
}

/* ✅ ONLY ADDED */
.card{
    background:var(--card-bg);
    border-radius:15px;
    padding:20px;
    cursor:pointer;
    transition:0.3s;
}
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
}

.card h3{color:var(--text-muted);margin-bottom:10px;}
.card .value{font-size:1.6rem;font-weight:bold;}

.table-container{background:var(--card-bg);border-radius:15px;padding:20px;}

table{width:100%;border-collapse:collapse;color:white;}
th,td{padding:10px;border-bottom:1px solid rgba(255,255,255,0.1);}
th{color:var(--text-muted);}
tr:hover{background:rgba(255,255,255,0.05);}

.notification-area{position:relative;display:inline-block;margin-left:20px;cursor:pointer;}
.bell{font-size:22px;position:relative;}
.bell span{background:var(--accent-red);color:white;font-size:12px;padding:3px 6px;border-radius:50%;position:absolute;top:-8px;right:-10px;}

.dropdown{
    display:none;
    position:absolute;
    right:0;
    top:35px;
    background:var(--card-bg);
    width:300px;
    border-radius:8px;
    padding:10px;
    max-height:300px;
    overflow-y:auto;
    box-shadow:0 2px 8px rgba(0,0,0,0.4);
}

.dropdown-item{padding:10px;border-bottom:1px solid rgba(255,255,255,0.1);}
.dropdown-item b{color:white;}
.dropdown-item small{color:var(--text-muted);}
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
<a href="admin_chat.php">💬 Chat Support</a>
<a href="../auth/logout.php" style="color:var(--accent-red);">🚪 Logout</a>
</div>

<!-- Main -->
<div class="main-wrapper">

<header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;">
<h1>Admin Dashboard</h1>

<div class="notification-area" id="notifIcon">
<i class="fas fa-bell bell"></i>
<span id="notifCount"><?php echo $unreadNotifications; ?></span>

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
</header>

<!-- ✅ CLICKABLE CARDS ONLY -->
<div class="cards">

<a href="users.php" style="text-decoration:none;color:white;">
<div class="card">
<h3>Total Users</h3>
<div class="value"><?php echo $totalUsers; ?></div>
</div>
</a>

<a href="view_incidents.php" style="text-decoration:none;color:white;">
<div class="card">
<h3>Total Incidents</h3>
<div class="value"><?php echo $totalIncidents; ?></div>
</div>
</a>

<a href="view_incidents.php?status=pending" style="text-decoration:none;color:white;">
<div class="card">
<h3>Pending Incidents</h3>
<div class="value"><?php echo $pendingIncidents; ?></div>
</div>
</a>

<a href="view_incidents.php?urgency=high" style="text-decoration:none;color:white;">
<div class="card">
<h3>Urgent Incidents</h3>
<div class="value"><?php echo $urgentIncidents; ?></div>
</div>
</a>

</div>

<!-- Table -->
<div class="table-container">
<h2>Recent Incidents</h2>

<table>
<tr>
<th>ID</th>
<th>User</th>
<th>Type</th>
<th>Description</th>
<th>Status</th>
<th>Urgency</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($recentIncidents)): ?>
<tr>
<td><?php echo $row['incident_id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['incident_type']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['urgency']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>

<script>
document.getElementById('notifIcon').addEventListener('click', function(e){
    e.stopPropagation();
    const dropdown = document.getElementById('notifDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', function(){
    document.getElementById('notifDropdown').style.display = 'none';
});
</script>

</body>
</html>