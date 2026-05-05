<?php
include '../config/config.php';


// Only admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Check if 'created_at' exists
$checkColumn = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'created_at'");
if(mysqli_num_rows($checkColumn) > 0){
    $orderBy = "created_at DESC";
} else {
    $orderBy = "user_id DESC"; // fallback
}

$usersQuery = mysqli_query($conn, "SELECT * FROM users ORDER BY $orderBy") or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin | Manage Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
    font-family:'Segoe UI', sans-serif;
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
    margin-bottom:5px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.05);
}

/* Main */
.main-wrapper{
    margin-left:220px;
    padding:25px;
}

/* Cards & Table */
.card{
    background:var(--card-bg);
    border-radius:15px;
    padding:20px;
    margin-bottom:20px;
}

.table{
    background:var(--card-bg);
}

th, td{
    vertical-align:middle;
    color:white;
}

tr:hover{
    background:#334155;
}

.btn-edit{
    background:#38bdf8;
    color:black;
}
.btn-delete{
    background:#ef4444;
    color:white;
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

<h2>👥 Manage Users</h2>

<a href="add_user.php" class="btn btn-success mb-3">Add New User</a>

<div class="card">
<table class="table table-hover table-bordered text-white">
<thead>
<tr>
<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Role</th>
<?php if(mysqli_num_rows($checkColumn) > 0): ?>
<th>Date Created</th>
<?php endif; ?>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($usersQuery)): ?>
<tr>
<td><?php echo $row['user_id']; ?></td>
<td><?php echo htmlspecialchars($row['fullname']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo ucfirst($row['role']); ?></td>
<?php if(mysqli_num_rows($checkColumn) > 0): ?>
<td><?php echo $row['created_at']; ?></td>
<?php endif; ?>
<td>
<a href="edit_user.php?id=<?php echo $row['user_id']; ?>" class="btn btn-sm btn-edit">Edit</a>
<a href="delete_user.php?id=<?php echo $row['user_id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Delete this user?');">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>

</body>
</html>